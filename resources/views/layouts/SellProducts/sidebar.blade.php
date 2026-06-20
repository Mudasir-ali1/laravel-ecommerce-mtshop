<!-- Premium Sidebar -->
<aside class="app-sidebar">
    <div class="logo-section">
        <div class="logo-icon"><i class="fas fa-shopping-bag"></i></div>
        <a href="{{ url('/Allproducts') }}" class="logo-text">IRONACHLE</a>
    </div>

    <div class="filter-section">
        <div class="filter-title">Menu</div>
        <nav>
            <a href="{{ url('/Allproducts') }}" class="nav-link-custom {{ request()->is('Allproducts') ? 'active' : '' }}">
                <i class="fas fa-th-large"></i> <span>Shop Products</span>
            </a>
            <a href="{{ url('/view-cart') }}" class="nav-link-custom {{ request()->is('view-cart') ? 'active' : '' }}">
                <i class="fas fa-shopping-cart"></i> <span>My Cart ({{ session('cart') ? count(session('cart')) : 0 }})</span>
            </a>
        </nav>
    </div>

    <div class="filter-section d-none d-lg-block">
        <div class="filter-title">Categories</div>
        <nav>
            <a href="#" class="nav-link-custom">
                <i class="fas fa-male"></i> <span>Men's Wear</span>
            </a>
            <a href="#" class="nav-link-custom">
                <i class="fas fa-female"></i> <span>Women's Wear</span>
            </a>
            <a href="#" class="nav-link-custom">
                <i class="fas fa-basketball-ball"></i> <span>Sneakers</span>
            </a>
        </nav>
    </div>

    <div class="mt-auto pt-4">
        @auth
            <form action="{{ route('logout') }}" method="POST" id="logout-form" style="display: none;">@csrf</form>
            <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="nav-link-custom">
                <i class="fas fa-sign-out-alt"></i> <span>Logout</span>
            </a>
        @else
            <a href="{{ url('/login') }}" class="nav-link-custom">
                <i class="fas fa-sign-in-alt"></i> <span>Login</span>
            </a>
        @endauth
    </div>
</aside>
