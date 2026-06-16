@extends('layouts.app')

@section('content')
<link rel="stylesheet" href="{{ asset('css/contact.css') }}">

<div class="contact-container">
    <h1>Contact Us</h1>
    <p>We'd love to hear from you! Reach out using the options below.</p>

    <div class="contact-options">
        <a href="https://wa.me/919999999999" target="_blank" class="btn whatsapp">Chat on WhatsApp</a>
        <a href="mailto:support@agrichain.com" class="btn email">Email Us</a>
    </div>

    <div class="contact-form-box">
        @if(session('success'))
            <p class="success-msg">{{ session('success') }}</p>
        @endif

        <form method="POST" action="{{ route('contact.submit') }}" class="contact-form">
            @csrf
            <input type="text" name="name" placeholder="Your Name" value="{{ old('name') }}" required>
            <input type="email" name="email" placeholder="Your Email" value="{{ old('email') }}" required>
            <textarea name="message" placeholder="Your Message" rows="5" required>{{ old('message') }}</textarea>
            <button type="submit" class="btn submit">Send Message</button>
        </form>
    </div>
</div>
@endsection
