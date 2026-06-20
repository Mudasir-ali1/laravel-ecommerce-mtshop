<!-- Sidebar -->
<aside class="admin-sidebar animate-fade">
    <div class="sidebar-logo mb-5">
        <h3 class="text-white fw-800 mb-0" style="letter-spacing: -1px;">
            <i class="fas fa-shield-halved text-primary me-2"></i>ADMIN<span class="text-primary"></span>
        </h3>
    </div>

    <nav class="d-flex flex-column gap-1">
        <a href="{{ route('admin.dashboard') }}" class="sidebar-link-premium {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <i class="fas fa-chart-pie"></i> Dashboard
        </a>
        <a href="{{ route('user.view') }}" class="sidebar-link-premium {{ request()->routeIs('user.view') ? 'active' : '' }}">
            <i class="fas fa-users-gear"></i> User Analytics
        </a>
        <a href="{{ url('/Allproducts') }}" class="sidebar-link-premium">
            <i class="fas fa-globe"></i> Live Store
        </a>
        
        <div class="mt-5 pt-4 border-top border-secondary border-opacity-25">
            <h6 class="text-muted small fw-800 px-3 mb-3 text-uppercase">Account</h6>
            <a href="{{ route('change_pass') }}" class="sidebar-link-premium {{ request()->routeIs('change_pass') ? 'active' : '' }}">
                <i class="fas fa-lock"></i> Security
            </a>
            <form action="{{ route('logout') }}" method="POST" class="m-0">
                @csrf
                <button type="submit" class="sidebar-link-premium w-100 border-0 bg-transparent text-start">
                    <i class="fas fa-power-off text-danger"></i> Sign Out
                </button>
                
            </form>
        </div>
    </nav>
</aside>
