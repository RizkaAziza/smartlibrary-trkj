
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Denda - SmartLibrary</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --navy: #14283f;
            --navy-light: #203c59;
            --gold: #c9a45c;
            --cream: #f8f6f0;
            --white: #fff;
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
            overflow-y: auto;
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
            padding-top: 25px;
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
            min-height: 220px;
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
            padding: 21px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            height: 100%;
            box-shadow: 0 5px 20px rgba(25,40,60,.035);
        }

        .stat-label {
            color: var(--muted);
            font-size: 12px;
        }

        .stat-number {
            font-family: 'Playfair Display', serif;
            font-size: 23px;
            color: var(--navy);
            font-weight: 700;
            margin-top: 8px;
            overflow-wrap: anywhere;
        }

        .stat-icon {
            width: 49px;
            height: 49px;
            min-width: 49px;
            border-radius: 12px;
            background: #f5eddc;
            color: #a9853f;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
        }

        .content-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 22px rgba(25,40,60,.035);
            margin-top: 25px;
        }

        .content-header {
            padding: 22px 25px;
            border-bottom: 1px solid var(--border);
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

        .table-responsive {
            padding: 5px 18px 15px;
        }

        .table {
            min-width: 1050px;
            margin-bottom: 0;
        }

        .table thead th {
            color: #788494;
            font-size: 10px;
            letter-spacing: .6px;
            text-transform: uppercase;
            font-weight: 700;
            padding: 16px 12px;
            background: #fbfaf7;
            border-bottom: 1px solid var(--border);
            white-space: nowrap;
        }

        .table tbody td {
            padding: 16px 12px;
            vertical-align: middle;
            font-size: 12px;
            color: #465467;
            border-bottom: 1px solid #f0eee9;
        }

        .table tbody tr:hover {
            background: #fdfcf9;
        }

        .member-name,
        .book-name {
            color: var(--navy);
            font-weight: 700;
        }

        .member-code {
            color: var(--muted);
            font-size: 11px;
            margin-top: 4px;
        }

        .late-badge {
            display: inline-block;
            background: #fff0e8;
            color: #b65b31;
            padding: 6px 10px;
            border-radius: 30px;
            font-size: 10px;
            font-weight: 700;
            white-space: nowrap;
        }

        .type-badge {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 30px;
            font-size: 10px;
            font-weight: 700;
            white-space: nowrap;
        }

        .type-late {
            background: #fff0e8;
            color: #b65b31;
        }

        .type-damaged {
            background: #fff5dc;
            color: #98712a;
        }

        .type-lost {
            background: #fce8e8;
            color: #a83d3d;
        }

        .paid-badge {
            display: inline-block;
            background: #e9f5ed;
            color: #34734a;
            padding: 6px 11px;
            border-radius: 30px;
            font-size: 10px;
            font-weight: 700;
            white-space: nowrap;
        }

        .unpaid-badge {
            display: inline-block;
            background: #fff0ed;
            color: #b94a42;
            padding: 6px 11px;
            border-radius: 30px;
            font-size: 10px;
            font-weight: 700;
            white-space: nowrap;
        }

        .fine-amount {
            color: var(--navy);
            font-weight: 700;
            white-space: nowrap;
        }

        .btn-pay {
            background: var(--navy);
            color: white;
            border: 0;
            padding: 8px 13px;
            border-radius: 7px;
            font-size: 11px;
            font-weight: 600;
            white-space: nowrap;
            transition: .2s;
        }

        .btn-pay:hover {
            background: var(--gold);
            color: var(--navy);
        }

        .completed {
            color: #34734a;
            font-weight: 700;
            white-space: nowrap;
            font-size: 11px;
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

            .hero h1 {
                font-size: 23px;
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
        <i class="bi bi-tags"></i> Data Kategori
    </a>

    <a href="{{ route('staff.members.index') }}">
        <i class="bi bi-people"></i> Data Anggota
    </a>

    <a href="{{ route('staff.loans.index') }}">
        <i class="bi bi-journal-arrow-up"></i> Peminjaman Buku
    </a>

    <a href="{{ route('staff.returns.index') }}">
        <i class="bi bi-journal-check"></i> Pengembalian Buku
    </a>

    <a href="{{ route('staff.returns.history') }}">
        <i class="bi bi-clock-history"></i> Riwayat Pengembalian
    </a>

    <a href="{{ route('staff.fines.index') }}" class="active">
        <i class="bi bi-cash-coin"></i> Data Denda
    </a>

    <a href="{{ route('staff.reports.index') }}">
        <i class="bi bi-file-earmark-bar-graph"></i> Laporan Keuangan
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

<main class="main">

    <div class="topbar">
        <div class="breadcrumb-text">
            SmartLibrary / Keuangan / Data Denda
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
                MANAJEMEN KEUANGAN
            </div>
            <h1>Data Denda Perpustakaan</h1>
            <p>Pantau denda keterlambatan serta kompensasi buku rusak dan hilang.</p>
        </div>

        <div class="hero-icon">
            <i class="bi bi-cash-coin"></i>
        </div>
    </section>

    <div class="row g-3">
        <div class="col-md-4">
            <div class="stat-card">
                <div>
                    <div class="stat-label">Total Denda</div>
                    <div class="stat-number">
                        Rp {{ number_format($totalDenda, 0, ',', '.') }}
                    </div>
                </div>
                <div class="stat-icon">
                    <i class="bi bi-cash-stack"></i>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="stat-card">
                <div>
                    <div class="stat-label">Belum Dibayar</div>
                    <div class="stat-number" style="color:#b94a42;">
                        Rp {{ number_format($dendaBelumDibayar, 0, ',', '.') }}
                    </div>
                </div>
                <div class="stat-icon" style="background:#fff0ed;color:#b94a42;">
                    <i class="bi bi-exclamation-circle"></i>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="stat-card">
                <div>
                    <div class="stat-label">Sudah Dibayar</div>
                    <div class="stat-number" style="color:#34734a;">
                        Rp {{ number_format($dendaLunas, 0, ',', '.') }}
                    </div>
                </div>
                <div class="stat-icon" style="background:#e9f5ed;color:#34734a;">
                    <i class="bi bi-check-circle"></i>
                </div>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show mt-4" role="alert">
            <i class="bi bi-check-circle me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('info'))
        <div class="alert alert-info alert-dismissible fade show mt-4" role="alert">
            <i class="bi bi-info-circle me-2"></i>
            {{ session('info') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger mt-4" role="alert">
            <i class="bi bi-exclamation-circle me-2"></i>
            @foreach($errors->all() as $error)
                <p class="mb-1">{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <section class="content-card">
        <div class="content-header">
            <h5>
                <i class="bi bi-receipt me-2"></i>Daftar Denda Anggota
            </h5>
            <p>Daftar denda keterlambatan dan tagihan kompensasi kerusakan atau kehilangan buku.</p>
        </div>

        @if($fines->count() > 0)
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Anggota</th>
                            <th>Judul Buku</th>
                            <th>Jenis Tagihan</th>
                            <th>Tanggal Jatuh Tempo</th>
                            <th>Tanggal Kembali</th>
                            <th>Hari Terlambat</th>
                            <th>Jumlah Denda</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($fines as $fine)
                            <tr>
                                <td>
                                    {{ $fines->firstItem() + $loop->index }}
                                </td>

                                <td>
                                    <div class="member-name">
                                        {{ $fine->loan?->member?->name ?? '-' }}
                                    </div>
                                    <div class="member-code">
                                        {{ $fine->loan?->member?->member_code ?? '-' }}
                                    </div>
                                </td>

                                <td>
                                    <div class="book-name">
                                        {{ $fine->loan?->book?->title ?? '-' }}
                                    </div>
                                </td>

                                <td>
                                    @php
                                        $jenisTagihan = $fine->fine_type ?? 'late';
                                    @endphp

                                    @if($jenisTagihan === 'damaged')
                                        <span class="type-badge type-damaged">
                                            <i class="bi bi-exclamation-triangle me-1"></i>
                                            Buku Rusak
                                        </span>
                                    @elseif($jenisTagihan === 'lost')
                                        <span class="type-badge type-lost">
                                            <i class="bi bi-bookmark-x me-1"></i>
                                            Buku Hilang
                                        </span>
                                    @else
                                        <span class="type-badge type-late">
                                            <i class="bi bi-clock-history me-1"></i>
                                            Keterlambatan
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    {{ $fine->loan?->due_date?->format('d-m-Y') ?? '-' }}
                                </td>

                                <td>
                                    {{ $fine->returnBook?->return_date?->format('d-m-Y') ?? $fine->loan?->returnBook?->return_date?->format('d-m-Y') ?? '-' }}
                                </td>

                                <td>
                                    @if($jenisTagihan === 'late')
                                        <span class="late-badge">
                                            <i class="bi bi-clock-history me-1"></i>
                                            {{ $fine->late_days }} hari
                                        </span>
                                    @else
                                        -
                                    @endif
                                </td>

                                <td>
                                    <span class="fine-amount">
                                        Rp {{ number_format($fine->amount, 0, ',', '.') }}
                                    </span>
                                </td>

                                <td>
                                    @if($fine->status === 'paid')
                                        <span class="paid-badge">
                                            <i class="bi bi-check-circle-fill me-1"></i>
                                            Lunas
                                        </span>
                                    @else
                                        <span class="unpaid-badge">
                                            <i class="bi bi-exclamation-circle me-1"></i>
                                            Belum Lunas
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    @if($fine->status === 'unpaid')
                                        <form action="{{ route('staff.fines.pay', $fine->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Apakah pembayaran denda sudah diterima?')">
                                            @csrf
                                            @method('PATCH')

                                            <button type="submit" class="btn-pay">
                                                <i class="bi bi-check2-circle me-1"></i>
                                                Bayar
                                            </button>
                                        </form>
                                    @else
                                        <span class="completed">
                                            <i class="bi bi-check-circle-fill me-1"></i>
                                            Selesai
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="px-4 pb-4 pt-2 d-flex justify-content-end">
                {{ $fines->links() }}
            </div>
        @else
            <div class="empty-state">
                <i class="bi bi-receipt"></i>
                <h6>Belum Ada Data Denda</h6>
                <p class="mb-0">
                    Tagihan akan muncul setelah pengembalian buku yang terlambat, rusak, atau hilang diproses.
                </p>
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
