@extends('layouts.user')

@section('title', 'Seller Dashboard Center | MT E-Commerce')
@section('header_title', 'DASHBOARD  ')

@section('content')
@php
    $sellerId = auth()->id();
    $activeItemsCount = \App\Models\Product::where('user_id', $sellerId)->count();
    
    $soldItemsCount = \Illuminate\Support\Facades\DB::table('ordered_items')
        ->join('products', 'ordered_items.product_id', '=', 'products.id')
        ->where('products.user_id', $sellerId)
        ->sum('ordered_items.quantity');
        
    $totalRevenue = \Illuminate\Support\Facades\DB::table('ordered_items')
        ->join('products', 'ordered_items.product_id', '=', 'products.id')
        ->where('products.user_id', $sellerId)
        ->sum(\Illuminate\Support\Facades\DB::raw('ordered_items.price * ordered_items.quantity'));
@endphp
    <div class="container-fluid animate-fade-up pt-4">
        
        <!-- Welcome Section -->
        <div class="row g-4 mb-4">
            <div class="col-lg-7">
                <div class="p-4 bg-white rounded-5 shadow-sm border border-2 border-primary border-opacity-10 position-relative overflow-hidden h-100 d-flex flex-column justify-content-center">
                    <div class="position-absolute top-0 end-0 p-4 opacity-10">
                        <i class="fas fa-store fa-8x text-primary" style="transform: rotate(-10deg) translateY(-20px);"></i>
                    </div>
                    <div style="position: relative; z-index: 2;">
                        <h2 class="fw-800 mb-2">Welcome back, {{ auth()->user()->name }}!</h2>
                        <p class="text-muted mb-4" style="font-size: 1.1rem; max-width: 80%;">Manage your products, track sales, and grow your business with SellerPro.</p>
                        <div class="d-flex gap-3">
                            <a href="{{ route('product.add') }}" class="seller-btn-primary px-4 py-2">
                                <i class="fas fa-plus me-2"></i> Add Product
                            </a>
                            <a href="{{ route('product.view') }}" class="btn btn-outline-dark rounded-4 px-4 py-2 fw-bold border-2">
                                Manage Products
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="seller-card h-100 d-flex flex-column justify-content-center">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h5 class="fw-800 mb-0">Live Performance</h5>
                        <span class="small text-muted fw-bold">REAL-TIME</span>
                    </div>
                    <div class="row g-3">
                        <div class="col-6">
                            <div class="seller-stat-box text-center py-4">
                                <div class="h1 fw-800 text-primary mb-1">{{ $activeItemsCount }}</div>
                                <div class="text-muted small fw-bold">ACTIVE ITEMS</div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="seller-stat-box text-center py-4">
                                <div class="h1 fw-800 text-success mb-1">{{ $soldItemsCount ?? 0 }}</div>
                                <div class="text-muted small fw-bold">ITEMS SOLD</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Info Grid -->
        <div class="row g-4 mb-5">
            <div class="col-md-4">
                <div class="seller-card h-100">
                    <div class="d-flex align-items-center gap-3 mb-4">
                        <div class="p-3 bg-primary bg-opacity-10 text-primary rounded-4"><i class="fas fa-chart-line fa-lg"></i></div>
                        <h6 class="fw-800 mb-0">Total Revenue</h6>
                    </div>
                    <div class="h2 fw-800 mb-2 text-dark">Rs. {{ number_format($totalRevenue ?? 0, 2) }}</div>
                    <p class="text-muted small mb-0">Total earnings from your product sales.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="seller-card h-100">
                    <div class="d-flex align-items-center gap-3 mb-4">
                        <div class="p-3 bg-warning bg-opacity-10 text-warning rounded-4"><i class="fas fa-star fa-lg"></i></div>
                        <h6 class="fw-800 mb-0">Merchant Status</h6>
                    </div>
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <i class="fas fa-medal text-warning"></i>
                        <span class="fw-bold small text-dark">Verified Seller</span>
                    </div>
                    <div class="progress" style="height: 6px; border-radius: 100px;">
                        <div class="progress-bar bg-warning" style="width: 100%;"></div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="seller-card h-100">
                    <div class="d-flex align-items-center gap-3 mb-4">
                        <div class="p-3 bg-success bg-opacity-10 text-success rounded-4"><i class="fas fa-bullhorn fa-lg"></i></div>
                        <h6 class="fw-800 mb-0">Quick Actions</h6>
                    </div>
                    <div class="d-flex flex-column gap-2">
                        <a href="{{ route('product.view') }}" class="text-decoration-none small fw-bold text-dark d-flex align-items-center justify-content-between p-2 rounded hover-lift" style="background: #f8fafc;">
                            <span><i class="fas fa-box text-primary me-2"></i> View Inventory</span>
                            <i class="fas fa-chevron-right text-muted" style="font-size: 0.8em;"></i>
                        </a>
                        <a href="{{ route('user.profile.edit') }}" class="text-decoration-none small fw-bold text-dark d-flex align-items-center justify-content-between p-2 rounded hover-lift" style="background: #f8fafc;">
                            <span><i class="fas fa-user-edit text-success me-2"></i> Update Profile</span>
                            <i class="fas fa-chevron-right text-muted" style="font-size: 0.8em;"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

    </div>
@endsection
