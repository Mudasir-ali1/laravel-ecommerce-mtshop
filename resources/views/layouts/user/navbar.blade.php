<!-- Premium User Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark fixed-top shadow-sm" style="background: #0f172a; border-bottom: 1px solid rgba(255,255,255,0.1);">
    <div class="container-fluid px-4">
        <div class="d-flex align-items-center">
            <button class="navbar-toggler border-0 me-2 d-lg-none" type="button" onclick="const s = document.getElementById('sidebar'); s.classList.toggle('show');">
                <span class="navbar-toggler-icon"></span>
            </button>
            <a class="navbar-brand fw-bold" href="{{ url('/user/dashboard') }}">
                <i class="fas fa-shopping-bag me-2 text-primary"></i>MT E-COMMERCE
            </a>
        </div>

        <div class="d-flex align-items-center gap-3">
            <a href="{{ route('change_pass') }}" class="btn btn-sm btn-outline-light px-3 d-none d-md-block" style="border-radius: 8px; font-weight: 600;">
                <i class="fas fa-key me-1"></i> Change Password
            </a>
            
            <form action="{{ route('logout') }}" method="POST" class="m-0">
                @csrf
                <button type="submit" class="btn btn-sm btn-primary px-3" style="border-radius: 8px; font-weight: 600; background: #4f46e5; border: none;">
                    <i class="fas fa-sign-out-alt me-1"></i> Logout
                </button>
            </form>
        </div>
    </div>
</nav>

<style>
.navbar { height: 70px; }
.navbar-brand { font-size: 1.25rem; letter-spacing: -0.5px; }
</style>
