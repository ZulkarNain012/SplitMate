@extends('layouts.app')

@section('title', $group->name . ' - SplitMate')

@section('content')

<div class="container site-container py-5" data-current-user-id="{{ \Illuminate\Support\Facades\Auth::id() }}">

    {{-- Group Header --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">

        <div>
            <span class="eyebrow">My Workspace / Group Details</span>

            <h1 class="content-title mt-2">
                {{ $group->name }}
            </h1>

            <p class="muted mb-0">
                {{ $group->description ?? 'No description available.' }}
            </p>
        </div>

        <a href="{{ route('dashboard') }}"
            class="btn btn-outline-brand mt-3 mt-md-0"
            data-ajax="true">

            <span class="material-symbols-outlined">arrow_back</span>
            Back to Dashboard

        </a>

    </div>

    {{-- Group Information and Balances --}}
    <div class="row g-4 mb-4 align-items-stretch">

        {{-- Group Name and Created Date --}}
        <div class="col-md-6">
            <div class="stat-card h-100">

                <span class="material-symbols-outlined">groups</span>
                <small>Group Name</small>
                <strong>{{ $group->name }}</strong>

                <span class="material-symbols-outlined mt-3">calendar_month</span>
                <small>Created On</small>
                <strong>{{ $group->created_at->format('d M Y') }}</strong>

            </div>
        </div>

        {{-- Who Needs to Pay --}}
        <div class="col-md-6">
            <div class="stat-card h-100">

                <h3 class="preview-title mb-2">Who needs to pay</h3>

                <div class="group-balance-list">
                    @forelse($groupBalances['debts'] as $debt)
                    <div class="d-flex justify-content-between align-items-center py-2 border-bottom gap-2">
                        <div class="small">
                            <strong>{{ $debt['from'] }}</strong>
                            <span class="text-muted">needs to pay</span>
                            <strong>{{ $debt['to'] }}</strong>
                        </div>

                        <strong class="text-danger text-nowrap">
                            ₹{{ number_format($debt['amount'], 2) }}
                        </strong>
                    </div>
                    @empty
                    <p class="text-success mb-0 small">
                        Everyone is settled up!
                    </p>
                    @endforelse
                </div>

            </div>
        </div>

    </div>

    {{-- Group Actions --}}
    <div class="d-flex flex-wrap gap-3 mb-4">

        <button type="button"
            class="btn btn-dark btn-sm mt-3"
            data-bs-toggle="modal"
            data-bs-target="#addExpenseModal">

            <span class="material-symbols-outlined me-1">add_card</span>
            Add Expense

        </button>

        <button type="button"
            class="btn btn-brand btn-sm mt-3"
            data-bs-toggle="modal"
            data-bs-target="#addSettlementModal">

            <span class="material-symbols-outlined me-1">payments</span>
            Settlement

        </button>

    </div>

    {{-- Group Members & Activities --}}
    <div class="row g-4">

        {{-- Left: Group Members --}}
        <div class="col-lg-5">

            <div class="preview-card p-4 group-details-panel">

                {{-- Members Header --}}
                <div class="d-flex justify-content-between align-items-center mb-4 flex-shrink-0">

                    <div>
                        <h3 class="preview-title mb-1">
                            Group Members
                        </h3>

                        <p class="muted mb-0">
                            {{ $group->users->count() }} members in this group.
                        </p>
                    </div>

                    <button type="button"
                        class="btn btn-outline-brand btn-sm"
                        data-bs-toggle="modal"
                        data-bs-target="#addMemberModal">

                        <span class="material-symbols-outlined">person_add</span>
                        Add

                    </button>

                </div>

                {{-- Scrollable Members List --}}
                <div class="d-flex flex-column group-members-list">


                    @forelse($group->users as $user)

                    <x-member-card :member="$user" :group="$group" />

                    @empty

                    <div class="text-center py-5">

                        <span class="material-symbols-outlined display-4 muted">
                            groups
                        </span>

                        <h5 class="mt-3">No Members Yet</h5>

                        <p class="muted mb-0">
                            Invite members to your group.
                        </p>

                    </div>

                    @endforelse


                </div>

            </div>

        </div>

        {{-- Right: Group Activities --}}
        <div class="col-lg-7">




            <div class="preview-card p-4 group-details-panel">

                {{-- Activities Header --}}
                <div class="d-flex justify-content-between align-items-center mb-4 flex-shrink-0">

                    <div>
                        <h3 class="preview-title mb-1">
                            Group Activities
                        </h3>

                        <p class="muted mb-0">
                            Recent expenses and settlements.
                        </p>
                    </div>

                    <a href="#" class="text-decoration-none">
                        View All
                    </a>

                </div>

                {{-- Expenses --}}


                {{-- GROUP ACTIVITIES --}}
                <div class="overview-scroll expense-list-scroll">

                    @php
                    $activities = $group->expenses
                    ->concat($group->settlements)
                    ->sortByDesc('created_at');
                    @endphp

                    @forelse($activities as $activity)

                    @if($activity instanceof \App\Models\Expense)

                    {{-- EXPENSE ROW --}}
                    <div class="activity-item">

                        @php
                        $summary = $expenseSummaries[$activity->id];
                        @endphp

                        <div class="activity-row-wrap">

                            <button type="button"
                                class="activity-row"
                                data-bs-toggle="collapse"
                                data-bs-target="#expenseDetails{{ $activity->id }}"
                                aria-expanded="false">

                                {{-- DATE --}}
                                <div class="activity-date">
                                    <span>{{ strtoupper($activity->expense_date->format('M')) }}</span>
                                    <strong>{{ $activity->expense_date->format('d') }}</strong>
                                </div>

                                {{-- TITLE --}}
                                <div class="activity-title">
                                    <strong>{{ $activity->title }}</strong>
                                </div>

                                {{-- AMOUNT --}}
                                <div class="activity-amount">

                                    @if($summary['is_payer'])
                                    <div class="amount-info">
                                        <small>You paid</small>
                                        <strong>₹{{ number_format((float) $activity->amount, 2) }}</strong>
                                    </div>

                                    @if($summary['other_members_share'] > 0)
                                    <div class="amount-info">
                                        <small class="text-success">You lent</small>
                                        <strong class="text-success">
                                            ₹{{ number_format($summary['other_members_share'], 2) }}
                                        </strong>
                                    </div>
                                    @endif
                                    @else
                                    <div class="amount-info">
                                        <small>Paid by {{ $activity->payer->name }}</small>
                                        <strong>₹{{ number_format((float) $activity->amount, 2) }}</strong>
                                    </div>

                                    @if($summary['my_share'] > 0)
                                    <div class="amount-info">
                                        <small class="text-danger">You borrowed</small>
                                        <strong class="text-danger">
                                            ₹{{ number_format($summary['my_share'], 2) }}
                                        </strong>
                                    </div>
                                    @endif
                                    @endif

                                </div>

                            </button>

                            {{-- DELETE EXPENSE --}}
                            <button type="button"
                                class="activity-delete-icon delete-activity-btn"
                                data-url="{{ route('expenses.destroy', [
                                            'groupId' => $group->id,
                                            'expenseId' => $activity->id
                                        ]) }}"
                                data-activity-type="expense"
                                title="Delete Expense"
                                aria-label="Delete Expense">
                                <span class="material-symbols-outlined">delete</span>
                            </button>

                        </div>

                        {{-- EXPENSE DETAILS --}}
                        <div class="collapse" id="expenseDetails{{ $activity->id }}">

                            <div class="activity-details">

                                <div class="d-flex align-items-center justify-content-between mb-3">

                                    <div>
                                        <h6 class="fw-bold mb-1">
                                            {{ $activity->title }}
                                        </h6>

                                        <small class="text-muted">
                                            Added on {{ $activity->created_at->format('d M Y') }}
                                        </small>
                                    </div>

                                    <strong class="fs-5">
                                        ₹{{ number_format((float) $activity->amount, 2) }}
                                    </strong>

                                </div>

                                <div class="small text-muted mb-2">
                                    Paid by {{ $activity->payer->name }}
                                </div>

                                @if($activity->description)
                                <p class="small mb-2">
                                    {{ $activity->description }}
                                </p>
                                @endif


                                {{-- MEMBER-WISE SPLIT DETAILS --}}
                                <div class="mt-3">

                                    <h6 class="fw-bold mb-3">
                                        Split details
                                    </h6>

                                    @forelse($activity->splits as $split)

                                    <div class="d-flex justify-content-between align-items-center py-2 border-bottom">

                                        {{-- Member Name --}}
                                        <div class="d-flex align-items-center gap-2">

                                            <div class="rounded-circle bg-success-subtle text-success
                            d-flex align-items-center justify-content-center"
                                                style="width: 34px; height: 34px; font-weight: 600;">

                                                {{ strtoupper(substr($split->user->name, 0, 1)) }}

                                            </div>

                                            <div>
                                                <div class="fw-semibold small">
                                                    {{ $split->user->name }}

                                                    @if($split->user_id === $activity->paid_by)
                                                    <span class="text-muted fw-normal">(Paid)</span>
                                                    @endif
                                                </div>
                                                @if((int) $split->user_id === (int) $activity->paid_by)

                                                <small class="text-success">
                                                    Paid ₹{{ number_format((float) $activity->amount, 2) }}
                                                    · Own share ₹{{ number_format((float) $split->share_amount, 2) }}
                                                </small>

                                                @else
                                                <small class="text-danger">
                                                    Owes ₹{{ number_format((float) $split->share_amount, 2) }}
                                                </small>
                                                @endif
                                            </div>

                                        </div>

                                        {{-- Share Amount --}}
                                        <strong class="small">
                                            ₹{{ number_format((float) $split->share_amount, 2) }}
                                        </strong>

                                    </div>

                                    @empty

                                    <p class="text-muted small mb-0">
                                        No split details available.
                                    </p>

                                    @endforelse

                                </div>


                            </div>

                        </div>

                    </div>

                    @else

                    <!-- {{-- SETTLEMENT ROW --}} -->
                    <!-- <div class="activity-item">

                        <div class="activity-row-wrap">

                            {{-- SETTLEMENT CONTENT --}}
                            <div class="activity-row settlement-activity-row">

                                {{-- DATE --}}
                                <div class="activity-date">
                                    <span>{{ strtoupper($activity->settlement_date->format('M')) }}</span>
                                    <strong>{{ $activity->settlement_date->format('d') }}</strong>
                                </div>

                                {{-- TITLE --}}
                                <div class="activity-title">
                                    <strong>Settlement</strong>
                                    <small>
                                        {{ $activity->payer->name }} paid {{ $activity->recipient->name }}
                                    </small>
                                </div>

                                {{-- AMOUNT --}}
                                <div class="activity-amount">

                                    @if((int) $activity->paid_by === (int) auth()->id())

                                    <div class="amount-info">
                                        <small>You paid</small>
                                        <strong>
                                            ₹{{ number_format((float) $activity->amount, 2) }}
                                        </strong>
                                    </div>

                                    @elseif((int) $activity->paid_to === (int) auth()->id())

                                    <div class="amount-info">
                                        <small class="text-success">You received</small>
                                        <strong class="text-success">
                                            ₹{{ number_format((float) $activity->amount, 2) }}
                                        </strong>
                                    </div>

                                    @else

                                    <div class="amount-info">
                                        <small>Paid by {{ $activity->payer->name }}</small>
                                        <strong>
                                            ₹{{ number_format((float) $activity->amount, 2) }}
                                        </strong>
                                    </div>

                                    @endif

                                </div>

                            </div>

                            {{-- DELETE SETTLEMENT --}}
                            <button type="button"
                                class="activity-delete-icon delete-activity-btn"
                                data-url="{{ route('settlements.destroy', [
                                        'groupId' => $group->id,
                                        'settlementId' => $activity->id
                                    ]) }}"
                                data-activity-type="settlement"
                                title="Delete Settlement"
                                aria-label="Delete Settlement">

                                <span class="material-symbols-outlined">delete</span>

                            </button>

                        </div>

                    </div> -->

                    {{-- SETTLEMENT ROW --}}
                    <div class="activity-item">

                        <div class="activity-row-wrap">

                            {{-- SETTLEMENT CONTENT --}}
                            <button type="button"
                                class="activity-row settlement-activity-row"
                                data-bs-toggle="collapse"
                                data-bs-target="#settlementDetails{{ $activity->id }}"
                                aria-expanded="false"
                                aria-controls="settlementDetails{{ $activity->id }}">

                                {{-- DATE --}}
                                <div class="activity-date">
                                    <span>{{ strtoupper($activity->settlement_date->format('M')) }}</span>
                                    <strong>{{ $activity->settlement_date->format('d') }}</strong>
                                </div>

                                {{-- TITLE --}}
                                <div class="activity-title">
                                    <strong>Settlement</strong>
                                    <small>
                                        {{ $activity->payer->name }}
                                        paid
                                        {{ $activity->recipient->name }}
                                    </small>
                                </div>

                                {{-- AMOUNT --}}
                                <div class="activity-amount">

                                    @if((int) $activity->paid_by === (int) auth()->id())

                                    <div class="amount-info">
                                        <small>You paid</small>
                                        <strong>
                                            ₹{{ number_format((float) $activity->amount, 2) }}
                                        </strong>
                                    </div>

                                    @elseif((int) $activity->paid_to === (int) auth()->id())

                                    <div class="amount-info">
                                        <small class="text-success">You received</small>
                                        <strong class="text-success">
                                            ₹{{ number_format((float) $activity->amount, 2) }}
                                        </strong>
                                    </div>

                                    @else

                                    <div class="amount-info">
                                        <small>Paid by {{ $activity->payer->name }}</small>
                                        <strong>
                                            ₹{{ number_format((float) $activity->amount, 2) }}
                                        </strong>
                                    </div>

                                    @endif

                                </div>

                            </button>

                            {{-- DELETE SETTLEMENT --}}
                            <button type="button"
                                class="activity-delete-icon delete-activity-btn"
                                data-url="{{ route('settlements.destroy', [
                'groupId' => $group->id,
                'settlementId' => $activity->id
            ]) }}"
                                data-activity-type="settlement"
                                title="Delete Settlement"
                                aria-label="Delete Settlement">

                                <span class="material-symbols-outlined">delete</span>

                            </button>

                        </div>

                        {{-- SETTLEMENT DETAILS --}}
                        <div class="collapse"
                            id="settlementDetails{{ $activity->id }}">

                            <div class="activity-details">

                                {{-- HEADER --}}
                                <div class="d-flex justify-content-between align-items-center mb-3">

                                    <div>
                                        <h6 class="fw-bold mb-1">
                                            Settlement Details
                                        </h6>

                                        <small class="text-muted">
                                            Recorded on {{ $activity->created_at->format('d M Y') }}
                                        </small>
                                    </div>

                                    <strong class="fs-5 text-success">
                                        ₹{{ number_format((float) $activity->amount, 2) }}
                                    </strong>

                                </div>

                                {{-- PAYER --}}
                                <div class="d-flex justify-content-between align-items-center py-2 border-bottom">

                                    <div>
                                        <small class="text-muted d-block">Paid by</small>
                                        <strong class="small">
                                            {{ $activity->payer->name }}
                                        </strong>
                                    </div>

                                    <span class="material-symbols-outlined text-muted">
                                        north_east
                                    </span>

                                </div>

                                {{-- RECIPIENT --}}
                                <div class="d-flex justify-content-between align-items-center py-2 border-bottom">

                                    <div>
                                        <small class="text-muted d-block">Paid to</small>
                                        <strong class="small">
                                            {{ $activity->recipient->name }}
                                        </strong>
                                    </div>

                                    <span class="material-symbols-outlined text-success">
                                        check_circle
                                    </span>

                                </div>

                                {{-- SETTLEMENT DATE --}}
                                <div class="d-flex justify-content-between align-items-center py-2 border-bottom">

                                    <span class="text-muted small">Settlement date</span>

                                    <strong class="small">
                                        {{ $activity->settlement_date->format('d M Y') }}
                                    </strong>

                                </div>

                                {{-- AMOUNT --}}
                                <div class="d-flex justify-content-between align-items-center py-2">

                                    <span class="text-muted small">Amount paid</span>

                                    <strong class="text-success">
                                        ₹{{ number_format((float) $activity->amount, 2) }}
                                    </strong>

                                </div>

                                {{-- NOTES --}}
                                @if($activity->notes)

                                <div class="mt-3">

                                    <h6 class="fw-bold small mb-2">
                                        Notes
                                    </h6>

                                    <p class="small text-muted mb-0">
                                        {{ $activity->notes }}
                                    </p>

                                </div>

                                @endif

                            </div>

                        </div>

                    </div>



                    @endif

                    @empty

                    <div class="text-center py-5">
                        <p class="muted mb-0">
                            No activities recorded yet.
                        </p>
                    </div>

                    @endforelse

                </div> {{-- Close overview-scroll --}}





            </div>

        </div>

        {{-- Add Member Modal --}}
        <div class="modal fade" id="addMemberModal" tabindex="-1"
            aria-labelledby="addMemberModalLabel" aria-hidden="true">

            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">

                    <div class="modal-header">

                        <h5 class="modal-title fw-bold" id="addMemberModalLabel">
                            Add Group Member
                        </h5>

                        <button type="button"
                            class="btn-close"
                            data-bs-dismiss="modal">
                        </button>

                    </div>

                    <div class="modal-body">

                        <form id="addMemberForm"
                            action="{{ route('groups.members.store', $group->id) }}"
                            method="POST">

                            @csrf

                            <div class="mb-3">

                                <label for="memberEmail" class="form-label">
                                    Registered User Email
                                </label>

                                <input type="email"
                                    class="form-control"
                                    id="memberEmail"
                                    name="email"
                                    placeholder="Enter user's email address"
                                    required>

                            </div>

                            <button type="submit" class="btn btn-brand w-100">
                                Add Member
                            </button>

                        </form>

                    </div>

                </div>
            </div>

        </div>

        {{-- Add Expense Modal --}}
        <div class="modal fade" id="addExpenseModal" tabindex="-1"
            aria-hidden="true">

            <div class="modal-dialog modal-dialog-centered modal-xl expense-modal-dialog">

                <div class="modal-content expense-modal-content">

                    <div class="expense-modal-layout">

                        {{-- MAIN EXPENSE PANEL --}}
                        <div class="expense-main-panel">

                            <div class="expense-modal-header">
                                <h5 class="mb-0 fw-bold">Add an expense</h5>

                                <button type="button" class="btn-close"
                                    data-bs-dismiss="modal"></button>
                            </div>

                            <form id="addExpenseForm"
                                action="{{ route('expenses.store', $group->id) }}"
                                method="POST">

                                @csrf

                                <input type="hidden" name="split_type"
                                    id="expenseSplitType" value="equal">

                                <input type="hidden" name="paid_by"
                                    id="expensePaidBy"
                                    value="{{ auth()->id() }}">

                                <div class="expense-form-body">

                                    {{-- Description and Amount --}}
                                    <div class="expense-description-area">

                                        <div class="expense-receipt-icon">
                                            <span class="material-symbols-outlined">
                                                receipt_long
                                            </span>
                                        </div>

                                        <div class="expense-input-area">

                                            <input type="text"
                                                name="title"
                                                class="expense-title-input"
                                                placeholder="Enter a description"
                                                required>

                                            <div class="expense-amount-wrapper">
                                                <span>₹</span>

                                                <input type="number"
                                                    name="amount"
                                                    id="expenseAmount"
                                                    placeholder="0.00"
                                                    min="0.01"
                                                    step="0.01"
                                                    required>
                                            </div>

                                        </div>

                                    </div>

                                    {{-- Payer and Split Summary --}}
                                    <div class="expense-summary">

                                        Paid by

                                        <button type="button"
                                            class="expense-inline-select"
                                            id="openPayerPanel">

                                            {{ auth()->user()->name }}
                                            <span class="material-symbols-outlined">
                                                arrow_drop_down
                                            </span>

                                        </button>

                                        and split

                                        <button type="button"
                                            class="expense-inline-select"
                                            id="openSplitPanel">

                                            Equally
                                            <span class="material-symbols-outlined">
                                                arrow_drop_down
                                            </span>

                                        </button>

                                        <div class="expense-per-person" id="expensePerPerson">
                                            (₹0.00/person)
                                        </div>

                                    </div>

                                    {{-- Date and Notes --}}
                                    <div class="expense-extra-fields">

                                        <div class="expense-date-chip">
                                            <span class="material-symbols-outlined">calendar_month</span>

                                            <input type="date"
                                                name="expense_date"
                                                value="{{ now()->format('Y-m-d') }}"
                                                required>
                                        </div>

                                        <button type="button"
                                            class="expense-notes-button"
                                            id="toggleExpenseNotes">

                                            <span class="material-symbols-outlined">notes</span>
                                            Add notes
                                        </button>

                                    </div>

                                    <div id="expenseNotesArea" class="d-none mt-3">
                                        <textarea name="description"
                                            class="form-control"
                                            rows="2"
                                            placeholder="Add expense notes..."></textarea>
                                    </div>

                                </div>

                                {{-- Footer --}}
                                <div class="expense-modal-footer">

                                    <button type="button"
                                        class="btn btn-light"
                                        data-bs-dismiss="modal">
                                        Cancel
                                    </button>

                                    <button type="submit"
                                        class="btn btn-brand"
                                        id="saveExpenseBtn">
                                        Save
                                    </button>

                                </div>

                            </form>

                        </div>


                        {{-- RIGHT SIDE SELECTION PANEL --}}
                        <div class="expense-side-panel d-none"
                            id="expenseSidePanel">

                            <div class="expense-modal-header">

                                <h5 class="mb-0 fw-bold"
                                    id="expenseSidePanelTitle">
                                    Choose payer
                                </h5>

                                <button type="button"
                                    class="btn-close"
                                    id="closeExpenseSidePanel">
                                </button>

                            </div>


                            {{-- PAYER OPTIONS --}}
                            <div id="payerOptions">

                                @foreach($group->users as $user)

                                <button type="button"
                                    class="expense-option payer-option {{ $user->id === auth()->id() ? 'active' : '' }}"
                                    data-user-id="{{ $user->id }}"
                                    data-user-name="{{ $user->name }}">

                                    <span class="expense-avatar">
                                        {{ strtoupper(substr($user->name, 0, 1)) }}
                                    </span>

                                    <span class="flex-grow-1 text-start">
                                        {{ $user->name }}

                                        @if($user->id === auth()->id())
                                        <small class="d-block muted">You</small>
                                        @endif
                                    </span>

                                    <span class="material-symbols-outlined selected-icon">
                                        check_circle
                                    </span>

                                </button>

                                @endforeach

                            </div>


                            {{-- SPLIT OPTIONS --}}
                            <div id="splitOptions" class="d-none">

                                <div class="expense-split-tabs">

                                    <button type="button"
                                        class="active"
                                        data-split="equal">
                                        Equal
                                    </button>

                                    <button type="button"
                                        data-split="custom">
                                        Unequally
                                    </button>

                                </div>

                                {{-- Equal Split --}}
                                <div id="equalMembersSection">

                                    <h6 class="fw-bold mb-3">Split equally</h6>

                                    @foreach($group->users as $user)

                                    <label class="expense-member-option">

                                        <input type="checkbox"
                                            class="equal-member-checkbox"
                                            name="member_ids[]"
                                            value="{{ $user->id }}"
                                            form="addExpenseForm"
                                            checked>

                                        <span class="expense-avatar">
                                            {{ strtoupper(substr($user->name, 0, 1)) }}
                                        </span>

                                        <span class="flex-grow-1">
                                            {{ $user->name }}
                                        </span>

                                        <span class="member-share">
                                            ₹0.00
                                        </span>

                                    </label>

                                    @endforeach

                                </div>

                                {{-- Custom Split --}}
                                <div id="customMembersSection" class="d-none">

                                    <h6 class="fw-bold mb-3">Enter individual shares</h6>

                                    @foreach($group->users as $user)

                                    <div class="expense-custom-member">

                                        <div class="d-flex align-items-center gap-2">

                                            <span class="expense-avatar">
                                                {{ strtoupper(substr($user->name, 0, 1)) }}
                                            </span>

                                            <span class="flex-grow-1">
                                                {{ $user->name }}
                                            </span>

                                        </div>

                                        <input type="number"
                                            class="form-control custom-share-input mt-2"
                                            name="custom_shares[{{ $user->id }}]"
                                            form="addExpenseForm"
                                            min="0"
                                            step="0.01"
                                            placeholder="₹0.00"
                                            disabled>

                                    </div>

                                    @endforeach

                                    <div class="expense-custom-total mt-3">
                                        Total: <strong id="customShareTotal">₹0.00</strong>
                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>




        {{-- SETTLEMENT MODAL --}}
        <div class="modal fade" id="addSettlementModal" tabindex="-1" aria-hidden="true">

            <div class="modal-dialog modal-dialog-centered modal-lg">

                <div class="modal-content border-0 rounded-3 shadow overflow-hidden">

                    <div class="row g-0">

                        {{-- MAIN PANEL --}}
                        <div class="col-12" id="settlementMainPanel">

                            {{-- HEADER --}}
                            <div class="d-flex justify-content-between align-items-center px-3 py-3 bg-success text-white">

                                <h5 class="mb-0 fw-bold">Settle up</h5>

                                <button type="button"
                                    class="btn-close btn-close-white"
                                    data-bs-dismiss="modal">
                                </button>

                            </div>

                            <form id="addSettlementForm" action="{{ route('settlements.store', $group->id) }}" method="POST">

                                @csrf

                                <input type="hidden"
                                    name="paid_by"
                                    id="settlementPaidBy"
                                    value="{{ auth()->id() }}">

                                <input type="hidden"
                                    name="paid_to"
                                    id="settlementPaidTo">

                                <input type="hidden"
                                    name="group_id"
                                    value="{{ $group->id }}">

                                <div class="p-4">

                                    {{-- PAYER AND RECIPIENT SELECTION --}}
                                    <div class="d-flex justify-content-center align-items-center gap-3 mb-4">

                                        <button type="button"
                                            id="openSettlementPayer"
                                            class="btn btn-light border rounded-pill px-4 py-2">

                                            <span class="material-symbols-outlined align-middle me-1">
                                                person
                                            </span>

                                            <span id="settlementPayerName">You</span>

                                        </button>

                                        <span class="material-symbols-outlined fs-3 text-success">
                                            arrow_forward
                                        </span>

                                        <button type="button"
                                            id="openSettlementRecipient"
                                            class="btn btn-light border rounded-pill px-4 py-2">

                                            <span class="material-symbols-outlined align-middle me-1">
                                                person
                                            </span>

                                            <span id="settlementRecipientName">
                                                Choose recipient
                                            </span>

                                        </button>

                                    </div>

                                    {{-- PAYMENT SUMMARY --}}
                                    <div class="text-center mb-3">

                                        <span class="text-muted">Payment between group members</span>

                                    </div>

                                    {{-- AMOUNT --}}
                                    <div class="d-flex justify-content-center align-items-center gap-2 mb-4">

                                        <span class="fs-3">₹</span>

                                        <input type="number"
                                            name="amount"
                                            id="settlementAmount"
                                            class="form-control border-0 border-bottom rounded-0 text-center fs-2 fw-bold"
                                            style="max-width:180px;"
                                            placeholder="0.00"
                                            min="0.01"
                                            step="0.01"
                                            required>

                                    </div>

                                    {{-- DATE AND NOTES --}}
                                    <div class="d-flex flex-wrap justify-content-center gap-2">

                                        <div class="input-group rounded-pill border overflow-hidden w-auto">

                                            <span class="input-group-text bg-light border-0">
                                                <span class="material-symbols-outlined">
                                                    calendar_month
                                                </span>
                                            </span>

                                            <input type="date"
                                                name="settlement_date"
                                                class="form-control bg-light border-0"
                                                value="{{ now()->format('Y-m-d') }}"
                                                required>

                                        </div>

                                        <button type="button"
                                            class="btn btn-light border rounded-pill"
                                            id="toggleSettlementNotes">

                                            <span class="material-symbols-outlined align-middle">
                                                notes
                                            </span>

                                            Add notes

                                        </button>

                                    </div>

                                    {{-- NOTES --}}
                                    <div id="settlementNotesArea" class="d-none mt-3">

                                        <textarea name="notes"
                                            class="form-control"
                                            rows="2"
                                            placeholder="Add settlement notes..."></textarea>

                                    </div>

                                    {{-- GROUP --}}
                                    <div class="text-center mt-4">

                                        <span class="badge bg-success-subtle text-success rounded-pill px-3 py-2">

                                            <span class="material-symbols-outlined align-middle">
                                                groups
                                            </span>

                                            {{ $group->name }}

                                        </span>

                                    </div>

                                </div>

                                {{-- FOOTER --}}
                                <div class="d-flex justify-content-end gap-2 p-3 border-top">

                                    <button type="button"
                                        class="btn btn-light"
                                        data-bs-dismiss="modal">
                                        Cancel
                                    </button>

                                    <button type="submit"
                                        class="btn btn-brand"
                                        id="saveSettlementBtn">
                                        Save
                                    </button>

                                </div>

                            </form>

                        </div>

                        {{-- SELECTION PANEL --}}
                        <div class="col-md-5 border-start d-none"
                            id="settlementRecipientPanel">

                            <div class="d-flex justify-content-between align-items-center px-3 py-3 bg-success text-white">

                                <h6 class="mb-0 fw-bold" id="settlementSelectorTitle">
                                    Choose payer
                                </h6>

                                <button type="button"
                                    class="btn-close btn-close-white"
                                    id="closeSettlementRecipient">
                                </button>

                            </div>

                            <div class="list-group list-group-flush">

                                @foreach($group->users as $member)

                                @can('removeMember', [$group, $member])

                                <button type="button"
                                    class="list-group-item list-group-item-action d-flex align-items-center justify-content-between settlement-member-option"
                                    data-user-id="{{ $member->id }}"
                                    data-user-name="{{ $member->name }}">

                                    <span>
                                        {{ $member->id === auth()->id() ? 'You' : $member->name }}
                                    </span>

                                    <span class="material-symbols-outlined selected-icon text-success">
                                        check_circle
                                    </span>

                                </button>
                                @endcan

                                @endforeach

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>






        {{-- Remove Member Confirmation Modal --}}
        <div class="modal fade" id="removeMemberModal" tabindex="-1"
            aria-labelledby="removeMemberModalLabel" aria-hidden="true">

            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">

                    <div class="modal-header">
                        <h5 class="modal-title fw-bold" id="removeMemberModalLabel">
                            Remove Member
                        </h5>

                        <button type="button" class="btn-close"
                            data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body">
                        Are you sure you want to remove this member from the group?
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-light"
                            data-bs-dismiss="modal">
                            Cancel
                        </button>


                        <button type="button" class="btn btn-danger"
                            id="confirmRemoveMember">
                            <span class="material-symbols-outlined me-1">delete</span>
                            Delete
                        </button>
                    </div>

                </div>
            </div>
        </div>

    </div>

</div>

{{-- Delete Activity Confirmation Modal --}}
<div class="modal fade" id="deleteActivityModal" tabindex="-1"
    aria-labelledby="deleteActivityModalLabel" aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="deleteActivityModalLabel">
                    Delete Activity
                </h5>

                <button type="button" class="btn-close"
                    data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <span id="deleteActivityMessage">
                    Are you sure you want to delete this activity?
                </span>

                <p class="text-danger small mt-2 mb-0">
                    This action cannot be undone.
                </p>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-light"
                    data-bs-dismiss="modal">
                    Cancel
                </button>

                <button type="button" class="btn btn-danger"
                    id="confirmDeleteActivity">
                    Delete
                </button>
            </div>

        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {

        // ==========================================
        // RELOAD GROUP DETAILS WITHOUT PAGE RELOAD
        // ==========================================

        function reloadGroupDetails(url) {

            $.ajax({
                url: url,
                type: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                },

                success: function(html) {

                    let page = $('<div>').append($.parseHTML(html));
                    let content = page.find('#main-content');

                    if (content.length) {
                        $('#main-content').html(content.html());
                    } else {
                        $('#main-content').html(html);
                    }

                    // Show Laravel flash messages rendered by the existing x-alert component.
                    $('#main-content').find('.toast').each(function() {
                        bootstrap.Toast.getOrCreateInstance(this).show();
                    });

                    window.history.replaceState({}, '', url);
                },

                error: function(xhr) {
                    console.error('Unable to reload group details:', xhr.responseText);
                }
            });
        }

        // Fetch the current page only to render Laravel's flashed x-alert toast.
        // The current form/modal stays in place when validation fails.
        function loadFlashNotification(url = window.location.href) {
            $.ajax({
                url: url,
                type: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                },
                success: function(html) {
                    const page = $('<div>').append($.parseHTML(html));
                    const content = page.find('#main-content');
                    const toastContainers = content.length ?
                        content.find('.toast-container') :
                        page.find('.toast-container');

                    $('.ajax-flash-toast').remove();

                    toastContainers.each(function() {
                        const container = $(this).clone().addClass('ajax-flash-toast');
                        $('body').append(container);

                        const toastElement = container.find('.toast')[0];
                        if (toastElement) {
                            toastElement.addEventListener('hidden.bs.toast', function() {
                                container.remove();
                            }, {
                                once: true
                            });

                            bootstrap.Toast.getOrCreateInstance(toastElement).show();
                        }
                    });
                },
                error: function(xhr) {
                    console.error('Unable to load flash notification:', xhr.responseText);
                }
            });
        }


        // ==========================================
        // ADD MEMBER AJAX
        // ==========================================

        $(document).on('submit', '#addMemberForm', function(e) {

            e.preventDefault();

            let form = $(this);
            let submitButton = form.find('[type="submit"]');

            submitButton.prop('disabled', true).text('Adding...');

            $.ajax({
                url: form.attr('action'),
                type: 'POST',
                data: form.serialize(),

                success: function(response) {

                    if (response.success) {

                        let modalElement = document.getElementById('addMemberModal');
                        let modal = bootstrap.Modal.getInstance(modalElement);

                        if (modal) {
                            modal.hide();
                        }

                        reloadGroupDetails(response.redirect);
                    }
                },

                error: function(xhr) {

                    // Controller must flash the validation/error message in the session.
                    loadFlashNotification();
                },

                complete: function() {
                    submitButton.prop('disabled', false).text('Add Member');
                }
            });

        });


        // ==========================================
        // REMOVE MEMBER - OPEN CONFIRMATION
        // ==========================================

        let removeMemberUrl = null;

        $(document).on('click', '.remove-member-btn', function() {

            removeMemberUrl = $(this).data('url');

            const modalElement = document.getElementById('removeMemberModal');

            bootstrap.Modal.getOrCreateInstance(modalElement).show();

        });


        // ==========================================
        // REMOVE MEMBER - AJAX DELETE
        // ==========================================

        $(document).on('click', '#confirmRemoveMember', function() {

            if (!removeMemberUrl) {
                return;
            }

            let button = $(this);

            button.prop('disabled', true).text('Deleting...');

            $.ajax({
                url: removeMemberUrl,
                type: 'DELETE',

                data: {
                    _token: '{{ csrf_token() }}'
                },

                success: function(response) {

                    let modalElement = document.getElementById('removeMemberModal');
                    let modal = bootstrap.Modal.getInstance(modalElement);

                    if (modal) {
                        modal.hide();
                    }

                    removeMemberUrl = null;

                    reloadGroupDetails(response.redirect);

                },

                error: function(xhr) {

                    // Controller must flash the error message in the session.
                    loadFlashNotification();

                },

                complete: function() {

                    button.prop('disabled', false).html(`
                    <span class="material-symbols-outlined me-1">delete</span>
                    Delete
                `);

                }
            });

        });


        // ==========================================
        // EXPENSE MODAL - PAYER SELECTION
        // ==========================================

        $(document).on('click', '#openPayerPanel', function() {

            $('#expenseSidePanel').removeClass('d-none');

            $('#payerOptions').removeClass('d-none');
            $('#splitOptions').addClass('d-none');

            $('#expenseSidePanelTitle').text('Choose payer');

        });


        // ==========================================
        // EXPENSE MODAL - SPLIT PANEL
        // ==========================================

        $(document).on('click', '#openSplitPanel', function() {

            $('#expenseSidePanel').removeClass('d-none');

            $('#payerOptions').addClass('d-none');
            $('#splitOptions').removeClass('d-none');

            $('#expenseSidePanelTitle').text('Choose split options');

        });


        // Close side panel
        $(document).on('click', '#closeExpenseSidePanel', function() {
            $('#expenseSidePanel').addClass('d-none');
        });


        // ==========================================
        // SELECT PAYER
        // ==========================================

        $(document).on('click', '.payer-option', function() {

            let userId = $(this).data('user-id');
            let userName = $(this).data('user-name');

            $('#expensePaidBy').val(userId);

            $('#openPayerPanel').html(`
            ${$('<div>').text(userName).html()}
            <span class="material-symbols-outlined">arrow_drop_down</span>
        `);

            $('.payer-option').removeClass('active');
            $(this).addClass('active');

            $('#expenseSidePanel').addClass('d-none');

        });


        // ==========================================
        // SELECT EQUAL / CUSTOM SPLIT
        // ==========================================

        $(document).on('click', '.expense-split-tabs button', function() {

            let splitType = $(this).data('split');

            $('#expenseSplitType').val(splitType);

            $('.expense-split-tabs button').removeClass('active');
            $(this).addClass('active');

            if (splitType === 'equal') {

                $('#equalMembersSection').removeClass('d-none');
                $('#customMembersSection').addClass('d-none');

                $('.equal-member-checkbox').prop('disabled', false);
                $('.custom-share-input').prop('disabled', true);

                $('#openSplitPanel').html(`
                Equally
                <span class="material-symbols-outlined">arrow_drop_down</span>
            `);

            } else {

                $('#equalMembersSection').addClass('d-none');
                $('#customMembersSection').removeClass('d-none');

                $('.equal-member-checkbox').prop('disabled', true);
                $('.custom-share-input').prop('disabled', false);

                $('#openSplitPanel').html(`
                Unequally
                <span class="material-symbols-outlined">arrow_drop_down</span>
            `);

            }

            calculateExpenseSplit();

        });


        // ==========================================
        // EQUAL SPLIT CALCULATION
        // ==========================================

        function calculateExpenseSplit() {

            let total = Math.round(
                (parseFloat($('#expenseAmount').val()) || 0) * 100
            );

            let selectedMembers = $('.equal-member-checkbox:checked');

            let count = selectedMembers.length;

            let base = count ? Math.floor(total / count) : 0;
            let remainder = count ? total % count : 0;

            selectedMembers.each(function(index) {

                let share = base + (index < remainder ? 1 : 0);

                $(this).closest('.expense-member-option')
                    .find('.member-share')
                    .text('₹' + (share / 100).toFixed(2));

            });

            $('.equal-member-checkbox:not(:checked)')
                .closest('.expense-member-option')
                .find('.member-share')
                .text('₹0.00');

            $('#expensePerPerson').text(
                count ?
                '(₹' + (total / 100 / count).toFixed(2) + '/person)' :
                '(Select members)'
            );

        }


        $(document).on('input', '#expenseAmount', calculateExpenseSplit);

        $(document).on('change', '.equal-member-checkbox', calculateExpenseSplit);


        // ==========================================
        // CUSTOM SPLIT TOTAL
        // ==========================================

        $(document).on('input', '.custom-share-input', function() {

            let total = 0;

            $('.custom-share-input').each(function() {

                total += Math.round(
                    (parseFloat($(this).val()) || 0) * 100
                );

            });

            $('#customShareTotal').text('₹' + (total / 100).toFixed(2));

        });


        // ==========================================
        // EXPENSE NOTES
        // ==========================================

        $(document).on('click', '#toggleExpenseNotes', function() {
            $('#expenseNotesArea').toggleClass('d-none');
        });


        // ==========================================
        // RESET EXPENSE MODAL
        // ==========================================

        $(document).on('shown.bs.modal', '#addExpenseModal', function() {

            let currentUserId = $('#expensePaidBy').data('current-user-id');

            if (currentUserId) {
                $('#expensePaidBy').val(currentUserId);
            }

            $('#expenseSidePanel').addClass('d-none');
            $('#expenseNotesArea').addClass('d-none');

            $('#expenseSplitType').val('equal');

            $('.expense-split-tabs button').removeClass('active');
            $('.expense-split-tabs button[data-split="equal"]').addClass('active');

            $('#equalMembersSection').removeClass('d-none');
            $('#customMembersSection').addClass('d-none');

            $('.equal-member-checkbox').prop('checked', true).prop('disabled', false);
            $('.custom-share-input').val('').prop('disabled', true);

            $('.payer-option').removeClass('active');

            $('.payer-option[data-user-id="' + currentUserId + '"]').addClass('active');

            $('#openSplitPanel').html(`
            Equally
            <span class="material-symbols-outlined">arrow_drop_down</span>
        `);

            $('#openPayerPanel').html(`
            ${$('<div>').text($('.payer-option[data-user-id="' + currentUserId + '"]').data('user-name') || 'You').html()}
            <span class="material-symbols-outlined">arrow_drop_down</span>
        `);

            calculateExpenseSplit();

        });


        // ==========================================
        // ADD EXPENSE AJAX
        // ==========================================

        $(document).on('submit', '#addExpenseForm', function(e) {

            e.preventDefault();

            let form = $(this);
            let button = $('#saveExpenseBtn');

            button.prop('disabled', true).text('Saving...');

            $.ajax({

                url: form.attr('action'),
                type: 'POST',
                data: form.serialize(),

                success: function(response) {

                    if (response.success) {

                        let modalElement = document.getElementById('addExpenseModal');
                        let modal = bootstrap.Modal.getInstance(modalElement);

                        if (modal) {
                            modal.hide();
                        }

                        reloadGroupDetails(response.redirect);

                    }

                },

                error: function(xhr) {

                    // Controller must flash the validation/error message in the session.
                    loadFlashNotification();

                },

                complete: function() {
                    button.prop('disabled', false).text('Save');
                }

            });

        });







        const currentUserId = String(document.querySelector('[data-current-user-id]').dataset.currentUserId);

        let settlementSelectionType = 'payer';


        // ==========================================
        // OPEN PAYER SELECTION
        // ==========================================

        $(document).on('click', '#openSettlementPayer', function() {

            settlementSelectionType = 'payer';

            $('#settlementSelectorTitle').text('Choose payer');

            $('.settlement-member-option').removeClass('active');

            $('.settlement-member-option').each(function() {

                if ($(this).data('user-id').toString() ===
                    $('#settlementPaidBy').val()) {

                    $(this).addClass('active');
                }

            });

            $('#settlementRecipientPanel').removeClass('d-none');

            $('#settlementMainPanel')
                .removeClass('col-12')
                .addClass('col-md-7');

        });


        // ==========================================
        // OPEN RECIPIENT SELECTION
        // ==========================================

        $(document).on('click', '#openSettlementRecipient', function() {

            settlementSelectionType = 'recipient';

            $('#settlementSelectorTitle').text('Choose recipient');

            let payerId = $('#settlementPaidBy').val();

            $('.settlement-member-option').removeClass('active').show();

            $('.settlement-member-option').each(function() {

                let userId = $(this).data('user-id').toString();

                // Payer cannot be their own recipient
                if (userId === payerId) {
                    $(this).hide();
                }

                if (userId === $('#settlementPaidTo').val()) {
                    $(this).addClass('active');
                }

            });

            $('#settlementRecipientPanel').removeClass('d-none');

            $('#settlementMainPanel')
                .removeClass('col-12')
                .addClass('col-md-7');

        });


        // ==========================================
        // SELECT MEMBER
        // ==========================================

        $(document).on('click', '.settlement-member-option', function() {

            let userId = $(this).data('user-id').toString();
            let userName = $(this).data('user-name');

            if (settlementSelectionType === 'payer') {

                $('#settlementPaidBy').val(userId);

                $('#settlementPayerName').text(
                    userId === currentUserId ? 'You' : userName
                );

                // Clear recipient if both are now the same person
                if ($('#settlementPaidTo').val() === userId) {

                    $('#settlementPaidTo').val('');

                    $('#settlementRecipientName').text('Choose recipient');

                }

            } else {

                if (userId === $('#settlementPaidBy').val()) {
                    return;
                }

                $('#settlementPaidTo').val(userId);

                $('#settlementRecipientName').text(
                    userId === currentUserId ? 'You' : userName
                );

            }

            $('.settlement-member-option').removeClass('active');

            $(this).addClass('active');

            closeSettlementSelection();

        });


        // ==========================================
        // CLOSE SELECTION PANEL
        // ==========================================

        function closeSettlementSelection() {

            $('#settlementRecipientPanel').addClass('d-none');

            $('#settlementMainPanel')
                .removeClass('col-md-7')
                .addClass('col-12');

            $('.settlement-member-option').show();

        }


        $(document).on('click', '#closeSettlementRecipient', function() {

            closeSettlementSelection();

        });


        // ==========================================
        // NOTES TOGGLE
        // ==========================================

        $(document).on('click', '#toggleSettlementNotes', function() {

            $('#settlementNotesArea').toggleClass('d-none');

        });


        // ==========================================
        // RESET SETTLEMENT MODAL
        // ==========================================

        $(document).on('hidden.bs.modal', '#addSettlementModal', function() {

            $('#addSettlementForm')[0].reset();

            $('#settlementPaidBy').val(currentUserId);

            $('#settlementPaidTo').val('');

            $('#settlementPayerName').text('You');

            $('#settlementRecipientName').text('Choose recipient');

            $('#settlementNotesArea').addClass('d-none');

            $('.settlement-member-option').removeClass('active').show();

            closeSettlementSelection();

        });


        // ==========================================
        // ADD SETTLEMENT AJAX
        // ==========================================

        $(document).on('submit', '#addSettlementForm', function(e) {

            e.preventDefault();

            let form = $(this);
            let button = $('#saveSettlementBtn');

            // Recipient validation is handled by Laravel so the existing x-alert
            // component can display the flashed validation message.
            button.prop('disabled', true).text('Saving...');

            $.ajax({

                url: form.attr('action'),

                type: 'POST',

                data: form.serialize(),

                success: function(response) {

                    if (response.success) {

                        // Close settlement modal
                        let modalElement = document.getElementById('addSettlementModal');

                        let modal = bootstrap.Modal.getInstance(modalElement);

                        if (modal) {
                            modal.hide();
                        }

                        // Refresh group details
                        reloadGroupDetails(response.redirect);

                    }

                },

                error: function(xhr) {

                    // Controller must flash the validation/error message in the session.
                    loadFlashNotification();

                },

                complete: function() {

                    button.prop('disabled', false).text('Save');

                }

            });

        });

        // ==========================================
        // DELETE EXPENSE / SETTLEMENT
        // ==========================================

        let deleteActivityUrl = '';

        $(document).on('click', '.delete-activity-btn', function(e) {
            e.preventDefault();
            e.stopPropagation();

            deleteActivityUrl = $(this).data('url');

            const type = $(this).data('activity-type');

            $('#deleteActivityModalLabel').text(
                type === 'settlement' ? 'Delete Settlement' : 'Delete Expense'
            );

            $('#deleteActivityMessage').text(
                type === 'settlement' ?
                'Are you sure you want to delete this settlement?' :
                'Are you sure you want to delete this expense and its split details?'
            );

            $('#confirmDeleteActivity').text(
                type === 'settlement' ? 'Delete Settlement' : 'Delete Expense'
            );

            bootstrap.Modal.getOrCreateInstance(
                document.getElementById('deleteActivityModal')
            ).show();
        });

        $(document).on('click', '#confirmDeleteActivity', function() {

            if (!deleteActivityUrl) {
                return;
            }

            const button = $(this);
            button.prop('disabled', true).text('Deleting...');

            $.ajax({
                url: deleteActivityUrl,
                type: 'DELETE',
                headers: {
                    'Accept': 'application/json'
                },
                data: {
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    const modalElement = document.getElementById('deleteActivityModal');
                    bootstrap.Modal.getOrCreateInstance(modalElement).hide();

                    deleteActivityUrl = '';
                    reloadGroupDetails(response.redirect);
                },
                error: function(xhr) {

                    let message = 'Unable to delete this activity. Please try again.';

                    if (xhr.status === 403) {
                        message = 'You do not have permission to delete this activity.';
                    } else if (xhr.status === 419) {
                        message = 'Your session has expired. Please refresh the page.';
                    } else if (xhr.responseJSON && xhr.responseJSON.message) {
                        message = xhr.responseJSON.message;
                    }

                    showAjaxErrorToast(message);
                },
                complete: function() {
                    button.prop('disabled', false).text('Delete');
                }
            });
        });

        function showAjaxErrorToast(message) {

            $('.ajax-error-toast-container').remove();

            const container = $('<div>', {
                class: 'toast-container position-fixed top-0 end-0 p-3 ajax-error-toast-container',
                css: {
                    zIndex: 11000
                }
            });

            const toast = $('<div>', {
                class: 'toast align-items-center text-bg-danger border-0',
                role: 'alert',
                'aria-live': 'assertive',
                'aria-atomic': 'true'
            });

            const content = $('<div>', {
                class: 'd-flex'
            });

            const body = $('<div>', {
                class: 'toast-body'
            }).text(message);

            const closeButton = $('<button>', {
                type: 'button',
                class: 'btn-close btn-close-white me-2 m-auto',
                'data-bs-dismiss': 'toast',
                'aria-label': 'Close'
            });

            content.append(body, closeButton);
            toast.append(content);
            container.append(toast);

            $('body').append(container);

            const toastInstance = new bootstrap.Toast(toast[0], {
                delay: 4000
            });

            toastInstance.show();

            toast[0].addEventListener('hidden.bs.toast', function() {
                container.remove();
            }, {
                once: true
            });
        }



    });
</script>

@endpush