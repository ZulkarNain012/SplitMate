<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>419 - Page Expired | SplitMate</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">
</head>

<body class="bg-light">

    <div class="container min-vh-100 d-flex align-items-center justify-content-center">
        <div class="text-center">

            <div class="mb-3">
                <span class="fs-1">⏳</span>
            </div>

            <h1 class="display-1 fw-bold text-warning">419</h1>

            <h2 class="fw-semibold mb-3">Page Expired</h2>

            <p class="text-muted mb-4">
                Your session has expired or the page token is no longer valid.
                Please refresh the page and try again.
            </p>

            <a href="{{ route('home') }}" class="btn btn-primary px-4">
                Back to Home
            </a>

        </div>
    </div>

</body>

</html>