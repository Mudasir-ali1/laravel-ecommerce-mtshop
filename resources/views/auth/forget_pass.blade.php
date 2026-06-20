<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Protocol Recovery | MT E-Commerce</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="{{ asset('css/auth-premium.css') }}" rel="stylesheet">
</head>
<body class="auth-wrapper">

<div class="auth-card-premium animate-scale">
    <div class="auth-icon-box" style="background: linear-gradient(135deg, #f59e0b, #d97706);">
        <i class="fas fa-key-skeleton"></i>
    </div>

    <h1 class="auth-title-premium"> Account Recovery</h1>
    <p class="auth-subtitle-premium">Provide your registered mail to receive the reset email.</p>

    {{-- AJAX messages yahan show honge --}}
    <div id="ajax-message" style="display:none;" class="mb-4 py-3 animate-fade" style="border-radius: 12px; font-size: 0.85rem;"></div>

    <form id="forgot-form">
        @csrf

        <div class="auth-input-group">
            <label class="auth-label">Registered Mail Address</label>
            <input type="email" name="email" id="email" class="auth-input" placeholder="name@example.com" value="{{ old('email') }}" required>
        </div>

        <button type="submit" id="submit-btn" class="btn-auth-premium" style="background: linear-gradient(135deg, #f59e0b, #d97706);">
           Send Reset Link <i class="fas fa-satellite-dish ms-2"></i>
        </button>
    </form>

    <div class="auth-footer-premium">
        Remembered your Account Details? <a href="{{ route('user.login') }}">Return to Login</a>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    $('#forgot-form').on('submit', function(e) {
        e.preventDefault(); // page reload band

        var email = $('#email').val();
        var btn = $('#submit-btn');
        var msgBox = $('#ajax-message');

        // Button disable karo loading mein
        btn.html('<i class="fas fa-spinner fa-spin me-2"></i> Sending...').prop('disabled', true);
        msgBox.hide();

        $.ajax({
            url: "{{ route('forgot.send') }}",
            type: 'POST',
            data: {
                email: email
            },
            success: function(response) {
                // Success message show karo
                msgBox
                    .removeClass('alert alert-danger')
                    .addClass('alert alert-success border-0 shadow-sm')
                    .html('<i class="fas fa-paper-plane me-2"></i> ' + response.message)
                    .fadeIn(300);

                // Button reset
                btn.html('Dispatch Reset Token <i class="fas fa-satellite-dish ms-2"></i>').prop('disabled', false);

                // Form clear
                $('#email').val('');
            },
            error: function(xhr) {
                var errorMsg = 'Something went wrong. Please try again.';

                // Validation errors
                if (xhr.status === 422 && xhr.responseJSON.errors) {
                    errorMsg = xhr.responseJSON.errors.email[0];
                } else if (xhr.responseJSON && xhr.responseJSON.message) {
                    errorMsg = xhr.responseJSON.message;
                }

                // Error message show karo
                msgBox
                    .removeClass('alert alert-success')
                    .addClass('alert alert-danger border-0 shadow-sm')
                    .html('<i class="fas fa-exclamation-circle me-2"></i> ' + errorMsg)
                    .fadeIn(300);

                // Button reset
                btn.html('Dispatch Reset Token <i class="fas fa-satellite-dish ms-2"></i>').prop('disabled', false);
            }
        });
    });
</script>

</body>
</html>