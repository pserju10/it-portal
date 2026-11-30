@extends('layouts.portal')

@section('title', 'Contact the HOD | UCC IT')

@section('content')
    <section class="page-container page-section">
        <div class="page-intro">
            <p class="eyebrow eyebrow-dark">We’re here to help</p>
            <h1>Contact the HOD</h1>
            <p>Send a question or request to the Head of Department. We’ll use your contact details to respond.</p>
        </div>

        <div class="contact-layout">
            <aside class="contact-aside">
                <p class="eyebrow">Department contact</p>
                <h2>Let’s talk about IT at UCC.</h2>
                <p>For course, programme, or departmental enquiries, contact the Head of Department.</p>
                <div class="contact-detail">
                    <span>Email</span>
                    <a href="mailto:hod.it@ucc.edu.jm">hod.it@ucc.edu.jm</a>
                </div>
                <div class="contact-detail">
                    <span>Telephone</span>
                    <a href="tel:+18769063000">876-906-3000</a>
                </div>
            </aside>

            <div class="content-card contact-form-card">
                @if (session('status'))
                    <div class="success-message" role="status">{{ session('status') }}</div>
                @endif

                <form method="POST" action="{{ route('contact.store') }}" class="contact-form">
                    @csrf
                    <div class="form-field">
                        <label for="name">Your name</label>
                        <input id="name" name="name" type="text" maxlength="100" autocomplete="name" value="{{ old('name') }}" required>
                        @error('name') <p class="field-error" role="alert">{{ $message }}</p> @enderror
                    </div>
                    <div class="form-field">
                        <label for="email">Email address</label>
                        <input id="email" name="email" type="email" maxlength="120" autocomplete="email" value="{{ old('email') }}" required>
                        @error('email') <p class="field-error" role="alert">{{ $message }}</p> @enderror
                    </div>
                    <div class="form-field">
                        <label for="subject">Subject</label>
                        <input id="subject" name="subject" type="text" maxlength="150" value="{{ old('subject') }}" required>
                        @error('subject') <p class="field-error" role="alert">{{ $message }}</p> @enderror
                    </div>
                    <div class="form-field">
                        <label for="message">How can we help?</label>
                        <textarea id="message" name="message" rows="6" minlength="10" maxlength="1000" required>{{ old('message') }}</textarea>
                        <span class="field-hint">Please enter between 10 and 1,000 characters.</span>
                        @error('message') <p class="field-error" role="alert">{{ $message }}</p> @enderror
                    </div>
                    <button class="button button-primary" type="submit">Send message</button>
                </form>
            </div>
        </div>
    </section>
@endsection
