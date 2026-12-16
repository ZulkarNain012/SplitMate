<div class="stat-card p-3 flex-shrink-0 h-100 position-relative">

    {{-- Delete Button --}}
    @if($group->pivot->role === 'owner')
        <button type="button"
                class="btn p-0 border-0 bg-transparent text-danger position-absolute top-0 end-0 mt-3 me-3 remove-group-btn"
                data-group-id="{{ $group->id }}"
                title="Delete Group">

            <span class="material-symbols-outlined">delete</span>
        </button>
    @endif

    {{-- Group Details --}}
    <a href="{{ route('groups.show', $group->id) }}"
       data-ajax="true"
       class="text-decoration-none d-block h-100">

        <span class="material-symbols-outlined">groups</span>

        <h5 class="mt-3 fw-bold">{{ $group->name }}</h5>

        <p class="muted mb-2">
            {{ $group->description ?? 'No description available.' }}
        </p>

        <small class="muted">
            Created: {{ $group->created_at->format('d M Y') }}
        </small>

    </a>

</div>