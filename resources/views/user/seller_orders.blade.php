@extends('layouts.user')

@section('title', 'My Orders | Seller PRO')

@section('header_title')
<a href="{{ route('user.dashboard') }}" class="text-decoration-none text-muted small fw-bold">
    <i class="fas fa-arrow-left me-1"></i> BACK TO DASHBOARD
</a>
@endsection

@section('content')
    <div class="container-fluid animate-fade-up pt-4">
        
        <div class="row justify-content-center">
            <div class="col-lg-12">
                <div class="seller-card border-0 shadow-lg p-5" style="background: #ffffff; border-radius: 16px;">
                    
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div>
                            <h1 class="fw-800 mb-1" style="color: #1e293b;">My Product Orders</h1>
                            <p class="text-muted mb-0">Here is the list of orders received for your products.</p>
                        </div>
                    </div>

                    <div id="formMessage" style="display:none;" class="alert border-0 shadow-sm mb-4 animate-fade" style="border-radius: 16px;"></div>

                    @if(session('success'))
                        <div class="alert alert-success border-0 shadow-sm mb-4 animate-fade" style="border-radius: 16px;">
                            <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger border-0 shadow-sm mb-4 animate-fade" style="border-radius: 16px;">
                            <i class="fas fa-exclamation-circle me-2"></i> {{ session('error') }}
                        </div>
                    @endif

                    <div class="card shadow-sm border-0 rounded-3 overflow-hidden mt-4">
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped mb-0 align-middle">
                                <thead class="table-dark">
                                    <tr>
                                        <th>Order No</th>
                                        <th>Product Image</th>
                                        <th>Product Name</th>
                                        <th>Quantity</th>
                                        <th>Price</th>
                                        <th>Total</th>
                                        <th>Customer Name</th>
                                        <th>Customer Phone</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($orders as $item)
                                        <tr>
                                            <td>#{{ $item->order->order_number ?? 'N/A' }}</td>
                                           <td><strong>{{ $item->product_id }}</strong></td>
                                            <td><strong>{{ $item->product_name }}</strong></td>
                                           <td><strong>{{ $item->quantity }}</strong></td>
                                            <td>Rs. <strong>{{ $item->price, 2 }}</strong></td>
                                            <td style="color: #28a745; font-weight: bold;">Rs. {{ number_format($item->price * $item->quantity, 2) }}</td>
                                            <td><strong>{{ $item->order->customer->name ?? 'Guest' }}</strong></td>
                                            <td><strong>{{ $item->order->customer->phone ?? 'N/A' }}</strong></td>
                                            
                                            <td id="status-container-{{ $item->order_id }}">
                                                @if($item->status == 'pending')
                                                    <span class="badge bg-warning text-dark px-3 py-2 rounded-pill">Pending</span>
                                                @else
                                                    <span class="badge bg-success text-white px-3 py-2 rounded-pill">Approved</span>
                                                @endif
                                            </td>
                                            
                                            <td id="action-container-{{ $item->order_id }}">
                                                @if($item->status == 'pending')
                                                    <form class="confirm-order-form" data-id="{{ $item->order_id }}" action="{{ route('seller.order.confirm', $item->order_id) }}" method="POST" style="margin:0;">
                                                        @csrf
                                                        <button type="submit" class="btn btn-sm btn-success confirm-btn px-3" style="border-radius: 8px;">Confirm Order</button>
                                                    </form>
                                                @else
                                                    <span class="text-muted small">No Action</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="10" class="text-center py-4 text-muted">No orders found.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                </div>
            </div>
        </div>

    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script>
        $(document).ready(function() {
            $('.confirm-order-form').on('submit', function(e) {
                e.preventDefault();

                let form = $(this);
                let orderId = form.data('id');
                let url = form.attr('action');
                let token = form.find('input[name="_token"]').val();
                let button = form.find('.confirm-btn');

                // Double click safety mapping
                button.prop('disabled', true).html('<i class="fas fa-spinner fa-spin me-1"></i> Processing...');
                $('#formMessage').hide();

                $.ajax({
                    url: url,
                    type: 'POST',
                    data: {
                        _token: token
                    },
                    success: function(response) {
                        if(response.success) {
                            // 1. Update status target badge real-time
                            $('#status-container-' + orderId).html(
                                '<span class="badge bg-success text-white px-3 py-2 rounded-pill">Approved</span>'
                            );

                            // 2. Safely swap button container with text
                            $('#action-container-' + orderId).html(
                                '<span class="text-muted small">No Action</span>'
                            );

                            // 3. Dynamic layout alert trigger
                            $('#formMessage')
                                .removeClass('alert-danger')
                                .addClass('alert-success')
                                .html('<i class="fas fa-check-circle me-2"></i> Order execution approved and verified successfully!')
                                .show();

                            // 4. Bonus: Global Master Layout Badge sync logic
                            // Agar master layout sidebar me `#global-unread-count` ya `sidebar-link-premium` notification badge laga hai
                            let countBadge = $('#global-unread-count');
                            if(countBadge.length > 0) {
                                let currentCount = parseInt(countBadge.text().trim());
                                if(currentCount > 1) {
                                    countBadge.text(currentCount - 1);
                                } else {
                                    countBadge.remove();
                                }
                            }
                        }
                    },
                    error: function(xhr) {
                        let errorMsg = 'Something went wrong, system execution failed.';
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            errorMsg = xhr.responseJSON.message;
                        }

                        $('#formMessage')
                            .removeClass('alert-success')
                            .addClass('alert-danger')
                            .html('<i class="fas fa-times-circle me-2"></i> ' + errorMsg)
                            .show();

                        button.prop('disabled', false).text('Confirm Order');
                    }
                });
            });
        });
    </script>
@endsection