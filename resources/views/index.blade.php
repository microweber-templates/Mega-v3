<?php

/*

type: layout
content_type: static
name: Home
position: 1
description: Mega home page

*/

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    {!! meta_tags_head() !!}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap">
    <link rel="stylesheet" href="{{ template_asset('design-styles/design-vars.css') }}">
    <link rel="stylesheet" href="{{ asset('packages/microweber-css-framework-bootstrap/css/mw-framework.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ template_asset('css/mega.css') }}?v=indigo2">
</head>
<body class="Mega">
    <header class="mega-header">
        <div class="mega-wrap">
            <div class="edit" field="mega-header" rel="global">
                <nav class="mega-nav" aria-label="Primary">
                    <a class="mega-brand" href="#top">Mega<span class="dot">.</span></a>
                    <button class="mega-nav-toggle" type="button" aria-label="Open main menu" aria-expanded="false" aria-controls="mega-menu">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                    </button>
                    <div class="mega-nav-links" id="mega-menu">
                        <a href="#top">Product</a>
                        <a href="#top">Features</a>
                        <a href="#top">Marketplace</a>
                        <a href="#top">Company</a>
                    </div>
                    <a class="mega-login" href="#top">Log in</a>
                </nav>
            </div>
        </div>
    </header>

    <main id="top">
        <section class="mega-hero">
            <div class="mega-wrap">
                <div class="edit main-content" field="content" rel="content">
                    <div class="row">
                        <div class="col-lg-6">
                            <span class="mega-kicker">Coming soon</span>
                            <h1>
                                <span class="line-ink">Data to enrich your</span>
                                <span class="line-indigo">online business</span>
                            </h1>
                            <p class="mega-lede">Turn raw data into clear, actionable insight. Mega brings all your customer and product information together in one place, so your whole team can make smarter decisions &mdash; faster.</p>
                            <div class="mega-signup">
                                <p class="label">Sign up to get notified when it&rsquo;s ready.</p>
                                <form class="mega-form" action="#" method="post" onsubmit="return false">
                                    <label for="mega-email" class="visually-hidden">Email</label>
                                    <input type="email" id="mega-email" name="email" placeholder="Enter your email">
                                    <button class="mega-btn" type="submit">Notify me</button>
                                </form>
                                <p class="mega-fineprint">We care about the protection of your data. Read our <a href="#top">Privacy Policy</a>.</p>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="mega-hero-media">
                                <svg class="mega-dots" width="640" height="560" fill="none" viewBox="0 0 640 560" preserveAspectRatio="xMidYMin slice" aria-hidden="true">
                                    <defs>
                                        <pattern id="mega-dot-pattern" x="118" y="0" width="20" height="20" patternUnits="userSpaceOnUse">
                                            <rect x="0" y="0" width="4" height="4" fill="currentColor"></rect>
                                        </pattern>
                                    </defs>
                                    <rect x="118" width="404" height="560" fill="url(#mega-dot-pattern)"></rect>
                                </svg>
                                <button class="mega-video" type="button" aria-label="Watch our video to learn more">
                                    <img src="https://images.unsplash.com/photo-1556740758-90de374c12ad?auto=format&fit=crop&w=1350&q=80" alt="Watch our video to learn more">
                                    <span class="play" aria-hidden="true">
                                        <svg fill="currentColor" viewBox="0 0 84 84">
                                            <circle opacity="0.9" cx="42" cy="42" r="42" fill="white"></circle>
                                            <path d="M55.5039 40.3359L37.1094 28.0729C35.7803 27.1869 34 28.1396 34 29.737V54.263C34 55.8604 35.7803 56.8131 37.1094 55.9271L55.5038 43.6641C56.6913 42.8725 56.6913 41.1275 55.5039 40.3359Z"></path>
                                        </svg>
                                    </span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer class="mega-footer">
        <div class="mega-wrap">
            <div class="edit" field="mega-footer" rel="global">
                <div class="foot-top">
                    <a class="mega-brand" href="#top">Mega<span class="dot">.</span></a>
                    <nav class="mega-footer-links" aria-label="Footer">
                        <a href="#top">Product</a>
                        <a href="#top">Features</a>
                        <a href="#top">Marketplace</a>
                        <a href="#top">Company</a>
                    </nav>
                </div>
                <p class="mega-copy">&copy; All Rights Reserved.</p>
            </div>
        </div>
    </footer>

    <script>
    (function () {
        var toggle = document.querySelector('.mega-nav-toggle');
        var menu = document.getElementById('mega-menu');
        if (!toggle || !menu) return;
        toggle.addEventListener('click', function () {
            var open = menu.classList.toggle('open');
            toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        });
        menu.addEventListener('click', function (event) {
            if (event.target.closest('a')) {
                menu.classList.remove('open');
                toggle.setAttribute('aria-expanded', 'false');
            }
        });
    })();
    </script>
</body>
</html>
