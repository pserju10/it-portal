@extends('layouts.portal')

@section('title', 'Faculty/Staff Directory | UCC IT')

@section('content')
    <section class="page-container page-section">
        <div class="page-intro">
            <p class="eyebrow eyebrow-dark">Our people</p>
            <h1>Faculty/Staff Directory</h1>
            <p>Connect with the faculty and staff supporting the Department of Information Technology.</p>
        </div>

        @if ($staff->isEmpty())
            <div class="empty-state">
                <h2>Directory coming soon</h2>
                <p>There are no staff profiles to display right now.</p>
            </div>
        @else
            <div class="directory-grid">
                @foreach ($staff as $person)
                    <article class="person-card">
                        <img
                            class="person-photo"
                            src="{{ $person->photo_url }}"
                            alt="Portrait of {{ $person->name }}"
                            width="160"
                            height="160"
                            loading="lazy"
                            onerror="this.onerror=null;this.src='{{ asset('images/staff/avery-brooks.svg') }}';"
                        >
                        <div>
                            <p class="person-role">{{ $person->position }}</p>
                            <h2>{{ $person->name }}</h2>
                        </div>
                        <div class="person-contact">
                            <a href="tel:{{ preg_replace('/[^0-9+]/', '', $person->phone) }}">
                                <span>Telephone</span>{{ $person->phone }}
                            </a>
                            <a href="mailto:{{ $person->email }}">
                                <span>Email</span>{{ $person->email }}
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </section>
@endsection
