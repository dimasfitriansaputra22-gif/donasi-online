<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Donatur - Sistem Donasi Online</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: #7e3af2;
            --primary-dark: #6b21a8;
            --focus-ring: rgba(126,58,242,0.15);
            --shadow-color: rgba(126,58,242,0.15);
            --shadow-hover: rgba(126,58,242,0.25);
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

        .register-container {
            width: 100%;
            max-width: 440px;
            margin: 20px 0;
        }

        .register-card {
            background: #ffffff;
            border-radius: 24px;
            border: 1px solid #f1f5f9;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.02), 0 8px 10px -6px rgba(0, 0, 0, 0.02), 0 20px 40px rgba(0,0,0,0.04);
            padding: 40px 32px;
            text-align: center;
            transition: transform 0.3s, box-shadow 0.3s;
        }

        @media (max-width: 480px) {
            .register-card {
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
            background: rgba(126,58,242,0.08);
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
            background: rgba(126,58,242,0.1);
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
            gap: 18px;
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

        .form-label span {
            color: #ef4444;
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

<div class="register-container">
    <div class="register-card">
        
        <!-- Header -->
        <div class="logo-wrapper">
            <i class="fa-solid fa-hand-holding-heart"></i>
        </div>
        <h1 class="app-title">Sistem Donasi Online</h1>
        <p class="app-subtitle">Bersama kita bisa membuat perubahan</p>
        
        <div class="role-badge">
            DAFTAR AKUN DONATUR
        </div>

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
        <form method="POST" action="{{ route('register') }}">
            @csrf

            <!-- Name -->
            <div class="form-group">
                <label for="name" class="form-label">Nama Lengkap <span>*</span></label>
                <div class="input-wrapper">
                    <span class="input-icon"><i class="fa-solid fa-user"></i></span>
                    <input id="name" type="text" name="name" :value="old('name')" required autofocus autocomplete="name"
                           placeholder="Contoh: Budi Santoso"
                           class="form-control">
                </div>
            </div>

            <!-- Email Address -->
            <div class="form-group">
                <label for="email" class="form-label">Email <span>*</span></label>
                <div class="input-wrapper">
                    <span class="input-icon"><i class="fa-solid fa-envelope"></i></span>
                    <input id="email" type="email" name="email" :value="old('email')" required autocomplete="username"
                           placeholder="Contoh: donatur@example.com"
                           class="form-control">
                </div>
            </div>

            <!-- Phone Number -->
            <div class="form-group">
                <label for="phone" class="form-label">Nomor Telepon</label>
                <div class="input-wrapper">
                    <span class="input-icon"><i class="fa-solid fa-phone"></i></span>
                    <input id="phone" type="tel" name="phone" :value="old('phone')" autocomplete="tel"
                           placeholder="Contoh: 081234567890"
                           class="form-control">
                </div>
            </div>

            <!-- Password -->
            <div class="form-group">
                <label for="password" class="form-label">Password <span>*</span></label>
                <div class="input-wrapper">
                    <span class="input-icon"><i class="fa-solid fa-lock"></i></span>
                    <input id="password" type="password" name="password" required autocomplete="new-password"
                           placeholder="Min. 8 karakter"
                           class="form-control">
                </div>
            </div>

            <!-- Confirm Password -->
            <div class="form-group">
                <label for="password_confirmation" class="form-label">Konfirmasi Password <span>*</span></label>
                <div class="input-wrapper">
                    <span class="input-icon"><i class="fa-solid fa-lock-open"></i></span>
                    <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
                           placeholder="Tulis ulang password"
                           class="form-control">
                </div>
            </div>

            <!-- Submit Button -->
            <button type="submit" class="submit-btn">
                Daftar Sekarang
            </button>
        </form>

        <!-- Switch Link -->
        <div class="switch-text">
            <p>Sudah punya akun? <a href="{{ route('login') }}" class="switch-link">Masuk di sini</a></p>
        </div>
    </div>

    <!-- Copyright -->
    <p class="copyright">© {{ date('Y') }} Sistem Donasi Online. Hak Cipta Dilindungi.</p>
</div>
</body>
</html>
