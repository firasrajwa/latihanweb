<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login | Sistem Penjualan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            height: 100vh;
            background: linear-gradient(135deg, #0f0c29, #302b63, #24243e);
            background-size: 200% 200%;
            animation: bgmove 6s ease infinite;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
        }

        @keyframes bgmove {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .card {
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(15px);
            border-radius: 18px;
            padding: 35px 30px;
            box-shadow: 0 8px 32px rgba(0,0,0,0.4);
            border: 1px solid rgba(255,255,255,0.15);
            width: 100%;
            max-width: 380px;
            position: relative;
        }

        .card::before {
            content: "";
            position: absolute;
            top: -5%;
            left: 10%;
            width: 80%;
            height: 5px;
            background: linear-gradient(90deg, #00d4ff, #0072ff);
            border-radius: 10px;
        }

        .title {
            text-align: center;
            font-weight: 600;
            margin-bottom: 25px;
            letter-spacing: 0.5px;
            color: #e4e9ff;
        }

        .form-control {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255,255,255,0.3);
            color: #fff;
            border-radius: 10px;
            padding: 10px 14px;
        }

        .form-control:focus {
            border-color: #00d4ff;
            box-shadow: 0 0 10px rgba(0, 212, 255, 0.3);
            background: rgba(255, 255, 255, 0.15);
        }

        .btn-login {
            background: linear-gradient(45deg, #00d4ff, #0072ff);
            border: none;
            border-radius: 10px;
            padding: 10px 0;
            color: #fff;
            font-weight: 600;
            transition: 0.3s ease;
        }

        .btn-login:hover {
            transform: scale(1.03);
            box-shadow: 0 0 18px rgba(0, 114, 255, 0.6);
        }

        .footer-text {
            text-align: center;
            margin-top: 20px;
            color: rgba(255,255,255,0.8);
            font-size: 13px;
        }

        .glow {
            color: #00d4ff;
            text-shadow: 0 0 8px rgba(0,212,255,0.6);
        }
    </style>
</head>
<body>

<div class="card">
    <h3 class="title">🌌 Login Sistem Penjualan</h3>

    @if(session('error'))
        <div class="alert alert-danger py-2 text-center">{{ session('error') }}</div>
    @endif

    <form action="{{ route('login.process') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label class="form-label">Username</label>
            <input type="text" name="username" class="form-control" placeholder="Masukkan username" required>
        </div>
        <div class="mb-4">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
        </div>
        <button type="submit" class="btn btn-login w-100">Masuk</button>
    </form>

    <div class="footer-text mt-3">
        Gunakan <span class="glow"><b>admin</b></span> / <span class="glow"><b>12345</b></span> untuk demo
    </div>
</div>

</body>
</html>
