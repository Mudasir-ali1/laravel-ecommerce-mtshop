<!-- Top Header -->
<header class="d-flex justify-content-between align-items-center mb-5">
    <div>
        <h1 class="fw-800 mb-1" style="letter-spacing: -1px;">@yield('header_title', 'Dashboard Overview')</h1>
        <p class="text-muted mb-0">@yield('header_subtitle', 'System performance and user activity tracking.')</p>
    </div>
    <div class="d-flex align-items-center gap-3">
        <div class="dropdown">
            <button class="btn btn-white bg-white border-0 shadow-sm rounded-4 px-4 py-2 fw-bold" type="button" data-bs-toggle="dropdown">
                <i class="fas fa-calendar-day me-2 text-primary"></i> Last 30 Days
            </button>
        </div>
        <div class="dropdown">
            <div class="p-1 bg-white rounded-circle shadow-sm" data-bs-toggle="dropdown" style="cursor: pointer;">
                <img src="{{ auth()->user() && auth()->user()->profile_image ? asset('storage/' . auth()->user()->profile_image) : 'https://ui-avatars.com/api/?name='.(auth()->user()->name ?? 'Admin').'&background=6366f1&color=fff' }}" 
                     class="rounded-circle" style="width: 42px; height: 42px; object-fit: cover;" alt="Admin">
            </div>
            <div class="dropdown-menu dropdown-menu-end shadow border-0 mt-2 rounded-4 p-2" style="min-width: 200px;">
                <a class="dropdown-item fw-bold rounded-3 text-white mb-1 d-flex align-items-center py-2" href="{{ route('admin.profile.edit') }}" style="background: var(--p-primary);">
                    <i class="fas fa-user-edit me-2"></i> Edit Profile
                </a>
                <a class="dropdown-item fw-bold rounded-3 text-dark mb-1 d-flex align-items-center py-2 bg-light" href="{{ route('change_pass') }}">
                    <i class="fas fa-key me-2 text-muted"></i> Security / Password
                </a>
                <div class="dropdown-divider opacity-25 my-1"></div>
                <form action="{{ route('logout') }}" method="POST" class="m-0">
                    @csrf
                    <button type="submit" class="dropdown-item fw-bold rounded-3 text-danger d-flex align-items-center py-2">
                        <i class="fas fa-arrow-right-from-bracket me-2"></i> Sign Out
                    </button>
                </form>
            </div>
        </div>
    </div>
</header>
