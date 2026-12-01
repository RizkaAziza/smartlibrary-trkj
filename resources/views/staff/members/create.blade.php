
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tambah Anggota - SmartLibrary</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --navy: #14283f;
            --navy-light: #203b59;
            --gold: #c9a45c;
            --cream: #f8f6f0;
            --muted: #8993a0;
            --border: #e9e5dc;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            background: var(--cream);
            color: var(--navy);
            font-family: 'DM Sans', sans-serif;
        }

        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            width: 255px;
            padding: 30px 20px;
            background: var(--navy);
            color: white;
            z-index: 100;
            display: flex;
            flex-direction: column;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0 10px 35px;
        }

        .brand-icon {
            width: 43px;
            height: 43px;
            display: grid;
            place-items: center;
            background: var(--gold);
            color: var(--navy);
            border-radius: 13px;
            font-size: 21px;
        }

        .brand-name {
            font-family: 'Playfair Display', serif;
            font-size: 22px;
            font-weight: 700;
        }

        .menu-label {
            color: #9daabd;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 2px;
            padding: 0 12px;
            margin-bottom: 12px;
        }

        .sidebar a {
            display: flex;
            align-items: center;
            gap: 13px;
            color: #d5dce5;
            text-decoration: none;
            padding: 13px 14px;
            border-radius: 10px;
            margin-bottom: 6px;
            font-size: 13px;
            transition: .2s;
        }

        .sidebar a:hover,
        .sidebar a.active {
            color: white;
            background: var(--navy-light);
        }

        .sidebar a.active {
            border-left: 3px solid var(--gold);
        }

        .sidebar a i { font-size: 17px; }

        .sidebar-bottom { margin-top: auto; }

        .logout-btn {
            width: 100%;
            padding: 12px;
            border: 1px solid rgba(255,255,255,.25);
            border-radius: 10px;
            color: white;
            background: transparent;
            font-size: 13px;
            transition: .2s;
        }

        .logout-btn:hover {
            background: white;
            color: var(--navy);
        }

        .main-content {
            margin-left: 255px;
            padding: 35px 40px;
            min-height: 100vh;
        }

        .eyebrow {
            color: var(--gold);
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-bottom: 7px;
        }

        .page-title {
            font-family: 'Playfair Display', serif;
            font-size: 32px;
            font-weight: 700;
            margin: 0;
        }

        .page-subtitle {
            color: var(--muted);
            font-size: 13px;
            margin-top: 7px;
            margin-bottom: 25px;
        }

        .form-banner {
            position: relative;
            overflow: hidden;
            border-radius: 18px;
            padding: 27px 30px;
            margin-bottom: 25px;
            color: white;
            background:
                linear-gradient(90deg, rgba(20,40,63,.96), rgba(20,40,63,.72)),
                url('https://images.unsplash.com/photo-1507842217343-583bb7270b66?auto=format&fit=crop&w=1400&q=85') center/cover;
        }

        .form-banner h2 {
            position: relative;
            font-family: 'Playfair Display', serif;
            font-size: 24px;
            margin-bottom: 8px;
        }

        .form-banner p {
            position: relative;
            color: #e0e5eb;
            font-size: 13px;
            margin: 0;
        }

        .banner-icon {
            position: absolute;
            right: 40px;
            top: 20px;
            font-size: 85px;
            color: rgba(255,255,255,.12);
        }

        .form-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 16px;
            box-shadow: 0 8px 30px rgba(20,40,63,.035);
            overflow: hidden;
        }

        .form-card-header {
            padding: 22px 26px;
            border-bottom: 1px solid var(--border);
        }

        .form-card-header h5 {
            font-family: 'Playfair Display', serif;
            font-size: 19px;
            font-weight: 700;
            margin: 0;
        }

        .form-card-header p {
            color: var(--muted);
            font-size: 12px;
            margin: 5px 0 0;
        }

        .form-card-body { padding: 26px; }

        .section-heading {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 20px;
        }

        .section-icon {
            width: 40px;
            height: 40px;
            display: grid;
            place-items: center;
            border-radius: 11px;
            background: #f5f0e5;
            color: #a78342;
            font-size: 18px;
        }

        .section-heading h6 {
            font-weight: 700;
            margin: 0;
            color: var(--navy);
            font-size: 14px;
        }

        .section-heading small {
            display: block;
            color: var(--muted);
            font-size: 11px;
            margin-top: 3px;
        }

        .form-label {
            color: #394b60;
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .form-control,
        .form-select {
            border: 1px solid var(--border);
            border-radius: 9px;
            padding: 11px 13px;
            font-size: 12px;
            color: var(--navy);
            background-color: #fff;
            box-shadow: none !important;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--gold);
        }

        .form-control::placeholder { color: #adb4bd; }

        textarea.form-control { resize: vertical; }

        .form-divider {
            border-color: var(--border);
            margin: 26px 0;
            opacity: 1;
        }

        .password-note {
            background: #f8f6f0;
            color: #667386;
            border-radius: 9px;
            padding: 12px 14px;
            font-size: 11px;
            margin-bottom: 20px;
        }

        .btn-gold {
            background: var(--gold);
            border: 1px solid var(--gold);
            color: var(--navy);
            font-size: 12px;
            font-weight: 700;
            padding: 11px 19px;
            border-radius: 9px;
        }

        .btn-gold:hover {
            background: #b68e45;
            border-color: #b68e45;
            color: var(--navy);
        }

        .btn-back {
            background: white;
            color: #687486;
            border: 1px solid var(--border);
            font-size: 12px;
            font-weight: 600;
            padding: 11px 19px;
            border-radius: 9px;
            text-decoration: none;
        }

        .btn-back:hover {
            background: #f5f2ea;
            color: var(--navy);
        }

        .alert {
            border-radius: 10px;
            font-size: 13px;
        }

        .required-mark { color: #c45b5b; }

        @media (max-width: 900px) {
            .sidebar { width: 210px; }
            .main-content {
                margin-left: 210px;
                padding: 25px 20px;
            }
        }

        @media (max-width: 650px) {
            .sidebar {
                position: relative;
                width: 100%;
                min-height: auto;
                padding: 18px;
            }

            .brand { padding-bottom: 15px; }
            .sidebar-bottom { margin-top: 15px; }

            .main-content {
                margin-left: 0;
                padding: 22px 14px;
            }

            .page-title { font-size: 26px; }
            .form-card-body { padding: 18px; }

            .banner-icon {
                right: 12px;
                font-size: 60px;
            }
        }
    </style>
</head>

<body>

<aside class="sidebar">
    <div class="brand">
        <div class="brand-icon">
            <i class="bi bi-book-half"></i>
        </div>
        <div class="brand-name">SmartLibrary</div>
    </div>

    <div class="menu-label">MENU UTAMA</div>

    <a href="{{ route('staff.dashboard') }}">
        <i class="bi bi-grid"></i> Dashboard
    </a>

    <a href="{{ route('staff.books.index') }}">
        <i class="bi bi-book"></i> Data Buku
    </a>

    <a href="{{ route('staff.categories.index') }}">
        <i class="bi bi-tags"></i> Data Kategori
    </a>

    <a href="{{ route('staff.members.index') }}" class="active">
        <i class="bi bi-people"></i> Data Anggota
    </a>

    <div class="sidebar-bottom">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="logout-btn">
                <i class="bi bi-box-arrow-left me-2"></i> Logout
            </button>
        </form>
    </div>
</aside>

<main class="main-content">

    <div class="eyebrow">Manajemen Perpustakaan</div>
    <h1 class="page-title">Tambah Anggota</h1>
    <p class="page-subtitle">
        Daftarkan anggota baru dan buat akun login SmartLibrary.
    </p>

    <section class="form-banner">
        <i class="bi bi-person-plus-fill banner-icon"></i>
        <h2>Selamat Datang Anggota Baru</h2>
        <p>
            Lengkapi informasi anggota dan buat akun agar anggota dapat
            mengakses layanan perpustakaan.
        </p>
    </section>

    @if($errors->any())
        <div class="alert alert-danger">
            <strong><i class="bi bi-exclamation-circle me-2"></i>Periksa kembali data berikut:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if(session('success'))
        <div class="alert alert-success">
            <i class="bi bi-check-circle me-2"></i>
            {{ session('success') }}
        </div>
    @endif

    <section class="form-card">

        <div class="form-card-header">
            <h5><i class="bi bi-person-vcard me-2"></i>Formulir Anggota</h5>
            <p>Isi semua informasi yang diperlukan pada formulir berikut.</p>
        </div>

        <div class="form-card-body">

            <form action="{{ route('staff.members.store') }}" method="POST">
                @csrf

                <div class="section-heading">
                    <div class="section-icon">
                        <i class="bi bi-person-lines-fill"></i>
                    </div>
                    <div>
                        <h6>Data Anggota</h6>
                        <small>Informasi pribadi anggota perpustakaan</small>
                    </div>
                </div>

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Kode Anggota <span class="required-mark">*</span></label>
                        <input
                            type="text"
                            name="member_code"
                            class="form-control"
                            value="{{ old('member_code') }}"
                            placeholder="Contoh: AGT001"
                            required
                        >
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nama Lengkap <span class="required-mark">*</span></label>
                        <input
                            type="text"
                            name="name"
                            class="form-control"
                            value="{{ old('name') }}"
                            placeholder="Masukkan nama anggota"
                            required
                        >
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Email <span class="required-mark">*</span></label>
                        <input
                            type="email"
                            name="email"
                            class="form-control"
                            value="{{ old('email') }}"
                            placeholder="contoh@email.com"
                            required
                        >
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nomor HP</label>
                        <input
                            type="text"
                            name="phone"
                            class="form-control"
                            value="{{ old('phone') }}"
                            placeholder="Masukkan nomor HP"
                        >
                    </div>

                    <div class="col-md-12 mb-3">
                        <label class="form-label">Alamat</label>
                        <textarea
                            name="address"
                            class="form-control"
                            rows="3"
                            placeholder="Masukkan alamat anggota"
                        >{{ old('address') }}</textarea>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Tanggal Bergabung <span class="required-mark">*</span></label>
                        <input
                            type="date"
                            name="join_date"
                            class="form-control"
                            value="{{ old('join_date', date('Y-m-d')) }}"
                            required
                        >
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Status Anggota <span class="required-mark">*</span></label>
                        <select name="status" class="form-select" required>
                            <option value="active"
                                {{ old('status', 'active') == 'active' ? 'selected' : '' }}>
                                Aktif
                            </option>
                            <option value="inactive"
                                {{ old('status') == 'inactive' ? 'selected' : '' }}>
                                Tidak Aktif
                            </option>
                        </select>
                    </div>

                </div>

                <hr class="form-divider">

                <div class="section-heading">
                    <div class="section-icon">
                        <i class="bi bi-shield-lock"></i>
                    </div>
                    <div>
                        <h6>Akun Login Anggota</h6>
                        <small>Informasi keamanan untuk masuk ke SmartLibrary</small>
                    </div>
                </div>

                <div class="password-note">
                    <i class="bi bi-info-circle me-2"></i>
                    Buat password minimal 8 karakter. Anggota akan menggunakan
                    password ini untuk masuk ke halaman Member SmartLibrary.
                </div>

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Password <span class="required-mark">*</span></label>
                        <input
                            type="password"
                            name="password"
                            class="form-control"
                            placeholder="Minimal 8 karakter"
                            minlength="8"
                            required
                        >
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Konfirmasi Password <span class="required-mark">*</span></label>
                        <input
                            type="password"
                            name="password_confirmation"
                            class="form-control"
                            placeholder="Ulangi password"
                            minlength="8"
                            required
                        >
                    </div>

                </div>

                <hr class="form-divider">

                <div class="d-flex gap-2 flex-wrap">
                    <button type="submit" class="btn btn-gold">
                        <i class="bi bi-person-check me-2"></i>Simpan Anggota
                    </button>

                    <a href="{{ route('staff.members.index') }}" class="btn-back">
                        <i class="bi bi-arrow-left me-2"></i>Kembali
                    </a>
                </div>

            </form>

        </div>
    </section>

    <div class="text-center mt-4 text-secondary" style="font-size:11px;">
        © {{ date('Y') }} SmartLibrary. All rights reserved.
    </div>

</main>

</body>
</html>
