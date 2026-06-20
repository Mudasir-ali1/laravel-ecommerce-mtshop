@extends('layouts.admin')

@section('title', 'Edit Profile | Admin CORE')
@section('header_title')
<a href="{{ route('user.view') }}" class="text-decoration-none text-muted small fw-bold">
    <i class="fas fa-arrow-left me-1"></i> BACK TO USER ANALYTICS
</a>
@endsection

@section('content')

        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="admin-table-wrapper border-0 shadow-lg p-5">
                    <div class="text-center mb-5">
                        <div class="p-1 d-inline-block bg-primary bg-opacity-10 rounded-circle mb-3">
                            <img src="{{ $user->profile_image ? asset('storage/' . $user->profile_image) : 'https://ui-avatars.com/api/?name='.$user->name.'&background=6366f1&color=fff' }}" 
                                 class="rounded-circle shadow-sm" style="width: 100px; height: 100px; object-fit: cover;" alt="User">
                        </div>
                        <h2 class="fw-800 mb-1">Modify Account</h2>
                        <p class="text-muted">Update administrative and personal details for <strong>{{ $user->name }}</strong>.</p>
                    </div>

                    <div id="ajax-alert" style="display: none; border-radius: 16px;"></div>

                    <form id="editUserForm" action="{{ route('user.update', $user->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row g-4">
                            <div class="col-md-6">
                                <label class="text-muted small fw-800 text-uppercase mb-2 d-block">Full Name</label>
                                <input type="text" name="name" class="admin-input-premium" value="{{ old('name', $user->name) }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="text-muted small fw-800 text-uppercase mb-2 d-block">EMail Address</label>
                                <input type="email" name="email" class="admin-input-premium" value="{{ old('email', $user->email) }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="text-muted small fw-800 text-uppercase mb-2 d-block">Contact </label>
                                <input type="text" name="phone" class="admin-input-premium" value="{{ old('phone', $user->phone) }}">
                            </div>
                            <div class="col-md-6">
                                <label class="text-muted small fw-800 text-uppercase mb-2 d-block"> Status</label>
                                <select name="status" class="admin-input-premium">
                                    <option value="active" {{ $user->status == 'active' ? 'selected' : '' }}>Active </option>
                                    <option value="disabled" {{ $user->status == 'disabled' ? 'selected' : '' }}>Inactive </option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="text-muted small fw-800 text-uppercase mb-2 d-block">Account Role</label>
                                <select name="role" class="admin-input-premium" required>
                                    <option value="user" {{ $user->role == 'user' ? 'selected' : '' }}>User</option>
                                    <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>Administrator</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <label class="text-muted small fw-800 text-uppercase mb-2 d-block">Residential Location</label>
                                <textarea name="address" class="admin-input-premium" rows="3">{{ old('address', $user->address) }}</textarea>
                            </div>
                            <div class="col-12 mt-5">
                                <button type="submit" class="btn-admin-primary w-100 py-3 rounded-4 shadow-lg">
                                    <i class="fas fa-cloud-arrow-up me-2"></i>Change 
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        
        <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('editUserForm');
            const alertBox = document.getElementById('ajax-alert');
            const submitBtn = form.querySelector('button[type="submit"]');

            form.addEventListener('submit', function(e) {
                e.preventDefault();
                
                alertBox.style.display = 'none';
                alertBox.className = 'alert border-0 shadow-sm mb-4 animate-fade';
                
                const originalBtnText = submitBtn.innerHTML;
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i> Processing...';
                submitBtn.disabled = true;

                const formData = new FormData(form);

                fetch(form.action, {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .then(async response => {
                    if (response.status === 422) {
                        const data = await response.json();
                        let errorHtml = '<ul class="mb-0 small fw-bold">';
                        for (const field in data.errors) {
                            data.errors[field].forEach(err => {
                                errorHtml += `<li>${err}</li>`;
                            });
                        }
                        errorHtml += '</ul>';
                        
                        alertBox.classList.add('alert-danger');
                        alertBox.innerHTML = errorHtml;
                        alertBox.style.display = 'block';
                        return;
                    }
                    
                    if (response.ok || response.redirected) {
                        alertBox.classList.add('alert-success');
                        alertBox.innerHTML = '<i class="fas fa-check-circle me-2"></i> User updated successfully!';
                        alertBox.style.display = 'block';
                    } else {
                        alertBox.classList.add('alert-danger');
                        alertBox.innerHTML = '<i class="fas fa-exclamation-triangle me-2"></i> An unexpected error occurred.';
                        alertBox.style.display = 'block';
                    }
                })
                .catch(error => {
                    alertBox.classList.add('alert-danger');
                    alertBox.innerHTML = '<i class="fas fa-exclamation-triangle me-2"></i> Network error occurred.';
                    alertBox.style.display = 'block';
                })
                .finally(() => {
                    submitBtn.innerHTML = originalBtnText;
                    submitBtn.disabled = false;
                });
            });
        });
        </script>
@endsection