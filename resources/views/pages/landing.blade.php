@extends('layouts.app')

@section('title', 'SplitMate — Share Expenses, Not Stress.')

@section('content')
<!-- HERO SECTION -->
<section class="hero-section section-space" id="home">
    <div class="container site-container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <span class="eyebrow"><span class="material-symbols-outlined">verified</span> Smart Shared Expense Management</span>
                <h1 class="hero-title mt-4">Share Expenses,<br>Not Stress.</h1>
                <p class="hero-description mt-3">Manage group expenses, split bills fairly, and keep track of who owes whom. Everything you need to manage shared money in one simple place.</p>
                <div class="d-flex flex-wrap gap-3 mt-4">
                    <a href="{{route('register')}}" class="btn btn-brand btn-lg">Get Started Free <span class="material-symbols-outlined">arrow_forward</span></a>
                    <a href="#features" class="btn btn-outline-brand btn-lg">Explore Features</a>
                </div>
                <div class="trust-note mt-4"><span class="material-symbols-outlined">check_circle</span> Simple. Transparent. Stress-Free.</div>
            </div>
            <div class="col-lg-6">
                <div class="preview-card hero-preview">
                    <div class="d-flex justify-content-between align-items-center border-bottom pb-3 mb-3">
                        <div class="d-flex align-items-center gap-3">
                            <span class="icon-box"><span class="material-symbols-outlined">home_work</span></span>
                            <div>
                                <h3 class="preview-title mb-0">Oakwood Apt 4B</h3><small class="muted">October Shared Ledger</small>
                            </div>
                        </div>
                        <span class="status-pill">Active</span>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-md-4">
                            <div class="stat-card"><small>Total Group Expenses</small><strong>$2,480.00</strong></div>
                        </div>
                        <div class="col-md-4">
                            <div class="stat-card stat-negative"><small>You Owe</small><strong>$115.00</strong></div>
                        </div>
                        <div class="col-md-4">
                            <div class="stat-card stat-positive"><small>You Are Owed</small><strong>$342.50</strong></div>
                        </div>
                    </div>
                    <div class="row g-3">
                        <div class="col-md-7">
                            <div class="mini-panel h-100">
                                <div class="d-flex justify-content-between mb-3">
                                    <h4 class="panel-title">Recent Expenses</h4><small class="green-text">3 this week</small>
                                </div>
                                <div class="expense-row"><span class="expense-icon"><span class="material-symbols-outlined">shopping_cart</span></span>
                                    <div class="flex-grow-1"><b>Whole Foods Groceries</b><small>Paid by Maya · 2 comments</small></div><strong>$164.80</strong>
                                </div>
                                <div class="expense-row"><span class="expense-icon"><span class="material-symbols-outlined">wifi</span></span>
                                    <div class="flex-grow-1"><b>Fiber Internet Bill</b><small>Paid by You · Equal split</small></div><strong>$84.00</strong>
                                </div>
                                <div class="expense-row"><span class="expense-icon"><span class="material-symbols-outlined">bolt</span></span>
                                    <div class="flex-grow-1"><b>City Electric &amp; Gas</b><small>Paid by Jordan · Custom</small></div><strong>$136.20</strong>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-5">
                            <div class="mini-panel mb-3">
                                <h4 class="panel-title mb-3">Group Members</h4>
                                <div class="member-row"><span class="avatar avatar-green">ML</span><span>Maya Lin</span><b class="green-text ms-auto">+$210.50</b></div>
                                <div class="member-row"><span class="avatar avatar-soft">JP</span><span>Jordan Patel</span><b class="green-text ms-auto">+$132.00</b></div>
                                <div class="member-row"><span class="avatar avatar-red">SR</span><span>Sam Rivera</span><b class="red-text ms-auto">-$115.00</b></div>
                            </div>
                            <div class="mini-panel">
                                <div class="d-flex justify-content-between">
                                    <h4 class="panel-title">Expense Split</h4><small>75% Equal</small>
                                </div>
                                <div class="progress mt-2">
                                    <div class="progress-bar" style="width:75%"></div>
                                </div>
                                <div class="d-flex justify-content-between mt-2 muted small"><span>Equal: $1,860</span><span>Custom: $620</span></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- FEATURES SECTION -->
<section class="section-space section-soft" id="features">
    <div class="container site-container">
        <div class="section-heading">
            <h2>Everything You Need to Split Expenses</h2>
            <p>Powerful tools to make managing shared expenses effortless.</p>
        </div>
        <div class="row g-4">
            <div class="col-md-6 col-lg-4">
                <article class="feature-card"><span class="feature-icon material-symbols-outlined">group_add</span>
                    <h3>Group Management</h3>
                    <p>Create groups and manage members easily.</p>
                </article>
            </div>
            <div class="col-md-6 col-lg-4">
                <article class="feature-card"><span class="feature-icon material-symbols-outlined">receipt_long</span>
                    <h3>Easy Expense Tracking</h3>
                    <p>Record expenses and select who paid.</p>
                </article>
            </div>
            <div class="col-md-6 col-lg-4">
                <article class="feature-card"><span class="feature-icon material-symbols-outlined">calculate</span>
                    <h3>Equal &amp; Custom Splits</h3>
                    <p>Split expenses equally or assign custom shares.</p>
                </article>
            </div>
            <div class="col-md-6 col-lg-4">
                <article class="feature-card"><span class="feature-icon material-symbols-outlined">account_balance_wallet</span>
                    <h3>Balance Tracking</h3>
                    <p>Instantly see who owes money and who should receive money.</p>
                </article>
            </div>
            <div class="col-md-6 col-lg-4">
                <article class="feature-card"><span class="feature-icon material-symbols-outlined">payments</span>
                    <h3>Easy Settlements</h3>
                    <p>Record payments between group members.</p>
                </article>
            </div>
            <div class="col-md-6 col-lg-4">
                <article class="feature-card"><span class="feature-icon material-symbols-outlined">history</span>
                    <h3>Expense History</h3>
                    <p>Keep all group expenses and comments organized.</p>
                </article>
            </div>
        </div>
    </div>
</section>

<!-- HOW IT WORKS -->
<section class="section-space" id="how-it-works">
    <div class="container site-container">
        <div class="section-heading">
            <h2>Manage Shared Expenses in 4 Simple Steps</h2>
        </div>
        <div class="row g-4">
            <div class="col-md-6 col-lg-3">
                <div class="step-card"><span class="step-number">1</span><span class="material-symbols-outlined step-icon">groups</span>
                    <h3>Create a Group</h3>
                    <p>Create a group with your friends, family, or roommates.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="step-card"><span class="step-number">2</span><span class="material-symbols-outlined step-icon">add_card</span>
                    <h3>Add Expenses</h3>
                    <p>Enter the expense amount, select who paid, and add members.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="step-card"><span class="step-number">3</span><span class="material-symbols-outlined step-icon">pie_chart</span>
                    <h3>Split the Bill</h3>
                    <p>Choose equal split or enter custom amounts.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="step-card"><span class="step-number">4</span><span class="material-symbols-outlined step-icon">task_alt</span>
                    <h3>Settle Up</h3>
                    <p>Track balances and record payments between members.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- PRODUCT PREVIEW -->
<section class="section-space section-soft" id="preview">
    <div class="container site-container">
        <div class="section-heading">
            <h2>A Clear View of Every Group Balance</h2>
            <p>Track group spending, member balances, expense comments, and settled payments in one organized workspace.</p>
        </div>
        <div class="dashboard-preview">
            <div class="dashboard-preview-header d-flex flex-wrap justify-content-between align-items-center gap-3">
                <div>
                    <h3 class="mb-1">Lake Tahoe Cabin Trip</h3><small>Group Overview · 4 Members · Oct 10 – Oct 14, 2026</small>
                </div>
                <div class="total-spending"><small>Total Group Spending</small><strong>$1,842.60</strong></div>
            </div>
            <div class="row g-4 p-4">
                <div class="col-lg-4">
                    <div class="mini-panel mb-3">
                        <h4 class="panel-title mb-3">Member List</h4>
                        <div class="member-row"><span class="avatar avatar-green">ML</span><span><b>Maya Lin</b><small>Group Admin</small></span><b class="ms-auto">$920.00</b></div>
                        <div class="member-row"><span class="avatar avatar-soft">JP</span><span><b>Jordan Patel</b><small>Member</small></span><b class="ms-auto">$512.60</b></div>
                        <div class="member-row"><span class="avatar">SR</span><span><b>Sam Rivera</b><small>Member</small></span><b class="ms-auto">$240.00</b></div>
                        <div class="member-row"><span class="avatar">AC</span><span><b>Alex Chen</b><small>Member</small></span><b class="ms-auto">$170.00</b></div>
                    </div>
                    <div class="mini-panel">
                        <h4 class="panel-title mb-3">Individual Balances</h4>
                        <div class="balance-row"><span>Maya Lin is owed</span><b class="green-text">+$459.35</b></div>
                        <div class="balance-row"><span>Jordan Patel is owed</span><b class="green-text">+$51.95</b></div>
                        <div class="balance-row"><span>Sam Rivera owes</span><b class="red-text">-$220.65</b></div>
                        <div class="balance-row"><span>Alex Chen owes</span><b class="red-text">-$290.65</b></div>
                    </div>
                </div>
                <div class="col-lg-8">
                    <div class="mini-panel mb-3">
                        <div class="d-flex justify-content-between mb-3">
                            <h4 class="panel-title">Recent Expenses</h4><small class="green-text">All splits verified</small>
                        </div>
                        <div class="table-responsive">
                            <table class="table align-middle preview-table">
                                <thead>
                                    <tr>
                                        <th>Expense</th>
                                        <th>Paid By</th>
                                        <th>Split Type</th>
                                        <th class="text-end">Amount</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td><b>Cabin Rental (3 Nights)</b><small>Oct 10 · 3 comments</small></td>
                                        <td>Maya Lin</td>
                                        <td><span class="table-tag">Equal (4)</span></td>
                                        <td class="text-end">$920.00</td>
                                    </tr>
                                    <tr>
                                        <td><b>Mountain Grocery Run</b><small>Oct 11 · 1 comment</small></td>
                                        <td>Jordan Patel</td>
                                        <td><span class="table-tag">Custom</span></td>
                                        <td class="text-end">$342.60</td>
                                    </tr>
                                    <tr>
                                        <td><b>Kayak &amp; Paddleboard Rentals</b><small>Oct 12 · 2 comments</small></td>
                                        <td>Sam Rivera</td>
                                        <td><span class="table-tag">Equal (3)</span></td>
                                        <td class="text-end">$240.00</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="mini-panel">
                        <h4 class="panel-title mb-3">Settlement History</h4>
                        <div class="settlement-row"><span class="material-symbols-outlined green-text">check_circle</span><span><b>Sam Rivera</b> paid <b>Maya Lin</b> for Cabin deposit</span><strong class="ms-auto">$120.00</strong></div>
                        <div class="settlement-row"><span class="material-symbols-outlined green-text">check_circle</span><span><b>Alex Chen</b> paid <b>Jordan Patel</b> for Firewood &amp; gas</span><strong class="ms-auto">$65.00</strong></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- WHY CHOOSE US -->
<section class="section-space" id="about-us">
    <div class="container site-container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <h2 class="content-title">Make Group Expenses Simple and Transparent</h2>
                <div class="benefit-item"><span class="material-symbols-outlined">calculate</span>
                    <div>
                        <h3>No more manual calculations.</h3>
                        <p>Skip spreadsheets and mental math. SplitMate computes every share automatically.</p>
                    </div>
                </div>
                <div class="benefit-item"><span class="material-symbols-outlined">visibility</span>
                    <div>
                        <h3>Everyone knows their share.</h3>
                        <p>Every member sees who paid, how the bill was split, and their exact balance.</p>
                    </div>
                </div>
                <div class="benefit-item"><span class="material-symbols-outlined">folder_open</span>
                    <div>
                        <h3>All expenses stay organized in one place.</h3>
                        <p>Comments and settlement records stay organized for your entire group.</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="preview-card split-example">
                    <div class="d-flex justify-content-between align-items-center border-bottom pb-3">
                        <div><small class="green-text">Custom Split Example</small>
                            <h3 class="preview-title mb-0">Friday Team Dinner</h3>
                        </div><strong class="amount-large">$186.00</strong>
                    </div>
                    <div class="balance-example"><span>Maya Lin (Paid full bill)</span><b class="green-text">+$124.00 owed</b></div>
                    <div class="balance-example"><span>Jordan Patel (Custom share)</span><b class="red-text">Owes $72.00</b></div>
                    <div class="balance-example"><span>Sam Rivera (Custom share)</span><b class="red-text">Owes $52.00</b></div>
                    <div class="comment-box"><span class="material-symbols-outlined">chat_bubble</span>
                        <div><small>Comment from Jordan Patel</small>
                            <p>“Added $20 extra to my share for the appetizers—thanks for covering, Maya!”</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="cta-section section-space" id="cta">
    <div class="container text-center">
        <h2>Ready to Simplify Your Shared Expenses?</h2>
        <p>Start managing your group expenses today. Keep everything clear, fair, and organized.</p><a href="#home" class="btn btn-brand btn-lg mt-3">Get Started Free <span class="material-symbols-outlined">arrow_forward</span></a>
    </div>
</section>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {

        // $(document).on('click', '#registerBtn, #loginBtn', function (e) {
        //     e.preventDefault();

        //     console.log("working")
        //     debugger;

        //     let url = $(this).attr('href');

        //     $.ajax({
        //         url: url,
        //         type: 'GET',

        //         success: function (response) {
        //             $('#main-content').html(response);
        //         },

        //         error: function (xhr) {
        //             console.error(xhr.responseText);
        //             alert('Unable to load page.');
        //         }
        //     });
        // });

    });


    // $(document).on('submit', '#registerForm', function(e) {
    //     e.preventDefault();

    //     let form = $(this);
    //     let button = form.find('#registerSubmitBtn');

    //     // Clear previous validation errors
    //     form.find('.form-control').removeClass('is-invalid');
    //     form.find('.invalid-feedback').text('');

    //     button.prop('disabled', true).text('Creating Account...');

    //     // Registration POST request
    //     $.ajax({
    //         url: form.attr('action'),
    //         type: 'POST',
    //         data: form.serialize(),
    //         headers: {
    //             'Accept': 'application/json'
    //         },

    //         success: function(response) {

    //             if (response.success) {

    //                 // Load Login page using GET request
    //                 $.ajax({
    //                     url: response.redirect,
    //                     type: 'GET',
    //                     headers: {
    //                         'X-Requested-With': 'XMLHttpRequest'
    //                     },

    //                     success: function(html) {

    //                         let page = $('<div>').html(html);
    //                         let mainContent = page.find('#main-content');

    //                         if (mainContent.length) {
    //                             $('#main-content').html(mainContent.html());
    //                         } else {
    //                             $('#main-content').html(html);
    //                         }

    //                         window.history.pushState({}, '', response.redirect);

    //                         window.scrollTo(0, 0);

    //                         // Initialize existing Bootstrap Toast
    //                         $('#main-content').find('.toast').each(function() {
    //                             bootstrap.Toast.getOrCreateInstance(this).show();
    //                         });
    //                     },

    //                     error: function(xhr) {
    //                         console.error('Login page loading error:', xhr.responseText);
    //                     }
    //                 });
    //             }
    //         },

    //         // Registration validation errors
    //         error: function(xhr) {

    //             if (xhr.status === 422) {

    //                 let errors = xhr.responseJSON.errors;

    //                 $.each(errors, function(field, messages) {

    //                     let input = form.find('[name="' + field + '"]');
    //                     let errorElement = form.find('#' + field + 'Error');

    //                     input.addClass('is-invalid');
    //                     errorElement.text(messages[0]);
    //                 });

    //             } else {
    //                 console.error('Registration error:', xhr.responseJSON);
    //             }
    //         },

    //         complete: function() {
    //             button.prop('disabled', false).text('Create Account');
    //         }
    //     });
    // });

    // Login Form

    // $(document).on('submit', '#loginForm', function(e) {
    //     e.preventDefault();

    //     let form = $(this);
    //     let button = form.find('#loginSubmitBtn');

    //     // Clear previous errors
    //     form.find('.form-control').removeClass('is-invalid');
    //     form.find('.invalid-feedback').text('');

    //     button.prop('disabled', true).text('Logging in...');

    //     $.ajax({
    //         url: form.attr('action'),
    //         type: 'POST',
    //         data: form.serialize(),

    //         headers: {
    //             'Accept': 'application/json',
    //             'X-Requested-With': 'XMLHttpRequest'
    //         },

    //         success: function(response) {

    //             if (response.success) {
    //                 window.location.href = response.redirect;
    //             }
    //         },

    //         error: function(xhr) {

    //             console.log('Login status:', xhr.status);
    //             console.log('Login response:', xhr.responseJSON);

    //             // Validation errors
    //             if (xhr.status === 422 && xhr.responseJSON?.errors) {

    //                 let errors = xhr.responseJSON.errors;

    //                 $.each(errors, function(field, messages) {

    //                     let input = form.find('[name="' + field + '"]');
    //                     let errorElement = form.find('#' + field + 'Error');

    //                     input.addClass('is-invalid');
    //                     errorElement.text(messages[0]);
    //                 });

    //                 return;
    //             }

    //             // Invalid credentials
    //             if (xhr.status === 401) {

    //                 // Reload login page to display Laravel flash message
    //                 $.ajax({
    //                     url: "{{ route('login') }}",
    //                     type: 'GET',

    //                     headers: {
    //                         'X-Requested-With': 'XMLHttpRequest'
    //                     },

    //                     success: function(html) {

    //                         let page = $('<div>').html(html);
    //                         let mainContent = page.find('#main-content');

    //                         if (mainContent.length) {
    //                             $('#main-content').html(mainContent.html());
    //                         } else {
    //                             $('#main-content').html(html);
    //                         }

    //                         window.history.pushState({}, '', "{{ route('login') }}");

    //                         // Show existing Bootstrap toast
    //                         $('#main-content').find('.toast').each(function() {
    //                             bootstrap.Toast.getOrCreateInstance(this).show();
    //                         });
    //                     },

    //                     error: function(error) {
    //                         console.error('Login page error:', error.responseText);
    //                     }
    //                 });

    //                 return;
    //             }

    //             console.error('Unexpected login error:', xhr.responseText);
    //         },

    //         complete: function() {
    //             button.prop('disabled', false).text('Login');
    //         }
    //     });
    // });
</script>
@endpush