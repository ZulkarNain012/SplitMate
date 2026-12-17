@extends('layouts.admin')

@section('title', 'Manage Groups - SplitMate')
@section('page-title', 'Groups Management')

@section('content')

<!-- Page Heading -->
<div class="dashboard-welcome mb-4">
    <h4>Groups Management</h4>
    <p>Manage and monitor all SplitMate groups.</p>
</div>


<!-- ==========================================
     COUNT CARDS
========================================== -->

<div class="row g-3 mb-4">

    <!-- Total Groups -->
    <div class="col-xl-3 col-sm-6">
        <div class="stat-card">
            <div class="stat-icon groups-icon">
                <i class="bi bi-collection"></i>
            </div>

            <h3>{{ $totalGroups }}</h3>
            <p>Total Groups</p>

            <span class="stat-change">
                All registered groups
            </span>
        </div>
    </div>

    <!-- Total Members -->
    <div class="col-xl-3 col-sm-6">
        <div class="stat-card">
            <div class="stat-icon users-icon">
                <i class="bi bi-people"></i>
            </div>

            <h3>{{ $totalMembers }}</h3>
            <p>Total Members</p>

            <span class="stat-change">
                Group memberships
            </span>
        </div>
    </div>

    <!-- New Groups -->
    <div class="col-xl-3 col-sm-6">
        <div class="stat-card">
            <div class="stat-icon settlements-icon">
                <i class="bi bi-calendar-plus"></i>
            </div>

            <h3>{{ $newGroups }}</h3>
            <p>New Groups</p>

            <span class="stat-change">
                Created this month
            </span>
        </div>
    </div>

    <!-- Total Expenses -->
    <div class="col-xl-3 col-sm-6">
        <div class="stat-card">
            <div class="stat-icon expenses-icon">
                <i class="bi bi-wallet2"></i>
            </div>

            <h3>₹{{ number_format($totalExpenses, 2) }}</h3>
            <p>Total Expenses</p>

            <span class="stat-change">
                Expenses across all groups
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
            <h5>Filter Groups</h5>
            <p>Search and filter registered groups.</p>
        </div>
    </div>

    <form action="{{ route('admin.groups.index') }}" method="GET">

        <div class="row g-3 align-items-end">

            <!-- Search -->
            <div class="col-lg-7 col-md-6">
                <label class="form-label fw-semibold">
                    Search
                </label>

                <input
                    type="text"
                    name="search"
                    class="form-control"
                    placeholder="Search by group name or creator..."
                    value="{{ request('search') }}">
            </div>

            <!-- Sorting -->
            <div class="col-lg-3 col-md-6">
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
            <div class="col-lg-2 col-md-12 d-flex gap-2">

                <button type="submit"
                    class="btn btn-brand flex-grow-1">
                    <i class="bi bi-funnel"></i>
                    Filter
                </button>

                <a href="{{ route('admin.groups.index') }}"
                    class="btn btn-outline-secondary"
                    title="Reset Filters">
                    <i class="bi bi-arrow-counterclockwise"></i>
                </a>

            </div>

        </div>

    </form>

</div>


<!-- ==========================================
     GROUPS TABLE
========================================== -->

<div class="dashboard-section">

    <!-- Table Heading -->
    <div class="section-header">

        <div>
            <h5>All Groups</h5>
            <p>List of registered groups on SplitMate.</p>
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
                        Group Name
                    </th>

                    <th scope="col">
                        Created By
                    </th>

                    <th scope="col" class="text-center">
                        Members
                    </th>

                    <th scope="col">
                        Total Expenses
                    </th>

                    <th scope="col">
                        Created Date
                    </th>

                    <th scope="col" class="text-end">
                        Action
                    </th>
                </tr>

            </thead>


            <!-- Table Body -->
            <tbody>

                @forelse($groups as $group)

                <tr>

                    <!-- Serial Number -->
                    <td class="text-center">
                        {{ $groups->firstItem() + $loop->index }}
                    </td>

                    <!-- Group Name -->
                    <td class="fw-semibold">
                        {{ $group->name }}
                    </td>

                    <!-- Creator -->
                    <td>
                        {{ $group->creator?->name ?? 'Unknown' }}
                    </td>

                    <!-- Members -->
                    <td class="text-center">
                        <span class="badge text-bg-info">
                            {{ $group->users_count }}
                        </span>
                    </td>

                    <!-- Total Expenses -->
                    <td>
                        ₹{{ number_format($group->expenses_sum_amount ?? 0, 2) }}
                    </td>

                    <!-- Created Date -->
                    <td>
                        {{ $group->created_at->format('d M Y') }}
                    </td>

                    <!-- Action -->
                    <td class="text-end">

                        <button
                            class="btn btn-sm btn-outline-secondary"
                            type="button"
                            title="View Group"
                            disabled>

                            <i class="bi bi-eye"></i>

                        </button>

                    </td>

                </tr>

                @empty

                <tr>
                    <td colspan="7"
                        class="text-center text-muted py-4">

                        <i class="bi bi-collection fs-4 d-block mb-2"></i>

                        No groups found.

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
            {{ $groups->firstItem() ?? 0 }}

            to
            {{ $groups->lastItem() ?? 0 }}

            of
            {{ $groups->total() }}

            groups

        </small>

        <!-- Pagination Links -->
        {{ $groups->links() }}

    </div>

</div>

@endsection