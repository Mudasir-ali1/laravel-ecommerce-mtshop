<!-- Sidebar -->
<aside class="seller-sidebar animate-fade">
    <div class="sidebar-logo mb-5">
        <h3 class="fw-800 mb-0" style="letter-spacing: -1.5px; color: var(--p-text-main);">
            <i class="fas fa-layer-group text-primary me-2"></i>SELLER<span class="text-primary"></span>
        </h3>
    </div>

    <nav class="d-flex flex-column gap-1">
        <a href="{{ route('user.dashboard') }}" class="seller-link-premium {{ request()->routeIs('user.dashboard') ? 'active' : '' }}">
            <i class="fas fa-home-alt"></i> Dashboard
        </a>
        <a href="{{ route('product.view') }}" class="seller-link-premium {{ request()->routeIs('product.view') ? 'active' : '' }}">
            <i class="fas fa-boxes-stacked"></i> Our Products
        </a>
        <a href="{{ route('product.add') }}" class="seller-link-premium {{ request()->routeIs('product.add') ? 'active' : '' }}">
            <i class="fas fa-circle-plus"></i> Add Products
        </a>

       <aside class="seller-sidebar animate-fade">
    <div class="sidebar-logo mb-5">
        <h3 class="fw-800 mb-0" style="letter-spacing: -1.5px; color: var(--p-text-main);">
            <i class="fas fa-layer-group text-primary me-2"></i>SELLER<span class="text-primary"></span>
        </h3>
    </div>

    <nav class="d-flex flex-column gap-1">
        <a href="{{ route('user.dashboard') }}" class="seller-link-premium {{ request()->routeIs('user.dashboard') ? 'active' : '' }}">
            <i class="fas fa-home-alt"></i> Dashboard
        </a>
        <a href="{{ route('product.view') }}" class="seller-link-premium {{ request()->routeIs('product.view') ? 'active' : '' }}">
            <i class="fas fa-boxes-stacked"></i> Our Products
        </a>
        <a href="{{ route('product.add') }}" class="seller-link-premium {{ request()->routeIs('product.add') ? 'active' : '' }}">
            <i class="fas fa-circle-plus"></i> Add Products
        </a>

        @php
            $unreadOrders = \App\Models\SellerNotification::where('seller_id', auth()->id())
                            ->where('is_confirmed', 0)
                            ->count();
        @endphp

        <a href="{{ route('seller.orders') }}" class="seller-link-premium d-flex align-items-center justify-content-between {{ request()->routeIs('seller.orders') ? 'active' : '' }}">
            <div>
                <i class="fas fa-shopping-bag"></i> My Orders
            </div>
            @if($unreadOrders > 0)
                <span class="badge bg-danger text-white rounded-circle px-2 py-1 small" style="font-size: 0.75rem;">
                    {{ $unreadOrders }}
                </span>
            @endif
        </a>
        <div class="mt-5 pt-4 border-top">
            <h6 class="text-muted small fw-800 px-3 mb-3 text-uppercase">Account Settings</h6>
            <a href="{{ route('change_pass') }}" class="seller-link-premium {{ request()->routeIs('change_pass') ? 'active' : '' }}">
                <i class="fas fa-shield-halved"></i> Privacy & Security
            </a>
            <form action="{{ route('logout') }}" method="POST" class="m-0">
                @csrf
                <button type="submit" class="seller-link-premium w-100 border-0 bg-transparent text-start">
                    <i class="fas fa-arrow-right-from-bracket text-danger"></i> Sign Out
                </button>
            </form>
        </div>
    </nav>
</aside>
        <div class="mt-5 pt-4 border-top">
            <h6 class="text-muted small fw-800 px-3 mb-3 text-uppercase">Account Settings</h6>
            <a href="{{ route('change_pass') }}" class="seller-link-premium {{ request()->routeIs('change_pass') ? 'active' : '' }}">
                <i class="fas fa-shield-halved"></i> Privacy & Security
            </a>
            <form action="{{ route('logout') }}" method="POST" class="m-0">
                @csrf
                <button type="submit" class="seller-link-premium w-100 border-0 bg-transparent text-start">
                    <i class="fas fa-arrow-right-from-bracket text-danger"></i> Sign Out
                </button>
            </form>
        </div>
    </nav>
</aside>
