<!-- Premium Navbar -->
<header class="top-header">
    <div class="search-container">
        <form action="{{ route('products.index') }}" method="GET">
            <i class="fas fa-search search-icon"></i>
            <input type="text" name="search" class="search-input" placeholder="Search for products, categories..." value="{{ request('search') }}">
            <button type="submit" style="display: none;"></button>
        </form>
    </div>
    <div class="user-actions">
        <div class="action-btn">
            <i class="far fa-bell"></i>
            <span class="badge-dot"></span>
        </div>
        <div class="action-btn">
            <i class="far fa-envelope"></i>
        </div>
        <div class="d-flex align-items-center gap-3 ms-2">
            <div class="text-end d-none d-md-block">
                <div class="fw-bold small">{{ Auth::user() ? Auth::user()->name : 'Guest User' }}</div>
                <div class="text-muted" style="font-size: 0.75rem;">Welcome back!</div>
            </div>
            <img src="https://ui-avatars.com/api/?name={{ Auth::user() ? Auth::user()->name : 'Guest' }}&background=2563eb&color=fff" alt="User" style="width: 40px; height: 40px; border-radius: 12px;">
        </div>
    </div>
</header>
