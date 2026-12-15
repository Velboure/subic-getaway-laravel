
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'Subic Getaway')</title>

    <link rel="stylesheet" href="https://cdn-uicons.flaticon.com/3.0.0/uicons-brands/css/uicons-brands.css">
    <link rel="stylesheet" href="https://cdn-uicons.flaticon.com/2.6.0/uicons-solid-rounded/css/uicons-solid-rounded.css">
    <link rel="stylesheet" href="{{ asset('css/main.css') }}">
</head>
<body>

    <header class="site-header">
        <nav class="navbar" aria-label="Primary navigation">
            <a href="{{ url('/') }}" aria-label="Subic Getaway Home">
                <img class="logo" src="{{ asset('images/logo.png') }}" alt="Subic Getaway logo">
            </a>

            <input type="checkbox" id="menu-toggle">

            <label for="menu-toggle" class="menu-btn" aria-label="Toggle navigation">
                ☰
            </label>

            <ul class="nav-list">
                <li><a href="{{ url('/about') }}">About Us</a></li>
                <li><a href="{{ url('/hotels') }}">Hotels &amp; Restaurant</a></li>
                <li><a href="{{ url('/attractions') }}">Attractions</a></li>
                <li><a href="{{ url('/news') }}">News &amp; Events</a></li>
                <li><a href="{{ url('/contact') }}">Contact Us</a></li>
            </ul>
        </nav>
    </header>

    @yield('content')

    <footer class="site-footer">
        <nav class="footer-nav" aria-label="Footer navigation">
            <ul>
                <li><a href="{{ url('/about') }}">About Us</a></li>
                <li><a href="{{ url('/hotels') }}">Hotels &amp; Restaurant</a></li>
                <li><a href="{{ url('/attractions') }}">Attractions</a></li>
                <li><a href="{{ url('/news') }}">News &amp; Events</a></li>
                <li><a href="{{ url('/contact') }}">Contact Us</a></li>
            </ul>
        </nav>

        <div class="footer-bottom">
            <address class="footer-contact">
                <p>Copyright 2026 COMTEQ Computer &amp; Business College</p>

                <p>
                    <i class="fi fi-sr-envelope"></i>
                    <a href="mailto:customer_service@subic_getaway.com">
                        customer_service@subic_getaway.com
                    </a>
                </p>

                <p>
                    <i class="fi fi-sr-phone-flip"></i>
                    <a href="tel:+639112345123">(+63) 911 234 5123</a> /
                    <a href="tel:2523335">252-3335</a>
                </p>
            </address>

            <section class="socials" aria-label="Social media">
                <strong>FOLLOW US</strong>

                <nav class="social-icons" aria-label="Social media links">
                    <a href="#" aria-label="Facebook"><i class="fi fi-brands-facebook"></i></a>
                    <a href="#" aria-label="Instagram"><i class="fi fi-brands-instagram"></i></a>
                    <a href="#" aria-label="Twitter"><i class="fi fi-brands-twitter"></i></a>
                    <a href="#" aria-label="TikTok"><i class="fi fi-brands-tik-tok"></i></a>
                </nav>
            </section>
        </div>

        <div class="footer-disclaimer">
            <p>
                <strong>Disclaimer:</strong> This website is for educational purposes only.
                All information is fictional and should not be used for actual travel
                planning, bookings, or payments.
            </p>
        </div>
    </footer>

</body>
</html>
