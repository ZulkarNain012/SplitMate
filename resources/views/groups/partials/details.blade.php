
@extends('layouts.app')

@section('title', $group->name . ' - SplitMate')

@section('content')

<div class="container site-container py-5">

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

    {{-- Group Information --}}
    <div class="row g-4 mb-4">

        <div class="col-md-6">
            <div class="stat-card h-100">

                <span class="material-symbols-outlined">groups</span>

                <small>Group Name</small>

                <strong>{{ $group->name }}</strong>

            </div>
        </div>

        <div class="col-md-6">
            <div class="stat-card h-100">

                <span class="material-symbols-outlined">calendar_month</span>

                <small>Created On</small>

                <strong>
                    {{ $group->created_at->format('d M Y') }}
                </strong>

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

        <a href="#" class="btn btn-outline-brand">
            <span class="material-symbols-outlined me-2">payments</span>
            Add Settlement
        </a>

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
                <div class="d-flex flex-column gap-3 group-members-list">

               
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
                <div class="mb-4 flex-shrink-0">

                    <div class="d-flex align-items-center gap-2 mb-3">

                        <span class="material-symbols-outlined green-text">
                            receipt_long
                        </span>

                        <h5 class="fw-bold mb-0">
                            Recent Expenses
                        </h5>

                    </div>

                    <div class="text-center py-4 border rounded-3">

                        <span class="material-symbols-outlined display-6 muted">
                            receipt_long
                        </span>

                        <p class="muted mb-0 mt-2">
                            No expenses recorded yet.
                        </p>

                    </div>

                </div>

                <hr>

                {{-- Settlements --}}
                <div class="mt-4 flex-shrink-0">

                    <div class="d-flex align-items-center gap-2 mb-3">

                        <span class="material-symbols-outlined green-text">
                            payments
                        </span>

                        <h5 class="fw-bold mb-0">
                            Recent Settlements
                        </h5>

                    </div>

                    <div class="text-center py-4 border rounded-3">

                        <span class="material-symbols-outlined display-6 muted">
                            currency_exchange
                        </span>

                        <p class="muted mb-0 mt-2">
                            No settlements recorded yet.
                        </p>

                    </div>

                </div>

            </div>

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

@endsection

@push('scripts')
<script>
 
        $(document).ready(function () {

            // Reload only Group Details content
            function reloadGroupDetails(url) {

                $.ajax({
                    url: url,
                    type: 'GET',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    },

                    success: function (html) {

                        // Handle both full layout and partial HTML responses
                        let page = $('<div>').append($.parseHTML(html));
                        let content = page.find('#main-content');

                        if (content.length) {
                            $('#main-content').html(content.html());
                        } else {
                            $('#main-content').html(html);
                        }

                        window.history.replaceState({}, '', url);
                    },

                    error: function (xhr) {
                        console.error('Unable to reload group details:', xhr.responseText);
                    }
                });
            }


            // ----------------------------------
            // ADD MEMBER AJAX
            // ----------------------------------

            $(document).on('submit', '#addMemberForm', function (e) {

                e.preventDefault();

                let form = $(this);
                let submitButton = form.find('[type="submit"]');

                submitButton.prop('disabled', true).text('Adding...');

                $.ajax({

                    url: form.attr('action'),
                    type: 'POST',
                    data: form.serialize(),

                    success: function (response) {

                        if (response.success) {

                            let modalElement = document.getElementById('addMemberModal');
                            let modal = bootstrap.Modal.getInstance(modalElement);

                            if (modal) {
                                modal.hide();
                            }

                            reloadGroupDetails(response.redirect);
                        }
                    },

                    error: function (xhr) {

                        if (xhr.status === 422) {
                            console.log(xhr.responseJSON);
                            alert(xhr.responseJSON?.message || 'Please check the email address.');
                        } else {
                            console.error(xhr.responseText);
                        }
                    },

                    complete: function () {
                        submitButton.prop('disabled', false).text('Add Member');
                    }

                });

            });


            // ----------------------------------
            // REMOVE MEMBER - OPEN CONFIRMATION
            // ----------------------------------

            let removeMemberUrl = null;

            $(document).on('click', '.remove-member-btn', function () {

                removeMemberUrl = $(this).data('url');

                const modalElement = document.getElementById('removeMemberModal');

                bootstrap.Modal.getOrCreateInstance(modalElement).show();

            });


            // ----------------------------------
            // REMOVE MEMBER - AJAX DELETE
            // ----------------------------------

            $(document).on('click', '#confirmRemoveMember', function () {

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

                    success: function (response) {

                        let modalElement = document.getElementById('removeMemberModal');
                        let modal = bootstrap.Modal.getInstance(modalElement);

                        if (modal) {
                            modal.hide();
                        }

                        removeMemberUrl = null;

                        reloadGroupDetails(response.redirect);

                    },

                    error: function (xhr) {

                        console.error('Remove Member Error:', xhr.responseJSON);

                        alert(
                            xhr.responseJSON?.message ||
                            'Unable to remove member.'
                        );

                    },

                    complete: function () {

                        button.prop('disabled', false).html(`
                            <span class="material-symbols-outlined me-1">delete</span>
                            Delete
                        `);

                    }

                });

            });

        });

</script>
@endpush
