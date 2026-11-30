@extends('layouts.portal')

@section('title', 'Administration | UCC IT')

@section('content')
    <section class="page-container page-section admin-section">
        @include('layouts.partials.admin-nav')

        <div class="page-intro">
            <p class="eyebrow eyebrow-dark">Staff workspace</p>
            <h1>Administration</h1>
            <p>Manage department courses and staff, and review enquiries sent through the contact form.</p>
        </div>

        <div class="admin-link-grid">
            <a class="admin-link-card" href="{{ route('admin.courses.index') }}">
                <span class="feature-number">CATALOGUE</span>
                <h2>Manage courses</h2>
                <p>Add, update, and remove course information.</p>
                <span class="feature-link">Open course management <span aria-hidden="true">&rarr;</span></span>
            </a>
            <a class="admin-link-card" href="{{ route('admin.staff.index') }}">
                <span class="feature-number">PEOPLE</span>
                <h2>Manage staff</h2>
                <p>Add staff profiles with a photo or remove existing profiles.</p>
                <span class="feature-link">Open staff management <span aria-hidden="true">&rarr;</span></span>
            </a>
            <a class="admin-link-card" href="{{ route('admin.messages.index') }}">
                <span class="feature-number">INBOX</span>
                <h2>Contact messages</h2>
                <p>Review messages submitted to the Head of Department.</p>
                <span class="feature-link">Open messages <span aria-hidden="true">&rarr;</span></span>
            </a>
        </div>
    </section>
@endsection
