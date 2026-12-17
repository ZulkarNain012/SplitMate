@extends('layouts.app')

@section('title', 'About Us - SplitMate')

@section('content')
<!-- CONTACT HERO -->
<section class="hero-section section-space">
    <div class="container site-container">
        <div class="text-center">

            <span class="eyebrow">
                <span class="material-symbols-outlined">support_agent</span>
                We're Here to Help
            </span>

            <h1 class="hero-title mt-4">
                Let's Start a <span class="green-text">Conversation.</span>
            </h1>

            <p class="hero-description mx-auto mt-3"
                style="max-width: 650px;">
                Have a question, suggestion, or need assistance?
                We'd love to hear from you. Send us a message
                and we'll be happy to help.
            </p>

        </div>
    </div>
</section>


<!-- CONTACT CONTENT -->
<section class="section-space section-soft">
    <div class="container site-container">
        <div class="row g-4">

            <!-- CONTACT INFORMATION -->
            <div class="col-lg-5">
                <div class="preview-card h-100 p-4">

                    <h2 class="content-title">Get in Touch</h2>

                    <p class="muted mt-2 mb-4">
                        Reach out to us whenever you need help
                        with SplitMate.
                    </p>

                    <div class="benefit-item">
                        <span class="material-symbols-outlined">
                            mail
                        </span>

                        <div>
                            <h3>Email Support</h3>
                            <p>
                                Send us your questions and feedback.
                            </p>
                        </div>
                    </div>

                    <div class="benefit-item">
                        <span class="material-symbols-outlined">
                            help
                        </span>

                        <div>
                            <h3>General Questions</h3>
                            <p>
                                Need information about SplitMate?
                                Contact us.
                            </p>
                        </div>
                    </div>

                    <div class="benefit-item">
                        <span class="material-symbols-outlined">
                            lightbulb
                        </span>

                        <div>
                            <h3>Suggestions & Feedback</h3>
                            <p>
                                Share your ideas to help improve SplitMate.
                            </p>
                        </div>
                    </div>

                    <div class="mini-panel mt-4">
                        <div class="d-flex align-items-center gap-2">

                            <span class="material-symbols-outlined green-text">
                                verified
                            </span>

                            <strong>We're Listening</strong>

                        </div>

                        <p class="muted mt-2 mb-0">
                            Your feedback helps us make SplitMate better.
                        </p>
                    </div>

                </div>
            </div>


            <!-- CONTACT FORM -->
            <div class="col-lg-7">
                <div class="preview-card p-4 p-md-5">

                    <h2 class="content-title">Send Us a Message</h2>

                    <p class="muted mb-4">
                        Fill out the form below and tell us how we can help.
                    </p>

                    <form id="contactForm" action="{{ route('contact.store') }}" method="POST">

                        @csrf

                        <div class="row g-3">

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Your Name</label>

                                <input type="text" name="name"
                                    class="form-control"
                                    value="{{ old('name') }}"
                                    placeholder="Enter your name">

                                <div class="invalid-feedback"></div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Email Address</label>

                                <input type="email" name="email"
                                    class="form-control"
                                    value="{{ old('email') }}"
                                    placeholder="Enter your email">

                                <div class="invalid-feedback"></div>
                            </div>

                            <div class="col-12">
                                <label class="form-label fw-semibold">Subject</label>

                                <input type="text" name="subject"
                                    class="form-control"
                                    value="{{ old('subject') }}"
                                    placeholder="What is this regarding?">

                                <div class="invalid-feedback"></div>
                            </div>

                            <div class="col-12">
                                <label class="form-label fw-semibold">Your Message</label>

                                <textarea name="message" class="form-control"
                                    rows="6"
                                    placeholder="Write your message here...">{{ old('message') }}</textarea>

                                <div class="invalid-feedback"></div>
                            </div>

                            <div class="col-12">
                                <button type="submit" id="contactSubmitBtn"
                                    class="btn btn-brand btn-lg w-100">

                                    Send Message
                                    <span class="material-symbols-outlined">send</span>

                                </button>
                            </div>

                        </div>
                    </form>

                </div>
            </div>

        </div>
    </div>
</section>


<!-- FAQ SECTION -->
<section class="section-space">
    <div class="container site-container">

        <div class="section-heading">
            <h2>Frequently Asked Questions</h2>

            <p>
                Some quick answers to help you get started.
            </p>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-9">

                <div class="mini-panel mb-3">
                    <h3 class="panel-title">
                        What is SplitMate?
                    </h3>

                    <p class="muted mb-0 mt-2">
                        SplitMate is a shared expense management
                        platform that helps groups track expenses,
                        split bills, and manage settlements.
                    </p>
                </div>


                <div class="mini-panel mb-3">
                    <h3 class="panel-title">
                        Can I split expenses equally and differently?
                    </h3>

                    <p class="muted mb-0 mt-2">
                        Yes. SplitMate supports equal and custom
                        expense splitting.
                    </p>
                </div>


                <div class="mini-panel">
                    <h3 class="panel-title">
                        Can I track payments between members?
                    </h3>

                    <p class="muted mb-0 mt-2">
                        Yes. You can record settlements and keep
                        track of payment history.
                    </p>
                </div>

            </div>
        </div>

    </div>
</section>

@endsection

@push('scripts')
<script>
    // Contact Form AJAX Submission
    $(document).on('submit', '#contactForm', function(e) {

        e.preventDefault();

        let form = $(this);
        let button = $('#contactSubmitBtn');

        // Clear previous validation errors
        form.find('.is-invalid').removeClass('is-invalid');
        form.find('.invalid-feedback').text('');

        button.prop('disabled', true).text('Sending...');

        $.ajax({

            url: form.attr('action'),
            type: 'POST',
            data: form.serialize(),

            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            },

            success: function(response) {

                if (response.success) {

                    form[0].reset();

                    showContactToast(response.message, 'success');

                }

            },

            error: function(xhr) {

                // Validation errors
                if (xhr.status === 422) {

                    let errors = xhr.responseJSON.errors;

                    $.each(errors, function(field, messages) {

                        let input = form.find('[name="' + field + '"]');

                        input.addClass('is-invalid');

                        input.siblings('.invalid-feedback')
                            .text(messages[0]);

                    });

                    return;
                }

                // Other errors
                let message = xhr.responseJSON?.message ||
                    'Something went wrong. Please try again.';

                showContactToast(message, 'danger');

            },

            complete: function() {

                button.prop('disabled', false).html(
                    'Send Message <span class="material-symbols-outlined">send</span>'
                );

            }

        });

    });


    // Bootstrap Toast
    function showContactToast(message, type = 'success') {

        let container = $('.toast-container').first();

        if (!container.length) {

            container = $('<div>', {
                class: 'toast-container position-fixed top-0 end-0 p-3',
                css: {
                    zIndex: 1090
                }
            }).appendTo('body');

        }

        let toast = $(`
            <div class="toast align-items-center text-bg-${type} border-0"
                 role="alert"
                 aria-live="assertive"
                 aria-atomic="true"
                 data-bs-delay="4000">

                <div class="d-flex">

                    <div class="toast-body"></div>

                    <button type="button"
                            class="btn-close btn-close-white me-2 m-auto"
                            data-bs-dismiss="toast"
                            aria-label="Close">
                    </button>

                </div>
            </div>
        `);

        toast.find('.toast-body').text(message);

        container.append(toast);

        let instance = new bootstrap.Toast(toast[0]);

        instance.show();

        toast.on('hidden.bs.toast', function() {
            $(this).remove();
        });

    }
</script>
@endpush