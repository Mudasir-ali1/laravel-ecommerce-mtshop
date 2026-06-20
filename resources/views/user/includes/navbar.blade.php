<!-- Top Nav -->
<header class="seller-topnav d-flex justify-content-between align-items-center">
    <div class="d-flex align-items-center gap-2">
        @hasSection('header_title')
            <h5 class="fw-800 mb-0">@yield('header_title')</h5>
        @else
            <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3 py-2 fw-bold small">v2.0 Beta</span>
        @endif
    </div>
    <div class="d-flex align-items-center gap-3">
        <a href="{{ url('/Allproducts') }}" class="btn btn-light rounded-pill px-4 fw-bold small">
            <i class="fas fa-eye me-2"></i> Storefront
        </a>
        <div class="dropdown">
            <div class="d-flex align-items-center gap-2 px-3 py-2 bg-white rounded-pill border shadow-sm" data-bs-toggle="dropdown" style="cursor: pointer;">
                <img src="{{ auth()->user() && auth()->user()->profile_image ? asset('storage/' . auth()->user()->profile_image) : 'https://ui-avatars.com/api/?name='.(auth()->user()->name ?? 'User').'&background=6366f1&color=fff' }}" 
                     class="rounded-circle" style="width: 32px; height: 32px; object-fit: cover;" alt="Profile">
                <span class="fw-bold small text-dark">{{ auth()->user()->name ?? 'Guest' }}</span>
            </div>
            <div class="dropdown-menu dropdown-menu-end shadow border-0 mt-2 rounded-4 p-2" style="min-width: 200px;">
                <a class="dropdown-item fw-bold rounded-3 text-white mb-1 d-flex align-items-center py-2" href="{{ route('user.profile.edit') }}" style="background: var(--p-primary);">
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
