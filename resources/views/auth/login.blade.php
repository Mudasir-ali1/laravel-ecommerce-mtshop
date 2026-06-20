<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Authentication Access | MT E-Commerce</title>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- Auth Premium CSS -->
    <link href="{{ asset('css/auth-premium.css') }}" rel="stylesheet">
</head>
<body class="auth-wrapper">

<div class="auth-card-premium animate-scale">
    <div class="auth-icon-box">
        <i class="fas fa-shield-halved"></i>
    </div>
    
    <h1 class="auth-title-premium">Welcome Back</h1>
    <p class="auth-subtitle-premium">Please Login to continue to your dashboard.</p>

    @if ($errors->any())
        <div class="alert alert-danger border-0 shadow-sm mb-4 py-3 animate-fade" style="border-radius: 12px; font-size: 0.85rem;">
            <ul class="mb-0 fw-bold">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('login.submit') }}" method="POST" id="loginForm">
        @csrf

        <div class="auth-input-group">
            <label class="auth-label">Authentication Mail</label>
            <input type="email" name="email" class="auth-input" placeholder="name@example.com" value="{{ old('email') }}" required>
        </div>

        <div class="auth-input-group">
            <div class="d-flex justify-content-between">
                <label class="auth-label">Password</label>
                <a href="{{ route('forgot.form') }}" class="text-decoration-none small fw-bold text-primary">Forgot Password?</a>
            </div>
            <div class="password-wrapper">
                <input type="password" name="password" id="password" class="auth-input" placeholder="••••••••" required>
                <i class="fas fa-eye password-toggle" onclick="togglePassword('password', this)"></i>
            </div>
        </div>

        <button type="submit" class="btn-auth-premium">
            Login <i class="fas fa-fingerprint ms-2"></i>
        </button>
    </form>

    <div class="auth-footer-premium">
        Not have any account? <a href="{{ route('user.register') }}">Register here</a>
    </div>
    
    <div class="text-center mt-4">
        <a href="{{ url('/Allproducts') }}" class="text-muted small text-decoration-none hover-lift d-inline-block">
            <i class="fas fa-arrow-left me-1"></i> Return to Live Store
        </a>
    </div>
</div>

<!-- Scripts -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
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

    // ========= AJAX LOGIN =========
    $('#loginForm').on('submit', function(e) {
        e.preventDefault();

        var btn = $(this).find('button[type="submit"]');
        btn.html('Verifying... <i class="fas fa-spinner fa-spin ms-2"></i>').prop('disabled', true);

        $('.alert-danger').remove();

        $.ajax({
            url: $(this).attr('action'),
            type: 'POST',
            data: $(this).serialize(),
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                if (response.success) {
                    btn.html('✓ Redirecting...');
                    window.location.href = response.redirect;
                }
            },
            error: function(xhr) {
                btn.html('Verify Identity <i class="fas fa-fingerprint ms-2"></i>').prop('disabled', false);

                var msg = 'Something went wrong.';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    msg = xhr.responseJSON.message;
                }

                var errorHtml = `
                    <div class="alert alert-danger border-0 shadow-sm mb-4 py-3 animate-fade" style="border-radius: 12px; font-size: 0.85rem;">
                        <ul class="mb-0 fw-bold"><li>${msg}</li></ul>
                    </div>`;
                $('#loginForm').before(errorHtml);
            }
        });
    });
</script>

</body>
</html>