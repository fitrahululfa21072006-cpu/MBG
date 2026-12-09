
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Dashboard MBG</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 25px;
            background:
                linear-gradient(135deg, rgba(2, 45, 35, .94), rgba(4, 105, 76, .88)),
                url('/images/galeri/galeri-mbg.png') center/cover no-repeat;
        }

        .login-wrapper {
            width: 100%;
            max-width: 1000px;
            min-height: 590px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            overflow: hidden;
            border: 1px solid rgba(255,255,255,.25);
            border-radius: 28px;
            background: rgba(255,255,255,.12);
            backdrop-filter: blur(18px);
            box-shadow: 0 25px 70px rgba(0,0,0,.3);
        }

        .welcome-panel {
            padding: 55px 45px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            color: white;
            background: linear-gradient(145deg, rgba(3,75,54,.8), rgba(1,39,31,.8));
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 13px;
        }

        .brand-icon {
            width: 48px;
            height: 48px;
            display: grid;
            place-items: center;
            border-radius: 15px;
            color: #064b37;
            background: #e9c46a;
            font-size: 24px;
        }

        .brand h3 {
            font-size: 21px;
            font-weight: 800;
        }

        .brand p {
            font-size: 11px;
            color: #d7e8df;
        }

        .welcome-content h1 {
            font-size: 37px;
            line-height: 1.3;
            margin-bottom: 20px;
        }

        .welcome-content h1 span {
            color: #e9c46a;
        }

        .welcome-content p {
            color: #d8e9e1;
            line-height: 1.9;
            font-size: 13px;
        }

        .welcome-footer {
            font-size: 11px;
            color: #c6ddd3;
        }

        .form-panel {
            padding: 65px 50px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            background: rgba(255,255,255,.96);
        }

        .form-panel h2 {
            font-size: 29px;
            color: #124d39;
            font-weight: 800;
        }

        .subtitle {
            margin: 9px 0 32px;
            color: #777;
            font-size: 13px;
        }

        .form-group {
            margin-bottom: 21px;
        }

        .form-group label {
            display: block;
            margin-bottom: 9px;
            font-size: 12px;
            font-weight: 600;
            color: #345447;
        }

        .input-box {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0 15px;
            height: 52px;
            border: 1px solid #dce8e1;
            border-radius: 12px;
            background: #f8fbf9;
            transition: .3s;
        }

        .input-box:focus-within {
            border-color: #16845d;
            box-shadow: 0 0 0 4px rgba(22,132,93,.1);
        }

        .input-box i {
            color: #16845d;
        }

        .input-box input {
            width: 100%;
            border: none;
            outline: none;
            background: transparent;
            font-size: 12px;
        }

        .remember {
            display: flex;
            align-items: center;
            gap: 8px;
            margin: 4px 0 25px;
            font-size: 11px;
            color: #64756c;
        }

        .login-button {
            width: 100%;
            height: 52px;
            border: none;
            border-radius: 12px;
            color: white;
            background: linear-gradient(120deg, #08764f, #07583e);
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 8px 20px rgba(8,118,79,.2);
            transition: .3s;
        }

        .login-button:hover {
            transform: translateY(-2px);
            background: #064b37;
        }

        .error-message {
            padding: 12px;
            margin-bottom: 18px;
            border-radius: 10px;
            color: #a52a2a;
            background: #fff0f0;
            font-size: 12px;
        }

        .security-note {
            margin-top: 25px;
            text-align: center;
            font-size: 10px;
            color: #89968e;
        }

        @media(max-width: 750px) {
            .login-wrapper {
                grid-template-columns: 1fr;
                max-width: 450px;
            }

            .welcome-panel {
                min-height: 230px;
                padding: 30px;
            }

            .welcome-content {
                margin-top: 35px;
            }

            .welcome-content h1 {
                font-size: 27px;
            }

            .welcome-footer {
                margin-top: 25px;
            }

            .form-panel {
                padding: 40px 30px;
            }
        }
    </style>
    <link rel="stylesheet" href="{{ asset('css/mbg-premium.css') }}">
</head>

<body>

<div class="login-wrapper">

    <div class="welcome-panel">
        <div class="brand">
            <div class="brand-icon">
                <i class="bi bi-heart-pulse-fill"></i>
            </div>
            <div>
                <h3>MBG SYSTEM</h3>
                <p>Manajemen Program Makan Bergizi Gratis</p>
            </div>
        </div>

        <div class="welcome-content">
            <h1>Membangun Generasi <span>Sehat</span> dan Cerdas.</h1>
            <p>
                Sistem informasi pengelolaan program Makan Bergizi Gratis
                untuk mendukung pengelolaan data, distribusi, dan pelaporan
                secara terintegrasi.
            </p>
        </div>

        <div class="welcome-footer">
            Â© {{ date('Y') }} Dashboard MBG. All Rights Reserved.
        </div>
    </div>

    <div class="form-panel">
        <h2>Selamat Datang!</h2>
        <p class="subtitle">Silakan masuk ke akun pengelola MBG Anda.</p>

        @if ($errors->any())
            <div class="error-message">
                <i class="bi bi-exclamation-circle"></i>
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login.process') }}" method="POST">
            @csrf

            <div class="form-group">
                <label>Email Pengguna</label>
                <div class="input-box">
                    <i class="bi bi-envelope"></i>
                    <input type="email" name="email"
                        placeholder="Masukkan email Anda"
                        value="{{ old('email') }}" required autofocus>
                </div>
            </div>

            <div class="form-group">
                <label>Password</label>
                <div class="input-box">
                    <i class="bi bi-lock"></i>
                    <input type="password" name="password"
                        placeholder="Masukkan password"
                        required>
                </div>
            </div>

            <label class="remember">
                <input type="checkbox" name="remember" value="1">
                Ingat saya
            </label>

            <button type="submit" class="login-button">
                <i class="bi bi-box-arrow-in-right"></i>
                MASUK KE DASHBOARD
            </button>
        </form>

        <div class="security-note">
            <i class="bi bi-shield-lock"></i>
            Sistem keamanan akses Dashboard MBG
        </div>
    </div>

</div>

</body>
</html>

