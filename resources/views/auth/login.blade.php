@php
    $isAdmin = ($role ?? 'user') === 'admin';
    
    // Theme Variables
    $primaryColor = $isAdmin ? '#1a56db' : '#7e3af2';
    $primaryDark = $isAdmin ? '#1e40af' : '#6b21a8';
    $focusRing = $isAdmin ? 'rgba(26,86,219,0.15)' : 'rgba(126,58,242,0.15)';
    $shadowColor = $isAdmin ? 'rgba(26,86,219,0.15)' : 'rgba(126,58,242,0.15)';
    $shadowHover = $isAdmin ? 'rgba(26,86,219,0.25)' : 'rgba(126,58,242,0.25)';
    $bgWrapper = $isAdmin ? 'rgba(26,86,219,0.08)' : 'rgba(126,58,242,0.08)';
    $bgBadge = $isAdmin ? 'rgba(26,86,219,0.1)' : 'rgba(126,58,242,0.1)';
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login {{ $isAdmin ? 'Admin' : 'Donatur' }} - Sistem Donasi Online</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: {{ $primaryColor }};
            --primary-dark: {{ $primaryDark }};
            --focus-ring: {{ $focusRing }};
            --shadow-color: {{ $shadowColor }};
            --shadow-hover: {{ $shadowHover }};
        }
        
        * {
            box-sizing: border-box;
            font-family: 'Plus Jakarta Sans', sans-serif;
            margin: 0;
            padding: 0;
        }

        body {
            background-color: #f8fafc;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            padding: 20px;
        }

        .login-container {
            width: 100%;
            max-width: 440px;
        }

        .login-card {
            background: #ffffff;
            border-radius: 24px;
            border: 1px solid #f1f5f9;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.02), 0 8px 10px -6px rgba(0, 0, 0, 0.02), 0 20px 40px rgba(0,0,0,0.04);
            padding: 40px 32px;
            text-align: center;
            transition: transform 0.3s, box-shadow 0.3s;
        }

        @media (max-width: 480px) {
            .login-card {
                padding: 32px 20px;
            }
        }

        .logo-wrapper {
            width: 64px;
            height: 64px;
            margin: 0 auto 16px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: {{ $bgWrapper }};
            transition: transform 0.3s;
        }

        .logo-wrapper:hover {
            transform: scale(1.05);
        }

        .logo-wrapper i {
            font-size: 28px;
            color: var(--primary-color);
        }

        .app-title {
            font-size: 22px;
            font-weight: 800;
            color: #0f172a;
            line-height: 1.3;
        }

        .app-subtitle {
            font-size: 13px;
            color: #64748b;
            margin-top: 6px;
        }

        .role-badge {
            display: inline-block;
            padding: 6px 14px;
            border-radius: 9999px;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 0.5px;
            margin-top: 16px;
            background: {{ $bgBadge }};
            color: var(--primary-color);
            text-transform: uppercase;
        }

        .alert-box {
            border-radius: 12px;
            padding: 12px 16px;
            font-size: 13px;
            margin-top: 24px;
            margin-bottom: 4px;
            text-align: left;
            line-height: 1.5;
        }

        .alert-success {
            background-color: #f0fdf4;
            border: 1px solid #bbf7d0;
            color: #166534;
        }

        .alert-error {
            background-color: #fef2f2;
            border: 1px solid #fca5a5;
            color: #991b1b;
        }

        .alert-error ul {
            padding-left: 16px;
            margin-top: 4px;
        }

        form {
            margin-top: 24px;
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 8px;
            text-align: left;
        }

        .form-label {
            font-size: 11px;
            font-weight: 700;
            color: #475569;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .input-wrapper {
            position: relative;
        }

        .input-icon {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 14px;
            pointer-events: none;
        }

        .form-control {
            width: 100%;
            padding: 12px 14px 12px 40px;
            border: 2px solid #f1f5f9;
            border-radius: 12px;
            font-size: 14px;
            color: #1e293b;
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        .form-control::placeholder {
            color: #cbd5e1;
        }

        .form-control:focus {
            box-shadow: 0 0 0 4px var(--focus-ring);
            border-color: var(--primary-color);
        }

        .form-control-pwd {
            padding-right: 42px;
        }

        .pwd-toggle {
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: #94a3b8;
            cursor: pointer;
            font-size: 14px;
            padding: 0;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .pwd-toggle:hover {
            color: #475569;
        }

        .flex-between {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 4px;
        }

        .checkbox-label {
            display: flex;
            align-items: center;
            font-size: 12px;
            font-weight: 600;
            color: #64748b;
            cursor: pointer;
            user-select: none;
        }

        .checkbox-label input {
            margin-right: 8px;
            width: 15px;
            height: 15px;
            border-radius: 4px;
            border: 1.5px solid #cbd5e1;
            accent-color: var(--primary-color);
            cursor: pointer;
        }

        .forgot-link {
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
            color: var(--primary-color);
            transition: color 0.15s;
        }

        .forgot-link:hover {
            text-decoration: underline;
            color: var(--primary-dark);
        }

        .submit-btn {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 12px;
            color: #ffffff;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
            box-shadow: 0 4px 12px var(--shadow-color);
            transition: all 0.2s;
            margin-top: 8px;
        }

        .submit-btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 18px var(--shadow-hover);
        }

        .submit-btn:active {
            transform: translateY(0);
        }

        .switch-text {
            margin-top: 28px;
            font-size: 12px;
            color: #94a3b8;
            line-height: 1.6;
        }

        .switch-text p {
            margin-bottom: 6px;
        }

        .switch-text p:last-child {
            margin-bottom: 0;
        }

        .switch-link {
            font-weight: 700;
            text-decoration: none;
            color: var(--primary-color);
            transition: color 0.15s;
        }

        .switch-link:hover {
            text-decoration: underline;
            color: var(--primary-dark);
        }

        .copyright {
            text-align: center;
            font-size: 12px;
            color: #94a3b8;
            margin-top: 28px;
        }
    </style>
</head>
<body>

<div class="login-container">
    <div class="login-card">
        
        <!-- Header -->
        <div class="logo-wrapper">
            <i class="fa-solid fa-hand-holding-heart"></i>
        </div>
        <h1 class="app-title">Sistem Donasi Online</h1>
        <p class="app-subtitle">Bersama kita bisa membuat perubahan</p>
        
        <div class="role-badge">
            {{ $isAdmin ? 'LOGIN ADMINISTRATOR' : 'LOGIN DONATUR' }}
        </div>

        <!-- Session Status -->
        @if (session('status'))
            <div class="alert-box alert-success">
                {{ session('status') }}
            </div>
        @endif

        <!-- Validation Errors -->
        @if ($errors->any())
            <div class="alert-box alert-error">
                <strong>Opps! Ada kesalahan:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Form -->
        <form method="POST" action="{{ route('login') }}">
            @csrf

            <!-- Email Address -->
            <div class="form-group">
                <label for="email" class="form-label">Email</label>
                <div class="input-wrapper">
                    <span class="input-icon"><i class="fa-solid fa-envelope"></i></span>
                    <input id="email" type="email" name="email" :value="old('email')" required autofocus
                           placeholder="{{ $isAdmin ? 'admin@example.com' : 'donatur@example.com' }}"
                           class="form-control">
                </div>
            </div>

            <!-- Password -->
            <div class="form-group">
                <label for="password" class="form-label">Password</label>
                <div class="input-wrapper">
                    <span class="input-icon"><i class="fa-solid fa-lock"></i></span>
                    <input id="password" type="password" name="password" required autocomplete="current-password"
                           placeholder="••••••••"
                           class="form-control form-control-pwd">
                    <button type="button" onclick="togglePasswordVisibility()" class="pwd-toggle">
                        <i id="password-toggle-icon" class="fa-solid fa-eye"></i>
                    </button>
                </div>
            </div>

            <!-- Remember Me & Forgot Password -->
            <div class="flex-between">
                <label for="remember_me" class="checkbox-label">
                    <input id="remember_me" type="checkbox" name="remember">
                    <span>Ingat saya</span>
                </label>
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="forgot-link">
                        Lupa password?
                    </a>
                @endif
            </div>

            <!-- Submit Button -->
            <button type="submit" class="submit-btn">
                Masuk
            </button>
        </form>

        <!-- Switch Links -->
        <div class="switch-text">
            @if ($isAdmin)
                <p>Bukan administrator? <a href="{{ route('login') }}" class="switch-link">Masuk sebagai Donatur</a></p>
            @else
                <p>Belum punya akun? <a href="{{ route('register') }}" class="switch-link">Daftar sekarang</a></p>
                <p><a href="{{ route('admin.login') }}" class="switch-link" style="color: #94a3b8; font-weight: 500;">Login Administrator</a></p>
            @endif
        </div>
    </div>

    <!-- Copyright -->
    <p class="copyright">© {{ date('Y') }} Sistem Donasi Online. Hak Cipta Dilindungi.</p>
</div>

<script>
function togglePasswordVisibility() {
    const pwd = document.getElementById('password');
    const icon = document.getElementById('password-toggle-icon');
    if (pwd.type === 'password') {
        pwd.type = 'text';
        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');
    } else {
        pwd.type = 'password';
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
    }
}
</script>
</body>
</html>
