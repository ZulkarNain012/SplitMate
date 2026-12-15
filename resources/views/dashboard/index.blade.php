
@extends('layouts.app')

@section('title', 'Dashboard - SplitMate')

@section('content')

<div class="container site-container py-5">

    {{-- Dashboard Heading --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <span class="eyebrow">My Workspace</span>

            <h1 class="content-title mt-2">
                Welcome, {{ auth()->user()->name }}!
            </h1>

            <p class="muted mb-0">
                Here's an overview of your shared expenses.
            </p>
        </div>

        <a href="{{ route('groups.create') }}"
           class="btn btn-brand mt-3 mt-md-0"
           data-ajax="true">
            <span class="material-symbols-outlined">add</span>
            Create Group
        </a>
    </div>

    {{-- Summary Cards --}}
    <div class="row g-4 mb-5">

        <div class="col-md-6 col-lg-3">
            <div class="stat-card h-100">
                <span class="material-symbols-outlined">groups</span>
                <small>Total Groups</small>
                <strong>{{ $groups->count() }}</strong>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="stat-card h-100">
                <span class="material-symbols-outlined">receipt_long</span>
                <small>Total Expenses</small>
                <strong>0</strong>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="stat-card stat-negative h-100">
                <span class="material-symbols-outlined">account_balance_wallet</span>
                <small>You Owe</small>
                <strong>₹0.00</strong>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="stat-card stat-positive h-100">
                <span class="material-symbols-outlined">payments</span>
                <small>You Are Owed</small>
                <strong>₹0.00</strong>
            </div>
        </div>

    </div>

    {{-- Main Dashboard Content --}}
    <div class="row g-4">

        {{-- My Groups --}}
        <div class="col-lg-8">
            <div class="preview-card p-4 h-100">

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h3 class="preview-title mb-1">My Groups</h3>
                        <p class="muted mb-0">
                            Manage your shared expense groups.
                        </p>
                    </div>

                    <a href="#" class="text-decoration-none">
                        View All
                    </a>
                </div>

                <div class="row g-3">

                    @forelse($groups as $group)

                        <div class="col-md-6">
                            <div class="stat-card h-100">

                                <span class="material-symbols-outlined">
                                    groups
                                </span>

                                <h5 class="mt-3 fw-bold">
                                    {{ $group->name }}
                                </h5>

                                <p class="muted mb-2">
                                    {{ $group->description ?? 'No description available.' }}
                                </p>

                                <small class="muted">
                                    Created: {{ $group->created_at->format('d M Y') }}
                                </small>

                            </div>
                        </div>

                    @empty

                        <div class="col-12 text-center py-5">

                            <span class="material-symbols-outlined display-4 muted">
                                groups
                            </span>

                            <h5 class="mt-3">No Groups Yet</h5>

                            <p class="muted">
                                Create your first group to start sharing expenses.
                            </p>

                            <a href="{{ route('groups.create') }}"
                               class="btn btn-brand"
                               data-ajax="true">
                                Create Your First Group
                            </a>

                        </div>

                    @endforelse

                </div>

            </div>
        </div>

        {{-- Quick Actions --}}
        <div class="col-lg-4">
            <div class="preview-card p-4 h-100">

                <h3 class="preview-title mb-1">Quick Actions</h3>
                <p class="muted mb-4">
                    Manage your expenses easily.
                </p>

                <div class="d-grid gap-3">

                    <a href="{{ route('groups.create') }}"
                       class="btn btn-outline-brand text-start"
                       data-ajax="true">
                        <span class="material-symbols-outlined me-2">group_add</span>
                        Create a Group
                    </a>

                    <a href="#" class="btn btn-outline-brand text-start">
                        <span class="material-symbols-outlined me-2">person_add</span>
                        Add Members
                    </a>

                    <a href="#" class="btn btn-outline-brand text-start">
                        <span class="material-symbols-outlined me-2">add_card</span>
                        Add Expense
                    </a>

                    <a href="#" class="btn btn-outline-brand text-start">
                        <span class="material-symbols-outlined me-2">history</span>
                        View Settlements
                    </a>

                </div>

            </div>
        </div>

    </div>

</div>

@endsection
