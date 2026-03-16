<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use App\Models\Otp;
use App\Models\User;
use Illuminate\Support\Str;

class WebOtpController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        // Skip location check for OTP authentication routes
        $otpRoutes = ['otp-login', 'otp-send', 'otp-verify', 'otp-register', 'otp-resend'];
        $currentPath = request()->path();

        // Only apply location check for web routes, not API routes or OTP routes
        if (!request()->is('api/*') && !in_array($currentPath, $otpRoutes) && !isset($_COOKIE['address_name'])) {
            \Redirect::to('set-location')->send();
        }
    }

    /**
     * Show phone input page (Step 1)
     */
    public function showPhoneInput()
    {
        if (Auth::check()) {
            return redirect()->route('home');
        }
        return view('auth.phone-input');
    }

    /**
     * Send OTP for web login (Step 1)
     */
    public function sendOtp(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'phone' => 'required|string|regex:/^[0-9]{10,15}$/'
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $phone = $request->phone;

        // Check if there's a recent OTP request (rate limiting)
        $recentOtp = Otp::where('phone', $phone)
            ->where('created_at', '>', Carbon::now()->subMinutes(1))
            ->first();

        if ($recentOtp) {
            return back()->with('error', 'Please wait 1 minute before requesting another OTP');
        }

        // Generate 6-digit OTP
        $otp = str_pad(rand(0, 999999), 6, '0', STR_PAD_LEFT);
        $expiresAt = Carbon::now()->addMinutes(10);

        \Log::info('Generating OTP', [
            'phone' => substr($phone, -4),
            'otp' => $otp, // Log OTP for development (remove in production)
            'expires_at' => $expiresAt
        ]);

        // Save OTP to database
        Otp::updateOrCreate(
            ['phone' => $phone],
            [
                'otp' => $otp,
                'expires_at' => $expiresAt,
                'verified' => false,
                'attempts' => 0
            ]
        );

        // Send SMS using the existing SMS service
        $smsSent = $this->sendSms($phone, $otp);

        if ($smsSent) {
            // CRITICAL: Store phone in session with explicit save
            session()->put('otp_phone', $phone);
            session()->put('otp_sent_at', now());
            session()->save(); // Force session save

            \Log::info('OTP session created', [
                'phone' => substr($phone, -4),
                'session_id' => session()->getId(),
                'has_otp_phone' => session()->has('otp_phone')
            ]);

            return redirect()->route('otp.verify.show')->with('success', 'OTP sent to ' . substr($phone, 0, 2) . '******' . substr($phone, -2));
        } else {
            \Log::error('SMS sending failed', ['phone' => substr($phone, -4)]);
            return back()->with('error', 'Failed to send OTP. Please try again.');
        }
    }

    /**
     * Show OTP verification page (Step 2)
     */
    public function showOtpVerify()
    {
        // Check if user is already logged in
        if (Auth::check()) {
            return redirect()->route('home');
        }

        // CRITICAL: Check if OTP was sent (session must exist)
        if (!session()->has('otp_phone')) {
            \Log::warning('OTP Verify accessed without session', [
                'session_id' => session()->getId(),
                'has_otp_phone' => session()->has('otp_phone'),
                'url' => request()->fullUrl()
            ]);

            return redirect()->route('otp.phone')->with('error', 'Please enter your phone number first.');
        }

        // Check if OTP session is not too old (30 minutes)
        $otpSentAt = session('otp_sent_at');
        if ($otpSentAt && now()->diffInMinutes($otpSentAt) > 30) {
            session()->forget(['otp_phone', 'otp_sent_at']);
            return redirect()->route('otp.phone')->with('error', 'OTP expired. Please request a new one.');
        }

        $phone = session('otp_phone');

        \Log::info('OTP Verify page loaded', [
            'phone' => substr($phone, -4),
            'session_id' => session()->getId()
        ]);

        return view('auth.verify-otp', ['phone' => $phone]);
    }

    /**
     * Verify OTP for web login (Step 2)
     */
    public function verifyOtp(Request $request)
    {
        \Log::info('OTP Verification attempt', [
            'has_otp_in_request' => $request->has('otp'),
            'otp_length' => strlen($request->otp ?? ''),
            'session_id' => session()->getId(),
            'has_session_phone' => session()->has('otp_phone'),
            'session_phone' => session('otp_phone') ? substr(session('otp_phone'), -4) : 'N/A',
            'request_method' => $request->method(),
            'csrf_token' => $request->header('X-CSRF-TOKEN') ? 'present' : 'missing'
        ]);

        $validator = Validator::make($request->all(), [
            'otp' => 'required|string|size:6'
        ]);

        if ($validator->fails()) {
            \Log::warning('OTP validation failed', ['errors' => $validator->errors()]);
            return back()->withErrors($validator)->withInput();
        }

        $phone = session('otp_phone');
        $otp = $request->otp;

        if (!$phone) {
            \Log::error('No phone in session during OTP verify', [
                'session_id' => session()->getId(),
                'all_session_data' => session()->all()
            ]);
            return redirect()->route('otp.phone')->with('error', 'Session expired. Please try again.');
        }

        \Log::info('Attempting OTP verification', [
            'phone' => substr($phone, -4),
            'otp' => $otp
        ]);

        // Find the OTP record (relaxed for local usage)
        $otpRecord = Otp::where('phone', $phone)
            ->where('otp', $otp)
            ->first();

        if (!$otpRecord) {
            // Increment attempts for failed verification
            Otp::where('phone', $phone)
                ->where('verified', false)
                ->increment('attempts');

            return back()->with('error', 'Invalid or expired OTP');
        }

        // Optional: basic rate limiting based on attempts / expiry
        if ($otpRecord->attempts >= 5) {
            return back()->with('error', 'Too many failed attempts. Please request a new OTP.');
        }

        // Mark OTP as verified (for auditing)
        $otpRecord->markAsVerified();

        // After OTP is verified, use ONLY MySQL users table (Authenticatable)
        // and restrict to customer role. Accept either phone or phoneNumber column.
        $user = User::where(function ($q) use ($phone) {
                $q->where('phoneNumber', $phone);
            })
            ->where('role', 'customer')
            ->first();

        if ($user) {
            \Log::info('MySQL User found for verified OTP', [
                'user_id' => $user->id,
                'phone' => substr($phone, -4),
            ]);

            Auth::login($user, true);
            session()->forget(['otp_phone', 'otp_sent_at']);

            $displayName = trim(($user->firstName ?? '') . ' ' . ($user->lastName ?? '')) ?: 'User';
            return redirect()->route('home')->with('success', 'Welcome back, ' . $displayName . '!');
        }

        \Log::info('No MySQL user found for verified OTP, redirecting to registration', [
            'phone' => substr($phone, -4),
        ]);

        return redirect()->route('otp.register')->with('success', 'OTP verified! Please complete your registration.');
    }

    /**
     * Show registration form for new users (Step 3)
     */
    public function showRegistration()
    {
        if (!session('otp_phone')) {
            return redirect()->route('otp.phone')->with('error', 'Session expired. Please request OTP again.');
        }

        // Check if OTP session is not too old (30 minutes)
        $otpSentAt = session('otp_sent_at');
        if ($otpSentAt && now()->diffInMinutes($otpSentAt) > 30) {
            session()->forget(['otp_phone', 'otp_sent_at']);
            return redirect()->route('otp.phone')->with('error', 'OTP session expired. Please request a new OTP.');
        }

        if (Auth::check()) {
            return redirect()->route('home');
        }

        $phone = session('otp_phone');
        return view('auth.otp-register', compact('phone'));
    }

    /**
     * Complete registration for new users (Step 3)
     */
    public function completeRegistration(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'referral_code' => 'nullable|string|max:255'
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $phone = session('otp_phone');
        if (!$phone) {
            return redirect()->route('otp.phone')->with('error', 'Session expired. Please try again.');
        }

        // Check if OTP session is not too old (30 minutes)
        $otpSentAt = session('otp_sent_at');
        if ($otpSentAt && now()->diffInMinutes($otpSentAt) > 30) {
            session()->forget(['otp_phone', 'otp_sent_at']);
            return redirect()->route('otp.phone')->with('error', 'OTP session expired. Please request a new OTP.');
        }

        // Create user ONLY in MySQL via User (mapped to users table)
        $user = User::create([
            'firebase_id' => 'user_' . Str::random(4),
            'firstName' => trim($request->first_name) . ' ',
            'lastName' => trim($request->last_name) . ' ',
            'phoneNumber' => $phone,
            'email' => $request->email,
            'referral_code' => $request->referral_code,
            'countryCode' => '+91',
            'role' => 'customer',
            'provider' => 'email',
            'appIdentifier' => 'web',
            'active' => 1,
            'isActive' => 0,
            'wallet_amount' => 0,
            'isDocumentVerify' => 0,
            'createdAt' => now()->toDateTimeString(),
            'password' => bcrypt(Str::random(16)),
        ]);

        Auth::login($user, true);
        session()->forget(['otp_phone', 'otp_sent_at']);

        $displayName = trim(($user->firstName ?? '') . ' ' . ($user->lastName ?? '')) ?: 'User';
        return redirect()->route('home')->with('success', 'Registration completed successfully! Welcome to JippyMart, ' . $displayName . '!');
    }

    /**
     * Resend OTP
     */
    public function resendOtp()
    {
        $phone = session('otp_phone');

        if (!$phone) {
            return redirect()->route('otp.phone')->with('error', 'Session expired. Please try again.');
        }

        // Delete existing OTP for this phone
        Otp::where('phone', $phone)->delete();

        // Create new request object
        $newRequest = new Request(['phone' => $phone]);

        // Call sendOtp method
        return $this->sendOtp($newRequest);
    }

    /**
     * Send SMS using the existing SMS service from OTPController
     */
    private function sendSms($phone, $otp)
    {
        // SMS API Configuration (same as OTPController)
        $smsApiUrl = 'https://restapi.smscountry.com/v0.1/Accounts/g3NwQZX8qbjHARPZktFZ/SMSes/';
        $authKey = 'Basic ZzNOd1FaWDhxYmpIQVJQWmt0Rlo6Y2lXdzBZRHUzbTFRY3hkMEFBSmZXaHNmczQ4TXRXdEs4Sk91TnR0Zg==';
        $senderId = 'JIPPYM';

        $smsText = "Your OTP for jippymart login is {$otp}. Please do not share this OTP with anyone. It is valid for the next 10 minutes-jippymart.in.";

        $payload = [
            "Text" => $smsText,
            "Number" => $phone,
            "SenderId" => $senderId,
            "DRNotifyUrl" => config('app.url') . "/api/sms-delivery-status",
            "DRNotifyHttpMethod" => "POST",
            "Tool" => "API"
        ];

        // Try cURL method (most reliable)
        try {
            $curl = curl_init();

            curl_setopt_array($curl, array(
                CURLOPT_URL => $smsApiUrl,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => '',
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 0,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => 'POST',
                CURLOPT_POSTFIELDS => json_encode($payload),
                CURLOPT_HTTPHEADER => array(
                    'Authorization: ' . $authKey,
                    'Content-Type: application/json'
                ),
            ));

            $response = curl_exec($curl);
            $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
            curl_close($curl);

            return $httpCode >= 200 && $httpCode < 300;
        } catch (\Exception $e) {
            Log::error('SMS sending failed: ' . $e->getMessage());
            return false;
        }
    }
}
