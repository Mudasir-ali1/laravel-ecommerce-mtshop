<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Confirmed | MT E-Commerce</title>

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

<main class="min-vh-100 d-flex align-items-center py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6">
                <div class="product-card-premium p-5 text-center shadow-lg border-0 bg-white animate-scale">
                    <div class="mb-4">
                        <div class="bg-success bg-opacity-10 text-success rounded-circle d-inline-flex align-items-center justify-content-center animate-scale" 
                             style="width: 120px; height: 120px; animation-delay: 0.2s;">
                            <i class="fas fa-check-circle fa-4x"></i>
                        </div>
                    </div>
                    
                    <h1 class="fw-800 mb-3" style="letter-spacing: -1.5px;">Order Dispatched!</h1>
                    <p class="text-muted lead mb-5">🎉 Protocol successful. Your order has been registered in our central system and a confirmation dispatch has been sent to your mail.</p>
                    
                    <div class="row g-3 mb-5">
                        <div class="col-6">
                            <div class="p-3 bg-light rounded-4 text-start">
                                <div class="text-muted small fw-800 text-uppercase mb-1">Status</div>
                                <div class="fw-bold text-success">Confirmed</div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="p-3 bg-light rounded-4 text-start">
                                <div class="text-muted small fw-800 text-uppercase mb-1">Logistics</div>
                                <div class="fw-bold text-primary">Priority Express</div>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex flex-column gap-3">
                        <a href="{{ route('products.index') }}" class="btn-add-cart-premium py-3 fs-5">
                            <i class="fas fa-shopping-bag me-2"></i> Continue Shopping
                        </a>
                        <a href="{{ route('user.dashboard') }}" class="btn btn-white border rounded-pill py-3 fw-800 text-muted shadow-sm hover-lift">
                            Go to Dashboard
                        </a>
                    </div>

                    <hr class="my-5 opacity-10">

                    <p class="text-muted small fw-bold mb-0">
                        Thank you for choosing <span class="text-primary">MT E-Commerce</span>.  
                        Quality is our primary protocol.
                    </p>
                </div>
            </div>
        </div>
    </div>
</main>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
