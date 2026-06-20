@extends('layouts.admin')

@section('title', 'Edit Profile | Admin Core')
@section('header_title', 'Admin Profile Settings')
@section('header_subtitle', 'Update your personal information and identity.')

@section('content')

        <div class="row justify-content-center">
            <div class="col-lg-8">
                
                @if(session('success'))
                    <div class="alert alert-success fw-bold rounded-4 border-0 shadow-sm mb-4">
                        <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                    </div>
                @endif
                
                @if($errors->any())
                    <div class="alert alert-danger fw-bold rounded-4 border-0 shadow-sm mb-4">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="admin-card-stat p-4">
                    <h5 class="fw-800 mb-3">Update Details</h5>
                    
                    <form action="{{ route('admin.profile.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        
                        <div class="mb-3 d-flex align-items-center gap-3">
                            <img src="{{ auth()->user()->profile_image ? asset('storage/' . auth()->user()->profile_image) : 'https://ui-avatars.com/api/?name='.auth()->user()->name.'&background=6366f1&color=fff' }}" 
                                 class="rounded-circle shadow" style="width: 80px; height: 80px; object-fit: cover; border: 3px solid #fff;" alt="Profile">
                            
                            <div>
                                <label for="profile_image" class="form-label fw-bold text-muted small">Update Image</label>
                                <input type="file" class="form-control form-control-sm" id="profile_image" name="profile_image" accept="image/*">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="name" class="form-label fw-bold text-muted small">Full Name</label>
                                <input type="text" class="form-control bg-light border-0 py-2" id="name" name="name" value="{{ old('name', $user->name) }}" required>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="phone" class="form-label fw-bold text-muted small">Phone Number</label>
                                <input type="text" class="form-control bg-light border-0 py-2" id="phone" name="phone" value="{{ old('phone', $user->phone) }}">
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="address" class="form-label fw-bold text-muted small">Address / Location</label>
                            <textarea class="form-control bg-light border-0 py-2" id="address" name="address" rows="2">{{ old('address', $user->address) }}</textarea>
                        </div>

                        <button type="submit" class="btn btn-primary px-4 py-2 w-100 fw-bold rounded-3">
                            <i class="fas fa-save me-2"></i> Save Changes
                        </button>
                    </form>

                </div>
            </div>
        </div>

@endsection
