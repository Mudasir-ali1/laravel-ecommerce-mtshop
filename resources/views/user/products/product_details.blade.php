@extends('layouts.user')

@section('title', 'Asset Details | Seller PRO')
@section('header_title')
<a href="{{ route('product.view') }}" class="text-decoration-none text-muted small fw-bold">
    <i class="fas fa-arrow-left me-1"></i> BACK TO INVENTORY
</a>
@endsection

@section('content')
    <div class="container-fluid animate-fade-up pt-4">
        
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="seller-card border-0 shadow-lg p-0 overflow-hidden">
                    <div class="row g-0">
                        <div class="col-md-5 bg-light p-5 d-flex align-items-center justify-content-center border-end">
                            <img src="{{ $product->product_image ? asset('storage/'.$product->product_image) : 'https://via.placeholder.com/500' }}" 
                                 class="img-fluid rounded-4 shadow-sm animate-scale" style="max-height: 400px; object-fit: contain;" alt="Product">
                        </div>
                        <div class="col-md-7 p-5">
                            <div class="d-flex justify-content-between align-items-start mb-4">
                                <div>
                                    <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3 py-2 fw-bold small text-uppercase mb-3 d-inline-block">Product Record #{{ $product->id }}</span>
                                    <h1 class="fw-800 text-dark mb-0" style="letter-spacing: -1px;">{{ $product->name }}</h1>
                                </div>
                                <div class="text-end">
                                    <div class="h2 fw-800 text-primary mb-0">${{ number_format($product->price, 2) }}</div>
                                    <small class="text-muted fw-bold">MARKET VALUE</small>
                                </div>
                            </div>

                            <hr class="my-4 opacity-50">

                            <div class="mb-5">
                                <h6 class="text-muted small fw-800 text-uppercase mb-3">Asset Definition</h6>
                                <p class="text-dark leading-relaxed fs-5 fw-500">{{ $product->description }}</p>
                            </div>

                            <div class="row g-4 mb-5">
                                <div class="col-6">
                                    <div class="p-4 bg-light rounded-4">
                                        <div class="text-muted small fw-800 text-uppercase mb-1">Listed Since</div>
                                        <div class="fw-bold text-dark">{{ $product->created_at->format('d M, Y') }}</div>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="p-4 bg-light rounded-4">
                                        <div class="text-muted small fw-800 text-uppercase mb-1">Listing Visibility</div>
                                        <div class="fw-bold text-success"><i class="fas fa-globe me-1"></i> Public Active</div>
                                    </div>
                                </div>
                            </div>

                            <div class="p-4 rounded-4 bg-primary bg-opacity-5 border border-primary border-opacity-10">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="p-2 bg-white rounded-circle shadow-sm"><i class="fas fa-info-circle text-primary"></i></div>
                                    <div class="small fw-semibold text-primary">This listing is currently being broadcasted to all potential buyers across the platform.</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
@endsection
