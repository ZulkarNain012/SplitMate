    <header class="site-header sticky-top">
        <nav class="navbar navbar-expand-lg py-3">
            <div class="container site-container">

                <a class="navbar-brand d-flex align-items-center gap-2" href="#home">
                    <span class="brand-mark" aria-hidden="true">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M4 7C4 5.343 5.343 4 7 4H17C18.657 4 20 5.343 20 7V11H4V7Z" fill="currentColor" fill-opacity=".9" />
                            <path d="M4 13H11V20H7C5.343 20 4 18.657 4 17V13Z" fill="currentColor" fill-opacity=".7" />
                            <path d="M13 13H20V17C20 18.657 18.657 20 17 20H13V13Z" fill="currentColor" />
                        </svg>
                    </span>
                    <span class="brand-name">SplitMate</span>
                </a>

                <div class="collapse navbar-collapse" id="mainNavbar">

                    <ul class="navbar-nav mx-auto align-items-lg-center gap-lg-4">
                        <li class="nav-item">
                            <a class="nav-link active"
                                href="{{ route('home') }}"
                                data-ajax="true">
                                Home
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('about') }}" data-ajax="true" class="nav-link">
                                About Us
                            </a>
                        </li>
                        <li class="nav-item">

                            <a href="{{ route('contact') }}" class="nav-link" data-ajax="true">
                                Contact Us
                            </a>
                        </li>
                    </ul>

                    <div class="d-flex align-items-center gap-2 mt-3 mt-lg-0">

                        @auth

                        <span class="fw-semibold">
                            {{ auth()->user()->name }}
                        </span>

                        <form action="{{ route('logout') }}" method="POST">
                            @csrf

                            <button type="submit" class="btn btn-outline-brand">
                                Logout
                            </button>
                        </form>

                        @else

                        <a href="{{ route('login') }}"
                            data-ajax="true" class="btn btn-outline-brand"
                            id="loginBtn">
                            Login
                        </a>

                        <a href="{{ route('register') }}"
                            data-ajax="true" class="btn btn-brand"
                            id="registerBtn">
                            Get Started
                        </a>

                        @endauth

                    </div>
                </div>

                <!-- Mobile navigation is intentionally not implemented yet. -->

            </div>
        </nav>
    </header>