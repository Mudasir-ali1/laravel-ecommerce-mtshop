@extends('layouts.user')

@section('title', 'My Inventory | Seller PRO')
@section('header_title', 'My Inventory')

@section('content')
    <div class="container-fluid animate-fade-up pt-4">

        @if (session('success'))
            <div class="alert alert-success border-0 shadow-sm mb-4 animate-fade" style="border-radius: 16px;">
                <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
            </div>
        @endif

        {{-- AJAX message box --}}
        <div id="deleteMessage" style="display:none;" class="alert border-0 shadow-sm mb-4 animate-fade" style="border-radius: 16px;"></div>

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div class="input-group bg-white rounded-pill shadow-sm px-3"
                style="max-width: 400px; border: 1px solid var(--p-border);">
                <span class="input-group-text bg-transparent border-0"><i class="fas fa-search text-muted"></i></span>
                <input type="text" class="form-control border-0 bg-transparent py-2 small fw-semibold"
                    placeholder="Search your inventory...">
            </div>
            {{-- import
             <form action="{{ route('products.import') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="input-group">
                    <input type="file" name="csv_file" accept=".csv" class="form-control" required>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-upload me-2"></i> Import CSV
                    </button>
                </div>
            </form> --}}

            <div class="d-flex gap-2">
                <button class="btn btn-white bg-white border rounded-pill px-4 py-2 fw-bold small shadow-sm"><i
                        class="fas fa-filter me-2 text-primary"></i> Filter</button>
                <button class="btn btn-white bg-white border rounded-pill px-4 py-2 fw-bold small shadow-sm"><i
                        class="fas fa-sort me-2 text-primary"></i> Sort</button>
            </div>
        </div>

        <div class="seller-card p-0 overflow-hidden border-0 shadow-lg">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" style="border-collapse: separate; border-spacing: 0;">
                    <thead class="bg-light bg-opacity-50">
                        <tr>
                            <th class="px-4 py-3 fw-800 text-muted small text-uppercase" style="width: 100px;">Asset</th>
                            <th class="px-4 py-3 fw-800 text-muted small text-uppercase">Product Definition</th>
                            <th class="px-4 py-3 fw-800 text-muted small text-uppercase">Valuation</th>
                            <th class="px-4 py-3 fw-800 text-muted small text-uppercase">Inventory Status</th>
                            <th class="px-4 py-3 fw-800 text-muted small text-uppercase text-end">Control</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($product as $item)
                            <tr class="animate-fade-up" id="product-row-{{ $item->id }}" style="animation-delay: {{ $loop->index * 0.05 }}s;">
                                <td class="px-4 py-4">
                                    <div class="bg-light rounded-4 p-2 d-flex align-items-center justify-content-center"
                                        style="width: 64px; height: 64px;">
                                        <img src="{{ $item->product_image ? asset('storage/' . $item->product_image) : 'https://via.placeholder.com/64' }}"
                                            class="img-fluid rounded-3" style="max-height: 100%;" alt="{{ $item->name }}">
                                    </div>
                                </td>
                                <td class="px-4 py-4">
                                    <div class="fw-800 text-dark mb-1">{{ $item->name }}</div>
                                    <div class="text-muted small text-truncate" style="max-width: 300px;">
                                        {{ $item->description }}</div>
                                </td>
                                <td class="px-4 py-4">
                                    <div class="h5 fw-800 text-primary mb-0">${{ number_format($item->price, 2) }}</div>
                                </td>
                                <td class="px-4 py-4">
                                    <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3 py-2 fw-bold small">
                                        <i class="fas fa-check-circle me-1"></i> Active
                                    </span>
                                </td>
                                <td class="px-4 py-4 text-end">
                                    <div class="d-flex justify-content-end gap-2">
                                        <a href="{{ route('products.show', $item->id) }}"
                                            class="btn btn-light rounded-3 p-2 px-3 hover-lift">
                                            <i class="fas fa-eye text-primary"></i>
                                        </a>
                                        <a href="{{ route('products.edit', $item->id) }}"
                                            class="btn btn-light rounded-3 p-2 px-3 hover-lift">
                                            <i class="fas fa-edit text-warning"></i>
                                        </a>
                                        <button class="btn btn-light rounded-3 p-2 px-3 hover-lift btn-delete"
                                            data-id="{{ $item->id }}"
                                            data-url="{{ route('products.destroy', $item->id) }}">
                                            <i class="fas fa-trash-alt text-danger"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-5">
                                    <div class="py-5 text-muted">
                                        <i class="fas fa-box-open fa-4x mb-4 opacity-10"></i>
                                        <h4 class="fw-800">No inventory found</h4>
                                        <p>Start your merchant journey by listing your first product.</p>
                                        <a href="{{ route('product.add') }}"
                                            class="seller-btn-primary px-5 py-3 mt-3 d-inline-block text-decoration-none">
                                            Add First Product
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($product->count() > 0)
                <div class="px-4 py-3 bg-light bg-opacity-25 border-top">
                    <p class="text-muted small fw-bold mb-0 text-center">Protocol: Secure Inventory Management System v2.0
                    </p>
                </div>
            @endif
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script>
        $(document).on('click', '.btn-delete', function() {

            if (!confirm('Delete this asset?')) return;

            var btn = $(this);
            var id = btn.data('id');
            var url = btn.data('url');

            btn.html('<i class="fas fa-spinner fa-spin text-danger"></i>').prop('disabled', true);

            $.ajax({
                url: url,
                type: 'POST',
                data: {
                    _method: 'DELETE',
                    _token: '{{ csrf_token() }}' 
                },
                success: function(response) {
                    if (response.success) {
                        $('#product-row-' + id).fadeOut(400, function() {
                            $(this).remove();
                        });

                        $('#deleteMessage')
                            .removeClass('alert-danger')
                            .addClass('alert-success')
                            .html('<i class="fas fa-check-circle me-2"></i> ' + response.message)
                            .show();

                        setTimeout(function() {
                            $('#deleteMessage').fadeOut(300);
                        }, 2500);
                    }
                },
                error: function(xhr) {
                    var msg = 'Something went wrong.';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        msg = xhr.responseJSON.message;
                    }

                    $('#deleteMessage')
                        .removeClass('alert-success')
                        .addClass('alert-danger')
                        .html(msg)
                        .show();

                    btn.html('<i class="fas fa-trash-alt text-danger"></i>').prop('disabled', false);
                }
            });
        });
    </script>
@endsection