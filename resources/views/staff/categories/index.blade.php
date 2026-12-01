
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Data Kategori - SmartLibrary</title>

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
            background: #fff;
            border: 1px solid #eee9dd;
            border-radius: 18px;
            box-shadow: 0 10px 30px rgba(20,40,63,.05);
            overflow: hidden;
        }

        .card-heading {
            padding: 23px 25px;
            border-bottom: 1px solid #eeeae2;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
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

        .btn-gold {
            background: var(--gold);
            border: 1px solid var(--gold);
            color: var(--navy);
            border-radius: 9px;
            padding: 10px 16px;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            white-space: nowrap;
            transition: .2s;
        }

        .btn-gold:hover {
            background: #b58d45;
            border-color: #b58d45;
            color: white;
        }

        .table-wrap {
            padding: 8px 20px 20px;
        }

        .table {
            margin-bottom: 0;
            font-size: 13px;
        }

        .table thead th {
            background: #f7f5ef;
            color: #657285;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .7px;
            text-transform: uppercase;
            padding: 16px 13px;
            border-bottom: 1px solid #e9e5db;
            white-space: nowrap;
        }

        .table tbody td {
            padding: 16px 13px;
            color: #48586a;
            border-color: #f0eee8;
            vertical-align: middle;
        }

        .category-name {
            color: var(--navy);
            font-weight: 700;
        }

        .book-count {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 11px;
            background: #f5f0e4;
            color: #94743b;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
        }

        .btn-edit {
            background: #edf1f5;
            color: var(--navy);
            border: 1px solid #e1e6eb;
            border-radius: 7px;
            padding: 6px 11px;
            font-size: 12px;
            font-weight: 600;
        }

        .btn-edit:hover {
            background: var(--navy);
            color: white;
        }

        .btn-delete {
            background: #fbefed;
            color: #b65d50;
            border: 1px solid #f3ded9;
            border-radius: 7px;
            padding: 6px 11px;
            font-size: 12px;
            font-weight: 600;
        }

        .btn-delete:hover {
            background: #b65d50;
            color: white;
        }

        .empty-state {
            padding: 45px 15px !important;
            text-align: center;
            color: #929ba6 !important;
        }

        .empty-state i {
            display: block;
            font-size: 35px;
            color: var(--gold);
            margin-bottom: 12px;
        }

        .alert {
            border-radius: 11px;
            font-size: 13px;
        }

        .pagination {
            margin-top: 20px;
            margin-bottom: 0;
        }

        .pagination .page-link {
            color: var(--navy);
            border-color: #e8e5dc;
            font-size: 13px;
        }

        .pagination .active .page-link {
            background: var(--navy);
            border-color: var(--navy);
            color: white;
        }

        .bottom-note {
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

            .card-heading {
                align-items: flex-start;
                flex-direction: column;
            }

            .table-wrap {
                padding: 8px 12px 15px;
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

            <h1 class="page-title">Data Kategori</h1>

            <p class="page-subtitle">
                Kelola dan atur kategori koleksi buku SmartLibrary.
            </p>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    <i class="bi bi-check-circle me-2"></i>
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show">
                    <i class="bi bi-exclamation-circle me-2"></i>
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <div class="main-card">

                <div class="card-heading">
                    <div>
                        <h5>Daftar Kategori Buku</h5>
                        <p>Informasi kategori yang tersedia di perpustakaan</p>
                    </div>

                    <a href="{{ route('staff.categories.create') }}" class="btn-gold">
                        <i class="bi bi-plus-lg me-1"></i>
                        Tambah Kategori
                    </a>
                </div>

                <div class="table-wrap">
                    <div class="table-responsive">

                        <table class="table table-hover align-middle">

                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Kategori</th>
                                    <th>Deskripsi</th>
                                    <th>Jumlah Buku</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>

                            <tbody>

                                @forelse($categories as $category)
                                    <tr>
                                        <td>
                                            {{ $categories->firstItem() + $loop->index }}
                                        </td>

                                        <td>
                                            <span class="category-name">
                                                {{ $category->name }}
                                            </span>
                                        </td>

                                        <td>
                                            {{ $category->description ?? '-' }}
                                        </td>

                                        <td>
                                            <span class="book-count">
                                                <i class="bi bi-book"></i>
                                                {{ $category->books_count }} buku
                                            </span>
                                        </td>

                                        <td>
                                            <div class="d-flex gap-2">

                                                <a href="{{ route('staff.categories.edit', $category->id) }}"
                                                   class="btn btn-edit">
                                                    <i class="bi bi-pencil-square me-1"></i>
                                                    Edit
                                                </a>

                                                <form action="{{ route('staff.categories.destroy', $category->id) }}"
                                                      method="POST"
                                                      class="d-inline"
                                                      onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">

                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit" class="btn btn-delete">
                                                        <i class="bi bi-trash me-1"></i>
                                                        Hapus
                                                    </button>

                                                </form>

                                            </div>
                                        </td>
                                    </tr>

                                @empty
                                    <tr>
                                        <td colspan="5" class="empty-state">
                                            <i class="bi bi-tags"></i>
                                            Belum ada kategori buku.
                                        </td>
                                    </tr>
                                @endforelse

                            </tbody>

                        </table>

                    </div>

                    {{ $categories->links() }}

                </div>
            </div>

            <div class="bottom-note">
                SmartLibrary &copy; {{ date('Y') }} · Sistem Informasi Perpustakaan
            </div>

        </main>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
