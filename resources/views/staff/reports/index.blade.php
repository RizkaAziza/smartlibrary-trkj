<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Keuangan - SmartLibrary</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --navy: #14283f;
            --navy-light: #203b59;
            --gold: #c9a45c;
            --cream: #f8f6f0;
            --text: #27364a;
            --muted: #8993a0;
            --border: #e9e7e1;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            background: var(--cream);
            color: var(--text);
            font-family: 'DM Sans', sans-serif;
        }

        .sidebar {
            position: fixed;
            width: 255px;
            height: 100vh;
            background: var(--navy);
            color: white;
            padding: 28px 18px;
            display: flex;
            flex-direction: column;
            z-index: 10;
        }

        .brand {
            font-family: 'Playfair Display', serif;
            font-size: 25px;
            font-weight: 700;
            padding: 0 12px;
        }

        .brand small {
            display: block;
            font-family: 'DM Sans', sans-serif;
            font-size: 10px;
            letter-spacing: 3px;
            color: var(--gold);
            margin-top: 5px;
        }

        .menu-label {
            margin: 38px 12px 13px;
            font-size: 10px;
            letter-spacing: 2px;
            color: #9eafc1;
            font-weight: 700;
        }

        .menu-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px;
            margin-bottom: 5px;
            color: #dce4ed;
            text-decoration: none;
            border-radius: 9px;
            font-size: 13px;
            transition: .2s;
        }

        .menu-link:hover,
        .menu-link.active {
            color: white;
            background: var(--navy-light);
        }

        .menu-link.active {
            border-left: 3px solid var(--gold);
        }

        .menu-link i { font-size: 17px; }

        .sidebar-bottom { margin-top: auto; }

        .logout-btn {
            width: 100%;
            border: 1px solid #52647a;
            background: transparent;
            color: white;
            padding: 11px;
            border-radius: 9px;
            font-size: 13px;
        }

        .main {
            margin-left: 255px;
            padding: 28px 35px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 27px;
        }

        .breadcrumb-text {
            color: var(--muted);
            font-size: 12px;
        }

        .profile {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 13px;
            font-weight: 600;
        }

        .profile-icon {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            display: grid;
            place-items: center;
            background: #e9dfc9;
            color: var(--navy);
        }

        .hero {
            background: linear-gradient(120deg, #14283f, #294765);
            color: white;
            border-radius: 17px;
            padding: 30px 34px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 25px;
        }

        .hero h1 {
            font-family: 'Playfair Display', serif;
            font-size: 29px;
            margin: 8px 0;
        }

        .hero p {
            color: #d5dfeb;
            margin: 0;
            font-size: 13px;
        }

        .hero-icon {
            font-size: 58px;
            color: var(--gold);
            opacity: .9;
        }

        .section-title {
            font-family: 'Playfair Display', serif;
            color: var(--navy);
            font-size: 21px;
            margin-bottom: 5px;
        }

        .section-description {
            color: var(--muted);
            font-size: 12px;
            margin-bottom: 17px;
        }

        .summary-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 17px;
            margin-bottom: 27px;
        }

        .summary-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 13px;
            padding: 21px;
            box-shadow: 0 4px 15px rgba(20,40,63,.035);
        }

        .summary-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: var(--muted);
            font-size: 12px;
            font-weight: 600;
        }

        .summary-icon {
            width: 39px;
            height: 39px;
            display: grid;
            place-items: center;
            border-radius: 11px;
            background: #f4eddf;
            color: #a6813e;
            font-size: 19px;
        }

        .summary-value {
            font-size: 25px;
            font-weight: 700;
            color: var(--navy);
            margin-top: 15px;
        }

        .type-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
            margin-bottom: 28px;
        }

        .type-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 18px;
        }

        .type-card h6 {
            font-size: 13px;
            font-weight: 700;
            color: var(--navy);
        }

        .type-total {
            font-size: 20px;
            font-weight: 700;
            margin: 12px 0;
        }

        .type-detail {
            display: flex;
            justify-content: space-between;
            font-size: 11px;
            color: var(--muted);
            padding-top: 8px;
            border-top: 1px solid #f0eee9;
        }

        .filter-card,
        .table-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 13px;
            margin-bottom: 23px;
            overflow: hidden;
        }

        .filter-card { padding: 20px; }

        .form-label {
            color: var(--text);
            font-size: 12px;
            font-weight: 600;
        }

        .form-control {
            font-size: 13px;
            border-color: var(--border);
            padding: 10px 12px;
        }

        .btn-filter {
            background: var(--navy);
            color: white;
            border: none;
            padding: 10px 17px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 600;
        }

        .btn-filter:hover {
            background: var(--navy-light);
            color: white;
        }

        .btn-print {
            background: #f4eddf;
            color: #87682e;
            border: none;
            padding: 10px 17px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 700;
        }

        .table-heading {
            padding: 21px 22px;
            border-bottom: 1px solid var(--border);
        }

        .table-heading h5 {
            font-family: 'Playfair Display', serif;
            color: var(--navy);
            font-size: 18px;
            margin: 0 0 5px;
        }

        .table-heading p {
            color: var(--muted);
            font-size: 11px;
            margin: 0;
        }

        .table-responsive { overflow-x: auto; }

        table {
            min-width: 1050px;
            width: 100%;
            border-collapse: collapse;
        }

        thead th {
            background: #faf9f6;
            color: #738092;
            font-size: 10px;
            letter-spacing: .5px;
            padding: 14px 13px;
            white-space: nowrap;
        }

        tbody td {
            padding: 14px 13px;
            border-top: 1px solid #f0eee9;
            font-size: 12px;
            vertical-align: middle;
        }

        .type-badge,
        .status-badge {
            display: inline-block;
            padding: 6px 9px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 700;
            white-space: nowrap;
        }

        .late { background: #fff0e8; color: #b65b31; }
        .damaged { background: #fff5dc; color: #98712a; }
        .lost { background: #fce8e8; color: #a83d3d; }
        .paid { background: #e7f5ec; color: #328452; }
        .unpaid { background: #fff0e8; color: #b65b31; }

        .amount {
            font-weight: 700;
            color: var(--navy);
            white-space: nowrap;
        }

        .empty-state {
            text-align: center;
            padding: 45px 20px;
            color: var(--muted);
            font-size: 13px;
        }

        .empty-state i {
            display: block;
            font-size: 35px;
            margin-bottom: 10px;
            color: var(--gold);
        }

        .footer {
            text-align: center;
            padding: 20px 0 5px;
            color: #9ba3ad;
            font-size: 11px;
        }

        @media(max-width: 1000px) {
            .sidebar { width: 215px; }
            .main { margin-left: 215px; padding: 23px; }
            .summary-grid, .type-grid { grid-template-columns: 1fr 1fr; }
        }

        @media(max-width: 700px) {
            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
            }

            .menu-label { margin-top: 20px; }
            .sidebar-bottom { margin-top: 15px; }
            .main { margin-left: 0; padding: 18px; }
            .summary-grid, .type-grid { grid-template-columns: 1fr; }
            .hero { padding: 23px; }
            .hero h1 { font-size: 23px; }
            .hero-icon { font-size: 38px; }
            .topbar { gap: 10px; }
        }

        @page {
            size: A4 landscape;
            margin: 12mm;
        }

        @media print {
            html, body {
                width: 100%;
                background: white !important;
                color: #222 !important;
                font-size: 10pt;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            .sidebar, .topbar, .filter-card, .no-print, .footer {
                display: none !important;
            }

            .main {
                width: 100% !important;
                margin: 0 !important;
                padding: 0 !important;
            }

            .hero {
                background: white !important;
                color: #14283f !important;
                border: 1px solid #ccc;
                box-shadow: none !important;
                margin-bottom: 16px;
                break-inside: avoid;
            }

            .hero p {
                color: #555 !important;
            }

            .hero-icon {
                display: none !important;
            }

            .summary-grid, .type-grid {
                gap: 10px;
            }

            .summary-card, .type-card, .table-card {
                box-shadow: none !important;
                border: 1px solid #ddd;
            }

            .summary-card, .type-card {
                break-inside: avoid;
            }

            .table-card {
                width: 100% !important;
                overflow: visible !important;
                break-inside: auto;
            }

            .table-responsive {
                overflow: visible !important;
            }

            table {
                width: 100% !important;
                border-collapse: collapse !important;
                font-size: 8pt !important;
            }

            thead {
                display: table-header-group;
            }

            tr {
                break-inside: avoid;
                page-break-inside: avoid;
            }

            th, td {
                padding: 6px !important;
                border: 1px solid #ccc !important;
                color: #222 !important;
            }

            .section-title, .table-heading {
                color: #14283f !important;
            }
        }
    </style>
</head>
<body>

<aside class="sidebar">
    <div class="brand">
        SmartLibrary
        <small>LIBRARY MANAGEMENT</small>
    </div>

    <div class="menu-label">MENU UTAMA</div>

    <a href="{{ route('staff.dashboard') }}" class="menu-link">
        <i class="bi bi-grid"></i> Dashboard
    </a>

    <a href="{{ route('staff.books.index') }}" class="menu-link">
        <i class="bi bi-book"></i> Data Buku
    </a>

    <a href="{{ route('staff.categories.index') }}" class="menu-link">
        <i class="bi bi-tags"></i> Data Kategori
    </a>

    <a href="{{ route('staff.members.index') }}" class="menu-link">
        <i class="bi bi-people"></i> Data Anggota
    </a>

    <a href="{{ route('staff.loans.index') }}" class="menu-link">
        <i class="bi bi-journal-plus"></i> Peminjaman Buku
    </a>

    <a href="{{ route('staff.returns.index') }}" class="menu-link">
        <i class="bi bi-arrow-return-left"></i> Pengembalian Buku
    </a>

    <a href="{{ route('staff.returns.history') }}" class="menu-link">
        <i class="bi bi-clock-history"></i> Riwayat Pengembalian
    </a>

    <a href="{{ route('staff.fines.index') }}" class="menu-link">
        <i class="bi bi-cash-coin"></i> Data Denda
    </a>

    <a href="{{ route('staff.reports.index') }}" class="menu-link active">
        <i class="bi bi-file-earmark-bar-graph"></i> Laporan Keuangan
    </a>

    <a href="{{ route('staff.notifications.index') }}" class="menu-link">
        <i class="bi bi-bell"></i> Notifikasi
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
            SmartLibrary / Keuangan / Laporan Keuangan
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
            <div style="color:#e6c77f;font-size:11px;letter-spacing:2px;font-weight:700;">
                MANAJEMEN KEUANGAN
            </div>
            <h1>Laporan Keuangan</h1>
            <p>Ringkasan denda keterlambatan dan kompensasi buku perpustakaan.</p>
        </div>
        <div class="hero-icon">
            <i class="bi bi-graph-up-arrow"></i>
        </div>
    </section>

    @if($errors->any())
        <div class="alert alert-danger">
            {{ $errors->first() }}
        </div>
    @endif

    <section>
        <h4 class="section-title">Ringkasan Keuangan</h4>
        <p class="section-description">
            Rekapitulasi tagihan berdasarkan periode yang dipilih.
        </p>

        <div class="summary-grid">
            <div class="summary-card">
                <div class="summary-top">
                    Total Tagihan
                    <span class="summary-icon"><i class="bi bi-receipt"></i></span>
                </div>
                <div class="summary-value">
                    Rp {{ number_format((float) $totalTagihan, 0, ',', '.') }}
                </div>
            </div>

            <div class="summary-card">
                <div class="summary-top">
                    Pemasukan Diterima
                    <span class="summary-icon"><i class="bi bi-check-circle"></i></span>
                </div>
                <div class="summary-value">
                    Rp {{ number_format((float) $totalLunas, 0, ',', '.') }}
                </div>
            </div>

            <div class="summary-card">
                <div class="summary-top">
                    Belum Dibayar
                    <span class="summary-icon"><i class="bi bi-hourglass-split"></i></span>
                </div>
                <div class="summary-value">
                    Rp {{ number_format((float) $totalBelumDibayar, 0, ',', '.') }}
                </div>
            </div>
        </div>
    </section>

    <section>
        <h4 class="section-title">Rekap Jenis Tagihan</h4>
        <p class="section-description">
            Rincian nominal berdasarkan kategori denda dan kompensasi.
        </p>

        <div class="type-grid">
            <div class="type-card">
                <h6><i class="bi bi-clock-history me-2"></i>Keterlambatan</h6>
                <div class="type-total">
                    Rp {{ number_format((float) $rekapJenis['late']['total'], 0, ',', '.') }}
                </div>
                <div class="type-detail">
                    <span>Lunas</span>
                    <strong>Rp {{ number_format((float) $rekapJenis['late']['lunas'], 0, ',', '.') }}</strong>
                </div>
                <div class="type-detail">
                    <span>Belum dibayar</span>
                    <strong>Rp {{ number_format((float) $rekapJenis['late']['belum_dibayar'], 0, ',', '.') }}</strong>
                </div>
                <div class="type-detail">
                    <span>Jumlah transaksi</span>
                    <strong>{{ $rekapJenis['late']['jumlah'] }}</strong>
                </div>
            </div>

            <div class="type-card">
                <h6><i class="bi bi-exclamation-triangle me-2"></i>Buku Rusak</h6>
                <div class="type-total">
                    Rp {{ number_format((float) $rekapJenis['damaged']['total'], 0, ',', '.') }}
                </div>
                <div class="type-detail">
                    <span>Lunas</span>
                    <strong>Rp {{ number_format((float) $rekapJenis['damaged']['lunas'], 0, ',', '.') }}</strong>
                </div>
                <div class="type-detail">
                    <span>Belum dibayar</span>
                    <strong>Rp {{ number_format((float) $rekapJenis['damaged']['belum_dibayar'], 0, ',', '.') }}</strong>
                </div>
                <div class="type-detail">
                    <span>Jumlah transaksi</span>
                    <strong>{{ $rekapJenis['damaged']['jumlah'] }}</strong>
                </div>
            </div>

            <div class="type-card">
                <h6><i class="bi bi-bookmark-x me-2"></i>Buku Hilang</h6>
                <div class="type-total">
                    Rp {{ number_format((float) $rekapJenis['lost']['total'], 0, ',', '.') }}
                </div>
                <div class="type-detail">
                    <span>Lunas</span>
                    <strong>Rp {{ number_format((float) $rekapJenis['lost']['lunas'], 0, ',', '.') }}</strong>
                </div>
                <div class="type-detail">
                    <span>Belum dibayar</span>
                    <strong>Rp {{ number_format((float) $rekapJenis['lost']['belum_dibayar'], 0, ',', '.') }}</strong>
                </div>
                <div class="type-detail">
                    <span>Jumlah transaksi</span>
                    <strong>{{ $rekapJenis['lost']['jumlah'] }}</strong>
                </div>
            </div>
        </div>
    </section>

    <section class="filter-card no-print">
        <form action="{{ route('staff.reports.index') }}" method="GET">
            <div class="row align-items-end g-3">
                <div class="col-md-4">
                    <label class="form-label">Tanggal Awal</label>
                    <input
                        type="date"
                        name="date_from"
                        class="form-control"
                        value="{{ $validated['date_from'] ?? '' }}"
                    >
                </div>

                <div class="col-md-4">
                    <label class="form-label">Tanggal Akhir</label>
                    <input
                        type="date"
                        name="date_to"
                        class="form-control"
                        value="{{ $validated['date_to'] ?? '' }}"
                    >
                </div>

                <div class="col-md-4 d-flex gap-2">
                    <button type="submit" class="btn-filter">
                        <i class="bi bi-funnel me-1"></i> Terapkan
                    </button>
                    <a href="{{ route('staff.reports.index') }}" class="btn btn-outline-secondary btn-sm d-flex align-items-center">
                        Reset
                    </a>
                    <a href="{{ route('staff.reports.export', request()->only('date_from', 'date_to')) }}" class="btn btn-success btn-sm d-flex align-items-center">
                        <i class="bi bi-file-earmark-excel me-1"></i> Ekspor Excel
                    </a>
                    <button type="button" onclick="window.print()" class="btn-print">
                        <i class="bi bi-printer me-1"></i> Cetak
                    </button>
                </div>
            </div>
        </form>
    </section>

    <section class="table-card">
        <div class="table-heading">
            <h5>Riwayat Transaksi Keuangan</h5>
            <p>
                Total {{ $totalTransaksi }} transaksi pada periode yang dipilih.
            </p>
        </div>

        @if($fines->count() > 0)
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Tanggal Tagihan</th>
                            <th>Anggota</th>
                            <th>Judul Buku</th>
                            <th>Jenis Tagihan</th>
                            <th>Jumlah</th>
                            <th>Status</th>
                            <th>Tanggal Pembayaran</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($fines as $index => $fine)
                            @php
                                $jenis = $fine->fine_type ?? 'late';

                                $namaJenis = match($jenis) {
                                    'damaged' => 'Buku Rusak',
                                    'lost' => 'Buku Hilang',
                                    default => 'Keterlambatan',
                                };

                                $kelasJenis = match($jenis) {
                                    'damaged' => 'damaged',
                                    'lost' => 'lost',
                                    default => 'late',
                                };
                            @endphp

                            <tr>
                                <td>{{ $fines->firstItem() + $index }}</td>

                                <td>
                                    {{ $fine->created_at?->format('d-m-Y') ?? '-' }}
                                </td>

                                <td>
                                    <strong>{{ $fine->loan?->member?->name ?? '-' }}</strong>
                                </td>

                                <td>
                                    {{ $fine->loan?->book?->title ?? '-' }}
                                </td>

                                <td>
                                    <span class="type-badge {{ $kelasJenis }}">
                                        {{ $namaJenis }}
                                    </span>
                                </td>

                                <td class="amount">
                                    Rp {{ number_format((float) $fine->amount, 0, ',', '.') }}
                                </td>

                                <td>
                                    @if($fine->status === 'paid')
                                        <span class="status-badge paid">Lunas</span>
                                    @else
                                        <span class="status-badge unpaid">Belum Dibayar</span>
                                    @endif
                                </td>

                                <td>
                                    {{ $fine->paid_at?->format('d-m-Y H:i') ?? '-' }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="p-3 d-flex justify-content-end no-print">
                {{ $fines->links() }}
            </div>
        @else
            <div class="empty-state">
                <i class="bi bi-receipt"></i>
                <strong>Belum Ada Transaksi</strong>
                <p class="mb-0 mt-2">
                    Tidak ada data tagihan pada periode yang dipilih.
                </p>
            </div>
        @endif
    </section>

    <div class="footer">
        © 2026 SmartLibrary. Sistem Informasi Manajemen Perpustakaan.
    </div>
</main>

</body>
</html>