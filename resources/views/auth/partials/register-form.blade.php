
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-5 col-md-7">
            <div class="preview-card p-4 p-md-5">

                <div class="text-center mb-4">
                    <span class="eyebrow">
                        <span class="material-symbols-outlined">person_add</span>
                        Join SplitMate
                    </span>

                    <h2 class="content-title mt-3">Create Your Account</h2>

                    <p class="muted">
                        Start sharing expenses without stress.
                    </p>
                </div>

                <form id="registerForm"
                      action="{{ route('register.store') }}"
                      method="POST"
                      novalidate>

                    @csrf

                    <div class="mb-3">
                        <label for="name" class="form-label">Full Name</label>

                        <input type="text"
                               class="form-control"
                               id="name"
                               name="name"
                               placeholder="Enter your full name">

                        <div class="invalid-feedback" id="nameError"></div>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">Email Address</label>

                        <input type="email"
                               class="form-control"
                               id="email"
                               name="email"
                               placeholder="Enter your email">

                        <div class="invalid-feedback" id="emailError"></div>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>

                        <input type="password"
                               class="form-control"
                               id="password"
                               name="password"
                               placeholder="Create a password">

                        <div class="invalid-feedback" id="passwordError"></div>
                    </div>

                    <div class="mb-4">
                        <label for="password_confirmation"
                               class="form-label">
                            Confirm Password
                        </label>

                        <input type="password"
                               class="form-control"
                               id="password_confirmation"
                               name="password_confirmation"
                               placeholder="Confirm your password">

                        <div class="invalid-feedback"
                             id="password_confirmationError"></div>
                    </div>

                    <button type="submit"
                            class="btn btn-brand w-100"
                            id="registerSubmitBtn">
                        Create Account
                    </button>

                </form>

                <div class="text-center mt-4">
                    <span class="muted">Already have an account?</span>

                    <a href="{{ route('login') }}" data-ajax="true">
                        Login
                    </a>
                </div>

            </div>
        </div>
    </div>
</div>

<script>
    $(document).on('submit', '#registerForm', function (e) {
        e.preventDefault();

        let form = $(this);
        let button = $('#registerSubmitBtn');

        // Clear previous validation errors
        form.find('.form-control').removeClass('is-invalid');
        form.find('.invalid-feedback').text('');

        button.prop('disabled', true).text('Creating Account...');

        $.ajax({
            url: form.attr('action'),
            type: 'POST',
            data: form.serialize(),

            success: function (response) {
                if (response.success) {
                    window.location.href = response.redirect;
                }
            },

            error: function (xhr) {

                if (xhr.status === 422) {

                    let errors = xhr.responseJSON.errors;

                    $.each(errors, function (field, messages) {

                        let input = form.find('[name="' + field + '"]');

                        input.addClass('is-invalid');

                        $('#' + field + 'Error').text(messages[0]);
                    });

                } else {
                    console.error(xhr.responseJSON);
                }
            },

            complete: function () {
                button.prop('disabled', false).text('Create Account');
            }
        });
    });
</script>
