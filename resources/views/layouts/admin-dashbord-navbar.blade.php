<!-- Premium Admin Navbar -->
<nav class="navbar navbar-expand-lg admin-navbar fixed-top">
    <div class="container-fluid px-4">
        <a class="navbar-brand" href="{{ route('admin.dashboard') }}">
            <i class="fas fa-shield-alt me-2"></i>ADMIN PANEL
        </a>
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarAdmin">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarAdmin">
            <ul class="navbar-nav mx-auto align-items-center">
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('admin/dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                        <i class="fas fa-chart-line me-1"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('getUsers') ? 'active' : '' }}" href="{{ route('user.view') }}">
                        <i class="fas fa-users me-1"></i> Manage Users
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('userAdd') ? 'active' : '' }}" href="{{ route('user.add') }}">
                        <i class="fas fa-user-plus me-1"></i> Add New User
                    </a>
                </li>
            </ul>

            <div class="d-flex align-items-center gap-3">
                <a href="{{ route('change_pass') }}" class="btn btn-sm btn-outline-secondary px-3" style="border-radius: 8px;">
                    <i class="fas fa-key me-1"></i> Password
                </a>
                <form action="{{ route('logout') }}" method="POST" class="m-0">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-premium btn-premium-primary">
                        <i class="fas fa-sign-out-alt me-1"></i> Logout
                    </button>
                </form>
            </div>
        </div>
    </div>
</nav>
