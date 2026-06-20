@extends('layouts.admin')

@section('title', 'User Dossier | Admin CORE')
@section('header_title')
<a href="{{ route('user.view') }}" class="text-decoration-none text-muted small fw-bold d-block mb-2">
    <i class="fas fa-arrow-left me-1"></i> BACK TO REGISTRY
</a>
<span class="fw-800 mb-0" style="letter-spacing: -1px; font-size: 2rem;">Account </span>
@endsection

@section('content')
        <div class="d-flex justify-content-end mb-4">
            <div class="d-flex gap-2">
                <a href="{{ url('users/edit/'.$user->id) }}" class="btn btn-white bg-white border shadow-sm rounded-4 px-4 fw-bold">
                    <i class="fas fa-pen-to-square me-2 text-warning"></i> Modify Data
                </a>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-lg-4">
                <div class="admin-card-stat text-center p-5">
                    <div class="position-relative d-inline-block mb-4">
                        <img src="{{ $user->profile_image ? asset('storage/' . $user->profile_image) : 'https://ui-avatars.com/api/?name='.$user->name.'&background=6366f1&color=fff' }}" 
                             class="rounded-circle shadow-lg border border-5 border-white" style="width: 160px; height: 160px; object-fit: cover;" alt="User">
                        <span class="position-absolute bottom-0 end-0 p-3 bg-success border border-4 border-white rounded-circle shadow-sm"></span>
                    </div>
                    <h3 class="fw-800 mb-1">{{ $user->name }}</h3>
                    <p class="text-muted small fw-bold text-uppercase mb-4">System {{ $user->role }}</p>
                    
                    <div class="d-flex justify-content-center gap-2 mb-4">
                        <span class="badge bg-indigo-subtle text-primary rounded-pill px-3 py-2 fw-bold small">ID: #{{ $user->id }}</span>
                        <span class="badge bg-success-subtle text-success rounded-pill px-3 py-2 fw-bold small">{{ strtoupper($user->status) }}</span>
                    </div>

                    <hr class="my-4 opacity-25">
                    
                    <div class="text-start">
                        <div class="text-muted small fw-800 text-uppercase mb-1">Registration Date</div>
                        <div class="fw-bold mb-4">{{ $user->created_at->format('d F, Y') }}</div>
                        
                        <div class="text-muted small fw-800 text-uppercase mb-1">System Permissions</div>
                        <div class="d-flex flex-wrap gap-1">
                            <span class="badge bg-light text-dark rounded-3 border fw-bold">Read</span>
                            <span class="badge bg-light text-dark rounded-3 border fw-bold">Write</span>
                            @if($user->role == 'admin')
                                <span class="badge bg-light text-dark rounded-3 border fw-bold">Delete</span>
                                <span class="badge bg-light text-dark rounded-3 border fw-bold">Admin</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-8">
                <div class="admin-table-wrapper border-0 shadow-lg p-5 bg-white h-100">
                    <h5 class="fw-800 mb-4 pb-2 border-bottom">Account Report</h5>
                    
                    <div class="row g-5">
                        <div class="col-md-6">
                            <div class="mb-5">
                                <label class="text-muted small fw-800 text-uppercase mb-2 d-block">Full Name</label>
                                <div class="h5 fw-bold text-dark">{{ $user->name }}</div>
                            </div>
                            <div class="mb-5">
                                <label class="text-muted small fw-800 text-uppercase mb-2 d-block">Email Address</label>
                                <div class="h5 fw-bold text-dark">{{ $user->email }}</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-5">
                                <label class="text-muted small fw-800 text-uppercase mb-2 d-block">Contact</label>
                                <div class="h5 fw-bold text-dark">{{ $user->phone ?? 'Unlinked Protocol' }}</div>
                            </div>
                            <div class="mb-5">
                                <label class="text-muted small fw-800 text-uppercase mb-2 d-block">Role</label>
                                <div class="h5 fw-bold text-primary">{{ strtoupper($user->role) }} LEVEL</div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="p-4 bg-light rounded-4 border">
                                <label class="text-muted small fw-800 text-uppercase mb-2 d-block">Registered Location</label>
                                <div class="fw-semibold text-dark leading-relaxed">{{ $user->address ?? 'No Location data found in central registry.' }}</div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-5 pt-4">
                        <div class="alert bg-indigo-subtle border-0 rounded-4 d-flex align-items-center gap-3 p-4">
                            <div class="stat-icon-wrapper bg-white text-primary mb-0 shadow-sm" style="width: 42px; height: 42px; font-size: 1rem;">
                                <i class="fas fa-circle-info"></i>
                            </div>
                            <div>
                                <div class="fw-800 small text-primary">ADMINISTRATIVE NOTE</div>
                                <div class="text-muted small">This account is fully verified and compliant with system. No security breaches detected.</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
@endsection
