@extends('layouts.user')

@section('title', 'Edit Product Asset | Seller PRO')
@section('header_title')
<a href="{{ route('product.view') }}" class="text-decoration-none text-muted small fw-bold">
    <i class="fas fa-arrow-left me-1"></i> BACK TO INVENTORY
</a>
<span class="text-muted small fw-bold ms-3">MODIFYING: PRODUCT_{{ $product->id }}</span>
@endsection

@section('content')
    <div class="container-fluid animate-fade-up pt-4">
        
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="seller-card border-0 shadow-lg p-5">
                    <div class="text-center mb-5">
                        <div class="position-relative d-inline-block mb-3">
                            <img src="{{ $product->product_image ? asset('storage/'.$product->product_image) : 'https://via.placeholder.com/120' }}" 
                                 alt="Product" class="rounded-4 shadow-sm border p-1 bg-white" style="width: 100px; height: 100px; object-fit: contain;">
                            <span class="position-absolute top-0 end-0 p-2 bg-warning rounded-circle shadow-sm border border-2 border-white"></span>
                        </div>
                        <h1 class="fw-800 mb-1">Update Asset Profile</h1>
                        <p class="text-muted">Refining listing details for: <strong>{{ $product->name }}</strong></p>
                    </div>

                    {{-- AJAX message box --}}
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

                    <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data" id="editProductForm">
                        @csrf
                        @method('PUT')

                        <div class="row g-4">
                            <div class="col-md-12">
                                <label class="text-muted small fw-800 text-uppercase mb-2 d-block">Updated Asset Title</label>
                                <input type="text" name="name" class="form-control border-2 bg-light p-3" 
                                       style="border-radius: 14px;" value="{{ old('name', $product->name) }}" required>
                            </div>

                            <div class="col-md-12">
                                <label class="text-muted small fw-800 text-uppercase mb-2 d-block">Refined Definition (Description)</label>
                                <textarea name="description" rows="5" class="form-control border-2 bg-light p-3" 
                                          style="border-radius: 14px;" required>{{ old('description', $product->description) }}</textarea>
                            </div>

                            <div class="col-md-6">
                                <label class="text-muted small fw-800 text-uppercase mb-2 d-block">Adjusted Valuation (Price $)</label>
                                <div class="input-group">
                                    <span class="input-group-text border-0 bg-secondary bg-opacity-10 fw-bold px-3" style="border-radius: 14px 0 0 14px;">$</span>
                                    <input type="number" name="price" step="0.01" class="form-control border-2 bg-light p-3" 
                                           style="border-radius: 0 14px 14px 0;" value="{{ old('price', $product->price) }}" required>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="text-muted small fw-800 text-uppercase mb-2 d-block">Update Visual Asset (Optional)</label>
                                <input type="file" name="product_image" accept="image/*" class="form-control border-2 bg-light p-3" 
                                       style="border-radius: 14px;">
                            </div>

                            <div class="col-12 mt-5">
                                <button type="submit" id="submitBtn" class="seller-btn-primary w-100 py-3 fs-5 rounded-4 shadow-lg">
                                    <i class="fas fa-save me-2"></i> Commit Refinements to Storefront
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
        $('#editProductForm').on('submit', function(e) {
            e.preventDefault();

            var btn = $('#submitBtn');
            btn.html('<i class="fas fa-spinner fa-spin me-2"></i> Saving...').prop('disabled', true);

            $('#formMessage').hide();

            var formData = new FormData(this);
            formData.append('_method', 'PUT'); // PUT method trick

            $.ajax({
                url: $(this).attr('action'),
                type: 'POST', // POST rakho — _method PUT handle karega
                data: formData,
                processData: false,
                contentType: false,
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

                        btn.html('<i class="fas fa-save me-2"></i> Commit Refinements to Storefront').prop('disabled', false);
                    }
                },
                error: function(xhr) {
                    var msg = 'Something went wrong.';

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

                    btn.html('<i class="fas fa-save me-2"></i> Commit Refinements to Storefront').prop('disabled', false);
                }
            });
        });
    </script>
@endsection