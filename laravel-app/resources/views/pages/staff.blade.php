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
                        <div class="person-avatar" aria-hidden="true">{{ strtoupper(substr($person->name, 0, 1)) }}</div>
                        <div>
                            <p class="person-role">{{ $person->position }}</p>
                            <h2>{{ $person->name }}</h2>
                        </div>
                        <div class="person-contact">
                            <a href="mailto:{{ $person->email }}">{{ $person->email }}</a>
                            <a href="tel:{{ preg_replace('/[^0-9+]/', '', $person->phone) }}">{{ $person->phone }}</a>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </section>
@endsection
