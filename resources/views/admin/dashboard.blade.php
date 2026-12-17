@extends('layouts.admin')

@section('title', 'Dashboard - SplitMate')
@section('page-title', 'Dashboard')

@section('content')

<!-- Page Heading -->
<div class="dashboard-welcome mb-4">
    <h4>Welcome back, {{ auth()->user()->name }}!</h4>
    <p>Here's what's happening with your SplitMate platform.</p>
</div>


<!-- ==========================================
     STATISTICS CARDS
========================================== -->

<div class="row g-4">

    <!-- Total Users -->
    <div class="col-xl-3 col-md-6">
        <div class="stat-card">

            <div class="stat-icon users-icon">
                <i class="bi bi-people"></i>
            </div>

            <h3>{{ number_format($totalUsers) }}</h3>

            <p>Total Users</p>

            <span class="stat-change">
                Platform users
            </span>

        </div>
    </div>


    <!-- Total Groups -->
    <div class="col-xl-3 col-md-6">
        <div class="stat-card">

            <div class="stat-icon groups-icon">
                <i class="bi bi-collection"></i>
            </div>

            <h3>{{ number_format($totalGroups) }}</h3>

            <p>Total Groups</p>

            <span class="stat-change">
                Created groups
            </span>

        </div>
    </div>


    <!-- Total Expenses -->
    <div class="col-xl-3 col-md-6">
        <div class="stat-card">

            <div class="stat-icon expenses-icon">
                <i class="bi bi-wallet2"></i>
            </div>

            <h3>₹{{ number_format($totalExpenses, 2) }}</h3>

            <p>Total Expenses</p>

            <span class="stat-change">
                Recorded expenses
            </span>

        </div>
    </div>


    <!-- Total Settlements -->
    <div class="col-xl-3 col-md-6">
        <div class="stat-card">

            <div class="stat-icon settlements-icon">
                <i class="bi bi-arrow-left-right"></i>
            </div>

            <h3>₹{{ number_format($totalSettlements, 2) }}</h3>

            <p>Total Settlements</p>

            <span class="stat-change">
                Settled amount
            </span>

        </div>
    </div>

</div>


<!-- ==========================================
     RECENT USERS
========================================== -->

<div class="dashboard-section mt-5">

    <div class="section-header">

        <div>
            <h5>Recent Users</h5>
            <p>Latest registered users on SplitMate.</p>
        </div>

        <a href="{{ route('admin.users.index') }}"
            class="view-all-link">
            View All
        </a>

    </div>


    <!-- Responsive Table -->
    <div class="table-responsive">

        <table class="table dashboard-table align-middle">

            <thead>
                <tr>
                    <th>User</th>
                    <th>Email</th>
                    <th>Joined Date</th>
                    <th>Status</th>
                </tr>
            </thead>


            <tbody>

                @forelse($recentUsers as $user)

                <tr>

                    <!-- User -->
                    <td class="fw-semibold">
                        {{ $user->name }}
                    </td>

                    <!-- Email -->
                    <td>
                        {{ $user->email }}
                    </td>

                    <!-- Joined Date -->
                    <td>
                        {{ $user->created_at->format('d M Y') }}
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

                </tr>

                @empty

                <tr>
                    <td colspan="4"
                        class="text-center text-muted py-4">

                        <i class="bi bi-people fs-4 d-block mb-2"></i>

                        No users registered yet.

                    </td>
                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection