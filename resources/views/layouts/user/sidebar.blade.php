<!-- Premium Sidebar -->
<div id="sidebar" class="sidebar">
    <div class="px-4 py-4 mb-2">
        <h5 class="fw-bold mb-0 text-white opacity-75 small text-uppercase tracking-wider">Main Menu</h5>
    </div>
    
    <a href="{{ url('/user/dashboard') }}" class="{{ request()->is('user/dashboard') ? 'active' : '' }}">
        <i class="fas fa-th-large"></i> Dashboard
    </a>
    <a href="{{ url('/products') }}" class="{{ request()->is('products') ? 'active' : '' }}">
        <i class="fas fa-boxes"></i> My Products
    </a>
    <a href="{{ url('/add-products') }}" class="{{ request()->is('add-products') ? 'active' : '' }}">
        <i class="fas fa-plus-circle"></i> Add Products
    </a>
  
    <div class="px-4 py-4 mt-4">
        <h5 class="fw-bold mb-0 text-white opacity-75 small text-uppercase tracking-wider">Settings</h5>
    </div>

    <a href="{{ route('change_pass') }}" class="{{ request()->is('change-pass') ? 'active' : '' }}">
        <i class="fas fa-shield-alt"></i> Security
    </a>

    <form id="logout-form-sidebar" action="{{ route('logout') }}" method="POST" style="display: none;">
        @csrf
    </form>

    <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form-sidebar').submit();" class="text-danger-hover">
        <i class="fas fa-sign-out-alt"></i> Logout
    </a>
</div>

<style>
.text-danger-hover:hover {
    color: #ef4444 !important;
    background: rgba(239, 68, 68, 0.1) !important;
}
</style>
