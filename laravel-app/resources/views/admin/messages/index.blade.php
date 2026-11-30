@extends('layouts.portal')

@section('title', 'Contact Messages | UCC IT')

@section('content')
    <section class="page-container page-section admin-section">
        @include('layouts.partials.admin-nav')

        <div class="page-intro">
            <p class="eyebrow eyebrow-dark">Staff workspace</p>
            <h1>Contact Messages</h1>
            <p>Messages submitted through the Contact the HOD form, newest first.</p>
        </div>

        @if ($messages->isEmpty())
            <div class="empty-state">
                <h2>No messages yet</h2>
                <p>New contact form submissions will appear here.</p>
            </div>
        @else
            <div class="message-list">
                @foreach ($messages as $message)
                    <article class="message-card">
                        <div class="message-heading">
                            <div>
                                <p class="person-role">{{ $message->email }}</p>
                                <h2>{{ $message->subject }}</h2>
                            </div>
                            <time datetime="{{ $message->created_at }}">{{ $message->created_at }}</time>
                        </div>
                        <p class="message-sender">From {{ $message->name }}</p>
                        <p class="message-body">{{ $message->message }}</p>
                    </article>
                @endforeach
            </div>
        @endif
    </section>
@endsection
