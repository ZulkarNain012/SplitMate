@extends('layouts.admin')

@section('title', 'Manage Expenses - SplitMate')
@section('page-title', 'Expenses Management')

@section('content')

<!-- Page Heading -->
<div class="dashboard-welcome mb-4">
    <h4>Expenses Management</h4>
    <p>Manage and monitor all expenses across SplitMate groups.</p>
</div>


<!-- ==========================================
     COUNT CARDS
========================================== -->

<div class="row g-3 mb-4">

    <!-- Total Expenses -->
    <div class="col-xl-3 col-sm-6">
        <div class="stat-card">
            <div class="stat-icon expenses-icon">
                <i class="bi bi-receipt"></i>
            </div>

            <h3>{{ number_format($totalExpenses) }}</h3>
            <p>Total Expenses</p>

            <span class="stat-change">
                All recorded expenses
            </span>
        </div>
    </div>

    <!-- Total Amount -->
    <div class="col-xl-3 col-sm-6">
        <div class="stat-card">
            <div class="stat-icon groups-icon">
                <i class="bi bi-wallet2"></i>
            </div>

            <h3>₹{{ number_format($totalExpenseAmount, 2) }}</h3>
            <p>Total Expense Amount</p>

            <span class="stat-change">
                Combined expense amount
            </span>
        </div>
    </div>

    <!-- Monthly Expenses -->
    <div class="col-xl-3 col-sm-6">
        <div class="stat-card">
            <div class="stat-icon settlements-icon">
                <i class="bi bi-calendar-month"></i>
            </div>

            <h3>{{ number_format($monthlyExpenses) }}</h3>
            <p>Monthly Expenses</p>

            <span class="stat-change">
                Recorded this month
            </span>
        </div>
    </div>

    <!-- Groups With Expenses -->
    <div class="col-xl-3 col-sm-6">
        <div class="stat-card">
            <div class="stat-icon users-icon">
                <i class="bi bi-collection"></i>
            </div>

            <h3>{{ number_format($totalGroups) }}</h3>
            <p>Active Expense Groups</p>

            <span class="stat-change">
                Groups with expenses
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
            <h5>Filter Expenses</h5>
            <p>Search and filter recorded expenses.</p>
        </div>
    </div>

    <form action="{{ route('admin.expenses.index') }}" method="GET">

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
                    placeholder="Search by expense, group or payer..."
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

                <a href="{{ route('admin.expenses.index') }}"
                    class="btn btn-outline-secondary"
                    title="Reset Filters">
                    <i class="bi bi-arrow-counterclockwise"></i>
                </a>

            </div>

        </div>

    </form>

</div>


<!-- ==========================================
     EXPENSES TABLE
========================================== -->

<div class="dashboard-section">

    <!-- Table Heading -->
    <div class="section-header">
        <div>
            <h5>All Expenses</h5>
            <p>List of recorded expenses on SplitMate.</p>
        </div>
    </div>


    <!-- Responsive Table -->
    <div class="table-responsive">

        <table class="table table-sm table-hover table-bordered align-middle mb-0">

            <thead class="table-light">

                <tr>
                    <th scope="col" class="text-center">#</th>
                    <th scope="col">Expense</th>
                    <th scope="col">Group</th>
                    <th scope="col">Paid By</th>
                    <th scope="col">Amount</th>
                    <th scope="col">Expense Date</th>
                    <th scope="col">Split Type</th>
                    <th scope="col" class="text-end">Action</th>
                </tr>

            </thead>

            <tbody>

                @forelse($expenses as $expense)

                <tr>

                    <!-- Serial Number -->
                    <td class="text-center">
                        {{ $expenses->firstItem() + $loop->index }}
                    </td>

                    <!-- Expense Title -->
                    <td class="fw-semibold">
                        {{ $expense->title }}
                    </td>

                    <!-- Group -->
                    <td>
                        {{ $expense->group?->name ?? 'Unknown' }}
                    </td>

                    <!-- Payer -->
                    <td>
                        {{ $expense->payer?->name ?? 'Unknown' }}
                    </td>

                    <!-- Amount -->
                    <td class="fw-semibold">
                        ₹{{ number_format((float) $expense->amount, 2) }}
                    </td>

                    <!-- Expense Date -->
                    <td>
                        {{ $expense->expense_date->format('d M Y') }}
                    </td>

                    <!-- Split Type -->
                    <td>
                        <span class="badge text-bg-secondary">
                            {{ ucfirst($expense->split_type) }}
                        </span>
                    </td>

                    <!-- Action -->
                    <td class="text-end">

                        <button
                            class="btn btn-sm btn-outline-secondary"
                            type="button"
                            title="View Expense"
                            disabled>

                            <i class="bi bi-eye"></i>

                        </button>

                    </td>

                </tr>

                @empty

                <tr>
                    <td colspan="8"
                        class="text-center text-muted py-4">

                        <i class="bi bi-receipt fs-4 d-block mb-2"></i>

                        No expenses found.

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
            {{ $expenses->firstItem() ?? 0 }}

            to
            {{ $expenses->lastItem() ?? 0 }}

            of
            {{ $expenses->total() }}

            expenses

        </small>

        {{ $expenses->links() }}

    </div>

</div>

@endsection