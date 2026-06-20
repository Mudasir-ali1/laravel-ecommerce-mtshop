@extends(Auth::user()->role === 'admin' ? 'layouts.admin' : 'layouts.user')

@section('title', 'Security Configuration | MT E-Commerce')
@section('header_title', 'Security')

@section('content')
<div class="container-fluid animate-fade-up pt-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            
            @if ($errors->any())
                <div class="alert alert-danger fw-bold rounded-4 border-0 shadow-sm mb-4">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if (session('success'))
                <div class="alert alert-success fw-bold rounded-4 border-0 shadow-sm mb-4">
                    <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                </div>
            @endif

            <div class="p-5 bg-white rounded-5 shadow-sm border border-2 border-primary border-opacity-10 position-relative">
                <div class="text-center mb-4">
                    <div class="p-3 d-inline-block bg-primary bg-opacity-10 rounded-circle mb-3">
                        <i class="fas fa-shield-halved fa-2x text-primary"></i>
                    </div>
                    <h4 class="fw-800 mb-1">Update Password</h4>
                    <p class="text-muted small">Ensure your new password is complex and secure.</p>
                </div>

                <form action="{{ route('update_pass') }}" method="POST">
                    @csrf

                    <div class="mb-4">
                        <label class="form-label fw-bold text-muted small text-uppercase">New Password</label>
                        <div class="input-group">
                            <input type="password" name="new_password" id="new_password" class="form-control bg-light border-0 py-2 px-3" style="border-radius: 12px;" placeholder="Min. 8 characters" required>
                            <span class="input-group-text bg-light border-0" style="border-radius: 12px; cursor: pointer;" onclick="togglePassword('new_password', this.querySelector('i'))">
                                <i class="fas fa-eye text-muted"></i>
                            </span>
                        </div>
                    </div>

                    <div class="mb-5">
                        <label class="form-label fw-bold text-muted small text-uppercase">Confirm Password</label>
                        <div class="input-group">
                            <input type="password" name="confirm_password" id="confirm_password" class="form-control bg-light border-0 py-2 px-3" style="border-radius: 12px;" placeholder="Repeat new password" required>
                            <span class="input-group-text bg-light border-0" style="border-radius: 12px; cursor: pointer;" onclick="togglePassword('confirm_password', this.querySelector('i'))">
                                <i class="fas fa-eye text-muted"></i>
                            </span>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary px-4 py-3 w-100 fw-bold border-0 text-white shadow-sm" style="border-radius: 12px;">
                        <i class="fas fa-lock me-2"></i> Update
                    </button>
                </form>
            </div>

        </div>
    </div>
</div>

<script>
    function togglePassword(inputId, icon) {
        const input = document.getElementById(inputId);
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    }
</script>
@endsection
