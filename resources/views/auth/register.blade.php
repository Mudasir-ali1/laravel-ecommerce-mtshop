<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Account Registration | MT E-Commerce</title>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- Auth Premium CSS -->
    <link href="{{ asset('css/auth-premium.css') }}" rel="stylesheet">
    
    <style>
        .auth-card-premium { max-width: 600px; padding: 2.5rem; }
        .auth-input { padding: 0.75rem 1rem; }
    </style>
</head>
<body class="auth-wrapper py-5">

<div class="auth-card-premium animate-scale">
    <div class="auth-icon-box" style="background: linear-gradient(135deg, #10b981, #3b82f6);">
        <i class="fas fa-user-plus"></i>
    </div>
    
    <h1 class="auth-title-premium">Create Profile</h1>
    <p class="auth-subtitle-premium">Register your Account to join our premium e-commerce Ecosystem.</p>

    @if ($errors->any())
        <div class="alert alert-danger border-0 shadow-sm mb-4 py-3 animate-fade" style="border-radius: 12px; font-size: 0.85rem;">
            <ul class="mb-0 fw-bold">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('user.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="row g-3">
            <div class="col-md-6">
                <div class="auth-input-group">
                    <label class="auth-label">Full Name</label>
                    <input type="text" name="name" class="auth-input" placeholder="John Doe" value="{{ old('name') }}" required>
                </div>
            </div>
            <div class="col-md-6">
                <div class="auth-input-group">
                    <label class="auth-label"> Email</label>
                    <input type="email" name="email" class="auth-input" placeholder="john@example.com" value="{{ old('email') }}" required>
                </div>
            </div>
            <div class="col-md-6">
                <div class="auth-input-group">
                    <label class="auth-label">Password</label>
                    <div class="password-wrapper">
                        <input type="password" name="password" id="password" class="auth-input" placeholder="••••••••" required>
                        <i class="fas fa-eye password-toggle" onclick="togglePassword('password', this)"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="auth-input-group">
                    <label class="auth-label">Contact Line</label>
                    <input type="text" name="phone" class="auth-input" placeholder="+92(300) 000-000" value="{{ old('phone') }}">
                </div>
            </div>
            <div class="col-md-12">
                <div class="auth-input-group">
                    <label class="auth-label">Identity Visual (Profile Image)</label>
                    <input type="file" name="profile_image" class="form-control border-2 bg-light p-2" style="border-radius: 12px;">
                </div>
            </div>
            <div class="col-md-12">
                <div class="auth-input-group">
                    <label class="auth-label">Residential Address</label>
                    <textarea name="address" class="auth-input" rows="2" placeholder="Where are you located?">{{ old('address') }}</textarea>
                </div>
            </div>
        </div>

        <button type="submit" class="btn-auth-premium mt-2" style="background: linear-gradient(135deg, #10b981, #3b82f6);">
            Create Account <i class="fas fa-rocket ms-2"></i>
        </button>
    </form>

    <div class="auth-footer-premium">
        Already Have an account? <a href="{{ route('user.login') }}">Login</a>
    </div>
</div>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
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

</body>
</html>
