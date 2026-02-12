<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - Kecamatan Pedurungan</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #dc2626 0%, #991b1b 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .register-container {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            overflow: hidden;
            max-width: 1000px;
            width: 100%;
            display: grid;
            grid-template-columns: 1fr 1fr;
        }

        .register-left {
            background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%);
            padding: 60px 40px;
            color: white;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
        }

        .logo {
            width: 120px;
            height: 120px;
            background: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 30px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            padding: 15px;
        }

        .logo img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .register-left h1 {
            font-size: 28px;
            margin-bottom: 15px;
            font-weight: 700;
        }

        .register-left p {
            font-size: 16px;
            opacity: 0.95;
            line-height: 1.6;
        }

        .decorative-element {
            margin-top: 40px;
            display: flex;
            gap: 10px;
        }

        .decorative-element span {
            width: 50px;
            height: 4px;
            background: white;
            border-radius: 2px;
            opacity: 0.7;
        }

        .register-right {
            padding: 60px 50px;
            background: white;
        }

        .register-header {
            margin-bottom: 35px;
        }

        .register-header h2 {
            color: #dc2626;
            font-size: 32px;
            margin-bottom: 10px;
            font-weight: 700;
        }

        .register-header p {
            color: #6b7280;
            font-size: 14px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            color: #374151;
            font-weight: 600;
            margin-bottom: 8px;
            font-size: 14px;
        }

        .form-group input {
            width: 100%;
            padding: 14px 16px;
            border: 2px solid #e5e7eb;
            border-radius: 10px;
            font-size: 15px;
            transition: all 0.3s ease;
            outline: none;
        }

        .form-group input:focus {
            border-color: #dc2626;
            box-shadow: 0 0 0 3px rgba(220, 38, 38, 0.1);
        }

        .form-group input::placeholder {
            color: #9ca3af;
        }

        .error-message {
            color: #dc2626;
            font-size: 13px;
            margin-top: 5px;
            display: none;
        }

        .register-button {
            width: 100%;
            padding: 16px;
            background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(220, 38, 38, 0.3);
            margin-top: 10px;
        }

        .register-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(220, 38, 38, 0.4);
        }

        .register-button:active {
            transform: translateY(0);
        }

        .divider {
            display: flex;
            align-items: center;
            margin: 25px 0;
            color: #9ca3af;
            font-size: 14px;
        }

        .divider::before,
        .divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: #e5e7eb;
        }

        .divider::before {
            margin-right: 15px;
        }

        .divider::after {
            margin-left: 15px;
        }

        .login-link {
            text-align: center;
            color: #6b7280;
            font-size: 14px;
        }

        .login-link a {
            color: #dc2626;
            text-decoration: none;
            font-weight: 700;
            transition: all 0.3s ease;
        }

        .login-link a:hover {
            color: #b91c1c;
            text-decoration: underline;
        }

        @media (max-width: 768px) {
            .register-container {
                grid-template-columns: 1fr;
                max-width: 450px;
            }

            .register-left {
                padding: 40px 30px;
            }

            .register-left h1 {
                font-size: 24px;
            }

            .register-right {
                padding: 40px 30px;
            }

            .register-header h2 {
                font-size: 26px;
            }
        }

        /* Alert Success/Error */
        .alert {
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
            display: none;
        }

        .alert-success {
            background: #dcfce7;
            color: #166534;
            border: 1px solid #86efac;
        }

        .alert-error {
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #fca5a5;
        }

        .password-requirements {
            font-size: 12px;
            color: #6b7280;
            margin-top: 5px;
            line-height: 1.5;
        }
    </style>
</head>
<body>
    <div class="register-container">
        <!-- Left Side -->
        <div class="register-left">
            <div class="logo">
                <img src="{{ asset('build/images/logoicon.png') }}" alt="Logo Kecamatan Pedurungan">
            </div>
            <h1>Kecamatan Pedurungan</h1>
            <p>Sistem Informasi Pengaduan Masyarakat<br>Kota Semarang</p>
            <div class="decorative-element">
                <span></span>
                <span></span>
                <span></span>
            </div>
        </div>

        <!-- Right Side -->
        <div class="register-right">
            <div class="register-header">
                <h2>Buat Akun Baru</h2>
                <p>Lengkapi data Anda untuk mendaftar</p>
            </div>

            <!-- Alert Messages -->
            <div id="alertSuccess" class="alert alert-success">
                Pendaftaran berhasil! Mengalihkan ke halaman login...
            </div>
            <div id="alertError" class="alert alert-error">
                Terjadi kesalahan! Periksa kembali data Anda.
            </div>

            <form method="POST" action="{{ route('register') }}" id="registerForm">
                @csrf

                <!-- Name -->
                <div class="form-group">
                    <label for="name">Nama Lengkap</label>
                    <input 
                        type="text" 
                        id="name" 
                        name="name" 
                        placeholder="Masukkan nama lengkap Anda"
                        value="{{ old('name') }}"
                        required 
                        autofocus
                        autocomplete="name"
                    />
                    @if($errors->has('name'))
                    <div class="error-message" style="display: block;">
                        {{ $errors->first('name') }}
                    </div>
                    @endif
                </div>

                <!-- Email Address -->
                <div class="form-group">
                    <label for="email">Email</label>
                    <input 
                        type="email" 
                        id="email" 
                        name="email" 
                        placeholder="Masukkan email Anda"
                        value="{{ old('email') }}"
                        required
                        autocomplete="username"
                    />
                    @if($errors->has('email'))
                    <div class="error-message" style="display: block;">
                        {{ $errors->first('email') }}
                    </div>
                    @endif
                </div>

                <!-- Password -->
                <div class="form-group">
                    <label for="password">Password</label>
                    <input 
                        type="password" 
                        id="password" 
                        name="password" 
                        placeholder="Masukkan password Anda"
                        required
                        autocomplete="new-password"
                    />
                    <div class="password-requirements">
                        Minimal 8 karakter
                    </div>
                    @if($errors->has('password'))
                    <div class="error-message" style="display: block;">
                        {{ $errors->first('password') }}
                    </div>
                    @endif
                </div>

                <!-- Confirm Password -->
                <div class="form-group">
                    <label for="password_confirmation">Konfirmasi Password</label>
                    <input 
                        type="password" 
                        id="password_confirmation" 
                        name="password_confirmation" 
                        placeholder="Masukkan ulang password Anda"
                        required
                        autocomplete="new-password"
                    />
                    @if($errors->has('password_confirmation'))
                    <div class="error-message" style="display: block;">
                        {{ $errors->first('password_confirmation') }}
                    </div>
                    @endif
                </div>

                <!-- Register Button -->
                <button type="submit" class="register-button">
                    Daftar
                </button>
            </form>

            <div class="divider">atau</div>

            <div class="login-link">
                Sudah punya akun? <a href="{{ route('login') }}">Masuk Sekarang</a>
            </div>
        </div>
    </div>

    <script>
        // Form validation
        document.getElementById('registerForm').addEventListener('submit', function(e) {
            const name = document.getElementById('name').value;
            const email = document.getElementById('email').value;
            const password = document.getElementById('password').value;
            const passwordConfirmation = document.getElementById('password_confirmation').value;
            
            if (!name || !email || !password || !passwordConfirmation) {
                e.preventDefault();
                alert('Mohon lengkapi semua field!');
                return;
            }

            if (password !== passwordConfirmation) {
                e.preventDefault();
                alert('Password dan konfirmasi password tidak cocok!');
                return;
            }

            if (password.length < 8) {
                e.preventDefault();
                alert('Password minimal 8 karakter!');
                return;
            }
        });

        // Show alert if exists in session
        @if(session('status'))
        document.getElementById('alertSuccess').style.display = 'block';
        document.getElementById('alertSuccess').textContent = "{{ session('status') }}";
        setTimeout(function() {
            window.location.href = "{{ route('login') }}";
        }, 2000);
        @endif

        @if($errors->any())
        document.getElementById('alertError').style.display = 'block';
        @endif
    </script>
</body>
</html>