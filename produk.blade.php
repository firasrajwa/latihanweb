<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Produk Penjualan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <image>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #1e3c72, #2a5298);
            color: #fff;
            min-height: 100vh;
        }
        .navbar {
            background: rgba(0,0,0,0.85);
        }
        h2 {
            font-weight: 600;
            color: #ffffff;
        }
        .card {
            border: none;
            border-radius: 15px;
            overflow: hidden;
            background: rgba(255,255,255,0.1);
            backdrop-filter: blur(10px);
            color: #fff;
            transition: transform 0.3s ease;
        }
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.3);
        }
        .card-body h5 {
            font-weight: 600;
            color: #fff;
        }
        .btn-dark {
            background: #00aaff;
            border: none;
            font-weight: 500;
        }
        .btn-dark:hover {
            background: #0072ff;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark">
  <div class="container">
    <a class="navbar-brand fw-semibold" href="{{ route('beranda') }}">Sistem Penjualan</a>
    <div class="d-flex">
      <a href="{{ route('logout') }}" class="btn btn-outline-light">Logout</a>
    </div>
  </div>
</nav>

<div class="container mt-5">
    <h2 class="text-center mb-4">Daftar Produk Penjualan</h2>

    <div class="row justify-content-center">
        @foreach($produk as $item)
            <div class="col-md-3 mb-4">
                <div class="card shadow-sm">
                    <img src="{{ asset($item['foto']) }}" 
     class="card-img-top p-3" 
     alt="{{ $item['nama'] }}" 
     style="height:220px; width:100%; object-fit:contain; background-color:#fff; border-bottom:1px solid rgba(255,255,255,0.1); border-radius:10px;">

                    <div class="card-body text-center">
                        <h5>{{ $item['nama'] }}</h5>
                        <p class="text-info fw-semibold">{{ $item['harga'] }}</p>
                        <a href="{{ route('produk.detail', $item['id']) }}" class="btn btn-dark">Beli Sekarang</a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>

</body>
</html>
