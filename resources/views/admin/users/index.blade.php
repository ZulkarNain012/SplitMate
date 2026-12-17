@extends('layouts.admin')

@section('title', 'Manage Users - SplitMate')
@section('page-title', 'Users Management')

@section('content')

<!-- Page Heading -->
<div class="dashboard-welcome mb-4">
    <h4>Users Management</h4>
    <p>Manage and monitor all registered SplitMate users.</p>
</div>


<!-- ==========================================
     COUNT CARDS
========================================== -->

<div class="row g-3 mb-4">

    <!-- Total Users -->
    <div class="col-xl-3 col-sm-6">
        <div class="stat-card">
            <div class="stat-icon users-icon">
                <i class="bi bi-people"></i>
            </div>

            <h3>{{ $totalUsers }}</h3>
            <p>Total Users</p>

            <span class="stat-change">
                All registered users
            </span>
        </div>
    </div>

    <!-- Administrators -->
    <div class="col-xl-3 col-sm-6">
        <div class="stat-card">
            <div class="stat-icon groups-icon">
                <i class="bi bi-shield-check"></i>
            </div>

            <h3>{{ $adminUsers }}</h3>
            <p>Administrators</p>

            <span class="stat-change">
                Admin accounts
            </span>
        </div>
    </div>

    <!-- Regular Users -->
    <div class="col-xl-3 col-sm-6">
        <div class="stat-card">
            <div class="stat-icon expenses-icon">
                <i class="bi bi-person"></i>
            </div>

            <h3>{{ $regularUsers }}</h3>
            <p>Regular Users</p>

            <span class="stat-change">
                Standard accounts
            </span>
        </div>
    </div>

    <!-- New Users -->
    <div class="col-xl-3 col-sm-6">
        <div class="stat-card">
            <div class="stat-icon settlements-icon">
                <i class="bi bi-person-plus"></i>
            </div>

            <h3>{{ $newUsers }}</h3>
            <p>New Users</p>

            <span class="stat-change">
                Registered this month
            </span>
        </div>
    </div>

</div>


<!-- ==========================================
     FILTER SECTION
========================================== -->

<div class="dashboard-section mb-4">

    <div class="section-header">
        <div>
            <h5>Filter Users</h5>
            <p>Search and filter registered users.</p>
        </div>
    </div>

    <form action="{{ route('admin.users.index') }}" method="GET">

        <div class="row g-3 align-items-end">

            <!-- Search -->
            <div class="col-lg-5 col-md-6">
                <label class="form-label fw-semibold">
                    Search
                </label>

                <input
                    type="text"
                    name="search"
                    class="form-control"
                    placeholder="Search by name or email..."
                    value="{{ request('search') }}">
            </div>

            <!-- Role Filter -->
            <div class="col-lg-3 col-md-6">
                <label class="form-label fw-semibold">
                    User Role
                </label>

                <select name="role" class="form-select">

                    <option value="">
                        All Roles
                    </option>

                    <option value="admin"
                        @selected(request('role')==='admin' )>
                        Admin
                    </option>

                    <option value="user"
                        @selected(request('role')==='user' )>
                        User
                    </option>

                </select>
            </div>

            <!-- Sorting -->
            <div class="col-lg-2 col-md-6">
                <label class="form-label fw-semibold">
                    Sort By
                </label>

                <select name="sort" class="form-select">

                    <option value="latest"
                        @selected(request('sort', 'latest' )==='latest' )>
                        Newest First
                    </option>

                    <option value="oldest"
                        @selected(request('sort')==='oldest' )>
                        Oldest First
                    </option>

                </select>
            </div>

            <!-- Buttons -->
            <div class="col-lg-2 col-md-6 d-flex gap-2">

                <button type="submit"
                    class="btn btn-brand flex-grow-1">
                    <i class="bi bi-funnel"></i>
                    Filter
                </button>

                <a href="{{ route('admin.users.index') }}"
                    class="btn btn-outline-secondary"
                    title="Reset Filters">
                    <i class="bi bi-arrow-counterclockwise"></i>
                </a>

            </div>

        </div>

    </form>

</div>


<!-- ==========================================
     USERS TABLE
========================================== -->

<div class="dashboard-section">

    <!-- Table Heading -->
    <div class="section-header">

        <div>
            <h5>All Users</h5>
            <p>List of registered users on SplitMate.</p>
        </div>

    </div>


    <!-- Responsive Table -->
    <div class="table-responsive">

        <table class="table table-sm table-hover table-bordered align-middle mb-0">

            <!-- Table Header -->
            <thead class="table-light">

                <tr>
                    <th scope="col" class="text-center">
                        #
                    </th>

                    <th scope="col">
                        User
                    </th>

                    <th scope="col">
                        Email Address
                    </th>

                    <th scope="col">
                        Role
                    </th>

                    <th scope="col">
                        Joined Date
                    </th>

                    <th scope="col" class="text-end">
                        Action
                    </th>
                </tr>

            </thead>


            <!-- Table Body -->
            <tbody>

                @forelse($users as $user)

                <tr>

                    <!-- Serial Number -->
                    <td class="text-center">
                        {{ $users->firstItem() + $loop->index }}
                    </td>

                    <!-- User Name -->
                    <td class="fw-semibold">
                        {{ $user->name }}
                    </td>

                    <!-- Email -->
                    <td>
                        {{ $user->email }}
                    </td>

                    <!-- Role -->
                    <td>

                        @if($user->role === 'admin')

                        <span class="badge text-bg-success">
                            Admin
                        </span>

                        @else

                        <span class="badge text-bg-secondary">
                            User
                        </span>

                        @endif

                    </td>

                    <!-- Joined Date -->
                    <td>
                        {{ $user->created_at->format('d M Y') }}
                    </td>

                    <!-- Action -->
                    <td class="text-end">

                        <button
                            class="btn btn-sm btn-outline-secondary"
                            type="button"
                            title="View User">

                            <i class="bi bi-eye"></i>

                        </button>

                    </td>

                </tr>

                @empty

                <tr>
                    <td colspan="6"
                        class="text-center text-muted py-4">

                        <i class="bi bi-people fs-4 d-block mb-2"></i>

                        No users found.

                    </td>
                </tr>

                @endforelse

            </tbody>

        </table>

    </div>


    <!-- ==========================================
         PAGINATION
    ========================================== -->

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mt-3">

        <!-- Records Information -->
        <small class="text-muted">

            Showing
            {{ $users->firstItem() ?? 0 }}

            to
            {{ $users->lastItem() ?? 0 }}

            of
            {{ $users->total() }}

            users

        </small>

        <!-- Pagination Links -->
        {{ $users->links() }}

    </div>

</div>

@endsection