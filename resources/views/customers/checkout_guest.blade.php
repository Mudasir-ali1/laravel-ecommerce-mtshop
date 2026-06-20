<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Secure Checkout | MT E-Commerce</title>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- Shop Premium CSS -->
    <link href="{{ asset('css/shop-premium.css') }}" rel="stylesheet">

    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body class="bg-light">

<!-- Premium Shop Navbar -->
<nav class="navbar navbar-expand-lg navbar-shop fixed-top w-100 scrolled shadow-sm" id="mainNavbar">
    <div class="container">
        <a class="navbar-brand fw-bold fs-3" href="{{ url('/Allproducts') }}" style="letter-spacing: -1px; color: var(--p-text-main);">
            <i class="fas fa-shopping-bag text-primary me-2"></i>MT SHOP
        </a>
        
        <div class="ms-auto d-flex align-items-center gap-3">
            <a class="nav-link nav-link-shop position-relative" href="{{ route('products-cart.view') }}">
                <i class="fas fa-shopping-cart fs-5 text-primary"></i>
                @php $cartCount = count(session('cart', [])); @endphp
                @if($cartCount > 0)
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-primary animate-scale" style="font-size: 0.65rem; padding: 0.35em 0.65em;">
                        {{ $cartCount }}
                    </span>
                @endif
            </a>
            <div class="p-2 bg-primary bg-opacity-10 text-primary rounded-circle d-none d-md-block"><i class="fas fa-shield-halved"></i></div>
        </div>
    </div>
</nav>

<div style="height: 100px;"></div>

<main class="py-5">
    <div class="container animate-fade-up">
        <div class="row g-5">
            <!-- Details Form -->
            <div class="col-lg-7">
                <div class="product-card-premium p-5 h-auto shadow-lg border-0 bg-white">
                    <div class="mb-4">
                        <a href="{{ route('products-cart.view') }}" class="text-decoration-none text-muted small fw-bold hover-lift d-inline-block">
                            <i class="fas fa-arrow-left me-1"></i> BACK TO SHOPPING BAG
                        </a>
                    </div>
                    <div class="d-flex align-items-center gap-3 mb-5">
                        <div class="p-3 bg-light rounded-circle"><i class="fas fa-address-card text-primary fa-lg"></i></div>
                        <div>
                            <h2 class="fw-800 mb-0">Delivery Details</h2>
                            <p class="text-muted small mb-0">Provide your Delivery information for confirmation.</p>
                        </div>
                    </div>

                    <form id="checkout-form" action="{{ route('order.guest.confirm') }}" method="POST">
                        @csrf
                        <div class="row g-4">
                            <div class="col-md-12">
                                <label class="text-muted small fw-800 text-uppercase mb-2 d-block">Full Name</label>
                                <input type="text" name="name" class="form-control border-2 bg-light p-3" 
                                       style="border-radius: 14px;" placeholder="e.g. John Doe" required>
                            </div>
                            <div class="col-md-6">
                                <label class="text-muted small fw-800 text-uppercase mb-2 d-block"> EMail Address</label>
                                <input type="email" name="email" class="form-control border-2 bg-light p-3" 
                                       style="border-radius: 14px;" placeholder="name@example.com" required>
                            </div>
                            <div class="col-md-6">
                                <label class="text-muted small fw-800 text-uppercase mb-2 d-block">Contact</label>
                                <input type="text" name="phone" class="form-control border-2 bg-light p-3" 
                                       style="border-radius: 14px;" placeholder="+92 (300) 000-000" required>
                            </div>
                            <div class="col-md-12">
                                <label class="text-muted small fw-800 text-uppercase mb-2 d-block"> Resdential Address</label>
                                <textarea name="address" rows="3" class="form-control border-2 bg-light p-3" 
                                          style="border-radius: 14px;" placeholder="Enter complete physical address..." required></textarea>
                            </div>
                            <div class="col-md-12">
                                <label class="text-muted small fw-800 text-uppercase mb-2 d-block">City / Region</label>
                                <input type="text" name="city" class="form-control border-2 bg-light p-3" 
                                       style="border-radius: 14px;" placeholder="e.g. New York" required>
                            </div>
                            
                            <div class="col-12 mt-5">
                                <button type="submit" class="btn-add-cart-premium py-3 fs-5">
                                    Confirm Order <i class="fas fa-check-double ms-2"></i>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Summary -->
            <div class="col-lg-5">
                <div class="product-card-premium p-4 h-auto shadow-sm border-0 bg-white">
                    <h4 class="fw-800 mb-4">Summary</h4>
                    
                    @php $total = 0; @endphp
                    @if(session('cart') && count(session('cart')) > 0)
                        <div class="d-flex flex-column gap-3 mb-4">
                            @foreach(session('cart') as $index => $item)
                                @php
                                    $subtotal = (float)$item['price'] * (int)$item['quantity'];
                                    $total += $subtotal;
                                @endphp
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="bg-light rounded-3 p-1" style="width: 48px; height: 48px; display: flex; align-items: center; justify-content: center;">
                                            <img src="{{ asset('storage/' . $item['image']) }}" class="img-fluid rounded-2" style="max-height: 100%;" alt="">
                                        </div>
                                        <div>
                                            <div class="fw-bold small text-dark">{{ $item['title'] }}</div>
                                            <div class="text-muted small">QTY: {{ $item['quantity'] }}</div>
                                        </div>
                                    </div>
                                    <div class="fw-bold text-dark small">${{ number_format($subtotal, 2) }}</div>
                                </div>
                            @endforeach
                        </div>
                        
                        <hr class="opacity-10 mb-4">
                        
                        <div class="d-flex justify-content-between mb-4">
                            <span class="h4 fw-800">Total Valuation</span>
                            <span class="h4 fw-800 text-primary">${{ number_format($total, 2) }}</span>
                        </div>
                        
                        <div class="p-3 rounded-4 bg-light small text-muted">
                            <i class="fas fa-info-circle me-2"></i> Prices include all applicable system taxes and complimentary delivery.
                        </div>
                    @else
                        <div class="text-center py-4">
                            <p class="text-muted mb-0">Manifest empty. No assets found.</p>
                        </div>
                    @endif
                </div>
                
                <div class="mt-4 text-center">
                    <a href="{{ route('products-cart.view') }}" class="text-decoration-none text-muted small fw-bold hover-lift d-inline-block">
                        <i class="fas fa-arrow-left me-2"></i> Modify Shopping Bag
                    </a>
                </div>
            </div>
        </div>
    </div>
</main>

        <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
        <script>
        $.ajaxSetup({
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
        });

        $('#checkout-form').on('submit', function(e){
            e.preventDefault();

            var btn = $(this).find('button[type="submit"]');
            btn.html('<i class="fas fa-spinner fa-spin me-2"></i> Processing...').prop('disabled', true);

            $.ajax({
                url: "{{ route('order.guest.confirm') }}",
                type: 'POST',
                data: $(this).serialize(),
                success: function(response){
                    window.location.href = response.redirect;
                },
                error: function(xhr){
                    var errorMsg = 'Something went wrong!';

                    if(xhr.status === 422 && xhr.responseJSON.errors){
                        errorMsg = Object.values(xhr.responseJSON.errors).flat().join('<br>');
                    }

                    // Error message show karo
                    if($('#error-box').length === 0){
                        $('.product-card-premium').prepend('<div id="error-box" class="alert alert-danger mb-4 rounded-3"></div>');
                    }
                    $('#error-box').html(errorMsg).fadeIn(300);
                    $('html, body').animate({ scrollTop: 0 }, 400);

                    btn.html('Confirm Order <i class="fas fa-check-double ms-2"></i>').prop('disabled', false);
                }
            });
        });

</script>
</body>
</html>
