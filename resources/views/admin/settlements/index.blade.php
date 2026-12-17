@extends('layouts.admin')

@section('title', 'Manage Settlements - SplitMate')
@section('page-title', 'Settlements Management')

@section('content')

<!-- Page Heading -->
<div class="dashboard-welcome mb-4">
    <h4>Settlements Management</h4>
    <p>Manage and monitor all settlements across SplitMate groups.</p>
</div>


<!-- ==========================================
     COUNT CARDS
========================================== -->

<div class="row g-3 mb-4">

    <!-- Total Settlements -->
    <div class="col-xl-3 col-sm-6">
        <div class="stat-card">
            <div class="stat-icon settlements-icon">
                <i class="bi bi-arrow-left-right"></i>
            </div>

            <h3>{{ number_format($totalSettlements) }}</h3>
            <p>Total Settlements</p>

            <span class="stat-change">
                All recorded settlements
            </span>
        </div>
    </div>

    <!-- Total Settled Amount -->
    <div class="col-xl-3 col-sm-6">
        <div class="stat-card">
            <div class="stat-icon expenses-icon">
                <i class="bi bi-wallet2"></i>
            </div>

            <h3>₹{{ number_format($totalSettledAmount, 2) }}</h3>
            <p>Total Settled Amount</p>

            <span class="stat-change">
                Combined settlement amount
            </span>
        </div>
    </div>

    <!-- Monthly Settlements -->
    <div class="col-xl-3 col-sm-6">
        <div class="stat-card">
            <div class="stat-icon users-icon">
                <i class="bi bi-calendar-check"></i>
            </div>

            <h3>{{ number_format($monthlySettlements) }}</h3>
            <p>Monthly Settlements</p>

            <span class="stat-change">
                Recorded this month
            </span>
        </div>
    </div>

    <!-- Groups With Settlements -->
    <div class="col-xl-3 col-sm-6">
        <div class="stat-card">
            <div class="stat-icon groups-icon">
                <i class="bi bi-collection"></i>
            </div>

            <h3>{{ number_format($totalGroups) }}</h3>
            <p>Active Groups</p>

            <span class="stat-change">
                Groups with settlements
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
            <h5>Filter Settlements</h5>
            <p>Search and filter recorded settlements.</p>
        </div>
    </div>

    <form action="{{ route('admin.settlements.index') }}" method="GET">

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
                    placeholder="Search by group, payer or recipient..."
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

                <a href="{{ route('admin.settlements.index') }}"
                    class="btn btn-outline-secondary"
                    title="Reset Filters">
                    <i class="bi bi-arrow-counterclockwise"></i>
                </a>

            </div>

        </div>

    </form>

</div>


<!-- ==========================================
     SETTLEMENTS TABLE
========================================== -->

<div class="dashboard-section">

    <!-- Table Heading -->
    <div class="section-header">
        <div>
            <h5>All Settlements</h5>
            <p>List of recorded settlements on SplitMate.</p>
        </div>
    </div>


    <!-- Responsive Table -->
    <div class="table-responsive">

        <table class="table table-sm table-hover table-bordered align-middle mb-0">

            <thead class="table-light">

                <tr>
                    <th scope="col" class="text-center">#</th>
                    <th scope="col">Group</th>
                    <th scope="col">Paid By</th>
                    <th scope="col">Paid To</th>
                    <th scope="col">Amount</th>
                    <th scope="col">Settlement Date</th>
                    <th scope="col">Notes</th>
                    <th scope="col" class="text-end">Action</th>
                </tr>

            </thead>

            <tbody>

                @forelse($settlements as $settlement)

                <tr>

                    <!-- Serial Number -->
                    <td class="text-center">
                        {{ $settlements->firstItem() + $loop->index }}
                    </td>

                    <!-- Group -->
                    <td class="fw-semibold">
                        {{ $settlement->group?->name ?? 'Unknown' }}
                    </td>

                    <!-- Payer -->
                    <td>
                        {{ $settlement->payer?->name ?? 'Unknown' }}
                    </td>

                    <!-- Recipient -->
                    <td>
                        {{ $settlement->recipient?->name ?? 'Unknown' }}
                    </td>

                    <!-- Amount -->
                    <td class="fw-semibold">
                        ₹{{ number_format((float) $settlement->amount, 2) }}
                    </td>

                    <!-- Settlement Date -->
                    <td>
                        {{ $settlement->settlement_date->format('d M Y') }}
                    </td>

                    <!-- Notes -->
                    <td>
                        {{ $settlement->notes ?: '-' }}
                    </td>

                    <!-- Action -->
                    <td class="text-end">

                        <button
                            class="btn btn-sm btn-outline-secondary"
                            type="button"
                            title="View Settlement"
                            disabled>

                            <i class="bi bi-eye"></i>

                        </button>

                    </td>

                </tr>

                @empty

                <tr>
                    <td colspan="8"
                        class="text-center text-muted py-4">

                        <i class="bi bi-arrow-left-right fs-4 d-block mb-2"></i>

                        No settlements found.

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

        <small class="text-muted">

            Showing
            {{ $settlements->firstItem() ?? 0 }}

            to
            {{ $settlements->lastItem() ?? 0 }}

            of
            {{ $settlements->total() }}

            settlements

        </small>

        {{ $settlements->links() }}

    </div>

</div>

@endsection