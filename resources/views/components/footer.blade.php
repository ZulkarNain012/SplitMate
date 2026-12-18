<footer class="site-footer" id="contact">
    <div class="container site-container">
        <div class="row g-4 pb-4 footer-top">

            <div class="col-lg-4 col-md-6">
                <a href="{{ route('home') }}"
                    class="navbar-brand d-inline-flex align-items-center gap-2 mb-3"
                    data-ajax="true">

                    <span class="brand-mark">
                        <span class="material-symbols-outlined">
                            account_balance_wallet
                        </span>
                    </span>

                    <span class="brand-name">SplitMate</span>
                </a>

                <p class="footer-description">
                    Simple, transparent shared expense management for
                    friends, roommates, families, and groups.
                </p>
            </div>

            <div class="col-lg-2 col-md-6">
                <h3 class="footer-heading">Quick Links</h3>
                <ul class="footer-links">
                    <li>
                        <a href="{{ route('home') }}" data-ajax="true">Home</a>
                    </li>
                    <li>
                        <a href="{{ route('about') }}" data-ajax="true">About Us</a>
                    </li>
                </ul>
            </div>

            <div class="col-lg-2 col-md-6">
                <h3 class="footer-heading">Account</h3>
                <ul class="footer-links">
                    @guest
                    <li>
                        <a href="{{ route('login') }}" data-ajax="true">Login</a>
                    </li>
                    <li>
                        <a href="{{ route('register') }}" data-ajax="true">Register</a>
                    </li>
                    @else
                    <li>
                        <a href="{{ route('dashboard') }}" data-ajax="true">Dashboard</a>
                    </li>
                    <li>
                        <a href="{{ route('logout') }}"
                            onclick="event.preventDefault(); document.getElementById('footer-logout-form').submit();">
                            Logout
                        </a>

                        <form id="footer-logout-form"
                            action="{{ route('logout') }}"
                            method="POST"
                            class="d-none">
                            @csrf
                        </form>
                    </li>
                    @endguest
                </ul>
            </div>

            <div class="col-lg-3 col-md-6">
                <h3 class="footer-heading">Support</h3>
                <ul class="footer-links">
                    <li>
                        <a href="{{ route('contact') }}" data-ajax="true">Contact Us</a>
                    </li>
                    <li>
                        <a href="{{ route('home') }}#how-it-works">Help Center</a>
                    </li>
                </ul>
            </div>

        </div>

        <div class="footer-bottom">
            <p class="mb-0">
                Copyright © {{ date('Y') }} SplitMate. All rights reserved.
            </p>
        </div>
    </div>
</footer>