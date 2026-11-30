@extends('layouts.portal')

@section('title', 'Social Media | UCC IT')

@section('content')
    <section class="page-container page-section">
        <div class="page-intro">
            <p class="eyebrow eyebrow-dark">Stay connected</p>
            <h1>UCC on Social Media</h1>
            <p>View updates from UCC's official channels without leaving the department portal.</p>
        </div>

        <div class="social-embed-grid">
            <article class="social-embed-card">
                <div class="social-embed-heading">
                    <span class="social-mark" aria-hidden="true">f</span>
                    <div>
                        <h2>Facebook</h2>
                        <p>UCC Jamaica page timeline</p>
                    </div>
                </div>
                <div class="embed-frame">
                    <iframe
                        title="UCC Jamaica Facebook timeline"
                        src="https://www.facebook.com/plugins/page.php?href=https%3A%2F%2Fwww.facebook.com%2Fuccjamaica&amp;tabs=timeline&amp;width=500&amp;height=600&amp;small_header=true&amp;adapt_container_width=true&amp;hide_cover=false&amp;show_facepile=false"
                        width="500"
                        height="600"
                        loading="lazy"
                        scrolling="no"
                        allow="autoplay; clipboard-write; encrypted-media; picture-in-picture; web-share"
                    ></iframe>
                </div>
                <a class="social-open-link" href="https://www.facebook.com/uccjamaica" target="_blank" rel="noopener noreferrer">
                    Open Facebook page <span aria-hidden="true">&nearr;</span>
                </a>
            </article>

            <article class="social-embed-card">
                <div class="social-embed-heading">
                    <span class="social-mark social-mark-x" aria-hidden="true">X</span>
                    <div>
                        <h2>X</h2>
                        <p>@uccjamaica timeline</p>
                    </div>
                </div>
                <div class="embed-frame x-embed-frame">
                    <a
                        class="twitter-timeline"
                        data-height="600"
                        data-dnt="true"
                        href="https://twitter.com/uccjamaica?ref_src=twsrc%5Etfw"
                    >Posts by @uccjamaica</a>
                </div>
                <a class="social-open-link" href="https://x.com/uccjamaica" target="_blank" rel="noopener noreferrer">
                    Open X profile <span aria-hidden="true">&nearr;</span>
                </a>
            </article>

            <article class="social-embed-card instagram-card">
                <div class="social-embed-heading">
                    <span class="social-mark social-mark-instagram" aria-hidden="true">IG</span>
                    <div>
                        <h2>Instagram</h2>
                        <p>@uccjamaica</p>
                    </div>
                </div>
                <div class="instagram-note">
                    <p>Instagram provides official embeds for individual public posts and reels, but not a full profile timeline.</p>
                    <p>Visit UCC's official profile to browse its latest posts.</p>
                    <a class="button button-primary" href="https://www.instagram.com/uccjamaica" target="_blank" rel="noopener noreferrer">
                        Visit Instagram profile
                    </a>
                </div>
            </article>
        </div>
        <p class="social-note">Social content is provided by each platform and may require cookies or sign-in to view.</p>
        <script async src="https://platform.twitter.com/widgets.js" charset="utf-8"></script>
    </section>
@endsection
