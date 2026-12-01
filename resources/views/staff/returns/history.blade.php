
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Pengembalian - SmartLibrary</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --navy: #14283f;
            --navy-light: #203c59;
            --gold: #c9a45c;
            --cream: #f8f6f0;
            --white: #ffffff;
            --muted: #7b8794;
            --border: #e9e5dc;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: var(--cream);
            color: #27364a;
            font-family: 'DM Sans', sans-serif;
        }

        .sidebar {
            width: 255px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background: var(--navy);
            color: white;
            padding: 28px 18px;
            display: flex;
            flex-direction: column;
            z-index: 100;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0 12px 30px;
            border-bottom: 1px solid rgba(255,255,255,.12);
        }

        .brand-icon {
            width: 43px;
            height: 43px;
            background: var(--gold);
            color: var(--navy);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
        }

        .brand-name {
            font-family: 'Playfair Display', serif;
            font-size: 22px;
            font-weight: 700;
        }

        .brand-subtitle {
            color: #c3cbd4;
            font-size: 10px;
            letter-spacing: 2px;
        }

        .menu-label {
            color: #aab7c5;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 2px;
            padding: 28px 13px 12px;
        }

        .sidebar a {
            color: #d5dce4;
            text-decoration: none;
            padding: 12px 14px;
            border-radius: 9px;
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 13px;
            margin-bottom: 5px;
            transition: .2s;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: rgba(201,164,92,.17);
            color: #e8c77f;
        }

        .sidebar a i {
            font-size: 17px;
            width: 20px;
        }

        .sidebar-bottom {
            margin-top: auto;
        }

        .logout-btn {
            width: 100%;
            border: 1px solid rgba(255,255,255,.17);
            background: transparent;
            color: #f0d9d9;
            padding: 12px;
            border-radius: 9px;
            text-align: left;
            font-size: 13px;
        }

        .logout-btn:hover {
            background: rgba(255,255,255,.08);
        }

        .main {
            margin-left: 255px;
            padding: 32px 38px;
            min-height: 100vh;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 28px;
        }

        .breadcrumb-text {
            color: var(--muted);
            font-size: 12px;
        }

        .profile {
            display: flex;
            align-items: center;
            gap: 11px;
            font-size: 13px;
            font-weight: 600;
        }

        .profile-icon {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: #e9dfca;
            color: var(--navy);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 17px;
        }

        .hero {
            min-height: 225px;
            border-radius: 17px;
            padding: 32px 35px;
            color: white;
            background:
                linear-gradient(90deg, rgba(15,35,56,.95), rgba(15,35,56,.72)),
                url('https://images.unsplash.com/photo-1507842217343-583bb7270b66?auto=format&fit=crop&w=1600&q=85') center/cover;
            display: flex;
            align-items: center;
            justify-content: space-between;
            overflow: hidden;
            margin-bottom: 25px;
        }

        .hero h1 {
            font-family: 'Playfair Display', serif;
            font-size: 31px;
            margin-bottom: 10px;
        }

        .hero p {
            color: #e0e5ea;
            font-size: 13px;
            margin: 0;
        }

        .hero-icon {
            font-size: 75px;
            color: rgba(230,199,127,.75);
            padding-right: 20px;
        }

        .stat-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 13px;
            padding: 20px 22px;
            display: flex;
            align-items: center;
            gap: 17px;
            margin-bottom: 25px;
            box-shadow: 0 5px 20px rgba(25,40,60,.035);
        }

        .stat-icon {
            width: 49px;
            height: 49px;
            border-radius: 12px;
            background: #f5eddc;
            color: #a9853f;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
        }

        .stat-label {
            color: var(--muted);
            font-size: 12px;
        }

        .stat-number {
            font-family: 'Playfair Display', serif;
            font-size: 27px;
            color: var(--navy);
            font-weight: 700;
        }

        .content-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 22px rgba(25,40,60,.035);
        }

        .content-header {
            padding: 22px 25px;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
        }

        .content-header h5 {
            color: var(--navy);
            font-family: 'Playfair Display', serif;
            font-size: 20px;
            margin: 0;
        }

        .content-header p {
            color: var(--muted);
            font-size: 12px;
            margin: 5px 0 0;
        }

        .btn-back {
            color: var(--navy);
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 9px 14px;
            font-size: 12px;
            text-decoration: none;
            white-space: nowrap;
        }

        .btn-back:hover {
            background: var(--navy);
            color: white;
        }

        .table-responsive {
            padding: 5px 20px 15px;
        }

        table {
            min-width: 900px;
        }

        thead th {
            color: #788494 !important;
            font-size: 10px;
            letter-spacing: .7px;
            text-transform: uppercase;
            font-weight: 700;
            padding: 16px 12px !important;
            background: #fbfaf7 !important;
            border-bottom: 1px solid var(--border) !important;
        }

        tbody td {
            padding: 16px 12px !important;
            vertical-align: middle;
            font-size: 12px;
            color: #465467;
            border-bottom: 1px solid #f0eee9;
        }

        tbody tr:hover {
            background: #fdfcf9;
        }

        .member-name,
        .book-name {
            color: var(--navy);
            font-weight: 700;
        }

        .date-text {
            white-space: nowrap;
            color: #586678;
        }

        .status-badge {
            display: inline-block;
            background: #e9f5ed;
            color: #34734a;
            padding: 6px 11px;
            border-radius: 30px;
            font-size: 10px;
            font-weight: 700;
            white-space: nowrap;
        }

        .note-text {
            max-width: 180px;
            line-height: 1.6;
            color: #687587;
        }

        .empty-state {
            text-align: center;
            padding: 65px 20px;
            color: var(--muted);
        }

        .empty-state i {
            display: block;
            font-size: 48px;
            color: #c9b88e;
            margin-bottom: 14px;
        }

        .empty-state h6 {
            color: var(--navy);
            font-weight: 700;
        }

        .pagination {
            margin: 15px 0 5px;
        }

        .pagination .page-link {
            color: var(--navy);
            border-color: var(--border);
            font-size: 12px;
        }

        .pagination .active .page-link {
            background: var(--navy);
            border-color: var(--navy);
            color: white;
        }

        .footer {
            text-align: center;
            color: #9aa2ad;
            font-size: 11px;
            padding: 25px 0 5px;
        }

        @media (max-width: 900px) {
            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
            }

            .sidebar-bottom {
                margin-top: 20px;
            }

            .main {
                margin-left: 0;
                padding: 22px 16px;
            }

            .hero {
                min-height: 190px;
                padding: 25px;
            }

            .hero h1 {
                font-size: 25px;
            }

            .hero-icon {
                font-size: 48px;
            }
        }

        @media (max-width: 576px) {
            .topbar {
                align-items: flex-start;
                gap: 12px;
            }

            .hero-icon {
                display: none;
            }

            .content-header {
                align-items: flex-start;
                flex-direction: column;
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
        <div>
            <div class="brand-name">SmartLibrary</div>
            <div class="brand-subtitle">LIBRARY MANAGEMENT</div>
        </div>
    </div>

    <div class="menu-label">MENU UTAMA</div>

    <a href="{{ route('staff.dashboard') }}">
        <i class="bi bi-grid-1x2"></i> Dashboard
    </a>

    <a href="{{ route('staff.books.index') }}">
        <i class="bi bi-book"></i> Data Buku
    </a>

    <a href="{{ route('staff.categories.index') }}">
        <i class="bi bi-tags"></i> Kategori
    </a>

    <a href="{{ route('staff.members.index') }}">
        <i class="bi bi-people"></i> Anggota
    </a>

    <a href="{{ route('staff.loans.index') }}">
        <i class="bi bi-journal-arrow-up"></i> Peminjaman
    </a>

    <a href="{{ route('staff.returns.index') }}">
        <i class="bi bi-arrow-return-left"></i> Pengembalian
    </a>

    <a href="{{ route('staff.returns.history') }}" class="active">
        <i class="bi bi-clock-history"></i> Riwayat Pengembalian
    </a>

    <div class="sidebar-bottom">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="logout-btn">
                <i class="bi bi-box-arrow-left me-2"></i> Keluar
            </button>
        </form>
    </div>
</aside>

<main class="main">

    <div class="topbar">
        <div class="breadcrumb-text">
            SmartLibrary / Pengembalian / Riwayat
        </div>

        <div class="profile">
            <div class="profile-icon">
                <i class="bi bi-person"></i>
            </div>
            <span>Petugas Perpustakaan</span>
        </div>
    </div>

    <section class="hero">
        <div>
            <div class="mb-2" style="color:#e6c77f;font-size:11px;letter-spacing:2px;font-weight:700;">
                DOKUMENTASI PERPUSTAKAAN
            </div>
            <h1>Arsip Pengembalian Buku</h1>
            <p>Kelola dan pantau seluruh catatan pengembalian buku perpustakaan.</p>
        </div>

        <div class="hero-icon">
            <i class="bi bi-journal-check"></i>
        </div>
    </section>

    <div class="row">
        <div class="col-md-6 col-lg-4">
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="bi bi-journal-check"></i>
                </div>
                <div>
                    <div class="stat-label">Total Pengembalian</div>
                    <div class="stat-number">{{ $returns->total() }}</div>
                </div>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-circle me-2"></i>
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <section class="content-card">
        <div class="content-header">
            <div>
                <h5>Riwayat Pengembalian</h5>
                <p>Daftar buku yang telah dikembalikan oleh anggota.</p>
            </div>

            <a href="{{ route('staff.returns.index') }}" class="btn-back">
                <i class="bi bi-arrow-left me-1"></i> Kembali
            </a>
        </div>

        @if($returns->count() > 0)
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Nama Anggota</th>
                            <th>Judul Buku</th>
                            <th>Tanggal Pinjam</th>
                            <th>Batas Kembali</th>
                            <th>Tanggal Dikembalikan</th>
                            <th>Kondisi / Catatan</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($returns as $return)
                            <tr>
                                <td>
                                    {{ $returns->firstItem() + $loop->index }}
                                </td>

                                <td>
                                    <div class="member-name">
                                        {{ $return->loan?->member?->name ?? '-' }}
                                    </div>
                                </td>

                                <td>
                                    <div class="book-name">
                                        {{ $return->loan?->book?->title ?? '-' }}
                                    </div>
                                </td>

                                <td class="date-text">
                                    {{ $return->loan?->loan_date ? \Carbon\Carbon::parse($return->loan->loan_date)->format('d-m-Y') : '-' }}
                                </td>

                                <td class="date-text">
                                    {{ $return->loan?->due_date ? \Carbon\Carbon::parse($return->loan->due_date)->format('d-m-Y') : '-' }}
                                </td>

                                <td class="date-text">
                                    {{ $return->return_date ? \Carbon\Carbon::parse($return->return_date)->format('d-m-Y') : '-' }}
                                </td>

                                <td>
                                    <div class="note-text">
                                        {{ $return->condition_note ?: 'Tidak ada catatan' }}
                                    </div>
                                </td>

                                <td>
                                    <span class="status-badge">
                                        <i class="bi bi-check-circle-fill me-1"></i>
                                        Dikembalikan
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="d-flex justify-content-end mt-3">
                    {{ $returns->links() }}
                </div>
            </div>
        @else
            <div class="empty-state">
                <i class="bi bi-journal-x"></i>
                <h6>Belum Ada Riwayat Pengembalian</h6>
                <p class="mb-0">Data pengembalian buku akan tampil di halaman ini.</p>
            </div>
        @endif
    </section>

    <div class="footer">
        © {{ date('Y') }} SmartLibrary. Sistem Informasi Manajemen Perpustakaan.
    </div>

</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
