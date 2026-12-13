
@extends('layouts.store')

@section('title', 'Contact Us | AMD Perfumes')

@section('content')

<section class="contact-page">

    <div class="contact-heading">
        <span class="contact-subtitle">WE ARE HERE TO HELP</span>
        <h1>Get In Touch</h1>
        <p>Have a question about our fragrances or an order? Send us a message.</p>
    </div>

    <div class="contact-wrapper">

        <div class="contact-info">
            <span class="contact-subtitle">AMD PERFUMES</span>
            <h2>Let's Talk Fragrance.</h2>

            <p>
                We would love to hear from you. Whether you need assistance
                with an order or want to know more about our fragrances,
                our team is ready to help.
            </p>

            <div class="contact-info-item">
                <strong>Email</strong>
                <p>Contact our team through the form.</p>
            </div>

            <div class="contact-info-item">
                <strong>Customer Support</strong>
                <p>Send your questions and inquiries anytime.</p>
            </div>

            <div class="contact-info-item">
                <strong>Our Promise</strong>
                <p>We aim to provide a helpful response to every inquiry.</p>
            </div>
        </div>

        <div class="contact-form-container">

            <h2>Send Us a Message</h2>
            <p class="form-description">Fill in the details below.</p>

            @if(session('success'))
                <div class="contact-success">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="contact-error">
                    Please correct the errors below and try again.
                </div>
            @endif

            <form action="{{ route('contact.submit') }}" method="POST">
                @csrf

                <div class="contact-input-group">
                    <label for="name">Full Name *</label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        placeholder="Enter your full name"
                        value="{{ old('name') }}"
                        maxlength="100"
                        required
                    >
                    @error('name')
                        <small class="field-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="contact-input-group">
                    <label for="email">Email Address *</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        placeholder="example@email.com"
                        value="{{ old('email') }}"
                        maxlength="150"
                        required
                    >
                    @error('email')
                        <small class="field-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="contact-input-group">
                    <label for="subject">Subject</label>
                    <input
                        type="text"
                        id="subject"
                        name="subject"
                        placeholder="What is your inquiry about?"
                        value="{{ old('subject') }}"
                        maxlength="180"
                    >
                    @error('subject')
                        <small class="field-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="contact-input-group">
                    <label for="message">Your Message *</label>
                    <textarea
                        id="message"
                        name="message"
                        rows="6"
                        maxlength="5000"
                        placeholder="Write your message here..."
                        required
                    >{{ old('message') }}</textarea>
                    @error('message')
                        <small class="field-error">{{ $message }}</small>
                    @enderror
                </div>

                <button type="submit" class="contact-submit-btn">
                    Send Message <span>&rarr;</span>
                </button>

            </form>

        </div>

    </div>

</section>

@endsection
