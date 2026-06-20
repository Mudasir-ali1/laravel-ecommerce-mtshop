<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Password Reset</title>
    <!-- Bootstrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding: 20px;
        }
        .email-container {
            max-width: 600px;
            margin: auto;
            background: #ffffff;
            border-radius: 10px;
            padding: 30px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
        }
        h2 {
            color: #0d6efd;
            font-weight: bold;
        }
        p {
            font-size: 16px;
            color: #333333;
        }
        .highlight {
            background-color: #e9f7ef;
            padding: 8px 12px;
            border-radius: 5px;
            font-weight: bold;
            color: #155724;
        }
        hr {
            border-top: 1px solid #dee2e6;
        }
        small {
            color: #6c757d;
            word-break: break-all;
        }
        .footer {
            text-align: center;
            margin-top: 20px;
            color: #6c757d;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="email-container">
        <h2>Hello {{ $user->name }}</h2>

        <p>Your account password has been <strong>reset</strong>.</p>

        <p><strong>Email:</strong> {{ $user->email }}</p>
        <p><strong>Role:</strong> {{ $data['role'] }}</p>
        <p><strong>Status:</strong> {{ $data['status'] }}</p>

        <hr>

        <p><strong>Temporary Password:</strong> <span class="highlight">{{ $tempPassword }}</span></p>

        <p><strong>Database Hashed Password:</strong></p>
        <small>{{ $data['hashed_password'] }}</small>

        <hr>

        <p>Please login and <strong>change your password immediately</strong>.</p>

        <p>Thanks,<br>Regards,<br><strong>MUDASIR ALI KOREJO</strong></p>

        <div class="footer">
            &copy; {{ date('Y') }} All Rights Reserved
        </div>
    </div>
</body>
</html>






{{-- <h2>Hello {{ $user->name }}</h2>

<p>Your account password has been reset.</p>

<p><strong>Email:</strong> {{ $user->email }}</p>
<p><strong>Role:</strong> {{ $data['role'] }}</p>
<p><strong>Status:</strong> {{ $data['status'] }}</p>

<hr>

<p><strong>Temporary Password:</strong> {{ $tempPassword }}</p>

<p><strong>Database Hashed Password:</strong></p>
<small>{{ $data['hashed_password'] }}</small>

<hr>

<p>Please login and change your password immediately.</p>

<p>Thanks,<br> Regards ALI RAZA SANGHAR</p> --}}
