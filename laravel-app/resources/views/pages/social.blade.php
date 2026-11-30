@extends('layouts.portal')

@section('title', 'Social Media | UCC IT')

@section('content')
    <section class="page-container page-section">
        <div class="page-intro">
            <p class="eyebrow eyebrow-dark">Stay connected</p>
            <h1>UCC on Social Media</h1>
            <p>Follow UCC's official channels for university news, events, and community updates.</p>
        </div>

        <div class="social-grid">
            <a class="social-card" href="https://www.facebook.com/uccjamaica" target="_blank" rel="noopener noreferrer">
                <span class="social-mark" aria-hidden="true">f</span>
                <span><strong>Facebook</strong><small>UCC Jamaica</small></span>
                <span class="social-arrow" aria-hidden="true">&nearr;</span>
            </a>
            <a class="social-card" href="https://x.com/uccjamaica" target="_blank" rel="noopener noreferrer">
                <span class="social-mark social-mark-x" aria-hidden="true">X</span>
                <span><strong>X</strong><small>@uccjamaica</small></span>
                <span class="social-arrow" aria-hidden="true">&nearr;</span>
            </a>
            <a class="social-card" href="https://www.instagram.com/uccjamaica" target="_blank" rel="noopener noreferrer">
                <span class="social-mark social-mark-instagram" aria-hidden="true">IG</span>
                <span><strong>Instagram</strong><small>@uccjamaica</small></span>
                <span class="social-arrow" aria-hidden="true">&nearr;</span>
            </a>
            <a class="social-card" href="https://www.linkedin.com/company/uccjamaica" target="_blank" rel="noopener noreferrer">
                <span class="social-mark social-mark-linkedin" aria-hidden="true">in</span>
                <span><strong>LinkedIn</strong><small>University of the Commonwealth Caribbean</small></span>
                <span class="social-arrow" aria-hidden="true">&nearr;</span>
            </a>
            <a class="social-card" href="https://www.youtube.com/uccjamaica" target="_blank" rel="noopener noreferrer">
                <span class="social-mark social-mark-youtube" aria-hidden="true">YT</span>
                <span><strong>YouTube</strong><small>UCC Jamaica</small></span>
                <span class="social-arrow" aria-hidden="true">&nearr;</span>
            </a>
        </div>
        <p class="social-note">You'll leave this site when opening an official UCC social channel.</p>
    </section>
@endsection
