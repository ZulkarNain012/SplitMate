@extends('layouts.app')

@section('title', 'About Us - SplitMate')

@section('content')
<!-- ABOUT HERO -->
<section class="hero-section section-space">
    <div class="container site-container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <span class="eyebrow">
                    <span class="material-symbols-outlined">info</span>
                    About SplitMate
                </span>

                <h1 class="hero-title mt-4">
                    Making Shared Expenses
                    <span class="green-text">Simple & Fair.</span>
                </h1>

                <p class="hero-description mt-3">
                    SplitMate helps friends, families, roommates,
                    and teams manage shared expenses without
                    confusion. Track spending, split bills, and
                    settle balances — all in one place.
                </p>

                <div class="d-flex flex-wrap gap-3 mt-4">
                    <a href="{{ route('register') }}" data-ajax="true"
                        class="btn btn-brand btn-lg">
                        Get Started Free
                        <span class="material-symbols-outlined">arrow_forward</span>
                    </a>

                    <a href="{{ route('contact') }}" data-ajax="true"
                        class="btn btn-outline-brand btn-lg">
                        Contact Us
                    </a>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="preview-card p-4">
                    <div class="d-flex align-items-center gap-3 mb-4">
                        <span class="icon-box">
                            <span class="material-symbols-outlined">groups</span>
                        </span>
                        <div>
                            <h3 class="preview-title mb-0">
                                Better Together
                            </h3>
                            <small class="muted">
                                Shared expenses, simplified.
                            </small>
                        </div>
                    </div>

                    <div class="mini-panel mb-3">
                        <h4 class="panel-title mb-3">
                            What Makes SplitMate Different?
                        </h4>

                        <div class="benefit-item">
                            <span class="material-symbols-outlined">calculate</span>
                            <div>
                                <h3>Fair Expense Splitting</h3>
                                <p>Divide expenses equally or with custom shares.</p>
                            </div>
                        </div>

                        <div class="benefit-item">
                            <span class="material-symbols-outlined">visibility</span>
                            <div>
                                <h3>Complete Transparency</h3>
                                <p>Keep everyone informed about group balances.</p>
                            </div>
                        </div>

                        <div class="benefit-item">
                            <span class="material-symbols-outlined">payments</span>
                            <div>
                                <h3>Easy Settlements</h3>
                                <p>Track payments and outstanding balances.</p>
                            </div>
                        </div>
                    </div>

                    <div class="trust-note">
                        <span class="material-symbols-outlined">verified</span>
                        Simple. Transparent. Stress-Free.
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- OUR STORY -->
<section class="section-space section-soft">
    <div class="container site-container">
        <div class="row align-items-center g-5">
            <div class="col-lg-5">
                <span class="eyebrow">
                    <span class="material-symbols-outlined">auto_stories</span>
                    Our Story
                </span>
                <h2 class="content-title mt-3">
                    Built to Make Sharing Expenses Easier
                </h2>
            </div>

            <div class="col-lg-7">
                <p class="hero-description">
                    Managing shared expenses should not be complicated.
                    Whether you are sharing rent with roommates,
                    planning a trip with friends, or managing everyday
                    group spending, keeping track of money can become
                    confusing.
                </p>

                <p class="hero-description">
                    SplitMate brings group expenses, individual shares,
                    balances, and settlements together in one organized
                    platform. Our goal is to make shared money management
                    easier, clearer, and more convenient.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- MISSION & VISION -->
<section class="section-space">
    <div class="container site-container">
        <div class="section-heading">
            <h2>Our Mission & Vision</h2>
            <p>Making every shared expense easier to manage.</p>
        </div>

        <div class="row g-4">
            <div class="col-md-6">
                <article class="feature-card h-100">
                    <span class="feature-icon material-symbols-outlined">
                        flag
                    </span>
                    <h3>Our Mission</h3>
                    <p>
                        To simplify shared expense management through
                        an organized and transparent platform where
                        everyone can understand their financial
                        responsibilities.
                    </p>
                </article>
            </div>

            <div class="col-md-6">
                <article class="feature-card h-100">
                    <span class="feature-icon material-symbols-outlined">
                        visibility
                    </span>
                    <h3>Our Vision</h3>
                    <p>
                        To make managing shared money effortless for
                        friends, families, roommates, and groups
                        everywhere.
                    </p>
                </article>
            </div>
        </div>
    </div>
</section>

<!-- WHY SPLITMATE -->
<section class="section-space section-soft">
    <div class="container site-container">
        <div class="section-heading">
            <h2>Why Choose SplitMate?</h2>
            <p>Everything your group needs to stay financially organized.</p>
        </div>

        <div class="row g-4">
            <div class="col-md-6 col-lg-4">
                <article class="feature-card h-100">
                    <span class="feature-icon material-symbols-outlined">group_add</span>
                    <h3>Easy Group Management</h3>
                    <p>Create groups and organize members in one place.</p>
                </article>
            </div>

            <div class="col-md-6 col-lg-4">
                <article class="feature-card h-100">
                    <span class="feature-icon material-symbols-outlined">receipt_long</span>
                    <h3>Expense Tracking</h3>
                    <p>Keep all your shared expenses organized.</p>
                </article>
            </div>

            <div class="col-md-6 col-lg-4">
                <article class="feature-card h-100">
                    <span class="feature-icon material-symbols-outlined">calculate</span>
                    <h3>Flexible Splitting</h3>
                    <p>Split bills equally or assign custom amounts.</p>
                </article>
            </div>

            <div class="col-md-6 col-lg-4">
                <article class="feature-card h-100">
                    <span class="feature-icon material-symbols-outlined">account_balance_wallet</span>
                    <h3>Balance Overview</h3>
                    <p>See who owes money and who should receive it.</p>
                </article>
            </div>

            <div class="col-md-6 col-lg-4">
                <article class="feature-card h-100">
                    <span class="feature-icon material-symbols-outlined">payments</span>
                    <h3>Simple Settlements</h3>
                    <p>Record payments and keep settlement history.</p>
                </article>
            </div>

            <div class="col-md-6 col-lg-4">
                <article class="feature-card h-100">
                    <span class="feature-icon material-symbols-outlined">history</span>
                    <h3>Expense History</h3>
                    <p>Access your group's expense records whenever needed.</p>
                </article>
            </div>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="cta-section section-space">
    <div class="container text-center">
        <h2>Let's Make Sharing Expenses Stress-Free</h2>
        <p>
            Bring your group expenses together and keep every
            transaction clear and organized.
        </p>

        <a href="{{ route('register') }}" data-ajax="true" class="btn btn-brand btn-lg mt-3">
            Get Started Free
            <span class="material-symbols-outlined">arrow_forward</span>
        </a>
    </div>
</section>

@endsection