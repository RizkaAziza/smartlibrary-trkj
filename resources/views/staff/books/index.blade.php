
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Data Buku - SmartLibrary</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --navy: #14283f;
            --navy-light: #203b58;
            --gold: #c9a45c;
            --gold-light: #ead8ad;
            --cream: #f8f6f0;
            --white: #ffffff;
            --text: #26384b;
            --muted: #8793a0;
            --border: #eee9df;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: var(--cream);
            font-family: 'DM Sans', sans-serif;
            color: var(--text);
        }

        .sidebar {
            width: 260px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            padding: 27px 19px;
            background: var(--navy);
            color: white;
            z-index: 1000;
            display: flex;
            flex-direction: column;
            overflow-y: auto;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 4px 9px;
            font-family: 'Playfair Display', serif;
            font-size: 23px;
            font-weight: 700;
            letter-spacing: .2px;
        }

        .brand-icon {
            width: 42px;
            height: 42px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 13px;
            background: var(--gold);
            color: var(--navy);
            font-size: 22px;
        }

        .brand-subtitle {
            color: #aebbc8;
            font-size: 11px;
            margin: 4px 0 0 61px;
            letter-spacing: 1.5px;
            text-transform: uppercase;
        }

        .sidebar-label {
            margin: 42px 12px 13px;
            color: #8294a7;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.8px;
            text-transform: uppercase;
        }

        .sidebar-menu a {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 13px 14px;
            margin-bottom: 7px;
            border-radius: 11px;
            color: #c2ccd6;
            text-decoration: none;
            font-size: 13px;
            font-weight: 500;
            transition: .25s;
        }

        .sidebar-menu a i {
            font-size: 17px;
            width: 21px;
            text-align: center;
        }

        .sidebar-menu a:hover {
            background: rgba(255,255,255,.08);
            color: white;
        }

        .sidebar-menu a.active {
            background: rgba(201,164,92,.16);
            color: var(--gold-light);
            border-left: 3px solid var(--gold);
        }

        .sidebar-bottom {
            margin-top: auto;
            padding-top: 25px;
        }

        .sidebar-note {
            padding: 15px;
            margin-bottom: 18px;
            border: 1px solid rgba(255,255,255,.1);
            border-radius: 13px;
            background: rgba(255,255,255,.045);
        }

        .sidebar-note i {
            color: var(--gold);
            font-size: 20px;
        }

        .sidebar-note p {
            margin: 8px 0 0;
            color: #aebbc8;
            font-size: 11px;
            line-height: 1.7;
        }

        .logout-btn {
            width: 100%;
            padding: 11px;
            border: 1px solid rgba(255,255,255,.16);
            border-radius: 10px;
            background: rgba(255,255,255,.06);
            color: #e7caca;
            font-size: 13px;
            font-weight: 600;
            transition: .2s;
        }

        .logout-btn:hover {
            background: #963e43;
            color: white;
        }

        .main {
            margin-left: 260px;
            padding: 34px 40px;
            min-height: 100vh;
        }

        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 30px;
        }

        .breadcrumb-text {
            color: var(--muted);
            font-size: 12px;
        }

        .breadcrumb-text span {
            color: var(--gold);
            font-weight: 700;
        }

        .staff-profile {
            display: flex;
            align-items: center;
            gap: 11px;
        }

        .profile-icon {
            width: 39px;
            height: 39px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: var(--navy);
            color: var(--gold-light);
            font-size: 17px;
        }

        .profile-label {
            font-size: 12px;
            font-weight: 700;
            color: var(--navy);
        }

        .profile-role {
            font-size: 10px;
            color: var(--muted);
        }

        .page-heading {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            flex-wrap: wrap;
            gap: 18px;
            margin-bottom: 26px;
        }

        .page-title {
            font-family: 'Playfair Display', serif;
            font-size: 30px;
            font-weight: 700;
            color: var(--navy);
            margin: 0 0 7px;
        }

        .page-subtitle {
            font-size: 13px;
            color: var(--muted);
            margin: 0;
        }

        .btn-gold {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 19px;
            background: var(--gold);
            color: var(--navy);
            border: none;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            transition: .25s;
        }

        .btn-gold:hover {
            background: #b58d43;
            color: var(--navy);
            transform: translateY(-2px);
        }

        .alert {
            border: none;
            border-radius: 12px;
            font-size: 13px;
        }

        .collection-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 17px;
            box-shadow: 0 7px 25px rgba(20,40,63,.045);
            overflow: hidden;
        }

        .collection-header {
            padding: 23px 25px;
            border-bottom: 1px solid var(--border);
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
        }

        .collection-title {
            font-family: 'Playfair Display', serif;
            font-size: 19px;
            font-weight: 700;
            color: var(--navy);
            margin: 0 0 5px;
        }

        .collection-subtitle {
            font-size: 11px;
            color: var(--muted);
        }

        .collection-badge {
            padding: 9px 13px;
            border-radius: 30px;
            background: #f5efe1;
            color: #98753c;
            font-size: 11px;
            font-weight: 700;
        }

        .search-area {
            padding: 20px 25px 15px;
        }

        .search-input {
            min-height: 45px;
            border: 1px solid var(--border);
            border-radius: 9px 0 0 9px !important;
            padding: 10px 15px;
            font-size: 13px;
        }

        .search-input:focus {
            border-color: var(--gold);
            box-shadow: 0 0 0 3px rgba(201,164,92,.12);
        }

        .btn-search {
            background: var(--navy);
            color: white;
            border: none;
            padding: 0 19px;
            font-size: 12px;
            font-weight: 600;
        }

        .btn-search:hover {
            background: var(--navy-light);
            color: white;
        }

        .btn-reset {
            display: flex;
            align-items: center;
            padding: 0 15px;
            border: 1px solid var(--border);
            border-radius: 0 9px 9px 0 !important;
            color: #657383;
            text-decoration: none;
            font-size: 12px;
        }

        .btn-reset:hover {
            background: var(--cream);
            color: var(--navy);
        }

        .table-responsive {
            padding: 0 15px;
        }

        .table {
            margin-bottom: 0;
        }

        .table thead th {
            padding: 15px 12px;
            background: #f8f6f0;
            color: #788492;
            border-bottom: 1px solid var(--border);
            font-size: 10px;
            font-weight: 800;
            letter-spacing: .7px;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .table tbody td {
            padding: 15px 12px;
            border-color: #f1eee8;
            color: #536171;
            font-size: 12px;
            vertical-align: middle;
        }

        .table tbody tr:hover {
            background: #fcfbf8;
        }

        .book-cover {
            width: 52px;
            height: 69px;
            object-fit: cover;
            border-radius: 6px;
            box-shadow: 0 3px 9px rgba(20,40,63,.15);
        }

        .cover-placeholder {
            width: 52px;
            height: 69px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 6px;
            background: #f4efe3;
            color: var(--gold);
            font-size: 23px;
        }

        .book-title {
            max-width: 230px;
            color: var(--navy);
            font-size: 13px;
            font-weight: 700;
        }

        .book-meta {
            margin-top: 5px;
            color: var(--muted);
            font-size: 11px;
        }

        .category-badge {
            display: inline-block;
            padding: 7px 11px;
            border-radius: 30px;
            background: #f5efe1;
            color: #92713b;
            font-size: 10px;
            font-weight: 700;
        }

        .stock-badge {
            display: inline-block;
            padding: 7px 10px;
            border-radius: 30px;
            font-size: 10px;
            font-weight: 700;
        }

        .stock-available {
            background: #e8f3eb;
            color: #39784c;
        }

        .stock-empty {
            background: #f9e9e7;
            color: #b14c48;
        }

        .shelf-location {
            white-space: nowrap;
            color: #667687;
        }

        .action-btn {
            width: 31px;
            height: 31px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            font-size: 12px;
        }

        .btn-edit {
            background: #f5efe1;
            color: #98753c;
            border: none;
        }

        .btn-edit:hover {
            background: var(--gold);
            color: var(--navy);
        }

        .btn-stock {
            background: #e8f0f7;
            color: #315b7d;
            border: none;
        }

        .btn-stock:hover {
            background: var(--navy-light);
            color: white;
        }

        .btn-delete {
            background: #f9e9e7;
            color: #b14c48;
            border: none;
        }

        .btn-delete:hover {
            background: #b14c48;
            color: white;
        }

        .empty-state {
            padding: 55px 20px !important;
            text-align: center;
        }

        .empty-state i {
            display: block;
            margin-bottom: 13px;
            color: var(--gold);
            font-size: 43px;
        }

        .empty-state strong {
            color: var(--navy);
            font-size: 14px;
        }

        .empty-state div {
            margin-top: 7px;
            color: var(--muted);
            font-size: 11px;
        }

        .pagination-area {
            padding: 19px 25px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            border-top: 1px solid var(--border);
        }

        .pagination-info {
            color: var(--muted);
            font-size: 11px;
        }

        .pagination {
            margin: 0;
        }

        .pagination .page-link {
            color: var(--navy);
            border-color: var(--border);
            font-size: 11px;
        }

        .pagination .active .page-link {
            background: var(--navy);
            border-color: var(--navy);
            color: white;
        }

        .footer-text {
            margin-top: 28px;
            text-align: center;
            color: #a2a9af;
            font-size: 10px;
        }

        @media (max-width: 992px) {
            .sidebar {
                width: 225px;
            }

            .main {
                margin-left: 225px;
                padding: 28px 22px;
            }
        }

        @media (max-width: 768px) {
            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
                min-height: auto;
                padding: 18px;
            }

            .sidebar-label {
                margin-top: 22px;
            }

            .sidebar-bottom {
                margin-top: 15px;
            }

            .sidebar-note {
                display: none;
            }

            .main {
                margin-left: 0;
                padding: 22px 14px;
            }

            .page-title {
                font-size: 25px;
            }

            .topbar {
                margin-bottom: 23px;
            }

            .collection-header,
            .search-area,
            .pagination-area {
                padding-left: 15px;
                padding-right: 15px;
            }

            .pagination-area {
                align-items: flex-start;
            }
        }
    </style>
</head>

<body>

<aside class="sidebar">
    <div>
        <div class="brand">
            <div class="brand-icon">
                <i class="bi bi-book-half"></i>
            </div>
            SmartLibrary
        </div>

        <div class="brand-subtitle">Library Management</div>

        <div class="sidebar-label">Menu Utama</div>

        <nav class="sidebar-menu">
            <a href="{{ route('staff.dashboard') }}">
                <i class="bi bi-grid"></i>
                Dashboard
            </a>

            <a href="{{ route('staff.books.index') }}" class="active">
                <i class="bi bi-book"></i>
                Data Buku
            </a>

            <a href="{{ route('staff.categories.index') }}">
                <i class="bi bi-tags"></i>
                Data Kategori
            </a>

            <a href="{{ route('staff.members.index') }}">
                <i class="bi bi-people"></i>
                Data Anggota
            </a>

            <a href="{{ route('staff.loans.index') }}">
                <i class="bi bi-journal-arrow-up"></i>
                Peminjaman Buku
            </a>
        </nav>
    </div>

    <div class="sidebar-bottom">
        <div class="sidebar-note">
            <i class="bi bi-stars"></i>
            <p>
                Kelola koleksi perpustakaan dengan mudah melalui SmartLibrary.
            </p>
        </div>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="logout-btn">
                <i class="bi bi-box-arrow-right me-2"></i>
                Keluar dari Sistem
            </button>
        </form>
    </div>
</aside>

<main class="main">

    <div class="topbar">
        <div class="breadcrumb-text">
            SmartLibrary / <span>Data Buku</span>
        </div>

        <div class="staff-profile">
            <div class="profile-icon">
                <i class="bi bi-person"></i>
            </div>
            <div>
                <div class="profile-label">
                    {{ Auth::user()->name }}
                </div>
                <div class="profile-role">Staff Perpustakaan</div>
            </div>
        </div>
    </div>

    <div class="page-heading">
        <div>
            <h1 class="page-title">Manajemen Data Buku</h1>
            <p class="page-subtitle">
                Kelola dan pantau seluruh koleksi buku perpustakaan SmartLibrary.
            </p>
        </div>

        <a href="{{ route('staff.books.create') }}" class="btn-gold">
            <i class="bi bi-plus-lg"></i>
            Tambah Buku
        </a>
    </div>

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

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Terjadi kesalahan:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <section class="collection-card">

        <div class="collection-header">
            <div>
                <h5 class="collection-title">Daftar Koleksi Buku</h5>
                <div class="collection-subtitle">
                    Total {{ $books->total() }} buku ditemukan
                </div>
            </div>

            <span class="collection-badge">
                <i class="bi bi-collection me-1"></i>
                Koleksi Perpustakaan
            </span>
        </div>

        <div class="search-area">
            <form action="{{ route('staff.books.index') }}" method="GET">
                <div class="input-group">
                    <input
                        type="text"
                        name="search"
                        class="form-control search-input"
                        placeholder="Cari judul, penulis, atau ISBN..."
                        value="{{ $search }}"
                    >

                    <button class="btn btn-search" type="submit">
                        <i class="bi bi-search me-1"></i>
                        Cari
                    </button>

                    <a href="{{ route('staff.books.index') }}" class="btn-reset">
                        Reset
                    </a>
                </div>
            </form>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Cover</th>
                        <th>Informasi Buku</th>
                        <th>Kategori</th>
                        <th>Stok</th>
                        <th>Lokasi Rak</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($books as $book)
                        <tr>
                            <td>
                                {{ $books->firstItem() + $loop->index }}
                            </td>

                            <td>
                                @if($book->cover)
                                    <img
                                        src="{{ asset('storage/' . $book->cover) }}"
                                        class="book-cover"
                                        alt="Cover {{ $book->title }}"
                                    >
                                @else
                                    <div class="cover-placeholder">
                                        <i class="bi bi-book"></i>
                                    </div>
                                @endif
                            </td>

                            <td>
                                <div class="book-title">
                                    {{ $book->title }}
                                </div>

                                <div class="book-meta">
                                    <i class="bi bi-person me-1"></i>
                                    {{ $book->author }}
                                </div>

                                <div class="book-meta">
                                    ISBN: {{ $book->isbn ?? '-' }}
                                </div>
                            </td>

                            <td>
                                <span class="category-badge">
                                    {{ $book->category->name ?? '-' }}
                                </span>
                            </td>

                            <td>
                                @if($book->stock > 0)
                                    <span class="stock-badge stock-available">
                                        <i class="bi bi-check-circle me-1"></i>
                                        {{ $book->stock }} tersedia
                                    </span>
                                @else
                                    <span class="stock-badge stock-empty">
                                        <i class="bi bi-x-circle me-1"></i>
                                        Habis
                                    </span>
                                @endif
                            </td>

                            <td>
                                <span class="shelf-location">
                                    <i class="bi bi-geo-alt me-1"></i>
                                    {{ $book->shelf_location ?? '-' }}
                                </span>
                            </td>

                            <td>
                                <div class="d-flex justify-content-center gap-2">
                                    <a
                                        href="{{ route('staff.books.edit', $book->id) }}"
                                        class="action-btn btn-edit"
                                        title="Edit buku"
                                    >
                                        <i class="bi bi-pencil-square"></i>
                                    </a>

                                    <a href="{{ route('staff.books.stock.edit', $book->id) }}"
                                       class="action-btn btn-stock"
                                       title="Penyesuaian stok">
                                        <i class="bi bi-box-seam"></i>
                                    </a>

                                    <form
                                        action="{{ route('staff.books.destroy', $book->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus buku {{ $book->title }}?')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="action-btn btn-delete"
                                            title="Hapus buku"
                                        >
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="7" class="empty-state">
                                <i class="bi bi-journal-x"></i>
                                <strong>Belum ada data buku.</strong>
                                <div>
                                    Silakan tambahkan buku baru ke koleksi perpustakaan.
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination-area">
            <div class="pagination-info">
                Menampilkan {{ $books->firstItem() ?? 0 }}–{{ $books->lastItem() ?? 0 }}
                dari {{ $books->total() }} buku
            </div>

            {{ $books->links('pagination::bootstrap-5') }}
        </div>

    </section>

    <footer class="footer-text">
        &copy; {{ date('Y') }} SmartLibrary. Sistem Informasi Perpustakaan.
    </footer>

</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
