
<div class="d-flex align-items-center gap-3 py-3 px-2 border-bottom">

    {{-- Member Avatar --}}
    <div class="rounded-circle bg-success-subtle text-success
                d-flex align-items-center justify-content-center flex-shrink-0"
         style="width: 40px; height: 40px; font-weight: 700;">

        {{ strtoupper(substr($member->name, 0, 1)) }}

    </div>

    {{-- Member Information --}}
    <div class="flex-grow-1 overflow-hidden">

        <h6 class="fw-bold mb-1 text-truncate">
            {{ $member->name }}
        </h6>

        <small class="{{ $member->pivot->role === 'owner' ? 'text-success' : 'text-muted' }}">
            {{ $member->pivot->role === 'owner' ? 'Group Owner' : 'Member' }}
        </small>

    </div>

    {{-- Remove Member --}}
    @if($member->pivot->role !== 'owner')

        <button type="button"
                class="btn p-1 border-0 bg-transparent text-danger remove-member-btn"
                data-url="{{ route('groups.members.destroy', [$group->id, $member->id]) }}"
                title="Remove Member">

            <span class="material-symbols-outlined">
                delete
            </span>

        </button>

    @endif

</div>
