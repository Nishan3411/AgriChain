<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ContactMessage;
use App\Mail\ContactFormMail;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function index()
    {
        return view('contact');
    }

    public function submit(Request $request)
    {
        $validated = $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email|max:255',
            'message' => 'required|string|min:10',
        ]);

        $contact = ContactMessage::create($validated);

        try {
            Mail::to('admin@agrichain.com')->send(new ContactFormMail($contact));
        } catch (\Exception $e) {
            // Keep the form UX stable even when local mail is not configured.
        }

        return redirect()->back()->with('success', 'Thank you for contacting us!');
    }

    public function messages()
    {
        abort_unless(session('admin_id'), 403);

        $messages = ContactMessage::contactFormMessages()->latest()->get();
        return view('contact-messages', compact('messages'));
    }
}
