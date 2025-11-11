<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Data | Sistem CRUD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap');

        body {
            font-family: 'Poppins', sans-serif;
            height: 100vh;
            margin: 0;
            background: radial-gradient(circle at top left, #0f0f1a, #000);
            display: flex;
            justify-content: center;
            align-items: center;
            color: #fff;
            position: relative;
            overflow: hidden;
        }

        /* Efek neon latar */
        .glow {
            position: absolute;
            width: 400px;
            height: 400px;
            border-radius: 50%;
            filter: blur(150px);
            opacity: 0.6;
            animation: float 8s ease-in-out infinite alternate;
        }

        .glow:nth-child(1) {
            background: #00f2ff;
            top: -100px;
            left: -100px;
        }

        .glow:nth-child(2) {
            background: #ff00c8;
            bottom: -100px;
            right: -120px;
            animation-delay: 3s;
        }

        @keyframes float {
            from { transform: translateY(0px); }
            to { transform: translateY(40px); }
        }

        /* Card utama */
        .card {
            background: rgba(15, 15, 30, 0.85);
            border: 1px solid rgba(0, 255, 255, 0.3);
            border-radius: 20px;
            box-shadow: 0 0 30px rgba(0, 255, 255, 0.2);
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
            transition: transform 0.4s ease, box-shadow 0.4s ease;
            width: 600px;
        }

        .card:hover {
            transform: scale(1.02);
            box-shadow: 0 0 40px rgba(0, 255, 255, 0.3);
        }

        .card-body {
            padding: 40px;
        }

        h4 {
            color: #00f2ff;
            text-shadow: 0 0 15px #00f2ff;
            font-weight: 600;
            margin-bottom: 25px;
            text-align: center;
        }

        .form-label {
            color: #ccc;
            font-weight: 500;
        }

        .form-control {
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: #fff;
            border-radius: 10px;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            background: rgba(255, 255, 255, 0.15);
            border-color: #00f2ff;
            box-shadow: 0 0 15px #00f2ff77;
        }

        .form-control::placeholder {
            color: rgba(255, 255, 255, 0.5);
        }

        .form-control::file-selector-button {
            background: linear-gradient(90deg, #00f2ff, #ff00c8);
            border: none;
            color: #fff;
            border-radius: 8px;
            padding: 6px 15px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .form-control::file-selector-button:hover {
            background: linear-gradient(90deg, #00ff8c, #00f2ff);
            box-shadow: 0 0 20px #00f2ff77;
        }

        /* Gaya gambar preview */
        img {
            border: 2px solid rgba(0, 255, 255, 0.3);
            box-shadow: 0 0 15px rgba(0, 255, 255, 0.2);
        }

        /* Tombol */
        .btn-neon {
            background: linear-gradient(90deg, #00f2ff, #ff00c8);
            border: none;
            border-radius: 10px;
            color: #fff;
            font-weight: 600;
            letter-spacing: 0.5px;
            box-shadow: 0 0 20px rgba(0, 255, 255, 0.4);
            transition: all 0.3s ease;
        }

        .btn-neon:hover {
            background: linear-gradient(90deg, #00ff8c, #00f2ff);
            box-shadow: 0 0 35px rgba(0, 255, 255, 0.6);
            transform: scale(1.05);
        }

        .btn-secondary {
            background: rgba(255, 255, 255, 0.15);
            color: #ddd;
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 10px;
            transition: all 0.3s ease;
        }

        .btn-secondary:hover {
            background: rgba(255, 255, 255, 0.25);
            color: #fff;
            box-shadow: 0 0 15px rgba(255, 255, 255, 0.3);
        }
    </style>
</head>
<body>

    <!-- Efek neon -->
    <div class="glow"></div>
    <div class="glow"></div>

    <div class="container py-5">
        <div class="card shadow border-0 rounded-4 mx-auto">
            <div class="card-body">
                <h4>⚙️ Edit Data</h4>

                <form action="{{ route('crud.update', $item['id']) }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Nama</label>
                        <input type="text" name="nama" class="form-control" value="{{ $item['nama'] }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Keahlian</label>
                        <input type="text" name="keahlian" class="form-control" value="{{ $item['keahlian'] }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Foto Baru</label>
                        <input type="file" name="foto" class="form-control">
                        @if($item['foto'])
                            <div class="mt-3 text-center">
                                <img src="{{ asset('uploads/'.$item['foto']) }}" width="120" class="rounded-3 shadow-sm">
                            </div>
                        @endif
                    </div>

                    <div class="d-flex justify-content-center gap-3 mt-4">
                        <button type="submit" class="btn btn-neon px-4">💾 Update</button>
                        <a href="{{ route('crud.index') }}" class="btn btn-secondary px-4">⬅ Kembali</a>
                    </div>
                </form>

            </div>
        </div>
    </div>

</body>
</html>
