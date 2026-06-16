<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ContactMessage;
use App\Mail\ContactFormMail;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    // Show contact page
    public function index()
    {
        return view('contact'); // contact.blade.php
    }

    // Handle form submission
    public function submit(Request $request)
    {
        $validated = $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email',
            'message' => 'required|string|min:10',
        ]);

        $contact = ContactMessage::create($validated);

        try {
            Mail::to('admin@agrichain.com')->send(new ContactFormMail($contact));
        } catch (\Exception $e) {
            // Fail silently if mail not configured
        }

        return redirect()->back()->with('success', 'Thank you for contacting us!');
    }

    // Admin view of all messages
    public function messages()
    {
        $messages = ContactMessage::latest()->get();
        return view('contact-messages', compact('messages'));
    }
}
