<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Beranda | Sistem Penjualan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #141E30, #243B55);
            color: #fff;
            min-height: 100vh;
        }
        .navbar {
            background: rgba(0,0,0,0.85);
            backdrop-filter: blur(8px);
        }
        h1 {
            font-weight: 700;
            color: #ffffff;
        }
        p {
            color: #d6d9e0;
        }
        .btn-outline-light:hover {
            background: #00aaff;
            color: #fff;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark">
  <div class="container">
    <a class="navbar-brand fw-semibold text-light" href="{{ route('beranda') }}">Sistem Penjualan</a>
    <div class="d-flex">
      <a href="{{ route('login') }}" class="btn btn-outline-light">Login</a>
    </div>
  </div>
</nav>

<div class="container text-center mt-5">
    <img src="https://cdn-icons-png.flaticon.com/512/891/891462.png" width="180" alt="Shopping Icon" class="mb-4">
    <h1>Selamat Datang di Sistem Penjualan Online</h1>
    <p class="lead mb-5">Silakan login untuk melihat dan membeli produk terbaik kami.</p>
    <a href="{{ route('login') }}" class="btn btn-primary px-4 py-2 fw-semibold" style="background:#0072ff;border:none;">Mulai Sekarang</a>
</div>

</body>
</html>
