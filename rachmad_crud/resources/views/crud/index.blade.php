<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data CRUD | Sistem Keahlian</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap');

        body {
            font-family: 'Poppins', sans-serif;
            background: radial-gradient(circle at top left, #0f0f1a, #000);
            color: #fff;
            min-height: 100vh;
            margin: 0;
            overflow-x: hidden;
        }

        /* Efek latar belakang neon */
        .neon-bg {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            overflow: hidden;
            z-index: -1;
        }

        .glow {
            position: absolute;
            border-radius: 50%;
            filter: blur(150px);
            opacity: 0.5;
            animation: float 10s ease-in-out infinite alternate;
        }

        .glow:nth-child(1) {
            width: 400px;
            height: 400px;
            background: #00f2ff;
            top: -100px;
            left: -100px;
        }

        .glow:nth-child(2) {
            width: 350px;
            height: 350px;
            background: #ff00c8;
            bottom: -100px;
            right: -120px;
            animation-delay: 4s;
        }

        @keyframes float {
            from { transform: translateY(0px); }
            to { transform: translateY(40px); }
        }

        /* Navbar */
        .navbar {
            background: rgba(15, 15, 30, 0.9);
            border-bottom: 1px solid rgba(0, 255, 255, 0.2);
            backdrop-filter: blur(10px);
            box-shadow: 0 0 25px rgba(0, 255, 255, 0.2);
        }

        .navbar-brand {
            color: #00f2ff !important;
            font-weight: 700;
            text-shadow: 0 0 10px #00f2ff;
        }

        .nav-link {
            color: #ccc !important;
            transition: 0.3s;
        }

        .nav-link:hover {
            color: #00f2ff !important;
            text-shadow: 0 0 10px #00f2ff;
        }

        .nav-link.text-warning {
            color: #ff00c8 !important;
        }

        /* Tombol Tambah */
        .btn-success {
            background: linear-gradient(90deg, #00f2ff, #ff00c8);
            border: none;
            border-radius: 10px;
            font-weight: 600;
            color: #fff;
            box-shadow: 0 0 20px rgba(0, 255, 255, 0.4);
            transition: 0.3s;
        }

        .btn-success:hover {
            background: linear-gradient(90deg, #00ff8c, #00f2ff);
            box-shadow: 0 0 35px rgba(0, 255, 255, 0.6);
            transform: scale(1.05);
        }

        /* Card utama */
        .card {
            background: rgba(15, 15, 30, 0.8);
            border: 1px solid rgba(0, 255, 255, 0.2);
            border-radius: 20px;
            box-shadow: 0 0 25px rgba(0, 255, 255, 0.15);
            backdrop-filter: blur(10px);
            transition: 0.3s;
        }

        .card:hover {
            box-shadow: 0 0 35px rgba(0, 255, 255, 0.25);
        }

        h3 {
            color: #00f2ff;
            text-shadow: 0 0 10px #00f2ff;
        }

        /* Tabel */
        table {
            color: #fff;
        }

        thead {
            background: linear-gradient(90deg, #00f2ff, #ff00c8);
            color: #fff;
        }

        tbody tr {
            background: rgba(255, 255, 255, 0.05);
            transition: 0.3s;
        }

        tbody tr:hover {
            background: rgba(0, 255, 255, 0.15);
        }

        th, td {
            vertical-align: middle !important;
        }

        img {
            border-radius: 8px;
            border: 2px solid rgba(0, 255, 255, 0.4);
            box-shadow: 0 0 10px rgba(0, 255, 255, 0.2);
        }

        /* Tombol aksi */
        .btn-warning {
            background: linear-gradient(90deg, #ffb300, #ff00c8);
            border: none;
            color: #fff;
            border-radius: 8px;
            transition: 0.3s;
        }

        .btn-warning:hover {
            background: linear-gradient(90deg, #ffea00, #ff00c8);
            box-shadow: 0 0 20px rgba(255, 255, 0, 0.4);
        }

        .btn-danger {
            background: linear-gradient(90deg, #ff0040, #ff00c8);
            border: none;
            color: #fff;
            border-radius: 8px;
            transition: 0.3s;
        }

        .btn-danger:hover {
            background: linear-gradient(90deg, #ff4040, #ff00c8);
            box-shadow: 0 0 25px rgba(255, 0, 64, 0.5);
        }

        /* Animasi muncul */
        .fade-in {
            animation: fadeInUp 0.8s ease-out;
        }

        @keyframes fadeInUp {
            from {
                transform: translateY(30px);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

    </style>
</head>
<body>

    <div class="neon-bg">
        <div class="glow"></div>
        <div class="glow"></div>
    </div>

    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold" href="{{ route('dashboard') }}">⚡ Sistem CRUD</a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link text-warning fw-bold" href="{{ route('logout') }}">Logout</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container py-5 fade-in">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3>🎮 Data Keahlian</h3>
            <a href="{{ route('crud.create') }}" class="btn btn-success">+ Tambah Data</a>
        </div>

        <div class="card shadow border-0 rounded-4">
            <div class="card-body">
                <table class="table table-striped table-bordered align-middle text-center">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nama</th>
                            <th>Keahlian</th>
                            <th>Foto</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                    @forelse ($data as $item)
                        <tr>
                            <td>{{ $item['id'] }}</td>
                            <td>{{ $item['nama'] }}</td>
                            <td>{{ $item['keahlian'] }}</td>
                            <td>
                                @if($item['foto'])
                                    <img src="{{ asset('uploads/'.$item['foto']) }}" width="60" class="rounded-3">
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('crud.edit', $item['id']) }}" class="btn btn-warning btn-sm">Edit</a>
                                <a href="{{ route('crud.delete', $item['id']) }}" class="btn btn-danger btn-sm"
                                   onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-muted">Belum ada data.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</body>
</html>
