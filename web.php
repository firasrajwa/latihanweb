<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

// ========================
// Halaman Beranda
// ========================
Route::get('/', function () {
    return view('beranda');
})->name('beranda');

// ========================
// Halaman Login
// ========================
Route::get('/login', function () {
    return view('login');
})->name('login');

// ========================
// Proses Login
// ========================
Route::post('/login', function (Request $request) {
    $username = $request->input('username');
    $password = $request->input('password');

    if ($username === 'admin' && $password === '12345') {
        return redirect()->route('produk');
    } else {
        return back()->with('error', 'Username atau Password salah!');
    }
})->name('login.process');

// ========================
// Halaman Produk Penjualan
// ========================
Route::get('/produk', function () {
    $produk = [
        ['id' => 1, 'nama' => 'Fender Jazzmaster Electrical Guitar', 'harga' => 'Rp 8.500.000', 'foto' => 'images/telecaster.jpg', 'deskripsi' => 'Fender Jazzmaster Electrical Guitar with legend, simple design and superior sound quality.'],
        ['id' => 2, 'nama' => 'Squier Telecaster', 'harga' => 'Rp 4.200.000', 'foto' => 'images/Tele.jpg', 'deskripsi' => 'Fender Stratocaster Electrical Guitar with thin design and superior sound quality.'],
        ['id' => 3, 'nama' => 'Gibson SG', 'harga' => 'Rp 6.750.000', 'foto' => 'images/gibsonsg.jpg', 'deskripsi' => 'Gibson SG Electrical Guitar with thin Modern design and superior sound quality. For player who like Hard Rock Genre.'],
        ['id' => 4, 'nama' => 'Fender Stratocaster Electrical Guitar', 'harga' => 'Rp 14.500.000', 'foto' => 'images/gitar.jpg', 'deskripsi' => 'Fender Stratocaster Electrical Guitar with classic design and superior sound quality.'],
        ['id' => 5, 'nama' => 'Gibson Les Paul', 'harga' => 'Rp 12.000.000', 'foto' => 'images/lespaul.jpg', 'deskripsi' => 'Gibson Les Paul Electrical Guitar with classic design and superior sound quality. For player who like Rock Genre.'],
        ['id' => 6, 'nama' => 'GoPro Hero 9', 'harga' => 'Rp 5.500.000', 'foto' => 'images/gopro.jpg', 'deskripsi' => 'Kamera aksi GoPro Hero 9 dengan resolusi video 5K.'],
        ['id' => 7, 'nama' => 'Yamaha Pacifica Electric Guitar', 'harga' => 'Rp 6.300.000', 'foto' => 'images/pacifica.jpg', 'deskripsi' => 'Yamaha Pacifica Electric Guitar with versatile sound and comfortable playability.'],
        ['id' => 8, 'nama' => 'Sony Alpha a6000', 'harga' => 'Rp 8.900.000', 'foto' => 'images/sony_alpha.jpg', 'deskripsi' => 'Kamera mirrorless Sony Alpha a6000 dengan sensor APS-C dan lensa kit 16-50mm.'],
    ];

    return view('produk', compact('produk'));
})->name('produk');

// ========================
// Halaman Detail Produk
// ========================
Route::get('/produk/{id}', function ($id) {
    $produk = [
        1 =>  ['id' => 1, 'nama' => 'Fender Jazzmaster Electrical Guitar', 'harga' => 'Rp 8.500.000', 'foto' => 'images/telecaster.jpg', 'deskripsi' => 'Fender Jazzmaster Electrical Guitar with legend, simple design and superior sound quality.'],
        2 => ['id' => 2, 'nama' => 'Squier Telecaster', 'harga' => 'Rp 4.200.000', 'foto' => 'images/Tele.jpg', 'deskripsi' => 'Fender Stratocaster Electrical Guitar with thin design and superior sound quality.'],
        3 => ['id' => 3, 'nama' => 'Gibson SG', 'harga' => 'Rp 6.750.000', 'foto' => 'images/gibsonsg.jpg', 'deskripsi' => 'Gibson SG Electrical Guitar with thin Modern design and superior sound quality. For player who like Hard Rock Genre.'],
        4 => ['id' => 4, 'nama' => 'Fender Stratocaster Electrical Guitar', 'harga' => 'Rp 14.500.000', 'foto' => 'images/gitar.jpg', 'deskripsi' => 'Fender Stratocaster Electrical Guitar with classic design and superior sound quality.'],
        5 => ['id' => 5, 'nama' => 'Gibson Les Paul', 'harga' => 'Rp 12.000.000', 'foto' => 'images/lespaul.jpg', 'deskripsi' => 'Gibson Les Paul Electrical Guitar with classic design and superior sound quality. For player who like Rock Genre.'],
    ];

    // Pastikan ID valid
    if (!array_key_exists($id, $produk)) {
        abort(404, 'Produk tidak ditemukan');
    }

    $detail = $produk[$id];
    return view('detail', compact('detail'));
})->name('produk.detail');

// ========================
// Logout
// ========================
Route::get('/logout', function () {
    return redirect()->route('beranda');
})->name('logout');
