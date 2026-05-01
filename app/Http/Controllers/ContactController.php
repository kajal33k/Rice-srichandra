<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\ContactMail;
use App\Models\Contact;
use Illuminate\Support\Facades\Log;

class ContactController extends Controller
{
    public function send(Request $request)
    {
        // ✅ 1. VALIDATION
        $validated = $request->validate([
            'name'     => 'required|string|max:100',
            'email'    => 'required|email|max:150',
            'phone'    => 'nullable|string|max:20',
            'country'  => 'nullable|string|max:100',
            'product'  => 'nullable|string|max:100',
            'quantity' => 'nullable|numeric|min:1',
            'message'  => 'required|string|max:1000',
            'captcha'  => 'required'
        ]);

        // ✅ 2. CAPTCHA CHECK
        if ($request->captcha != $request->captcha_correct) {
            return back()
                ->withInput()
                ->with('error', 'Invalid captcha. Please try again.');
        }

        try {
            // ✅ 3. SAVE TO DATABASE
            // Contact::create([
            //     'name'     => $validated['name'],
            //     'email'    => $validated['email'],
            //     'phone'    => $validated['phone'] ?? null,
            //     'country'  => $validated['country'] ?? null,
            //     'product'  => $validated['product'] ?? null,
            //     'quantity' => $validated['quantity'] ?? null,
            //     'message'  => $validated['message'],
            // ]);

            // ✅ 4. SEND EMAIL TO ADMIN

            //  dd('Email sent');
             Mail::to(config('mail.admin_email') ?: 'info@srichandrarice.com')
            ->send(new ContactMail($validated));

                //   dd('Email sent');
        // return back()->with('success', 'Message sent successfully!');
          
             // ✅ Redirect to thank you page
        return redirect()->route('thankyou');

        } catch (\Exception $e) {

            // ✅ 6. LOG ERROR
            Log::error('Contact Form Error: ' . $e->getMessage());

            return back()
                ->withInput()
                ->with('error', 'Something went wrong. Please try again.');
        }
    }
}