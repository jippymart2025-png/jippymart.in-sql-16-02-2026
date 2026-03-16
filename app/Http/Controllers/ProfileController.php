<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\File;
use App\Models\User;
use App\Models\AppUser;
use Carbon\Carbon;

class ProfileController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show user profile page with Firebase sync
     */
    public function index()
    {
        $authUser = Auth::user();

        // Prefer AppUser (MySQL users table with Firebase-style columns) filtered by role=customer
        $appUser = AppUser::where('id', $authUser->id)
            ->where('role', 'customer')
            ->first();

        if ($appUser) {
            $firstName = trim($appUser->firstName ?? '');
            $lastName = trim($appUser->lastName ?? '');
            $displayName = trim($firstName . ' ' . $lastName) ?: ($authUser->name ?? 'User');

            // Ensure the object passed to the view has consistent fields
            $appUser->name = $displayName;
            $appUser->profilePictureURL = $authUser->profilePictureURL ?? null;

            $user = $appUser;
            $walletAmount = $appUser->wallet_amount ?? 0;
        } else {
            // Fallback to the Laravel user model
            $user = $authUser;
            $nameParts = explode(' ', $user->name ?? '', 2);
            $user->firstName = $nameParts[0] ?? '';
            $user->lastName = $nameParts[1] ?? '';
            $walletAmount = 0;
        }

        return view('users.profile', [
            'user' => $user,
            'walletAmount' => $walletAmount,
        ]);
    }

    /**
     * Update user profile
     */
    public function update(Request $request)
    {
        $authUser = Auth::user();
        
        $validator = Validator::make($request->all(), [
            'first_name' => 'nullable|string|max:255',
            'last_name' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255|unique:users,email,' . $authUser->id,
            'profilePictureURL' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);
        
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }
        
        try {
            $updateDataUser = [];
            $updateDataAppUser = [];
            
            // Build first/last name for AppUser only (users table has no `name` column)
            $firstName = $request->input('first_name', '');
            $lastName = $request->input('last_name', '');
            
            if ($firstName || $lastName) {
                $updateDataAppUser['firstName'] = $firstName ?: null;
                $updateDataAppUser['lastName'] = $lastName ?: null;
            }
            
            if ($request->has('email')) {
                $email = $request->input('email');
                $updateDataUser['email'] = $email;
                $updateDataAppUser['email'] = $email;
            }
            
            // Handle profile picture upload
            if ($request->hasFile('profilePictureURL')) {
                $image = $request->file('profilePictureURL');
                $imageName = time() . '_' . $authUser->id . '.' . $image->getClientOriginalExtension();

                // Ensure the directory exists to avoid filesystem exceptions
                $destination = public_path('images/users');
                if (!File::exists($destination)) {
                    File::makeDirectory($destination, 0755, true);
                }

                $image->move($destination, $imageName);
                $profilePath = '/images/users/' . $imageName;
                $updateDataUser['profilePictureURL'] = $profilePath;
                $updateDataAppUser['profilePictureURL'] = $profilePath;
            }
            
            // Clean nulls from AppUser update data
            $updateDataAppUser = array_filter(
                $updateDataAppUser,
                function ($value) {
                    return !is_null($value);
                }
            );

            if (!empty($updateDataUser)) {
                $authUser->update($updateDataUser);
            }

            // Update AppUser row (role = customer)
            if (!empty($updateDataAppUser)) {
                AppUser::where('id', $authUser->id)
                    ->where('role', 'customer')
                    ->update($updateDataAppUser);

                \Log::info('Profile updated', [
                    'user_id' => $authUser->id,
                    'fields' => array_keys($updateDataUser + $updateDataAppUser)
                ]);
            }
            
            return response()->json([
                'success' => true,
                'message' => 'Profile updated successfully!',
                'user' => $authUser->fresh()
            ]);
            
        } catch (\Exception $e) {
            \Log::error('Profile update failed', [
                'error' => $e->getMessage(),
                'user_id' => $authUser->id
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to update profile'
            ], 500);
        }
    }

    /**
     * Change password
     */
    public function changePassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'current_password' => 'required',
            'new_password' => 'required|min:6|confirmed',
        ]);
        
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }
        
        $user = Auth::user();
        
        if (!Hash::check($request->current_password, $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Current password is incorrect'
            ], 422);
        }
        
        $user->update([
            'password' => Hash::make($request->new_password)
        ]);
        
        \Log::info('Password changed', ['user_id' => $user->id]);
        
        return response()->json([
            'success' => true,
            'message' => 'Password changed successfully!'
        ]);
    }

    /**
     * Get user data as JSON (for AJAX requests)
     */
    public function getUserData()
    {
        $authUser = Auth::user();

        // Prefer AppUser row (role=customer) for extended fields
        $appUser = AppUser::where('id', $authUser->id)
            ->where('role', 'customer')
            ->first();

        if ($appUser) {
            $firstName = trim($appUser->firstName ?? '');
            $lastName = trim($appUser->lastName ?? '');

            return response()->json([
                'success' => true,
                'user' => [
                    'id' => $authUser->id,
                    'firstName' => $firstName,
                    'lastName' => $lastName,
                    'name' => trim($firstName . ' ' . $lastName) ?: ($authUser->name ?? ''),
                    'email' => $appUser->email ?? $authUser->email,
                    'phone' => $appUser->phoneNumber ?? $authUser->phone,
                    'countryCode' => $appUser->countryCode ?? null,
                    'profilePictureURL' => $appUser->profilePictureURL ?? $authUser->profile_picture ?? null,
                    'wallet_amount' => $appUser->wallet_amount ?? 0,
                ]
            ]);
        }

        // Fallback to basic MySQL user data
        $nameParts = explode(' ', $authUser->name ?? '', 2);

        return response()->json([
            'success' => true,
            'user' => [
                'id' => $authUser->id,
                'firstName' => $nameParts[0] ?? '',
                'lastName' => $nameParts[1] ?? '',
                'name' => $authUser->name,
                'email' => $authUser->email,
                'phone' => $authUser->phone,
                'countryCode' => null,
                'profilePictureURL' => $authUser->profile_picture ?? null,
                'wallet_amount' => 0,
            ]
        ]);
    }
}
