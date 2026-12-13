<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | E-Materi</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #2563eb 0%, #4f46e5 50%, #7c3aed 100%);
            position: relative;
            overflow: hidden;
            padding: 20px;
        }

        .bg-decorations {
            position: fixed;
            inset: 0;
            pointer-events: none;
            z-index: 0;
        }

        .floating-icon {
            position: absolute;
            color: rgba(255, 255, 255, 0.16);
            animation: float 6s ease-in-out infinite;
            filter: drop-shadow(0 10px 15px rgba(0, 0, 0, 0.1));
        }

        .icon-1 { top: 12%; left: 14%; font-size: 4.5rem; --rot: -15deg; animation-delay: 0s; }
        .icon-2 { top: 38%; left: 8%; font-size: 3.5rem; --rot: 10deg; animation-delay: 1.5s; }
        .icon-3 { bottom: 15%; left: 15%; font-size: 4.2rem; --rot: -12deg; animation-delay: 3s; }
        .icon-4 { top: 55%; left: 22%; font-size: 2.8rem; --rot: 25deg; animation-delay: 2s; }

        .icon-5 { top: 14%; right: 14%; font-size: 4.8rem; --rot: 15deg; animation-delay: 1s; }
        .icon-6 { top: 45%; right: 20%; font-size: 3.2rem; --rot: -20deg; animation-delay: 2.5s; }
        .icon-7 { bottom: 14%; right: 15%; font-size: 4.5rem; --rot: 12deg; animation-delay: 0.5s; }
        .icon-8 { top: 62%; right: 9%; font-size: 3.5rem; --rot: -10deg; animation-delay: 3.5s; }

        .glow-circle {
            position: absolute;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(255,255,255,0.16) 0%, rgba(255,255,255,0) 70%);
        }
        .glow-1 { width: 400px; height: 400px; top: -120px; left: -120px; }
        .glow-2 { width: 500px; height: 500px; bottom: -160px; right: -120px; }

        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(var(--rot, 0deg)); }
            50% { transform: translateY(-16px) rotate(var(--rot, 0deg)); }
        }

        .login-card {
            background: #ffffff;
            width: 100%;
            max-width: 440px;
            padding: 36px 34px;
            border-radius: 24px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.28);
            position: relative;
            z-index: 10;
        }

        .header-section {
            text-align: center;
            margin-bottom: 24px;
        }

        .welcome-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #eff6ff;
            color: #2563eb;
            font-size: 0.8rem;
            font-weight: 600;
            padding: 6px 14px;
            border-radius: 999px;
            margin-bottom: 12px;
        }

        .brand-logo {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            font-size: 2rem;
            font-weight: 800;
            color: #2563eb;
            margin-bottom: 6px;
        }

        .subtitle {
            color: #64748b;
            font-size: 0.9rem;
            font-weight: 500;
        }

        .alert-error {
            background-color: #fef2f2;
            border: 1px solid #fecaca;
            color: #dc2626;
            padding: 12px 14px;
            border-radius: 12px;
            font-size: 0.85rem;
            margin-bottom: 18px;
        }

        .alert-success {
            background-color: #f0fdf4;
            border: 1px solid #bbf7d0;
            color: #16a34a;
            padding: 12px 14px;
            border-radius: 12px;
            font-size: 0.85rem;
            margin-bottom: 18px;
        }

        .form-group {
            margin-bottom: 16px;
        }

        .form-label {
            display: block;
            font-size: 0.875rem;
            font-weight: 600;
            color: #334155;
            margin-bottom: 7px;
        }

        .input-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }

        .input-icon {
            position: absolute;
            left: 15px;
            color: #94a3b8;
            font-size: 1rem;
            pointer-events: none;
        }

        .form-control {
            width: 100%;
            padding: 12px 42px 12px 42px;
            border: 1.5px solid #e2e8f0;
            border-radius: 12px;
            font-size: 0.95rem;
            color: #1e293b;
            background-color: #f8fafc;
            transition: all 0.2s ease;
        }

        .form-control:focus {
            outline: none;
            border-color: #3b82f6;
            background-color: #ffffff;
            box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.12);
        }

        .input-wrapper:focus-within .input-icon {
            color: #2563eb;
        }

        .toggle-password {
            position: absolute;
            right: 12px;
            background: none;
            border: none;
            color: #94a3b8;
            cursor: pointer;
            font-size: 1rem;
            padding: 4px;
        }

        .toggle-password:hover {
            color: #475569;
        }

        .form-options {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 20px;
            font-size: 0.875rem;
        }

        .remember-me {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #475569;
            cursor: pointer;
            user-select: none;
        }

        .remember-me input[type="checkbox"] {
            width: 16px;
            height: 16px;
            accent-color: #2563eb;
            cursor: pointer;
        }

        .forgot-link {
            color: #2563eb;
            text-decoration: none;
            font-weight: 600;
        }

        .forgot-link:hover {
            text-decoration: underline;
        }

        .btn-submit {
            width: 100%;
            padding: 13px;
            border: none;
            border-radius: 12px;
            background: linear-gradient(135deg, #2563eb 0%, #6d28d9 100%);
            color: #ffffff;
            font-size: 1rem;
            font-weight: 700;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            box-shadow: 0 10px 20px -5px rgba(37, 99, 235, 0.38);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 14px 24px -5px rgba(37, 99, 235, 0.48);
        }

        .divider {
            display: flex;
            align-items: center;
            text-align: center;
            margin: 18px 0;
            color: #94a3b8;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .divider::before,
        .divider::after {
            content: '';
            flex: 1;
            border-bottom: 1px solid #e2e8f0;
        }

        .divider span {
            padding: 0 12px;
            white-space: nowrap;
        }

        .btn-github {
            width: 100%;
            padding: 12px 16px;
            border: 1.5px solid #334155;
            border-radius: 12px;
            background-color: #1e293b;
            color: #ffffff;
            font-size: 0.95rem;
            font-weight: 600;
            text-decoration: none;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            transition: transform 0.2s ease, background-color 0.2s ease;
        }

        .btn-github:hover {
            background-color: #0f172a;
            transform: translateY(-2px);
        }

        .card-footer {
            text-align: center;
            margin-top: 20px;
            padding-top: 16px;
            border-top: 1px solid #f1f5f9;
            font-size: 0.85rem;
            color: #64748b;
        }

        .card-footer a {
            color: #2563eb;
            font-weight: 600;
            text-decoration: none;
        }

        .card-footer a:hover {
            text-decoration: underline;
        }

        @media (max-width: 480px) {
            .login-card {
                padding: 28px 20px;
            }
        }
    </style>
</head>
<body>

    <div class="bg-decorations">
        <div class="glow-circle glow-1"></div>
        <div class="glow-circle glow-2"></div>

        <i class="fa-solid fa-book-open floating-icon icon-1"></i>
        <i class="fa-solid fa-atom floating-icon icon-2"></i>
        <i class="fa-solid fa-book floating-icon icon-3"></i>
        <i class="fa-solid fa-pencil floating-icon icon-4"></i>

        <i class="fa-solid fa-graduation-cap floating-icon icon-5"></i>
        <i class="fa-solid fa-ruler floating-icon icon-6"></i>
        <i class="fa-solid fa-laptop-code floating-icon icon-7"></i>
        <i class="fa-solid fa-lightbulb floating-icon icon-8"></i>
    </div>

    <div class="login-card">
        <div class="header-section">
            <div class="welcome-badge">
                <span>Selamat Datang, Siswa!</span>
                <span>👋</span>
            </div>

            <div class="brand-logo">
                <i class="fa-solid fa-book-open-reader"></i>
                <span>E-Materi.</span>
            </div>
            <p class="subtitle">Sistem Pengelolaan Materi Pembelajaran</p>
        </div>

        @if (session('status'))
            <div class="alert-success">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert-error">
                <ul style="margin-left: 16px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="form-group">
                <label for="email" class="form-label">Email</label>
                <div class="input-wrapper">
                    <input
                        type="email"
                        id="email"
                        name="email"
                        class="form-control"
                        value="{{ old('email') }}"
                        placeholder="Masukkan email siswa..."
                        required
                        autofocus
                        autocomplete="username"
                    >
                    <i class="fa-regular fa-envelope input-icon"></i>
                </div>
            </div>

            <div class="form-group">
                <label for="password" class="form-label">Password</label>
                <div class="input-wrapper">
                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="form-control"
                        placeholder="Masukkan password..."
                        required
                        autocomplete="current-password"
                    >
                    <i class="fa-solid fa-lock input-icon"></i>
                    <button type="button" class="toggle-password" onclick="togglePassword()" aria-label="Tampilkan Password">
                        <i class="fa-regular fa-eye-slash" id="toggleIcon"></i>
                    </button>
                </div>
            </div>

            <div class="form-options">
                <label class="remember-me">
                    <input type="checkbox" name="remember" id="remember_me">
                    <span>Ingat saya</span>
                </label>

                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="forgot-link">
                        Lupa password?
                    </a>
                @endif
            </div>

            <button type="submit" class="btn-submit">
                <span>Masuk Sekarang</span>
                <i class="fa-solid fa-arrow-right"></i>
            </button>

            <div class="divider">
                <span>atau masuk dengan</span>
            </div>

            <a href="{{ url('/auth/github') }}" class="btn-github">
                <i class="fa-brands fa-github" style="font-size: 1.2rem;"></i>
                <span>Masuk dengan GitHub</span>
            </a>
        </form>

        <div class="card-footer">
            Butuh bantuan? <a href="#">Hubungi Admin Sekolah</a>
        </div>
    </div>

    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const toggleIcon = document.getElementById('toggleIcon');

            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleIcon.classList.remove('fa-eye-slash');
                toggleIcon.classList.add('fa-eye');
            } else {
                passwordInput.type = 'password';
                toggleIcon.classList.remove('fa-eye');
                toggleIcon.classList.add('fa-eye-slash');
            }
        }
    </script>
</body>
</html>