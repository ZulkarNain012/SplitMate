<header class="admin-topbar d-flex justify-content-between align-items-center px-4">

    <!-- Page Title -->
    <div class="topbar-heading">
        <h5 class="mb-0">
            @yield('page-title', 'Dashboard')
        </h5>
    </div>

    <!-- Admin Profile -->
    <div class="admin-profile d-flex align-items-center gap-3">

        <!-- Avatar -->
        <div class="admin-avatar rounded-circle d-flex align-items-center justify-content-center">
            <i class="bi bi-person-fill"></i>
        </div>

        <!-- Admin Information -->
        <div class="admin-info">
            <span class="admin-name fw-semibold">
                {{ auth()->user()->name ?? 'Admin' }}
            </span>
            <small class="d-block text-muted">Administrator</small>
        </div>

        <!-- Logout -->
        <form action="{{ route('logout') }}" method="POST" class="m-0">
            @csrf

            <button type="submit" class="btn btn-outline-danger btn-sm d-flex align-items-center gap-2">
                <i class="bi bi-box-arrow-right"></i>
                Logout
            </button>
        </form>

    </div>

</header>