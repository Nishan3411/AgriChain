@extends('layouts.app')

@section('content')
<link rel="stylesheet" href="{{ asset('css/home.css') }}">

<!-- Hero Section -->
<section class="hero">
    <div class="hero-overlay">
        <div class="hero-content">
            <h1>Empowering Agriculture with Blockchain</h1>
            <p>
                AgriChain provides a transparent and secure platform for managing your agricultural supply chain,
                from farm to consumer.
            </p>
            <div class="hero-buttons">
                <a href="#features" class="btn btn-primary">Learn More</a>
                <a href="{{ route('register.form') }}" class="btn btn-secondary">Sign Up</a>
            </div>
        </div>
    </div>
</section>

<!-- Features -->
<section id="features" class="features">
    <h2>Key Features</h2>
    <p class="subtitle">
        AgriChain enhances transparency, traceability, and efficiency in the agricultural supply chain.
    </p>

    <div class="feature-grid">
        <div class="feature-card">
            <div class="feature-icon">🔒</div>
            <h3>Secure Transactions</h3>
            <p>Blockchain ensures tamper-proof transactions throughout the supply chain.</p>
        </div>
        <div class="feature-card">
            <div class="feature-icon">🚚</div>
            <h3>Efficient Logistics</h3>
            <p>Track logistics in real-time to ensure timely delivery and reduced waste.</p>
        </div>
        <div class="feature-card">
            <div class="feature-icon">💰</div>
            <h3>Transparent Pricing</h3>
            <p>Consumers enjoy clear, fair pricing that builds trust in trade.</p>
        </div>
    </div>
</section>

<!-- Contact
<section id="contact" class="contact">
    <h2>Contact Us</h2>
    <p>If you have questions or feedback, we’d love to hear from you.</p>

    @if(session('success'))
        <p class="success-msg">{{ session('success') }}</p>
    @endif

    <form method="POST" action="{{ route('contact.submit') }}" class="contact-form">
        @csrf
        <input type="text" name="name" placeholder="Your Name" required>
        <input type="email" name="email" placeholder="Your Email" required>
        <textarea name="message" placeholder="Your Message" rows="5" required></textarea>
        <button type="submit" class="btn btn-primary">Send Message</button>
    </form>
</section> -->
<footer>
    <div class="max-w-6xl mx-auto">
        <div class="flex flex-col md:flex-row justify-between items-center gap-8">
            
            <!-- Logo -->
            <div class="footer-logo">
                <!-- <span class="material-symbols-outlined" style="font-size: 32px; color:#17cf17;">eco</span> -->
                <h2>AgriChain</h2>
            </div>

            <!-- Nav Links -->
            <nav>
                <a href="#">About</a>
                <a href="/contact">Contact</a>
                <a href="#">Privacy Policy</a>
                <a href="#">Terms of Service</a>
            </nav>

            <!-- Social Icons -->
            <div class="footer-socials">
                <a href="#"><i class="fab fa-facebook"></i></a>
                <a href="#"><i class="fab fa-twitter"></i></a>
                <a href="#"><i class="fab fa-instagram"></i></a>
            </div>
        </div>

        <!-- Bottom -->
        <div class="footer-bottom">
            <p>© {{ date('Y') }} AgriChain. All rights reserved.</p>
        </div>
    </div>
</footer>

@endsection
