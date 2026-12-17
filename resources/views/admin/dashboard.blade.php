@extends('layouts.admin')

@section('title', 'Dashboard - SplitMate')
@section('page-title', 'Dashboard')

@section('content')

<div class="dashboard-welcome mb-4">
    <h4>Welcome back, Admin!</h4>
    <p>Here's what's happening with your SplitMate platform.</p>
</div>

<div class="row g-4">

    <div class="col-xl-3 col-md-6">
        <div class="stat-card">
            <div class="stat-icon users-icon">
                <i class="bi bi-people"></i>
            </div>
            <h3>1,248</h3>
            <p>Total Users</p>
            <span class="stat-change">Platform users</span>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="stat-card">
            <div class="stat-icon groups-icon">
                <i class="bi bi-collection"></i>
            </div>
            <h3>326</h3>
            <p>Total Groups</p>
            <span class="stat-change">Created groups</span>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="stat-card">
            <div class="stat-icon expenses-icon">
                <i class="bi bi-wallet2"></i>
            </div>
            <h3>₹8,45,600</h3>
            <p>Total Expenses</p>
            <span class="stat-change">Recorded expenses</span>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="stat-card">
            <div class="stat-icon settlements-icon">
                <i class="bi bi-arrow-left-right"></i>
            </div>
            <h3>₹5,32,400</h3>
            <p>Total Settlements</p>
            <span class="stat-change">Settled amount</span>
        </div>
    </div>

</div>

<div class="dashboard-section mt-5">

    <div class="section-header">
        <div>
            <h5>Recent Users</h5>
            <p>Latest registered users on SplitMate</p>
        </div>

        <a href="{{ url('/admin/users') }}" class="view-all-link">
            View All
        </a>
    </div>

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
                <tr>
                    <td>Rahul Sharma</td>
                    <td>rahul@example.com</td>
                    <td>17 Dec 2026</td>
                    <td><span class="status-active">Active</span></td>
                </tr>
                <tr>
                    <td>Priya Verma</td>
                    <td>priya@example.com</td>
                    <td>16 Dec 2026</td>
                    <td><span class="status-active">Active</span></td>
                </tr>
                <tr>
                    <td>Aman Khan</td>
                    <td>aman@example.com</td>
                    <td>15 Dec 2026</td>
                    <td><span class="status-active">Active</span></td>
                </tr>
            </tbody>
        </table>
    </div>

</div>

@endsection