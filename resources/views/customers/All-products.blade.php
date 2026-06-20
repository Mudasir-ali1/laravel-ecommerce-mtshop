<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Premium Shop | MT E-Commerce</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="{{ asset('css/shop-premium.css') }}" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-shop fixed-top w-100" id="mainNavbar">
    <div class="container-fluid px-lg-5">
        <a class="navbar-brand fw-bold fs-3" href="{{ url('/Allproducts') }}" style="letter-spacing: -1px; color: var(--p-text-main);">
            <img src="{{ asset('logo/logo.jpg') }}" style="height: 50px; width: auto; margin-right: px;">
        </i>MT SHOP
        </a>
        
        
        <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-center gap-2">
                <li class="nav-item">
                    <a class="nav-link nav-link-shop" href="{{ url('/Allproducts') }}">Explore</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link nav-link-shop position-relative" href="{{ route('products-cart.view') }}">
                        <i class="fas fa-shopping-cart me-1"></i> Cart
                        @php $cartCount = count(session('cart', [])); @endphp
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-primary animate-scale cart-badge-count" style="font-size: 0.65rem; padding: 0.35em 0.65em; {{ $cartCount > 0 ? '' : 'display: none;' }}">
                            {{ $cartCount }}
                        </span>
                    </a>
                </li>
                @if (Auth::check())
                    <li class="nav-item ms-lg-3">
                        <a class="btn btn-dark rounded-pill px-4 fw-bold" href="{{ Auth::user()->role == 'admin' ? route('admin.dashboard') : route('user.dashboard') }}">
                            Dashboard
                        </a>
                    </li>
                @else
                    <li class="nav-item ms-lg-3">
                        <a class="btn btn-primary rounded-pill px-4 fw-bold" href="{{ route('user.login') }}">
                            Sign In
                        </a>
                    </li>
                @endif
            </ul>
        </div>
    </div>
</nav>

<div id="cart-message" class="position-fixed top-50 start-50 translate-middle p-4" style="z-index: 2000; display: none; border-radius: 12px; font-size: 16px; font-weight: bold; min-width: 300px; text-align: center;"></div>

<section class="shop-hero animate-fade">
    <div class="container text-center py-5 mt-4">
        <h1 class="display-3 fw-800 mb-3 animate-fade-up" style="letter-spacing: -2px;">Discover Premium Quality</h1>
        <p class="lead text-muted mb-5 animate-fade-up" style="animation-delay: 0.1s;">Browse our curated collection of high-end products for your lifestyle.</p>
        
        <div class="row justify-content-center animate-fade-up" style="animation-delay: 0.2s;">
            <div class="col-lg-6">
                <form action="{{ url('/Allproducts') }}" method="GET">
                    <div class="search-box-premium">
                        <input type="text" name="search" class="search-input-premium" 
                               placeholder="Search products, brands, categories..." value="{{ request('search') }}">
                        <button type="submit" class="search-btn-premium">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container-fluid px-lg-5">
        <div class="d-flex justify-content-between align-items-end mb-5 animate-fade-up">
            <div>
                <h2 class="fw-bold fs-1 mb-0">Our Collection</h2>
                <p class="text-muted mb-0">Showing {{ $products->count() }} unique items</p>
            </div>
            <div class="dropdown">
                <button class="btn btn-light rounded-pill border-0 px-4 py-2 fw-semibold" type="button" data-bs-toggle="dropdown">
                    Sort By <i class="fas fa-chevron-down ms-2 small"></i>
                </button>
                <ul class="dropdown-menu border-0 shadow-lg p-2 rounded-4 mt-2">
                    <li><a class="dropdown-item rounded-3" href="#">Newest First</a></li>
                    <li><a class="dropdown-item rounded-3" href="#">Price: Low to High</a></li>
                    <li><a class="dropdown-item rounded-3" href="#">Price: High to Low</a></li>
                </ul>
            </div>
        </div>

        <div class="row g-4">
            @forelse ($products as $item)
                <div class="col-xl-2 col-lg-3 col-md-4 col-sm-6 animate-scale" style="animation-delay: {{ $loop->index * 0.05 }}s;">
                     
                    <div class="product-card-premium">
                        <div class="product-img-wrapper" data-bs-toggle="modal" data-bs-target="#productModal{{ $item->id }}" style="cursor: pointer;">
                            <img src="{{ $item->product_image ? asset('storage/'.$item->product_image) : 'https://via.placeholder.com/400x400?text=Premium+Product' }}" 
                                 class="product-img-premium" alt="{{ $item->name }}">
                            <div class="product-badge">NEW ARRIVAL</div>
                        </div>
                        <div class="product-info-premium">
                            <h3 class="product-title-premium" data-bs-toggle="modal" data-bs-target="#productModal{{ $item->id }}" style="cursor: pointer;">{{ $item->name }}</h3>
                            <div class="d-flex justify-content-between align-items-center mt-auto pt-3">
                                <div class="product-price-premium">${{ number_format($item->price, 2) }}</div>
                                <div class="text-muted small fw-bold">
                                    <i class="fas fa-star text-warning me-1"></i> 4.9
                                </div>
                            </div>
                            
                            <form action="{{ route('products-cart.store') }}" method="POST" class="d-inline w-100 ajax-cart-form">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $item->id }}">
                                <input type="hidden" name="product_name" value="{{ $item->name }}">
                                <input type="hidden" name="product_price" value="{{ $item->price }}">
                                <input type="hidden" name="product_image" value="{{ $item->product_image ?? 'default' }}">
                                <input type="hidden" name="quantity" value="1">
                                
                                <button type="submit" class="btn-add-cart-premium w-100 border-0">
                                    <i class="fas fa-shopping-cart"></i> Add to Cart
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                {{-- popup show kr rha  --}}
                <div class="modal fade right-side-drawer" id="productModal{{ $item->id }}" tabindex="-1" aria-hidden="true" style="color: #000; text-align: left;">
                    <div class="modal-dialog modal-dialog-scrollable" style="margin-right: 0; margin-top: 0; margin-bottom: 0; height: 100vh; max-width: 450px;">
                        <div class="modal-content" style="height: 100vh; border-radius: 0; border: none;">
                            
                            <div class="modal-header border-bottom p-3">
                                <h5 class="modal-title fw-bold">Product Details</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            
                            <div class="modal-body p-4 d-flex flex-column h-100">
                                <div class="text-center mb-4">
                                    <img src="{{ $item->product_image ? asset('storage/'.$item->product_image) : 'https://via.placeholder.com/400x400?text=Premium+Product' }}" 
                                         class="img-fluid rounded-3" style="max-height: 280px; object-fit: cover; width: 100%; box-shadow: 0 4px 12px rgba(0,0,0,0.05);">
                                </div>
                                
                                <span class="badge bg-dark align-self-start mb-2">NEW ARRIVAL</span>
                                <h3 class="fw-bold mb-1" style="font-size: 1.5rem; color: #222;">{{ $item->name }}</h3>
                                <h4 class="text-success fw-bold mb-4">${{ number_format($item->price, 2) }}</h4>
                                
                                <div class="mb-4 flex-grow-1">
                                    <h6 class="fw-bold text-uppercase text-muted small mb-2">Description</h6>
                                    <p class="text-muted" style="line-height: 1.6; font-size: 0.95rem;">
                                        {{ $item->description ?? 'No description available for this premium product.' }}
                                    </p>
                                </div>
                                
                                <div class="mt-auto pt-3 border-top">
                                    <form action="{{ route('products-cart.store') }}" method="POST" class="ajax-cart-form">
                                        @csrf
                                        <input type="hidden" name="product_id" value="{{ $item->id }}">
                                        <input type="hidden" name="product_name" value="{{ $item->name }}">
                                        <input type="hidden" name="product_price" value="{{ $item->price }}">
                                        <input type="hidden" name="product_image" value="{{ $item->product_image ?? 'default' }}">
                                        
                                        <div class="d-flex align-items-center justify-content-between mb-3">
                                            <label for="quantity" class="fw-bold small text-uppercase text-muted">Select Quantity:</label>
                                            <input type="number" name="quantity" value="1" min="1" class="form-control text-center" style="width: 80px; border-radius: 8px; height: 40px;">
                                        </div>
                                        
                                        <button type="submit" class="btn btn-dark w-100 py-3 fw-bold text-uppercase tracking-wide" style="border-radius: 8px; font-size: 0.95rem;">
                                            <i class="fas fa-shopping-cart me-2"></i> Add to Cart
                                        </button>
                                    </form>
                                </div>
                            </div>
                            
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-5 animate-fade">
                    <div class="py-5">
                        <i class="fas fa-search fa-4x text-muted mb-4 opacity-25"></i>
                        <h3 class="fw-bold">No products found</h3>
                        <p class="text-muted">We couldn't find anything matching your search. Try different keywords.</p>
                        <a href="{{ url('/Allproducts') }}" class="btn btn-primary rounded-pill px-5 py-3 fw-bold mt-3">
                            Show All Products
                        </a>
                    </div>
                </div>
            @endforelse
        </div>
    </div>
</section>

<footer class="py-5 bg-white border-top mt-5">
    <div class="container-fluid px-lg-5">
        <div class="row g-5">
            <div class="col-lg-4">
                <h4 class="fw-bold mb-4">MT SHOP</h4>
                <p class="text-muted mb-4 leading-relaxed">The ultimate destination for premium quality products. We curate the best items to enhance your lifestyle and provide an exceptional shopping experience.</p>
                <div class="d-flex gap-3">
                    <a href="#" class="btn btn-light rounded-circle p-0" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" class="btn btn-light rounded-circle p-0" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;"><i class="fab fa-instagram"></i></a>
                    <a href="#" class="btn btn-light rounded-circle p-0" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;"><i class="fab fa-twitter"></i></a>
                </div>
            </div>
            <div class="col-lg-2 ms-auto">
                <h6 class="fw-bold mb-4">Quick Links</h6>
                <ul class="list-unstyled d-flex flex-column gap-3 text-muted">
                    <li><a href="#" class="text-decoration-none text-muted">About Us</a></li>
                    <li><a href="#" class="text-decoration-none text-muted">Shop</a></li>
                    <li><a href="#" class="text-decoration-none text-muted">Contact</a></li>
                    <li><a href="#" class="text-decoration-none text-muted">FAQ</a></li>
                </ul>
            </div>
            <div class="col-lg-2">
                <h6 class="fw-bold mb-4">Support</h6>
                <ul class="list-unstyled d-flex flex-column gap-3 text-muted">
                    <li><a href="#" class="text-decoration-none text-muted">Terms of Service</a></li>
                    <li><a href="#" class="text-decoration-none text-muted">Privacy Policy</a></li>
                    <li><a href="#" class="text-decoration-none text-muted">Shipping</a></li>
                    <li><a href="#" class="text-decoration-none text-muted">Returns</a></li>
                </ul>
            </div>
            <div class="col-lg-3">
                <h6 class="fw-bold mb-4">Subscribe to Newsletter</h6>
                <div class="input-group">
                    <input type="text" class="form-control border-0 bg-light p-3" style="border-radius: 12px 0 0 12px;" placeholder="Email address">
                    <button class="btn btn-primary px-4" style="border-radius: 0 12px 12px 0;">Join</button>
                </div>
            </div>
        </div>
        <hr class="my-5 opacity-25">
        <div class="text-center text-muted small">
            &copy; {{ date('Y') }} MT E-Commerce. Built with Passion for Excellence.
        </div>
    </div>
</footer>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        var csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
        if (csrfToken && window.$ && window.$.ajaxSetup) {
            $.ajaxSetup({
                headers: {'X-CSRF-TOKEN': csrfToken}
            });
        }

        function showCartMessage(message, type) {
            var box = $('#cart-message');
            box.removeClass('alert alert-success alert-danger');
            box.addClass(type === 'error' ? 'alert alert-danger' : 'alert alert-success');
            box.text(message).fadeIn(200);
            setTimeout(function() {
                box.fadeOut(200);
            }, 2500);
        }

        // Dono forms par generic submit handler attach kar diya (.ajax-cart-form)
        // Is se form click hone par page reload nahi hoga aur background me sahi data submit hoga
        $(document).on('submit', '.ajax-cart-form', function(e) {
            e.preventDefault();
            
            var form = $(this);
            var url = form.attr('action');
            var formData = form.serialize();

            $.ajax({
                url: url,
                type: 'POST',
                data: formData,
                success: function(response) {
                    if (response && response.count !== undefined) {
                        // Cart badge ko select karne ke liye uniform class use ki
                        var badge = $('.cart-badge-count');
                        if (badge.length) {
                            badge.text(response.count).show();
                        }
                        showCartMessage(response.message || 'Product added to cart.', 'success');
                    } else {
                        location.reload();
                    }
                },
                error: function(xhr) {
                    var errorMessage = 'Unable to add product to cart.';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        errorMessage = xhr.responseJSON.message;
                    }
                    showCartMessage(errorMessage, 'error');
                }
            });
        });

        window.addEventListener('scroll', function() {
            const navbar = document.getElementById('mainNavbar');
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });
    });
</script>

</body>
</html>