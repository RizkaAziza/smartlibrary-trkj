
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SmartLibrary</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #ffe4ef, #f7b8d2);
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: Arial, sans-serif;
            padding: 25px 15px;
        }

        .login-card {
            background: white;
            width: 100%;
            max-width: 430px;
            padding: 38px;
            border-radius: 24px;
            box-shadow: 0 15px 45px rgba(180, 60, 110, .15);
        }

        .logo {
            width: 75px;
            height: 75px;
            border-radius: 22px;
            background: #ffe3ef;
            color: #df4c88;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 36px;
            margin: auto;
        }

        .brand {
            color: #d94683;
            font-weight: bold;
        }

        .form-control {
            padding: 12px;
            border-radius: 12px;
        }

        .form-label {
            font-weight: 600;
            color: #555;
        }

        .btn-login {
            background: #e75491;
            color: white;
            border: none;
            padding: 13px;
            border-radius: 12px;
            font-weight: bold;
        }

        .btn-login:hover {
            background: #cf3979;
            color: white;
        }

        .btn-register {
            display: block;
            width: 100%;
            background: white;
            color: #d94683;
            border: 2px solid #e75491;
            padding: 12px;
            border-radius: 12px;
            font-weight: bold;
            text-decoration: none;
            transition: .2s;
        }

        .btn-register:hover {
            background: #e75491;
            color: white;
        }

        .divider {
            display: flex;
            align-items: center;
            gap: 12px;
            color: #aaa;
            margin: 22px 0;
            font-size: 13px;
        }

        .divider::before,
        .divider::after {
            content: "";
            flex: 1;
            height: 1px;
            background: #eee;
        }
    </style>
</head>

<body>

<div class="login-card">

    <div class="logo">📚</div>

    <div class="text-center mt-3 mb-4">
        <h2 class="brand">SmartLibrary</h2>
        <p class="text-muted mb-1">
            Sistem Informasi Perpustakaan Digital
        </p>
        <small class="text-secondary">
            Silakan masuk ke akun Anda
        </small>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            {{ $errors->first() }}
        </div>
    @endif

    <!-- LOGIN AKUN -->
    <form action="{{ route('login.process') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label">Email</label>
            <input
                type="email"
                name="email"
                class="form-control"
                placeholder="Masukkan email Anda"
                value="{{ old('email') }}"
                required
                autofocus
            >
        </div>

        <div class="mb-4">
            <label class="form-label">Password</label>
            <input
                type="password"
                name="password"
                class="form-control"
                placeholder="Masukkan password"
                required
            >
        </div>

        <button type="submit" class="btn btn-login w-100">
            Masuk ke SmartLibrary
        </button>
    </form>

    <div class="divider">ATAU</div>

    <!-- PENDAFTARAN AKUN BARU -->
    <div class="text-center">
        <h6 class="fw-bold mb-2">Belum Punya Akun?</h6>

        <p class="text-muted small mb-3">
            Daftarkan diri Anda sebagai anggota untuk mulai menggunakan SmartLibrary.
        </p>

        <a href="{{ route('register') }}" class="btn-register">
            Daftar Anggota Baru
        </a>
    </div>

    <p class="text-center text-muted small mt-4 mb-0">
        &copy; 2026 SmartLibrary
    </p>

</div>

</body>
</html>
