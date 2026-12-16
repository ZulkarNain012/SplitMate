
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

        {{-- Create Group Button --}}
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
                <strong>{{ $totalExpenses }}</strong>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="stat-card stat-negative h-100">
                <span class="material-symbols-outlined">account_balance_wallet</span>
                <small>You Owe</small>
                <strong>₹{{ number_format($youOwe, 2) }}</strong>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="stat-card stat-positive h-100">
                <span class="material-symbols-outlined">payments</span>
                <small>You Are Owed</small>
               <strong>₹{{ number_format($youAreOwed, 2) }}</strong>
            </div>
        </div>

    </div>

    {{-- My Groups --}}
    <div class="row">

        <div class="col-12">

            <div class="preview-card p-4">

                <div class="d-flex justify-content-between align-items-center mb-4">

                    <div>
                        <h3 class="preview-title mb-1">
                            My Groups
                        </h3>

                        <p class="muted mb-0">
                            Manage your shared expense groups.
                        </p>
                    </div>

                    <a href="#" class="text-decoration-none">
                        View All
                    </a>

                </div>

                <div class="row g-3">

                 
                <div class="row g-3">

                    @forelse($groups as $group)

                        <div class="col-md-6 col-lg-4">
                            <x-group-card :group="$group" />
                        </div>

                    @empty

                        <div class="col-12 text-center py-5">

                            <span class="material-symbols-outlined display-4 muted">
                                groups
                            </span>

                            <h5 class="mt-3">
                                No Groups Yet
                            </h5>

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

        </div>

    </div>

</div>

///Models Section

{{-- Delete Group Confirmation Modal --}}
<div class="modal fade" id="deleteGroupModal" tabindex="-1"
     aria-labelledby="deleteGroupModalLabel" aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="deleteGroupModalLabel">
                    Delete Group
                </h5>

                <button type="button" class="btn-close"
                        data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                Are you sure you want to delete this group?
                All expenses and settlements in this group will also be deleted.
                This action cannot be undone.
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-light"
                        data-bs-dismiss="modal">
                    Cancel
                </button>

                <button type="button" class="btn btn-danger"
                        id="confirmDeleteGroup">
                    Delete Group
                </button>
            </div>

        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    let selectedGroupId = null;

    // Open Delete Confirmation Modal
    $(document).on('click', '.remove-group-btn', function (e) {
        e.preventDefault();
        e.stopPropagation();

        selectedGroupId = $(this).data('group-id');

        const modal = new bootstrap.Modal(
            document.getElementById('deleteGroupModal')
        );

        modal.show();
    });

    // Confirm Group Delete
    $(document).on('click', '#confirmDeleteGroup', function () {

        if (!selectedGroupId) {
            return;
        }

        const button = $(this);

        button.prop('disabled', true).text('Deleting...');

        $.ajax({
            url: `/groups/${selectedGroupId}`,
            type: 'DELETE',

            data: {
                _token: '{{ csrf_token() }}'
            },

            success: function (response) {

                if (response.success) {
                    window.location.href = response.redirect;
                }

            },

            error: function (xhr) {

                const message = xhr.responseJSON?.message
                    || 'Unable to delete group.';

                alert(message);

            },

            complete: function () {
                button.prop('disabled', false).text('Delete Group');
                selectedGroupId = null;
            }
        });
    });
</script>
@endpush