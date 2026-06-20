@extends('layouts.user')

@section('title', 'New Product Entry | Seller PRO')
@section('header_title')
<a href="{{ route('product.view') }}" class="text-decoration-none text-muted small fw-bold">
    <i class="fas fa-arrow-left me-1"></i> BACK
</a>
{{-- <span class="text-muted small fw-bold ms-3">PROTOCOL: PRODUCT_INGESTION_V2</span> --}}
@endsection

@section('content')
    <div class="container-fluid animate-fade-up pt-4">
        
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="seller-card border-0 shadow-lg p-5">
                    <div class="text-center mb-5">
                        <div class="p-3 bg-primary bg-opacity-10 text-primary rounded-circle d-inline-block mb-3">
                            <i class="fas fa-file-circle-plus fa-3x"></i>
                        </div>
                        <h1 class="fw-800 mb-1">List New Product</h1>
                        <p class="text-muted">Broadcast your asset to the global marketplace with high-quality details.</p>
                    </div>

                    {{-- AJAX success/error message box --}}
                    <div id="formMessage" style="display:none;" class="alert border-0 shadow-sm mb-4 animate-fade" style="border-radius: 16px;"></div>

                    @if ($errors->any())
                        <div class="alert alert-danger border-0 shadow-sm mb-4 animate-fade" style="border-radius: 16px;">
                            <ul class="mb-0 small fw-bold">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @if (session('success'))
                        <div class="alert alert-success border-0 shadow-sm mb-4 animate-fade" style="border-radius: 16px;">
                            <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                        </div>
                    @endif

                    <form action="{{ route('product.store') }}" method="POST" enctype="multipart/form-data" id="productForm">
                        @csrf

                        <div class="row g-4">
                            <div class="col-md-12">
                                <label class="text-muted small fw-800 text-uppercase mb-2 d-block">Asset Title</label>
                                <input type="text" name="name" class="form-control border-2 bg-light p-3" 
                                       style="border-radius: 14px;" placeholder="e.g. Sony WH-1000XM5 Wireless Headphones" required>
                            </div>

                            <div class="col-md-12">
                                <label class="text-muted small fw-800 text-uppercase mb-2 d-block">Asset Description</label>
                                <textarea name="description" rows="5" class="form-control border-2 bg-light p-3" 
                                          style="border-radius: 14px;" placeholder="Describe features, condition, specifications..."></textarea>
                            </div>

                            <div class="col-md-6">
                                <label class="text-muted small fw-800 text-uppercase mb-2 d-block">Market Valuation (Price $)</label>
                                <div class="input-group">
                                    <span class="input-group-text border-0 bg-secondary bg-opacity-10 fw-bold px-3" style="border-radius: 14px 0 0 14px;">$</span>
                                    <input type="number" name="price" step="0.01" class="form-control border-2 bg-light p-3" 
                                           style="border-radius: 0 14px 14px 0;" placeholder="0.00" required>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="text-muted small fw-800 text-uppercase mb-2 d-block">Asset Image</label>
                                <input type="file" name="product_image" accept="image/*" class="form-control border-2 bg-light p-3" 
                                       style="border-radius: 14px;">
                            </div>

                            <input type="hidden" name="user_id" value="{{ auth()->id() }}">

                            <div class="col-12 mt-5">
                                <button type="submit" id="submitBtn" class="seller-btn-primary w-100 py-3 fs-5 rounded-4 shadow-lg">
                                    <i class="fas fa-upload me-2"></i> Publish Product to Storefront
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script>
        $('#productForm').on('submit', function(e) {
            e.preventDefault();

            var btn = $('#submitBtn');
            btn.html('<i class="fas fa-spinner fa-spin me-2"></i> Publishing...').prop('disabled', true);

            $('#formMessage').hide();

            // FormData — text + file dono handle karta hai
            var formData = new FormData(this);

            $.ajax({
                url: $(this).attr('action'),
                type: 'POST',
                data: formData,
                processData: false, // IMPORTANT — file ke liye
                contentType: false, // IMPORTANT — file ke liye
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    if (response.success) {
                        $('#formMessage')
                            .removeClass('alert-danger')
                            .addClass('alert-success')
                            .html('<i class="fas fa-check-circle me-2"></i> ' + response.message)
                            .show();

                        // Form reset karo
                        $('#productForm')[0].reset();

                        btn.html('<i class="fas fa-upload me-2"></i> Publish Product to Storefront').prop('disabled', false);
                    }
                },
                error: function(xhr) {
                    var msg = 'Something went wrong.';

                    // Laravel validation errors
                    if (xhr.responseJSON && xhr.responseJSON.errors) {
                        var errors = xhr.responseJSON.errors;
                        msg = '<ul class="mb-0">';
                        $.each(errors, function(field, messages) {
                            $.each(messages, function(i, m) {
                                msg += '<li>' + m + '</li>';
                            });
                        });
                        msg += '</ul>';
                    } else if (xhr.responseJSON && xhr.responseJSON.message) {
                        msg = xhr.responseJSON.message;
                    }

                    $('#formMessage')
                        .removeClass('alert-success')
                        .addClass('alert-danger')
                        .html(msg)
                        .show();

                    btn.html('<i class="fas fa-upload me-2"></i> Publish Product to Storefront').prop('disabled', false);
                }
            });
        });
    </script>
@endsection