<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function submit(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email',
            'message' => 'required|min:10',
        ]);

        // Handle the contact form submission logic here
        // For example, send an email
        Mail::raw($validated['message'], function ($mail) use ($validated) {
            $mail->to('support@example.com')
                 ->subject('Contact Form Submission')
                 ->from($validated['email']);
        });

        return redirect()->route('contact')->with('success', 'Message sent successfully!');
    }
}