<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>TEMBAKU - @yield('title', 'Transaksi Rantai Pasok Tembakau')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand navbar-dark bg-success mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ url('/') }}">TEMBAKU</a>
        @auth
            <ul class="navbar-nav me-auto ms-3">
                <li class="nav-item"><a class="nav-link" href="{{ route('products.index') }}">Produk</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('orders.index') }}">Pesanan</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('dashboard') }}">Dashboard BI</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('spk.index') }}">SPK</a></li>
            </ul>
        @endauth
        <div class="ms-auto d-flex align-items-center text-white">
            @auth
                <span class="me-3">{{ auth()->user()->name }} <span class="badge bg-light text-success">{{ auth()->user()->role }}</span></span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="btn btn-sm btn-outline-light">Keluar</button>
                </form>
            @else
                <a class="btn btn-sm btn-outline-light me-2" href="{{ route('login') }}">Masuk</a>
                <a class="btn btn-sm btn-light" href="{{ route('register') }}">Daftar</a>
            @endauth
        </div>
    </div>
</nav>
<div class="container pb-5">
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if ($errors->has('order'))
        <div class="alert alert-danger">{{ $errors->first('order') }}</div>
    @endif
    @yield('content')
</div>
@stack('scripts')
</body>
</html>
