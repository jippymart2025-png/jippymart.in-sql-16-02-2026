<?php

namespace App\Http\Controllers;

use App\Mail\SetEmailData;
use App\Mail\SendMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Redirect;

class SendEmailController extends Controller
{
    public function __construct()
    {
    }

    /**
     * Send contact form email. Recipient comes from config (MAIL_TO_ADDRESS or MAIL_FROM_ADDRESS).
     */
    public function send(Request $request)
    {
        $this->validate($request, [
            'name' => 'required',
            'email' => 'required|email',
            'message' => 'required'
        ]);
        $data = [
            'name' => $request->name,
            'message' => $request->message
        ];
        $to = config('mail.contact_to');
        if (empty($to)) {
            $to = config('mail.from.address', 'hello@example.com');
        }
        Mail::to($to)->send(new SendMail($data, $request->email));
        Log::channel('stack')->info('Contact form email sent', [
            'to' => $to,
            'from_customer' => $request->email,
            'name' => $request->name,
        ]);
        return back()->with('success_contact', 'Thanks for contacting us!');
    }

    function sendMail(Request $request)
    {

        $data = $request->all();
        $subject = $data['subject'];
        $message = $data['message'];
        $recipients = $data['recipients'];

        Mail::to($recipients)->send(new SetEmailData($subject, $message));

        return "email sent successfully!";
    }
}

?>