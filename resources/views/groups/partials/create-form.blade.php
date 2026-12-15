@extends('layouts.app')

@section('title', 'Create Group - SplitMate')

@section('content')

<div class="container site-container py-5">

    <div class="row justify-content-center">
        <div class="col-lg-6">

            <div class="preview-card p-4 p-md-5">

                <div class="mb-4">
                    <span class="eyebrow">Group Management</span>

                    <h2 class="content-title mt-3">
                        Create New Group
                    </h2>

                    <p class="muted">
                        Create a group to start sharing expenses.
                    </p>
                </div>

                <div id="groupMessage"></div>

                <form id="createGroupForm"
                      action="{{ route('groups.store') }}"
                      method="POST">

                    @csrf

                    <div class="mb-3">
                        <label for="name" class="form-label">
                            Group Name
                        </label>

                        <input type="text"
                               name="name"
                               id="name"
                               class="form-control"
                               placeholder="Enter group name"
                               required>
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">
                            Description
                        </label>

                        <textarea name="description"
                                  id="description"
                                  class="form-control"
                                  rows="4"
                                  placeholder="Enter group description"></textarea>
                    </div>

                    <div class="d-flex gap-2">

                        <button type="submit"
                                class="btn btn-brand"
                                id="createGroupBtn">
                            Create Group
                        </button>

                        <a href="{{ route('dashboard') }}"
                           class="btn btn-outline-brand">
                            Cancel
                        </a>

                    </div>

                </form>

            </div>

        </div>
    </div>

</div>

@endsection

@push('scripts')
<script>
$(document).ready(function () {

    $('#createGroupForm').on('submit', function (e) {

        e.preventDefault();

        let form = $(this);
        let button = $('#createGroupBtn');

        $('#groupMessage').empty();

        button.prop('disabled', true).text('Creating...');

        $.ajax({

            url: form.attr('action'),
            type: 'POST',
            data: form.serialize(),

            success: function (response) {

                if (response.success) {
                    window.location.href = response.redirect;
                }

            },

            error: function (xhr) {

                if (xhr.status === 422) {

                    let errors = xhr.responseJSON.errors;

                    let errorHtml = '<div class="alert alert-danger">';

                    $.each(errors, function (key, messages) {
                        errorHtml += '<div>' + messages[0] + '</div>';
                    });

                    errorHtml += '</div>';

                    $('#groupMessage').html(errorHtml);

                } else {

                    $('#groupMessage').html(
                        '<div class="alert alert-danger">Something went wrong. Please try again.</div>'
                    );

                    console.error(xhr.responseText);
                }

            },

            complete: function () {

                button.prop('disabled', false).text('Create Group');

            }

        });

    });

});
</script>
@endpush