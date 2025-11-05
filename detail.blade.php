<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Pembelian</title>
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
        }
        h2 {
            font-weight: 600;
        }
        h4 {
            color: #00ffcc;
            font-weight: 500;
        }
        .btn-dark {
            background: #00aaff;
            border: none;
            font-weight: 500;
        }
        .btn-dark:hover {
            background: #0072ff;
        }
        .btn-outline-secondary {
            border-color: #ccc;
            color: #fff;
        }
        .btn-outline-secondary:hover {
            background: #555;
        }
        img {
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.4);
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark">
  <div class="container">
    <a class="navbar-brand fw-semibold" href="{{ route('produk') }}">Sistem Penjualan</a>
    <div class="d-flex">
      <a href="{{ route('logout') }}" class="btn btn-outline-light">Logout</a>
    </div>
  </div>
</nav>

<div class="container mt-5">
    <div class="row align-items-center">
        <div class="col-md-5 text-center mb-4">
            <img src="{{ asset($detail['foto']) }}" alt="{{ $detail['nama'] }}" class="img-fluid">
        </div>
        <div class="col-md-7">
            <h2>{{ $detail['nama'] }}</h2>
            <h4>{{ $detail['harga'] }}</h4>
            <p class="mt-3">{{ $detail['deskripsi'] }}</p>

            <div class="mt-4">
                <button class="btn btn-dark me-2">Konfirmasi Pembelian</button>
                <a href="{{ route('produk') }}" class="btn btn-outline-secondary">Kembali ke Produk</a>
            </div>
        </div>
    </div>
</div>

</body>
</html>
