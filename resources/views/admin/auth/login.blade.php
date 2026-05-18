<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login | Luxe Estates</title>
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body>
    <div class="auth-wrap">
        <div class="auth-card">
            <div class="admin-brand" style="color: var(--admin-text); margin-bottom: 18px;">
                <div class="admin-brand-mark">L</div>
                <div>
                    Luxe Estates
                    <div style="font-size: 0.82rem; color: var(--admin-muted); font-weight: 400;">Secure Admin Access</div>
                </div>
            </div>

            <h1>Sign in to the dashboard</h1>
            <p>Use your admin account to manage listings, images, property types, and inquiries.</p>

            @if ($errors->any())
                <div class="alert error">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('admin.login.store') }}" class="auth-stack">
                @csrf
                <div class="admin-field">
                    <label for="email">Email</label>
                    <input id="email" type="email" name="email" class="admin-input" value="{{ old('email') }}" required autofocus>
                </div>

                <div class="admin-field">
                    <label for="password">Password</label>
                    <input id="password" type="password" name="password" class="admin-input" required>
                </div>

                <label style="display: flex; align-items: center; gap: 10px; color: var(--admin-muted);">
                    <input type="checkbox" name="remember" value="1" {{ old('remember') ? 'checked' : '' }}>
                    Remember this device
                </label>

                <button type="submit" class="admin-btn">Sign In</button>
            </form>

            <div class="auth-helper">
                Need the public site instead? <a href="{{ route('home') }}" style="color: var(--admin-accent); font-weight: 600;">Return home</a>
            </div>
        </div>
    </div>
</body>
</html>
