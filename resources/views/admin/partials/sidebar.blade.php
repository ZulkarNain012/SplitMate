<aside class="admin-sidebar">

    <div class="sidebar-brand">
        <h4>SplitMate</h4>
        <span>ADMIN PANEL</span>
    </div>

    <div class="sidebar-menu">

        <p class="sidebar-heading">MAIN MENU</p>

        <a href="{{ url('/admin/dashboard') }}"
            data-ajax="true"
            class="sidebar-link {{ request()->is('admin/dashboard') ? 'active' : '' }}">
            <i class="bi bi-grid"></i>
            <span>Dashboard</span>
        </a>

        <a href="{{ url('/admin/users') }}"
            data-ajax="true"
            class="sidebar-link {{ request()->is('admin/users*') ? 'active' : '' }}">
            <i class="bi bi-people"></i>
            <span>Users</span>
        </a>

        <a href="{{ url('/admin/groups') }}"
            data-ajax="true"
            class="sidebar-link {{ request()->is('admin/groups*') ? 'active' : '' }}">
            <i class="bi bi-collection"></i>
            <span>Groups</span>
        </a>

        <a href="{{ url('/admin/settlements') }}"
            data-ajax="true"
            class="sidebar-link {{ request()->is('admin/settlements*') ? 'active' : '' }}">
            <i class="bi bi-arrow-left-right"></i>
            <span>Settlements</span>
        </a>

        <a href="{{ url('/admin/expenses') }}"
            data-ajax="true"
            class="sidebar-link {{ request()->is('admin/expenses*') ? 'active' : '' }}">
            <i class="bi bi-receipt"></i>
            <span>Expenses</span>
        </a>

    </div>

</aside>