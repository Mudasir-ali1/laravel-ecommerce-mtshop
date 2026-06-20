@extends('layouts.admin')

@section('title', 'User Initiation | Admin CORE')
@section('header_title')
<a href="{{ route('user.view') }}" class="text-decoration-none text-muted small fw-bold">
    <i class="fas fa-arrow-left me-1"></i> BACK 
</a>
@endsection

@section('content')

        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="admin-table-wrapper border-0 shadow-lg p-5">
                    <div class="text-center mb-5">
                        <div class="p-3 d-inline-block bg-primary bg-opacity-10 rounded-circle mb-3">
                            <i class="fas fa-user-plus fa-3x text-primary"></i>
                        </div>
                        <h2 class="fw-800 mb-1">User Profile Detaails</h2>
                        <p class="text-muted">Enter a new identity profile to the system Registration.</p>
                    </div>

                    @if ($errors->any())
                        <div class="alert alert-danger border-0 shadow-sm mb-4 animate-fade" style="border-radius: 16px;">
                            <ul class="mb-0 small fw-bold">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @if (session('message'))
                        <div class="alert alert-success border-0 shadow-sm mb-4 animate-fade" style="border-radius: 16px;">
                            <i class="fas fa-check-circle me-2"></i> {{ session('message') }}
                        </div>
                    @endif

                    <form action="{{ route('admin.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="row g-4">
                            <div class="col-md-6">
                                <label class="text-muted small fw-800 text-uppercase mb-2 d-block">Full Name</label>
                                <input type="text" name="name" class="admin-input-premium" value="{{ old('name') }}" placeholder="Enter full name" required>
                            </div>
                            <div class="col-md-6">
                                <label class="text-muted small fw-800 text-uppercase mb-2 d-block">EMail</label>
                                <input type="email" name="email" class="admin-input-premium" value="{{ old('email') }}" placeholder="name@example.com" required>
                            </div>
                            <div class="col-md-6">
                                <label class="text-muted small fw-800 text-uppercase mb-2 d-block">Password</label>
                                <div class="password-wrapper">
                                    <input type="password" name="password" id="password" class="admin-input-premium" placeholder="••••••••" required>
                                    <i class="fas fa-eye password-toggle" onclick="togglePassword('password', this)"></i>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="text-muted small fw-800 text-uppercase mb-2 d-block">Contact (Phone)</label>
                                <input type="text" name="phone" class="admin-input-premium" value="{{ old('phone') }}" placeholder="+92 (000) 000-000">
                            </div>
                            <div class="col-md-12">
                                <label class="text-muted small fw-800 text-uppercase mb-2 d-block">Identity Visual (Photo)</label>
                                <input type="file" name="profile_image" class="form-control border-2 bg-light p-3" style="border-radius: 14px;">
                            </div>
                            <div class="col-12">
                                <label class="text-muted small fw-800 text-uppercase mb-2 d-block">Residential Address</label>
                                <textarea name="address" class="admin-input-premium" rows="3" placeholder="Enter physical location data">{{ old('address') }}</textarea>
                            </div>
                            <div class="col-12 mt-5">
                                <button type="submit" class="btn-admin-primary w-100 py-3 rounded-4 shadow-lg">
                                    <i class="fas fa-save me-2"></i> Register
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
@endsection
