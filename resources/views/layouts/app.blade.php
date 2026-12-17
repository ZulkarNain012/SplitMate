<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'SplitMate — Share Expenses, Not Stress.')</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Archivo:wght@600;700&family=Lato:wght@400;700&display=swap" rel="stylesheet">

    <!-- Material Symbols -->
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- SplitMate Global Theme -->
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">

    @stack('styles')
</head>

<body>

    @include('components.header')

    <main id="main-content">

        <!-- Reusable Toast Alerts -->
        <x-alert
            type="success"
            :message="session('success')" />

        <x-alert
            type="danger"
            :message="session('error')" />

        @yield('content')

    </main>

    @include('components.footer')

    <!-- Bootstrap Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <!-- Global JavaScript -->
    <script src="{{ asset('js/app.js') }}"></script>


    <!-- Authentication AJAX Handlers -->
    <script>
        // Register Form
        $(document).on('submit', '#registerForm', function(e) {
            e.preventDefault();

            let form = $(this);
            let button = form.find('#registerSubmitBtn');

            form.find('.form-control').removeClass('is-invalid');
            form.find('.invalid-feedback').text('');

            button.prop('disabled', true).text('Creating Account...');

            $.ajax({
                url: form.attr('action'),
                type: 'POST',
                data: form.serialize(),
                headers: {
                    'Accept': 'application/json'
                },

                success: function(response) {
                    if (response.success) {
                        $.ajax({
                            url: response.redirect,
                            type: 'GET',
                            headers: {
                                'X-Requested-With': 'XMLHttpRequest'
                            },

                            success: function(html) {
                                let page = $('<div>').html(html);
                                let mainContent = page.find('#main-content');

                                $('#main-content').html(
                                    mainContent.length ? mainContent.html() : html
                                );

                                window.history.pushState({}, '', response.redirect);
                                window.scrollTo(0, 0);

                                $('#main-content').find('.toast').each(function() {
                                    bootstrap.Toast.getOrCreateInstance(this).show();
                                });
                            },

                            error: function(xhr) {
                                console.error('Login page error:', xhr.responseText);
                            }
                        });
                    }
                },

                error: function(xhr) {
                    if (xhr.status === 422 && xhr.responseJSON?.errors) {
                        $.each(xhr.responseJSON.errors, function(field, messages) {
                            form.find('[name="' + field + '"]').addClass('is-invalid');
                            form.find('#' + field + 'Error').text(messages[0]);
                        });
                    } else {
                        console.error(xhr.responseJSON);
                    }
                },

                complete: function() {
                    button.prop('disabled', false).text('Create Account');
                }
            });
        });


        // Login Form
        $(document).on('submit', '#loginForm', function(e) {
            e.preventDefault();

            let form = $(this);
            let button = form.find('#loginSubmitBtn');

            form.find('.form-control').removeClass('is-invalid');
            form.find('.invalid-feedback').text('');

            button.prop('disabled', true).text('Logging in...');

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
                        window.location.href = response.redirect;
                    }
                },

                error: function(xhr) {
                    if (xhr.status === 422 && xhr.responseJSON?.errors) {
                        $.each(xhr.responseJSON.errors, function(field, messages) {
                            form.find('[name="' + field + '"]').addClass('is-invalid');
                            form.find('#' + field + 'Error').text(messages[0]);
                        });
                    } else if (xhr.status === 401) {
                        console.log('Invalid login credentials');
                    } else {
                        console.error(xhr.responseJSON);
                    }
                },

                complete: function() {
                    button.prop('disabled', false).text('Login');
                }
            });
        });
    </script>


    <!-- Initialize Bootstrap Toasts -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            document.querySelectorAll('.toast').forEach(function(toastElement) {

                const toast = new bootstrap.Toast(toastElement);

                toast.show();

            });

        });
    </script>

    @stack('scripts')

</body>

</html>