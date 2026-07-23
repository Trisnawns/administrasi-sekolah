<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name') }} - Login</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * { font-family: 'Inter', sans-serif; box-sizing: border-box; }

        body {
            min-height: 100vh;
            background: #eef0f5;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .wrapper {
            display: flex;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(0,0,0,0.10);
            width: 860px;
            max-width: 95vw;
            min-height: 520px;
        }

        /* Panel Kiri */
        .left-panel {
            width: 42%;
            background: linear-gradient(160deg, #2c3e6b, #3d5a99);
            padding: 48px 36px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            color: white;
            position: relative;
            overflow: hidden;
        }
        .left-panel::before {
            content: '';
            position: absolute;
            width: 260px; height: 260px;
            background: rgba(255,255,255,0.04);
            border-radius: 50%;
            top: -60px; right: -60px;
        }
        .left-panel::after {
            content: '';
            position: absolute;
            width: 180px; height: 180px;
            background: rgba(255,255,255,0.04);
            border-radius: 50%;
            bottom: -40px; left: -40px;
        }
        .brand { position: relative; z-index: 1; }
        .brand-icon {
            font-size: 2.2rem;
            margin-bottom: 14px;
            display: block;
            opacity: 0.95;
        }
        .brand-name {
            font-size: 1.25rem;
            font-weight: 700;
            margin-bottom: 8px;
            letter-spacing: 0.01em;
        }
        .brand-sub {
            font-size: 0.82rem;
            opacity: 0.7;
            line-height: 1.6;
        }
        .features { position: relative; z-index: 1; }
        .feature-item {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 14px;
            font-size: 0.85rem;
            opacity: 0.85;
        }
        .feature-item .fi-icon {
            background: rgba(255,255,255,0.1);
            border-radius: 8px;
            width: 30px; height: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            font-size: 0.85rem;
        }

        /* Panel Kanan */
        .right-panel {
            width: 58%;
            padding: 48px 44px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            background: #ffffff;
        }
        .right-panel h5 {
            font-weight: 700;
            color: #1a2340;
            margin-bottom: 4px;
            font-size: 1.3rem;
        }
        .right-panel .sub-title {
            color: #8a92a6;
            font-size: 0.85rem;
            margin-bottom: 28px;
        }

        /* Label */
        .form-label {
            font-size: 0.82rem;
            font-weight: 500;
            color: #4a5568;
            margin-bottom: 6px;
        }

        /* Input */
        .form-control {
            border: 1.5px solid #dde1ea;
            border-radius: 10px;
            padding: 10px 14px;
            font-size: 0.9rem;
            color: #1a2340;
            background: #f8f9fc;
            transition: all 0.25s ease;
            box-shadow: none;
        }
        .form-control:focus {
            background: #ffffff;
            border-color: #3d5a99;
            box-shadow: 0 0 0 3px rgba(61,90,153,0.1);
            outline: none;
        }
        .form-control::placeholder { color: #b0b8c9; }
        .form-control.is-invalid {
            border-color: #e05555;
            background: #fff8f8;
        }
        .invalid-feedback { font-size: 0.78rem; }

        /* Password wrapper */
        .password-wrapper { position: relative; }
        .password-wrapper .toggle-pw {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #b0b8c9;
            cursor: pointer;
            font-size: 0.95rem;
            line-height: 1;
            transition: color 0.2s;
        }
        .password-wrapper .toggle-pw:hover { color: #3d5a99; }

        /* Button */
        .btn-login {
            background: #2c3e6b;
            color: white;
            border: none;
            border-radius: 10px;
            padding: 11px;
            font-weight: 600;
            font-size: 0.9rem;
            letter-spacing: 0.02em;
            transition: all 0.25s ease;
        }
        .btn-login:hover {
            background: #3d5a99;
            color: white;
            transform: translateY(-1px);
            box-shadow: 0 6px 18px rgba(44,62,107,0.25);
        }
        .btn-login:active {
            transform: translateY(0);
            box-shadow: none;
        }

        .divider {
            border: none;
            border-top: 1px solid #edf0f5;
            margin: 6px 0 16px;
        }

        @media (max-width: 768px) {
            .left-panel { display: none; }
            .right-panel { width: 100%; padding: 36px 28px; }
        }
    </style>
</head>
<body>
    <div class="wrapper">
        <!-- Panel Kiri -->
        <div class="left-panel">
            <div class="brand">
                <span class="brand-icon"><i class="bi bi-mortarboard-fill"></i></span>
                <div class="brand-name">{{ config('app.name') }}</div>
                <div class="brand-sub">Platform administrasi sekolah yang modern, efisien, dan terintegrasi.</div>
            </div>
            <div class="features">
                <div class="feature-item">
                    <span class="fi-icon"><i class="bi bi-check2-square"></i></span>
                    <span>Absensi digital real-time</span>
                </div>
                <div class="feature-item">
                    <span class="fi-icon"><i class="bi bi-calendar3"></i></span>
                    <span>Manajemen jadwal pelajaran</span>
                </div>
                <div class="feature-item">
                    <span class="fi-icon"><i class="bi bi-bell"></i></span>
                    <span>Notifikasi otomatis</span>
                </div>
                <div class="feature-item">
                    <span class="fi-icon"><i class="bi bi-shield-check"></i></span>
                    <span>Akses berbasis peran</span>
                </div>
            </div>
        </div>

        <!-- Panel Kanan -->
        <div class="right-panel">
            {{ $slot }}
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>