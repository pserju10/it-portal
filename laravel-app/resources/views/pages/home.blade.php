@extends('layouts.portal')

@section('title', 'Home | UCC Information Technology')

@section('content')
    <section class="hero-section">
        <div class="page-container hero-grid">
            <div class="hero-copy">
                <p class="eyebrow">University of the Commonwealth Caribbean</p>
                <h1>Learn today.<br><span>Shape what's next.</span></h1>
                <p class="hero-description">
                    Discover information technology courses, meet the people behind the programme,
                    and find the next step in your UCC journey.
                </p>
                <div class="hero-actions">
                    <a class="button button-gold" href="{{ route('courses.index') }}">Explore courses</a>
                    <a class="button button-outline" href="{{ route('admissions') }}">Admissions information</a>
                </div>
            </div>
            <aside class="hero-panel" aria-label="Department highlights">
                <p class="eyebrow">Your IT department</p>
                <div class="hero-highlight">
                    <span class="highlight-number">01</span>
                    <p><strong>Build practical skills</strong><span>Explore foundational and advanced IT courses.</span></p>
                </div>
                <div class="hero-highlight">
                    <span class="highlight-number">02</span>
                    <p><strong>Find your people</strong><span>Meet faculty and staff who support your progress.</span></p>
                </div>
                <a class="text-link text-link-light" href="{{ route('staff.index') }}">Meet the department <span aria-hidden="true">&rarr;</span></a>
            </aside>
        </div>
    </section>

    <section class="page-container section-block">
        <div class="section-heading">
            <p class="eyebrow eyebrow-dark">Start here</p>
            <h2>Everything you need to connect with IT at UCC</h2>
            <p>Browse the department, get ready to apply, or reach out to the Head of Department.</p>
        </div>

        <div class="feature-grid">
            <a class="feature-card" href="{{ route('staff.index') }}">
                <span class="feature-number">01 / PEOPLE</span>
                <h3>Faculty/Staff Directory</h3>
                <p>Meet the people teaching and supporting our IT community.</p>
                <span class="feature-link">Browse directory <span aria-hidden="true">&rarr;</span></span>
            </a>
            <a class="feature-card" href="{{ route('courses.index') }}">
                <span class="feature-number">02 / LEARNING</span>
                <h3>Courses</h3>
                <p>Review course descriptions, credits, and prerequisites.</p>
                <span class="feature-link">View courses <span aria-hidden="true">&rarr;</span></span>
            </a>
            <a class="feature-card" href="{{ route('admissions') }}">
                <span class="feature-number">03 / YOUR NEXT STEP</span>
                <h3>Admissions</h3>
                <p>Explore entry requirements and find the official application links.</p>
                <span class="feature-link">Plan your application <span aria-hidden="true">&rarr;</span></span>
            </a>
            <a class="feature-card" href="{{ route('social') }}">
                <span class="feature-number">04 / COMMUNITY</span>
                <h3>Social Media</h3>
                <p>Keep up with news and updates from the UCC community.</p>
                <span class="feature-link">Find UCC online <span aria-hidden="true">&rarr;</span></span>
            </a>
            <a class="feature-card feature-card-accent" href="{{ route('contact.create') }}">
                <span class="feature-number">05 / GET IN TOUCH</span>
                <h3>Contact the HOD</h3>
                <p>Send a question or request directly to the department.</p>
                <span class="feature-link">Send a message <span aria-hidden="true">&rarr;</span></span>
            </a>
        </div>
    </section>
@endsection
