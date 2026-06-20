@extends('layouts.admin')

@section('title', 'User Analytics | Admin CORE')
@section('header_title', 'User Analytics')
@section('header_subtitle', 'Total ' . count($users) . ' users registered across all platforms.')

@section('content')
        <div class="d-flex justify-content-end mb-4">
            <a href="{{ route('user.add') }}" class="btn btn-admin-primary px-4">
                <i class="fas fa-plus me-2"></i> Register New User
            </a>
        </div>

        @if(session('success'))
            <div class="alert alert-success border-0 shadow-sm mb-4 animate-fade" style="border-radius: 16px;">
                <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
            </div>
        @endif

        {{-- AJAX message box --}}
        <div id="deleteMessage" style="display:none;" class="alert border-0 shadow-sm mb-4 animate-fade" style="border-radius: 16px;"></div>

        <!-- Users Table -->
        <div class="admin-table-wrapper shadow-lg border-0">
            <div class="px-4 py-3 bg-white border-bottom d-flex justify-content-between align-items-center">
                <div class="input-group" style="max-width: 300px;">
                    <span class="input-group-text border-0 bg-light rounded-start-4"><i class="fas fa-search text-muted"></i></span>
                    <input type="text" class="form-control border-0 bg-light rounded-end-4 py-2 small" placeholder="Filter users...">
                </div>
                <div class="d-flex gap-2">
                    <button class="btn btn-light btn-sm rounded-3"><i class="fas fa-filter me-1"></i> Filter</button>
                   <a href="{{ route('users.export') }}" class="btn btn-light btn-sm rounded-3">
                        <i class="fas fa-download me-1"></i> Export
                    </a>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table admin-table-premium">
                    <thead>
                        <tr>
                            <th>User Profile</th>
                            <th>Contact Details</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th class="text-end">Management</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($users as $user)
                        <tr class="hover-glow" id="user-row-{{ $user->id }}">
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <div class="position-relative">
                                        <img src="{{ $user->profile_image ? asset('storage/' . $user->profile_image) : 'https://ui-avatars.com/api/?name='.$user->name.'&background=6366f1&color=fff' }}" 
                                             class="rounded-4 shadow-sm" style="width: 48px; height: 48px; object-fit: cover;" alt="{{ $user->name }}">
                                        <span class="position-absolute bottom-0 end-0 p-1 bg-success border border-white rounded-circle" style="width: 12px; height: 12px;"></span>
                                    </div>
                                    <div>
                                        <div class="fw-800 text-dark" style="font-size: 0.95rem;">{{ $user->name }}</div>
                                        <div class="text-muted small">UID: #{{ str_pad($user->id, 5, '0', STR_PAD_LEFT) }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="fw-semibold small"><i class="fas fa-envelope me-2 text-primary opacity-50"></i>{{ $user->email }}</div>
                                <div class="text-muted small mt-1"><i class="fas fa-phone me-2 text-primary opacity-50"></i>{{ $user->phone ?? 'N/A' }}</div>
                            </td>
                            <td>
                                <span class="badge {{ $user->role === 'admin' ? 'bg-indigo-subtle text-primary' : 'bg-slate-subtle text-secondary' }} rounded-pill px-3 py-2 fw-800 small text-uppercase">
                                    {{ $user->role }}
                                </span>
                            </td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="rounded-circle {{ $user->status === 'active' ? 'bg-success' : 'bg-danger' }}" style="width: 8px; height: 8px;"></div>
                                    <span class="fw-bold small text-uppercase">{{ $user->status }}</span>
                                </div>
                            </td>
                            <td class="text-end">
                                <div class="d-flex justify-content-end gap-2">
                                    <a href="{{ url('user/profile/'.$user->id) }}" class="btn btn-sm btn-white border shadow-sm rounded-3 px-3">
                                        <i class="fas fa-eye text-primary"></i>
                                    </a>
                                    <a href="{{ url('users/edit/'.$user->id) }}" class="btn btn-sm btn-white border shadow-sm rounded-3 px-3">
                                        <i class="fas fa-pen-to-square text-warning"></i>
                                    </a>
                                    {{-- Form hataya — AJAX button lagaya --}}
                                    <button class="btn btn-sm btn-white border shadow-sm rounded-3 px-3 btn-delete-user"
                                        data-id="{{ $user->id }}"
                                        data-url="{{ url('users/delete/'.$user->id) }}">
                                        <i class="fas fa-trash-can text-danger"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="px-4 py-4 bg-light bg-opacity-50 border-top text-center">
                <p class="text-muted small mb-0 fw-bold">End of user data records.</p>
            </div>
        </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script>
        $(document).on('click', '.btn-delete-user', function() {
            if (!confirm('Permanently delete this user?')) return;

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
                        $('#user-row-' + id).fadeOut(400, function() {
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

                    btn.html('<i class="fas fa-trash-can text-danger"></i>').prop('disabled', false);
                }
            });
        });
    </script>
@endsection