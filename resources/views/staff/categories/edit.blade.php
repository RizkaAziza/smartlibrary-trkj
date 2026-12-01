
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Kategori - SmartLibrary</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        :root {
            --navy: #14283f;
            --navy-light: #203b58;
            --gold: #c9a45c;
            --cream: #f8f6f0;
            --muted: #788391;
        }

        * {
            box-sizing: border-box;
        }

        body {
            background: var(--cream);
            color: var(--navy);
            font-family: 'DM Sans', sans-serif;
            min-height: 100vh;
        }

        .sidebar {
            min-height: 100vh;
            background: var(--navy);
            color: white;
            padding: 28px 18px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0 10px 28px;
            border-bottom: 1px solid rgba(255,255,255,.12);
            margin-bottom: 25px;
        }

        .brand-icon {
            width: 43px;
            height: 43px;
            border-radius: 13px;
            background: rgba(201,164,92,.18);
            color: var(--gold);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
        }

        .brand-name {
            font-family: 'Playfair Display', serif;
            font-size: 19px;
            font-weight: 700;
            margin: 0;
        }

        .brand-subtitle {
            color: #aab7c5;
            font-size: 10px;
            letter-spacing: 1.2px;
            text-transform: uppercase;
        }

        .sidebar-label {
            color: #8292a4;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.5px;
            padding: 0 12px;
            margin-bottom: 12px;
        }

        .sidebar a {
            display: flex;
            align-items: center;
            gap: 12px;
            color: #d5dde6;
            text-decoration: none;
            padding: 12px 14px;
            border-radius: 10px;
            margin-bottom: 7px;
            font-size: 13px;
            font-weight: 500;
            transition: .2s;
        }

        .sidebar a i {
            font-size: 17px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: rgba(201,164,92,.16);
            color: var(--gold);
        }

        .sidebar hr {
            border-color: rgba(255,255,255,.15);
            margin: 25px 0;
        }

        .logout-btn {
            border: 1px solid rgba(255,255,255,.3);
            color: #e1e7ee;
            border-radius: 10px;
            padding: 10px;
            font-size: 13px;
            transition: .2s;
        }

        .logout-btn:hover {
            background: #fff;
            color: var(--navy);
        }

        .content {
            padding: 35px;
        }

        .top-label {
            color: var(--gold);
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-bottom: 8px;
        }

        .page-title {
            font-family: 'Playfair Display', serif;
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .page-subtitle {
            color: var(--muted);
            font-size: 14px;
            margin-bottom: 30px;
        }

        .main-card {
            background: white;
            border: 1px solid #eee9dd;
            border-radius: 18px;
            box-shadow: 0 10px 30px rgba(20,40,63,.05);
            overflow: hidden;
            max-width: 850px;
        }

        .card-heading {
            padding: 23px 26px;
            border-bottom: 1px solid #eeeae2;
        }

        .card-heading h5 {
            font-family: 'Playfair Display', serif;
            font-size: 19px;
            margin: 0;
        }

        .card-heading p {
            color: var(--muted);
            font-size: 12px;
            margin: 5px 0 0;
        }

        .form-area {
            padding: 28px;
        }

        .form-label {
            color: var(--navy);
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 9px;
        }

        .form-control {
            border: 1px solid #e4e5e5;
            border-radius: 10px;
            padding: 12px 14px;
            font-family: 'DM Sans', sans-serif;
            font-size: 13px;
            color: var(--navy);
            background: #fff;
        }

        .form-control:focus {
            border-color: var(--gold);
            box-shadow: 0 0 0 3px rgba(201,164,92,.14);
        }

        .form-control::placeholder {
            color: #aab1ba;
        }

        textarea.form-control {
            min-height: 125px;
            resize: vertical;
        }

        .form-hint {
            color: #929ba6;
            font-size: 11px;
            margin-top: 7px;
        }

        .btn-gold {
            background: var(--gold);
            border: 1px solid var(--gold);
            color: var(--navy);
            border-radius: 9px;
            padding: 11px 19px;
            font-size: 13px;
            font-weight: 700;
            transition: .2s;
        }

        .btn-gold:hover {
            background: #b58d45;
            border-color: #b58d45;
            color: white;
        }

        .btn-back {
            background: #edf1f5;
            border: 1px solid #e1e6eb;
            color: var(--navy);
            border-radius: 9px;
            padding: 11px 19px;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            transition: .2s;
        }

        .btn-back:hover {
            background: var(--navy);
            color: white;
        }

        .alert {
            border-radius: 11px;
            font-size: 13px;
        }

        .bottom-note {
            max-width: 850px;
            text-align: center;
            color: #929ba6;
            font-size: 11px;
            margin-top: 25px;
        }

        @media (max-width: 767px) {
            .sidebar {
                min-height: auto;
                padding: 18px;
            }

            .brand {
                padding-bottom: 17px;
                margin-bottom: 17px;
            }

            .content {
                padding: 22px 15px;
            }

            .page-title {
                font-size: 27px;
            }

            .form-area {
                padding: 20px;
            }
        }
    </style>
</head>

<body>

<div class="container-fluid">
    <div class="row">

        <aside class="col-md-2 sidebar">

            <div class="brand">
                <div class="brand-icon">
                    <i class="bi bi-book-half"></i>
                </div>
                <div>
                    <h4 class="brand-name">SmartLibrary</h4>
                    <div class="brand-subtitle">Library Management</div>
                </div>
            </div>

            <div class="sidebar-label">MENU UTAMA</div>

            <a href="{{ route('staff.dashboard') }}">
                <i class="bi bi-grid-1x2"></i>
                Dashboard
            </a>

            <a href="{{ route('staff.books.index') }}">
                <i class="bi bi-book"></i>
                Data Buku
            </a>

            <a href="{{ route('staff.categories.index') }}" class="active">
                <i class="bi bi-tags"></i>
                Data Kategori
            </a>

            <hr>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn logout-btn w-100">
                    <i class="bi bi-box-arrow-right me-2"></i>
                    Logout
                </button>
            </form>

        </aside>

        <main class="col-md-10 content">

            <div class="top-label">Manajemen Koleksi</div>

            <h1 class="page-title">Edit Kategori</h1>

            <p class="page-subtitle">
                Perbarui informasi kategori buku SmartLibrary.
            </p>

            <div class="main-card">

                <div class="card-heading">
                    <h5>
                        <i class="bi bi-pencil-square me-2" style="color: var(--gold);"></i>
                        Perbarui Informasi Kategori
                    </h5>
                    <p>Ubah nama atau deskripsi kategori sesuai kebutuhan.</p>
                </div>

                <div class="form-area">

                    @if($errors->any())
                        <div class="alert alert-danger">
                            <div class="fw-bold mb-2">
                                <i class="bi bi-exclamation-circle me-2"></i>
                                Terdapat kesalahan input:
                            </div>

                            <ul class="mb-0 ps-4">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('staff.categories.update', $category->id) }}"
                          method="POST">

                        @csrf
                        @method('PUT')

                        <div class="mb-4">
                            <label class="form-label">
                                Nama Kategori <span class="text-danger">*</span>
                            </label>

                            <input type="text"
                                   name="name"
                                   class="form-control"
                                   value="{{ old('name', $category->name) }}"
                                   maxlength="100"
                                   required>

                            <div class="form-hint">
                                Nama kategori maksimal 100 karakter.
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Deskripsi</label>

                            <textarea name="description"
                                      class="form-control"
                                      rows="4"
                                      placeholder="Masukkan deskripsi kategori">{{ old('description', $category->description) }}</textarea>

                            <div class="form-hint">
                                Perbarui penjelasan kategori buku jika diperlukan.
                            </div>
                        </div>

                        <div class="d-flex flex-wrap gap-2 pt-2">

                            <button type="submit" class="btn btn-gold">
                                <i class="bi bi-check2-circle me-1"></i>
                                Simpan Perubahan
                            </button>

                            <a href="{{ route('staff.categories.index') }}" class="btn-back">
                                <i class="bi bi-arrow-left me-1"></i>
                                Kembali
                            </a>

                        </div>

                    </form>

                </div>
            </div>

            <div class="bottom-note">
                SmartLibrary &copy; {{ date('Y') }} · Sistem Informasi Perpustakaan
            </div>

        </main>

    </div>
</div>

</body>
</html>