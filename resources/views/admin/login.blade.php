<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login | SkyNet Labour Services</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Inter', sans-serif; background: #111; min-height: 100vh; display: flex; align-items: center; justify-content: center; }
        .login-wrap { width: 100%; max-width: 400px; padding: 20px; }
        .login-card { background: #1a1a1a; border: 1px solid #2a2a2a; border-radius: 14px; padding: 36px; }
        .login-logo { text-align: center; margin-bottom: 28px; }
        .login-logo img { height: 60px; width: auto; border-radius: 8px; background: #fff; padding: 4px; }
        .login-logo h2 { font-size: 18px; font-weight: 700; color: #fff; margin-top: 12px; }
        .login-logo p { font-size: 13px; color: #666; margin-top: 4px; }
        .form-group { margin-bottom: 16px; }
        .form-label { display: block; font-size: 13px; font-weight: 500; color: #bbb; margin-bottom: 6px; }
        .form-control { width: 100%; background: #111; border: 1px solid #2a2a2a; color: #e0e0e0; padding: 11px 14px; border-radius: 8px; font-size: 14px; outline: none; transition: border .2s; }
        .form-control:focus { border-color: #E53935; }
        .btn-login { width: 100%; background: #E53935; color: #fff; border: none; padding: 12px; border-radius: 8px; font-size: 15px; font-weight: 600; cursor: pointer; margin-top: 8px; transition: background .2s; }
        .btn-login:hover { background: #c62828; }
        .alert-error { background: rgba(229,57,53,.15); border: 1px solid rgba(229,57,53,.3); color: #ef5350; padding: 10px 14px; border-radius: 8px; font-size: 13px; margin-bottom: 16px; }
        .back-link { text-align: center; margin-top: 16px; font-size: 13px; }
        .back-link a { color: #666; text-decoration: none; }
        .back-link a:hover { color: #E53935; }
    </style>
</head>
<body>
    <div class="login-wrap">
        <div class="login-card">
            <div class="login-logo">
                <img src="{{ asset('images/skynetlogo.jpg') }}" alt="SkyNet Labour Services">
                <h2>Admin Panel</h2>
                <p>Sign in to manage SkyNet Labour Services</p>
            </div>
            @if($errors->any())
                <div class="alert-error">{{ $errors->first() }}</div>
            @endif
            @if(session('error'))
                <div class="alert-error">{{ session('error') }}</div>
            @endif
            <form method="POST" action="{{ route('admin.login.post') }}">
                @csrf
                <div class="form-group">
                    <label class="form-label">Email Address</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="admin@skynet.com" required autofocus>
                </div>
                <div class="form-group">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" placeholder="Password" required>
                </div>
                <button type="submit" class="btn-login">Sign In</button>
            </form>
            <div class="back-link"><a href="{{ route('home') }}">Back to website</a></div>
        </div>
    </div>
</body>
</html>