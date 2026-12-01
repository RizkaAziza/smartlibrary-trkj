
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Katalog Buku - SmartLibrary</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --pink: #c9a45c;
            --dark-pink: #14283f;
            --soft-pink: #f8f6f0;
            --light-pink: #f2eadb;
        }

        * {
            box-sizing: border-box;
        }

        body {
            background: var(--soft-pink);
            font-family: 'DM Sans', sans-serif;
            color: #40323a;
        }

        .sidebar {
            min-height: 100vh;
            background: linear-gradient(180deg, #14283f, #64203f);
            color: white;
            padding: 28px 18px;
        }

        .brand {
            font-size: 23px;
            font-weight: 800;
            margin-bottom: 35px;
        }

        .brand i {
            margin-right: 8px;
            color: #c9a45c;
        }

        .menu-label {
            color: #d8c18f;
            font-size: 11px;
            font-weight: bold;
            letter-spacing: 1.5px;
            margin: 22px 10px 10px;
        }

        .sidebar a {
            display: flex;
            align-items: center;
            gap: 12px;
            color: #fff;
            text-decoration: none;
            padding: 13px 14px;
            border-radius: 10px;
            margin-bottom: 7px;
            transition: .2s;
            font-size: 14px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #203b59;
            color: white;
        }

        .sidebar a i {
            font-size: 17px;
        }

        .logout-btn {
            border: 1px solid #c9a45c;
            color: white;
            border-radius: 10px;
            padding: 11px;
        }

        .logout-btn:hover {
            background: white;
            color: var(--dark-pink);
        }

        .content {
            padding: 32px;
        }

        .page-title {
            font-family: 'Playfair Display', serif;
            color: var(--dark-pink);
            font-weight: 800;
        }

        .subtitle {
            color: #788392;
            font-size: 14px;
        }

        .welcome-banner {
            background: linear-gradient(90deg, rgba(20,40,63,.96), rgba(20,40,63,.65)), url('https://images.unsplash.com/photo-1507842217343-583bb7270b66?auto=format&fit=crop&w=1600&q=85') center/cover;
            color: white;
            border-radius: 18px;
            padding: 27px 30px;
            margin-bottom: 25px;
            position: relative;
            overflow: hidden;
        }

        .welcome-banner h3 {
            font-weight: 800;
        }

        .welcome-banner p {
            color: #ffe3ee;
            margin-bottom: 0;
        }

        .banner-icon {
            position: absolute;
            right: 35px;
            top: 10px;
            font-size: 95px;
            opacity: .16;
        }

        .search-card,
        .book-card,
        .stat-card {
            background: white;
            border: 1px solid #e9e3d8;
            border-radius: 15px;
            box-shadow: 0 5px 18px rgba(20,40,63,.05);
        }

        .search-card {
            padding: 18px;
            margin-bottom: 22px;
        }

        .search-input {
            min-height: 48px;
            border: 1px solid #d8cdbb;
            border-radius: 10px 0 0 10px;
            box-shadow: none !important;
        }

        .search-input:focus {
            border-color: var(--pink);
        }

        .btn-pink {
            background: var(--pink);
            color: white;
            border: none;
            border-radius: 0 10px 10px 0;
            padding: 0 22px;
            font-weight: 600;
        }

        .btn-pink:hover {
            background: var(--dark-pink);
            color: white;
        }

        .btn-reset {
            border: 1px solid #d8cdbb;
            color: #687481;
            border-radius: 10px;
            margin-left: 8px;
        }

        .btn-reset:hover {
            background: var(--light-pink);
        }

        .stat-card {
            padding: 17px 20px;
            margin-bottom: 24px;
        }

        .stat-icon {
            width: 45px;
            height: 45px;
            border-radius: 12px;
            background: var(--light-pink);
            color: var(--dark-pink);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 21px;
        }

        .stat-number {
            color: var(--dark-pink);
            font-size: 23px;
            font-weight: 800;
        }

        .stat-label {
            color: #788392;
            font-size: 12px;
        }

        .section-heading {
            font-family: 'Playfair Display', serif;
            color: var(--dark-pink);
            font-weight: 800;
            font-size: 19px;
        }

        .book-card {
            height: 100%;
            overflow: hidden;
            transition: .25s ease;
        }

        .book-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 25px rgba(20,40,63,.13);
        }

        .cover-wrapper {
            height: 225px;
            background: linear-gradient(135deg, #fff0f6, #fce2ed);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 17px;
            overflow: hidden;
        }

        .book-cover {
            width: 100%;
            height: 100%;
            object-fit: contain;
            transition: .25s;
        }

        .book-card:hover .book-cover {
            transform: scale(1.04);
        }

        .no-cover {
            text-align: center;
            color: #c9a45c;
        }

        .no-cover i {
            display: block;
            font-size: 55px;
            margin-bottom: 8px;
        }

        .book-body {
            padding: 18px;
            display: flex;
            flex-direction: column;
            min-height: 250px;
        }

        .category-badge {
            display: inline-block;
            align-self: flex-start;
            background: #f2eadb;
            color: var(--dark-pink);
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
            margin-bottom: 12px;
        }

        .book-title {
            color: var(--dark-pink);
            font-size: 16px;
            font-weight: 800;
            line-height: 1.4;
            min-height: 44px;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .book-author {
            color: #687481;
            font-size: 13px;
            margin-bottom: 12px;
        }

        .book-info {
            font-size: 12px;
            color: #788392;
            margin-bottom: 6px;
        }

        .stock-badge {
            font-size: 12px;
            font-weight: 700;
        }

        .btn-detail {
            background: var(--pink);
            color: white;
            border-radius: 9px;
            padding: 10px;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            text-align: center;
            margin-top: auto;
            transition: .2s;
        }

        .btn-detail:hover {
            background: var(--dark-pink);
            color: white;
        }

        .empty-state {
            background: white;
            border: 1px dashed #d8c18f;
            border-radius: 15px;
            padding: 55px 20px;
            text-align: center;
        }

        .empty-state i {
            font-size: 55px;
            color: #c9a45c;
        }

        .empty-state h5 {
            color: var(--dark-pink);
            font-weight: 800;
            margin-top: 15px;
        }

        .pagination {
            justify-content: center;
        }

        .page-link {
            color: var(--dark-pink);
            border-color: #f0dce5;
        }

        .page-item.active .page-link {
            background: var(--pink);
            border-color: var(--pink);
        }

        footer {
            color: #9aa2aa;
            font-size: 12px;
            text-align: center;
            padding: 30px 0 5px;
        }

        @media (max-width: 767px) {
            .sidebar {
                min-height: auto;
                padding: 18px;
            }

            .brand {
                margin-bottom: 15px;
            }

            .sidebar a {
                display: inline-flex;
                margin-right: 4px;
                padding: 9px 11px;
                font-size: 12px;
            }

            .menu-label,
            .sidebar hr {
                display: none;
            }

            .logout-form {
                margin-top: 10px;
            }

            .content {
                padding: 18px 13px;
            }

            .welcome-banner {
                padding: 22px;
            }

            .banner-icon {
                right: 10px;
                font-size: 70px;
            }

            .cover-wrapper {
                height: 190px;
            }

            .book-body {
                min-height: 235px;
            }
        }
    </style>
</head>

<body>

<div class="container-fluid">
    <div class="row">

        <!-- SIDEBAR -->
        <aside class="col-md-2 sidebar">

            <div class="brand">
                <i class="bi bi-book-half"></i> SmartLibrary
            </div>

            <div class="menu-label">MENU UTAMA</div>

            <a href="{{ route('member.dashboard') }}">
                <i class="bi bi-grid"></i>
                Dashboard
            </a>

            <a href="{{ route('member.books.index') }}" class="active">
                <i class="bi bi-book"></i>
                Katalog Buku
            </a>

            <a href="{{ route('member.loans.index') }}">
                <i class="bi bi-journal-check"></i>
                Peminjaman Saya
            </a>

            <a href="{{ route('member.dashboard') }}#profil">
                <i class="bi bi-person-circle"></i>
                Profil Saya
            </a>

            <hr class="border-light opacity-25 my-4">

            <form action="{{ route('logout') }}" method="POST" class="logout-form">
                @csrf
                <button type="submit" class="btn logout-btn w-100">
                    <i class="bi bi-box-arrow-right me-2"></i>
                    Logout
                </button>
            </form>

        </aside>

        <!-- KONTEN UTAMA -->
        <main class="col-md-10 content">

            <!-- BANNER -->
            <section class="welcome-banner">
                <i class="bi bi-book-half banner-icon"></i>

                <h3>Jelajahi Koleksi Buku</h3>

                <p>
                    Temukan buku favoritmu dan nikmati pengalaman membaca
                    bersama SmartLibrary.
                </p>
            </section>

            <!-- JUDUL -->
            <div class="mb-4">
                <h3 class="page-title">Katalog Buku</h3>
                <p class="subtitle">
                    Temukan berbagai koleksi buku yang tersedia di perpustakaan.
                </p>
            </div>

            <!-- PENCARIAN -->
            <div class="search-card">
                <form action="{{ route('member.books.index') }}" method="GET">

                    <label class="fw-bold mb-2" style="color:#14283f;">
                        <i class="bi bi-search me-1"></i>
                        Cari Buku
                    </label>

                    <div class="d-flex">
                        <input
                            type="text"
                            name="search"
                            class="form-control search-input"
                            placeholder="Masukkan judul, penulis, atau ISBN..."
                            value="{{ $search ?? request('search') }}"
                        >

                        <button class="btn btn-pink" type="submit">
                            Cari
                        </button>

                        @if(!empty($search))
                            <a href="{{ route('member.books.index') }}"
                               class="btn btn-reset">
                                Reset
                            </a>
                        @endif
                    </div>

                </form>
            </div>

            <!-- STATISTIK -->
            <div class="row g-3">

                <div class="col-sm-6">
                    <div class="stat-card d-flex align-items-center gap-3">
                        <div class="stat-icon">
                            <i class="bi bi-collection"></i>
                        </div>

                        <div>
                            <div class="stat-number">
                                {{ number_format($books->total()) }}
                            </div>
                            <div class="stat-label">
                                Buku ditemukan
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-sm-6">
                    <div class="stat-card d-flex align-items-center gap-3">
                        <div class="stat-icon">
                            <i class="bi bi-bookmark-check"></i>
                        </div>

                        <div>
                            <div class="stat-number">
                                {{ $books->count() }}
                            </div>
                            <div class="stat-label">
                                Buku pada halaman ini
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <!-- DAFTAR BUKU -->
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3 mt-3">

                <h5 class="section-heading mb-0">
                    <i class="bi bi-bookshelf me-2"></i>
                    Koleksi Buku
                </h5>

                <small class="text-muted">
                    Menampilkan {{ $books->firstItem() ?? 0 }}
                    - {{ $books->lastItem() ?? 0 }}
                    dari {{ $books->total() }} buku
                </small>

            </div>

            <div class="row g-4">

                @forelse($books as $book)

                    <div class="col-6 col-lg-4 col-xl-3">

                        <div class="book-card">

                            <!-- COVER -->
                            <div class="cover-wrapper">

                                @if($book->cover)
                                    <img
                                        src="{{ asset('storage/' . $book->cover) }}"
                                        class="book-cover"
                                        alt="Cover {{ $book->title }}"
                                        loading="lazy"
                                        onerror="this.style.display='none';this.nextElementSibling.style.display='block';"
                                    >

                                    <div class="no-cover" style="display:none;">
                                        <i class="bi bi-book"></i>
                                        <span>Cover tidak tersedia</span>
                                    </div>
                                @else
                                    <div class="no-cover">
                                        <i class="bi bi-book"></i>
                                        <span>Cover tidak tersedia</span>
                                    </div>
                                @endif

                            </div>

                            <!-- INFORMASI BUKU -->
                            <div class="book-body">

                                <span class="category-badge">
                                    <i class="bi bi-bookmark me-1"></i>
                                    {{ $book->category?->name ?? 'Tanpa Kategori' }}
                                </span>

                                <h5 class="book-title">
                                    {{ $book->title }}
                                </h5>

                                <p class="book-author">
                                    <i class="bi bi-person me-1"></i>
                                    {{ $book->author ?? 'Penulis tidak diketahui' }}
                                </p>

                                <div class="book-info">
                                    <i class="bi bi-building me-1"></i>
                                    {{ $book->publisher ?? 'Penerbit tidak tersedia' }}
                                </div>

                                <div class="book-info">
                                    <i class="bi bi-calendar3 me-1"></i>
                                    Tahun: {{ $book->publication_year ?? '-' }}
                                </div>

                                <div class="book-info mb-3">
                                    <i class="bi bi-upc me-1"></i>
                                    ISBN: {{ $book->isbn ?? '-' }}
                                </div>

                                <!-- STOK -->
                                <div class="mb-3">

                                    @if($book->stock > 0)
                                        <span class="stock-badge text-success">
                                            <i class="bi bi-check-circle-fill me-1"></i>
                                            {{ $book->stock }} tersedia
                                        </span>
                                    @else
                                        <span class="stock-badge text-danger">
                                            <i class="bi bi-x-circle-fill me-1"></i>
                                            Stok habis
                                        </span>
                                    @endif

                                </div>

                                <!-- DETAIL -->
                                <a
                                    href="{{ route('member.books.show', $book->id) }}"
                                    class="btn-detail"
                                >
                                    <i class="bi bi-eye me-1"></i>
                                    Lihat Detail
                                </a>

                            </div>

                        </div>

                    </div>

                @empty

                    <div class="col-12">

                        <div class="empty-state">

                            <i class="bi bi-search"></i>

                            <h5>Buku Tidak Ditemukan</h5>

                            <p class="text-muted mb-3">
                                @if(!empty($search))
                                    Tidak ada buku yang cocok dengan pencarian
                                    "{{ $search }}".
                                @else
                                    Belum ada koleksi buku yang ditambahkan.
                                @endif
                            </p>

                            @if(!empty($search))
                                <a href="{{ route('member.books.index') }}"
                                   class="btn btn-pink rounded-3 px-4 py-2">
                                    Lihat Semua Buku
                                </a>
                            @endif

                        </div>

                    </div>

                @endforelse

            </div>

            <!-- PAGINATION -->
            @if($books->hasPages())
                <div class="mt-4">
                    {{ $books->appends(request()->query())->links('pagination::bootstrap-5') }}
                </div>
            @endif

            <!-- FOOTER -->
            <footer>
                &copy; {{ date('Y') }} SmartLibrary.
                All Rights Reserved.
            </footer>

        </main>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>