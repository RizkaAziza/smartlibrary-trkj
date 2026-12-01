
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Anggota - SmartLibrary</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #ffe4ef, #f7b8d2);
            font-family: Arial, sans-serif;
            padding: 35px 15px;
        }

        .register-card {
            background: white;
            width: 100%;
            max-width: 650px;
            margin: auto;
            padding: 35px;
            border-radius: 24px;
            box-shadow: 0 15px 45px rgba(180, 60, 110, .15);
        }

        .brand {
            color: #d94683;
            font-weight: bold;
        }

        .logo {
            width: 65px;
            height: 65px;
            border-radius: 20px;
            background: #ffe3ef;
            color: #df4c88;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 32px;
            margin: auto;
        }

        .form-control {
            padding: 11px;
            border-radius: 11px;
        }

        .form-label {
            font-weight: 600;
            color: #555;
        }

        .btn-register {
            background: #e75491;
            color: white;
            border: none;
            padding: 13px;
            border-radius: 12px;
            font-weight: bold;
        }

        .btn-register:hover {
            background: #cf3979;
            color: white;
        }

        .login-link {
            color: #d94683;
            font-weight: bold;
            text-decoration: none;
        }

        .login-link:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>

<div class="register-card">

    <div class="text-center mb-4">
        <div class="logo">📚</div>

        <h2 class="brand mt-3">SmartLibrary</h2>
        <p class="text-muted">Pendaftaran Anggota Perpustakaan</p>
        <p class="small text-secondary">
            Silakan isi data diri untuk membuat akun anggota.
        </p>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Pendaftaran belum berhasil.</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('register.process') }}" method="POST">
        @csrf

        <h6 class="brand mb-3">Data Pribadi</h6>

        <div class="mb-3">
            <label class="form-label">Nama Lengkap</label>
            <input type="text" name="name" class="form-control"
                   value="{{ old('name') }}"
                   placeholder="Masukkan nama lengkap" required>
        </div>

        <div class="mb-3">
            <label class="form-label">NIM</label>
            <input type="text" name="nim" class="form-control"
                   value="{{ old('nim') }}"
                   placeholder="Masukkan NIM" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control"
                   value="{{ old('email') }}"
                   placeholder="Masukkan email aktif" required>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password"
                       class="form-control"
                       placeholder="Minimal 8 karakter" required>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">Konfirmasi Password</label>
                <input type="password" name="password_confirmation"
                       class="form-control"
                       placeholder="Ulangi password" required>
            </div>
        </div>

        <hr class="my-4">

        <h6 class="brand mb-3">Data Akademik</h6>

        <div class="mb-3">
            <label class="form-label">Jurusan</label>
            <input type="text" name="jurusan" class="form-control"
                   value="{{ old('jurusan') }}"
                   placeholder="Masukkan jurusan" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Program Studi</label>
            <input type="text" name="prodi" class="form-control"
                   value="{{ old('prodi') }}"
                   placeholder="Masukkan program studi" required>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Kelas</label>
                <input type="text" name="kelas" class="form-control"
                       value="{{ old('kelas') }}"
                       placeholder="Contoh: 2B" required>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">Semester</label>
                <select name="semester" class="form-control" required>
                    <option value="">Pilih Semester</option>
                    @for($i = 1; $i <= 8; $i++)
                        <option value="{{ $i }}"
                            {{ old('semester') == $i ? 'selected' : '' }}>
                            Semester {{ $i }}
                        </option>
                    @endfor
                </select>
            </div>
        </div>

        <button type="submit" class="btn btn-register w-100 mt-3">
            Daftar sebagai Anggota
        </button>
    </form>

    <p class="text-center text-muted mt-4 mb-0">
        Sudah memiliki akun?
        <a href="{{ route('login') }}" class="login-link">Login di sini</a>
    </p>

    <p class="text-center text-muted small mt-4 mb-0">
        &copy; 2026 SmartLibrary
    </p>

</div>

</body>
</html>
