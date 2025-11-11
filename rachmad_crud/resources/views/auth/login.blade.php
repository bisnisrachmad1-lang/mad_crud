<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login | Sistem CRUD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap');

        body {
            font-family: 'Poppins', sans-serif;
            height: 100vh;
            margin: 0;
            background: radial-gradient(circle at top, #0f0f1a, #000);
            display: flex;
            justify-content: center;
            align-items: center;
            overflow: hidden;
            position: relative;
            color: #fff;
        }

        /* RGB floating lights */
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
            bottom: -120px;
            right: -100px;
            animation-delay: 3s;
        }

        .glow:nth-child(3) {
            background: #00ff8c;
            top: 50%;
            left: 60%;
            transform: translate(-50%, -50%);
            animation-delay: 1.5s;
        }

        @keyframes float {
            from { transform: translateY(0px); }
            to { transform: translateY(40px); }
        }

        /* Card login */
        .login-card {
            position: relative;
            z-index: 2;
            width: 380px;
            padding: 35px;
            border-radius: 20px;
            background: rgba(20, 20, 40, 0.85);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(0, 255, 255, 0.3);
            box-shadow: 0 0 30px rgba(0, 255, 255, 0.2);
            transition: transform 0.4s ease, box-shadow 0.4s ease;
        }

        .login-card:hover {
            transform: scale(1.03);
            box-shadow: 0 0 40px rgba(0, 255, 255, 0.4);
        }

        h4 {
            text-align: center;
            font-weight: 600;
            color: #00f2ff;
            margin-bottom: 25px;
            text-shadow: 0 0 15px #00f2ff;
            letter-spacing: 1px;
        }

        .form-label {
            color: #bbb;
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

        /* Tombol gaming */
        .btn-gaming {
            background: linear-gradient(90deg, #00f2ff, #ff00c8);
            border: none;
            border-radius: 10px;
            color: #fff;
            font-weight: 600;
            letter-spacing: 0.5px;
            box-shadow: 0 0 20px rgba(0, 255, 255, 0.4);
            transition: all 0.3s ease;
        }

        .btn-gaming:hover {
            background: linear-gradient(90deg, #00ff8c, #00f2ff);
            box-shadow: 0 0 35px rgba(0, 255, 255, 0.6);
            transform: scale(1.05);
        }

        .alert {
            border-radius: 10px;
            background: rgba(255, 0, 0, 0.1);
            border: 1px solid rgba(255, 0, 0, 0.4);
            color: #ff8080;
        }

        footer {
            text-align: center;
            color: #888;
            font-size: 0.9rem;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <!-- RGB light orbs -->
    <div class="glow"></div>
    <div class="glow"></div>
    <div class="glow"></div>

    <!-- Login Card -->
    <div class="login-card">
        <h4>🎮 Login Admin</h4>

        @if(session('error'))
            <div class="alert text-center py-2">{{ session('error') }}</div>
        @endif

        <form action="{{ route('login.post') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label">Username</label>
                <input type="text" name="username" class="form-control" placeholder="Masukkan username..." required>
            </div>
            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" placeholder="Masukkan password..." required>
            </div>
            <button type="submit" class="btn btn-gaming w-100 py-2 mt-2">Masuk</button>
        </form>

        <footer>© {{ date('Y') }} Sistem CRUD Laravel</footer>
    </div>
</body>
</html>
