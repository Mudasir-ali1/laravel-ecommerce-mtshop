<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Bag | MT E-Commerce</title>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- Shop Premium CSS -->
    <link href="{{ asset('css/shop-premium.css') }}" rel="stylesheet">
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
            <a href="{{ url('/Allproducts') }}" class="btn btn-outline-dark rounded-pill px-4 fw-bold small d-none d-md-block">
                Continue Shopping
            </a>
        </div>
    </div>
</nav>

<div style="height: 100px;"></div>

{{-- AJAX message box --}}
<div class="container">
    <div id="cartMessage" style="display:none;" class="alert border-0 shadow-sm animate-fade" style="border-radius: 16px;"></div>
</div>

<main class="py-5">
    <div class="container animate-fade-up">
        <h1 class="fw-800 mb-5" style="letter-spacing: -1px;">Your Shopping Bag</h1>

        @php $cart = session('cart', []); @endphp

        @if(count($cart) > 0)
            <div class="row g-5">
                <!-- Cart Items -->
                <div class="col-lg-8">
                    <div class="d-flex flex-column gap-4" id="cart-items-wrapper">
                        @foreach($cart as $key => $item)
                            <div class="product-card-premium flex-row align-items-center p-4 h-auto animate-fade-up cart-item-row" 
                                id="cart-row-{{ $key }}"
                                style="animation-delay: {{ $loop->index * 0.1 }}s;">
                                <div class="bg-light rounded-4 p-3 d-flex align-items-center justify-content-center" style="width: 120px; height: 120px; flex-shrink: 0;">
                                    <img src="{{ asset('storage/' . $item['image']) }}" class="img-fluid rounded-3" style="max-height: 100%;" alt="{{ $item['title'] }}">
                                </div>
                                <div class="ms-4 flex-grow-1">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div>
                                            <h4 class="fw-800 mb-1">{{ $item['title'] }}</h4>
                                            <div class="h5 fw-bold text-primary mb-3">${{ number_format($item['price'], 2) }}</div>
                                        </div>
                                        {{-- Delete Button --}}
                                        <button type="button"
                                            class="btn btn-light rounded-circle text-danger hover-lift btn-cart-delete"
                                            style="width: 40px; height: 40px;"
                                            data-key="{{ $key }}"
                                            data-url="{{ route('cart.delete', $key) }}">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </div>
                                    
                                    <div class="d-flex align-items-center gap-4">
                                        {{-- Update Form --}}
                                       <form class="d-flex align-items-center gap-2 form-cart-update"
                                        data-key="{{ $key }}"
                                        data-url="{{ route('cart.update', $key) }}">
                                        @csrf
                                        @method('PUT') <div class="d-flex align-items-center bg-light rounded-pill px-3 py-1 border">
                                            <span class="text-muted small fw-bold me-2">QTY:</span>
                                            <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="1" class="border-0 bg-transparent fw-bold" style="width: 50px; outline: none;">
                                        </div>
                                        <button type="submit" class="btn btn-primary btn-sm rounded-pill px-3 fw-bold">Update</button>
                                    </form>
                                            <div class="ms-auto text-end">
                                            <div class="small text-muted fw-bold">SUBTOTAL</div>
                                            <div class="fw-800 text-dark item-subtotal" id="subtotal-{{ $key }}">${{ number_format($item['total'], 2) }}</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Order Summary -->
                <div class="col-lg-4">
                    <div class="product-card-premium p-4 h-auto shadow-lg border-0 bg-white sticky-top" style="top: 100px;">
                        <h3 class="fw-800 mb-4">Summary</h3>
                        
                        <div class="d-flex justify-content-between mb-3">
                            <span class="text-muted fw-bold small">SUBTOTAL</span>
                            <span class="fw-800" id="cart-total">${{ number_format(array_sum(array_column($cart, 'total')), 2) }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-4">
                            <span class="text-muted fw-bold small">SHIPPING</span>
                            <span class="text-success fw-800 small">FREE</span>
                        </div>
                        
                        <hr class="opacity-10 mb-4">
                        
                        <div class="d-flex justify-content-between mb-5">
                            <span class="h4 fw-800">Total</span>
                            <span class="h4 fw-800 text-primary" id="cart-grand-total">${{ number_format(array_sum(array_column($cart, 'total')), 2) }}</span>
                        </div>
                        
                        <form action="{{ route('order.confirm') }}" method="POST">
                            @csrf
                            <button type="submit" class="btn-add-cart-premium py-3 fs-5" onclick="return confirm('Proceed to secure payment?')">
                                Secure Checkout <i class="fas fa-shield-check ms-2"></i>
                            </button>
                        </form>
                        
                        <div class="text-center mt-4">
                            <a href="{{ url('/Allproducts') }}" class="text-decoration-none text-muted small fw-bold hover-lift d-inline-block">
                                <i class="fas fa-arrow-left me-2"></i> Continue Exploring
                            </a>
                        </div>
                    </div>
                    
                    <div class="mt-4 p-4 rounded-4 bg-white border border-dashed border-2 text-center">
                        <i class="fas fa-truck text-primary mb-2"></i>
                        <div class="fw-bold small">Complimentary Express Delivery</div>
                        <p class="text-muted small mb-0">Arrives in 2-3 business days.</p>
                    </div>
                </div>
            </div>
        @else
            <div class="text-center py-5 animate-fade" id="empty-cart-msg">
                <div class="py-5">
                    <div class="bg-white rounded-circle shadow-sm d-inline-flex align-items-center justify-content-center mb-4" style="width: 120px; height: 120px;">
                        <i class="fas fa-shopping-bag fa-3x text-muted opacity-25"></i>
                    </div>
                    <h2 class="fw-800">Your bag is empty</h2>
                    <p class="text-muted mb-5">Discover our latest collection and find something you love.</p>
                    <a href="{{ url('/Allproducts') }}" class="btn btn-primary rounded-pill px-5 py-3 fw-bold shadow-lg">
                        Start Shopping
                    </a>
                </div>
            </div>
        @endif
    </div>
</main>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Message show karne ka function
    function showMessage(message, type) {
        $('#cartMessage')
            .removeClass('alert-success alert-danger')
            .addClass(type === 'success' ? 'alert-success' : 'alert-danger')
            .html('<i class="fas fa-' + (type === 'success' ? 'check' : 'times') + '-circle me-2"></i> ' + message)
            .show();

        setTimeout(function() {
            $('#cartMessage').fadeOut(300);
        }, 2500);
    }

    // ======= QUANTITY UPDATE =======
    $(document).on('submit', '.form-cart-update', function(e) {
        e.preventDefault();

        var form = $(this);
        var key = form.data('key');
        var url = form.data('url');
        var quantity = form.find('input[name="quantity"]').val();
        var btn = form.find('button[type="submit"]');

        btn.html('<i class="fas fa-spinner fa-spin"></i>').prop('disabled', true);

        $.ajax({
            url: url,
            type: 'POST',
            data: {
                _method: 'PUT',
                _token: '{{ csrf_token() }}',
                quantity: quantity
            },
            success: function(response) {
                if (response.success) {
                    // Subtotal update karo
                    $('#subtotal-' + key).text('$' + response.item_total);
                    // Grand total update karo
                    $('#cart-total').text('$' + response.cart_total);
                    $('#cart-grand-total').text('$' + response.cart_total);

                    showMessage(response.message, 'success');
                }
                btn.html('Update').prop('disabled', false);
            },
            error: function(xhr) {
                var msg = 'Something went wrong.';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    msg = xhr.responseJSON.message;
                }
                showMessage(msg, 'error');
                btn.html('Update').prop('disabled', false);
            }
        });
    });

    
  // ======= ITEM DELETE =======
    $(document).on('click', '.btn-cart-delete', function(e) {
        e.preventDefault();
        
        if (!confirm('Remove this item?')) return;

        var btn = $(this).closest('.btn-cart-delete'); 
        var url = btn.data('url');
        
        // ID dhoondne ke bajaye direct poori card row ka element pakrein
        var rowElement = btn.closest('.cart-item-row'); 

        // Spinner state active karein
        btn.html('<i class="fas fa-spinner fa-spin"></i>').prop('disabled', true);

        $.ajax({
            url: url,
            type: 'POST',
            data: {
                _method: 'DELETE',
                _token: '{{ csrf_token() }}'
            },
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    // Row ko smoothly screen se gayab karo
                    rowElement.fadeOut(400, function() {
                        $(this).remove();

                        // Cart totals update karo
                        $('#cart-total').text('$' + response.cart_total);
                        $('#cart-grand-total').text('$' + response.cart_total);

                        // Navbar badge count update karo
                        var badge = $('.navbar-shop .badge');
                        if (badge.length) {
                            var count = parseInt(badge.text().trim());
                            if (count > 1) {
                                badge.text(count - 1);
                            } else {
                                badge.remove();
                            }
                        }

                        // Agar cart khali ho gaya to reload karke "Your bag is empty" screen dikhao
                        if (response.cart_empty) {
                            location.reload();
                        }
                    });

                    showMessage(response.message, 'success');
                }
            },
            error: function(xhr) {
                var msg = 'Something went wrong.';
                console.log(xhr.responseText);
                location.reload();
            }
        });
    });
</script>
</body>
</html>