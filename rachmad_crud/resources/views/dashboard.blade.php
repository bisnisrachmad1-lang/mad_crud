<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard | Sistem CRUD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: radial-gradient(circle at top, #0f0f1a, #000);
            color: #fff;
            font-family: 'Poppins', sans-serif;
        }

        /* Navbar dengan efek glow */
        .navbar {
            background: linear-gradient(90deg, #0a0a2a, #111155, #0a0a2a);
            box-shadow: 0 0 20px #00f2ff33;
        }
        .navbar-brand {
            font-weight: bold;
            color: #00f2ff !important;
            text-shadow: 0 0 10px #00f2ff;
        }
        .nav-link {
            color: #ccc !important;
            transition: all 0.3s;
        }
        .nav-link:hover {
            color: #00f2ff !important;
            text-shadow: 0 0 10px #00f2ff;
        }

        /* Card tengah */
        .card {
            background: rgba(15, 15, 35, 0.9);
            border: 1px solid #00f2ff44;
            box-shadow: 0 0 20px #00f2ff22;
            color: #e0e0ff;
            backdrop-filter: blur(10px);
        }

        .card h2 {
            color: #00f2ff;
            text-shadow: 0 0 10px #00f2ff;
        }

        /* Tombol neon */
        .btn-neon {
            background: #00f2ff;
            color: #000;
            font-weight: bold;
            border: none;
            border-radius: 10px;
            padding: 10px 20px;
            box-shadow: 0 0 15px #00f2ff, 0 0 30px #00f2ff66;
            transition: all 0.3s;
        }
        .btn-neon:hover {
            background: #0ff;
            transform: scale(1.05);
            box-shadow: 0 0 25px #00f2ff, 0 0 50px #00f2ff88;
        }

        /* Animasi halus */
        @keyframes glow {
            from { text-shadow: 0 0 5px #00f2ff; }
            to { text-shadow: 0 0 20px #00f2ff; }
        }

        h2 {
            animation: glow 2s ease-in-out infinite alternate;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg">
    <div class="container-fluid">
        <a class="navbar-brand" href="{{ route('dashboard') }}">Sistem CRUD</a>
        <div class="collapse navbar-collapse">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="{{ route('dashboard') }}">Beranda</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('crud.index') }}">Data CRUD</a></li>
                <li class="nav-item"><a class="nav-link text-warning fw-bold" href="{{ route('logout') }}">Logout</a></li>
            </ul>
        </div>
    </div>
</nav>

<div class="container py-5 text-center">
    <div class="card shadow-lg border-0 rounded-4 p-4 mx-auto" style="max-width: 600px;">
        <h2 class="mb-3">Selamat Datang, {{ session('user') }}</h2>
        <p class="text-muted">Anda berhasil login ke sistem CRUD sederhana berbasis Laravel tanpa database.</p>
        <a href="{{ route('crud.index') }}" class="btn btn-neon mt-3">🚀 Masuk ke Halaman CRUD</a>
    </div>
</div>

</body>
</html>
