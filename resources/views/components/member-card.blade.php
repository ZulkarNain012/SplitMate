
<div class="stat-card p-3 flex-shrink-0">

    <div class="d-flex justify-content-between align-items-start">

        {{-- Member Information --}}
        <div class="d-flex align-items-center gap-3">

            {{-- Avatar --}}
            <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
                 style="width: 44px; height: 44px; background: #d5edc6; font-weight: 700;">

                {{ strtoupper(substr($member->name, 0, 1)) }}

            </div>

            {{-- Name & Email --}}
            <div class="flex-grow-1 overflow-hidden">

                <h6 class="fw-bold mb-1 text-truncate">
                    {{ $member->name }}
                </h6>

                <small class="muted">
                    {{ $member->email }}
                </small>

                <div class="mt-2">
                    <span class="badge {{ $member->pivot->role === 'owner' ? 'text-bg-success' : 'text-bg-secondary' }}">
                        {{ ucfirst($member->pivot->role) }}
                    </span>
                </div>

            </div>

        </div>

        {{-- Remove Member --}}
       @if($member->pivot->role !== 'owner')

                <button type="button"
                        class="btn p-0 border-0 bg-transparent text-danger remove-member-btn"
                        data-url="{{ route('groups.members.destroy', [$group->id, $member->id]) }}"
                        title="Remove Member">

                    <span class="material-symbols-outlined">delete</span>

                </button>

            @endif

    </div>

</div>
