
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard Member - SmartLibrary</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --navy: #14283f;
            --navy-light: #203b58;
            --gold: #c9a45c;
            --gold-light: #ead8ad;
            --cream: #f8f6f0;
            --white: #ffffff;
            --muted: #7d8793;
            --border: #eae7df;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: var(--cream);
            color: var(--navy);
            font-family: 'DM Sans', sans-serif;
        }

        a {
            text-decoration: none;
        }

        .sidebar {
            position: fixed;
            inset: 0 auto 0 0;
            width: 260px;
            padding: 30px 20px;
            background: var(--navy);
            color: white;
            z-index: 1000;
            display: flex;
            flex-direction: column;
        }

        .brand {
            font-family: 'Playfair Display', serif;
            font-size: 25px;
            font-weight: 700;
            color: white;
            padding: 5px 10px 40px;
        }

        .brand i {
            color: var(--gold);
            margin-right: 9px;
        }

        .brand small {
            display: block;
            font-family: 'DM Sans', sans-serif;
            font-size: 9px;
            letter-spacing: 3px;
            color: var(--gold-light);
            margin: 5px 0 0 39px;
        }

        .menu-label {
            color: #aebdcb;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 2px;
            padding: 0 12px;
            margin-bottom: 14px;
        }

        .sidebar a:not(.brand) {
            display: flex;
            align-items: center;
            gap: 13px;
            color: #d6e0e9;
            padding: 14px 15px;
            border-radius: 10px;
            margin-bottom: 8px;
            font-size: 13px;
            transition: .25s;
        }

        .sidebar a:not(.brand) i {
            font-size: 18px;
        }

        .sidebar a:not(.brand):hover,
        .sidebar a.active {
            color: white;
            background: rgba(201,164,92,.18);
            border-left: 3px solid var(--gold);
        }

        .sidebar .logout {
            margin-top: auto;
        }

        .logout button {
            width: 100%;
            padding: 13px;
            border: 1px solid rgba(255,255,255,.25);
            border-radius: 10px;
            background: transparent;
            color: white;
            font-size: 13px;
            transition: .2s;
        }

        .logout button:hover {
            background: #9b3545;
            border-color: #9b3545;
        }

        .main-content {
            margin-left: 260px;
            padding: 32px 42px;
            max-width: 1700px;
        }

        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 30px;
        }

        .topbar h4 {
            font-family: 'Playfair Display', serif;
            font-weight: 700;
            font-size: 25px;
            margin: 0;
        }

        .topbar p {
            color: var(--muted);
            font-size: 12px;
            margin: 6px 0 0;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .avatar {
            width: 46px;
            height: 46px;
            display: flex;
            justify-content: center;
            align-items: center;
            border-radius: 50%;
            background: var(--gold-light);
            color: var(--navy);
            font-size: 21px;
        }

        .user-info strong {
            display: block;
            font-size: 13px;
        }

        .user-info small {
            color: var(--muted);
            font-size: 11px;
        }

        .welcome-card {
            min-height: 340px;
            position: relative;
            overflow: hidden;
            border-radius: 20px;
            padding: 48px;
            color: white;
            display: flex;
            align-items: center;
            margin-bottom: 38px;
            background:
                linear-gradient(90deg, rgba(12,29,47,.96) 0%, rgba(12,29,47,.83) 48%, rgba(12,29,47,.2) 100%),
                url('https://images.unsplash.com/photo-1507842217343-583bb7270b66?auto=format&fit=crop&w=1600&q=85')
                center/cover;
            box-shadow: 0 15px 35px rgba(20,40,63,.16);
        }

        .welcome-content {
            position: relative;
            z-index: 2;
            max-width: 580px;
        }

        .welcome-label {
            color: var(--gold-light);
            font-size: 10px;
            letter-spacing: 3px;
            font-weight: 700;
            margin-bottom: 18px;
        }

        .welcome-card h2 {
            font-family: 'Playfair Display', serif;
            font-size: clamp(28px, 3vw, 42px);
            font-weight: 700;
            margin-bottom: 16px;
            line-height: 1.25;
        }

        .welcome-card p {
            color: #e0e6ec;
            font-size: 13px;
            line-height: 1.9;
            max-width: 480px;
            margin-bottom: 25px;
        }

        .btn-gold {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: var(--gold);
            color: var(--navy);
            border-radius: 7px;
            padding: 13px 22px;
            font-size: 12px;
            font-weight: 800;
            transition: .25s;
        }

        .btn-gold:hover {
            background: var(--gold-light);
            color: var(--navy);
            transform: translateY(-2px);
        }

        .welcome-decoration {
            position: absolute;
            right: 40px;
            bottom: -35px;
            color: rgba(255,255,255,.12);
            font-size: 190px;
        }

        .section-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 18px;
        }

        .section-title {
            font-family: 'Playfair Display', serif;
            font-weight: 700;
            font-size: 21px;
            margin: 0;
            color: var(--navy);
        }

        .section-subtitle {
            color: var(--muted);
            font-size: 11px;
            margin-top: 5px;
        }

        .profile-card,
        .service-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(20,40,63,.035);
        }

        .profile-card {
            padding: 25px 20px;
            margin-bottom: 35px;
        }

        .profile-item {
            padding: 10px 15px;
            border-right: 1px solid var(--border);
        }

        .profile-item:last-child {
            border-right: 0;
        }

        .profile-item small {
            display: block;
            color: var(--muted);
            font-size: 11px;
            margin-bottom: 9px;
        }

        .profile-item strong {
            color: var(--navy);
            font-size: 13px;
            overflow-wrap: anywhere;
        }

        .badge.bg-success {
            background: #e1f2e8 !important;
            color: #237447 !important;
            padding: 7px 12px;
        }

        .badge.bg-secondary {
            background: #edf0f2 !important;
            color: #59636d !important;
            padding: 7px 12px;
        }

        .service-card {
            padding: 25px;
            height: 100%;
            transition: .3s;
            position: relative;
            overflow: hidden;
        }

        .service-card::after {
            content: "";
            position: absolute;
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background: rgba(201,164,92,.08);
            right: -35px;
            top: -35px;
            transition: .3s;
        }

        .service-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 15px 30px rgba(20,40,63,.10);
            border-color: var(--gold-light);
        }

        .service-card:hover::after {
            transform: scale(1.5);
        }

        .service-icon {
            width: 55px;
            height: 55px;
            border-radius: 13px;
            background: #f3eee2;
            color: #a6813d;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 24px;
            margin-bottom: 22px;
        }

        .service-card h5 {
            font-family: 'Playfair Display', serif;
            font-weight: 700;
            font-size: 18px;
            margin-bottom: 10px;
        }

        .service-card p {
            color: var(--muted);
            font-size: 12px;
            line-height: 1.8;
            min-height: 44px;
        }

        .btn-navy {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: var(--navy);
            color: white;
            padding: 12px 15px;
            border-radius: 8px;
            font-size: 11px;
            font-weight: 700;
            transition: .25s;
        }

        .btn-navy:hover {
            background: var(--gold);
            color: var(--navy);
        }

        /* DEKORASI PREMIUM DASHBOARD */
        .welcome-card {
            min-height: 260px;
            padding: 42px;
        }

        .reading-quote {
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 135px;
            padding: 25px 35px;
            margin: 0 0 35px;
            border: 1px solid #ead8ad;
            border-radius: 18px;
            text-align: center;
            background:
                linear-gradient(90deg, rgba(248,246,240,.88), rgba(248,246,240,.94)),
                url('https://images.unsplash.com/photo-1455390582262-044cdead277a?auto=format&fit=crop&w=1400&q=85') center/cover;
            box-shadow: 0 7px 22px rgba(20,40,63,.05);
        }

        .reading-quote .quote-text {
            position: relative;
            z-index: 2;
            max-width: 760px;
            color: var(--navy);
            font-family: 'Playfair Display', serif;
            font-size: clamp(17px, 2vw, 23px);
            font-style: italic;
            font-weight: 700;
            line-height: 1.6;
        }

        .reading-quote .quote-mark {
            display: block;
            color: var(--gold);
            font-size: 28px;
            margin-bottom: 5px;
        }

        .service-card::before {
            content: "";
            position: absolute;
            top: 0;
            right: 0;
            width: 43%;
            height: 100%;
            opacity: .25;
            background-size: cover;
            background-position: center;
            mask-image: linear-gradient(to right, transparent, black 75%);
            pointer-events: none;
        }

        .row.g-4 > div:nth-child(1) .service-card::before {
            background-image: url('https://images.unsplash.com/photo-1507842217343-583bb7270b66?auto=format&fit=crop&w=500&q=80');
        }

        .row.g-4 > div:nth-child(2) .service-card::before {
            background-image: url('https://images.unsplash.com/photo-1512820790803-83ca734da794?auto=format&fit=crop&w=500&q=80');
        }

        .row.g-4 > div:nth-child(3) .service-card::before {
            background-image: url('https://images.unsplash.com/photo-1495446815901-a7297e633e8d?auto=format&fit=crop&w=500&q=80');
        }

        .service-card > * {
            position: relative;
            z-index: 1;
        }

        @media (max-width: 768px) {
            .welcome-card {
                min-height: 290px;
                padding: 28px 22px;
            }

            .reading-quote {
                padding: 22px 18px;
            }
        }
        .footer {
            text-align: center;
            color: #9aa1a8;
            font-size: 11px;
            padding: 45px 0 10px;
        }

        /* POP-UP NOTIFIKASI MEMBER */
        #memberNotificationToast {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
            width: calc(100% - 40px);
            max-width: 380px;
            background: white;
            border-radius: 14px;
            box-shadow: 0 8px 30px rgba(0,0,0,.15);
            border: 1px solid var(--border);
            overflow: hidden;
            animation: memberToastIn .35s ease;
        }

        #memberNotificationToast.hidden {
            display: none;
        }

        #memberNotificationToast.success {
            border-left: 5px solid #16a34a;
        }

        #memberNotificationToast.danger {
            border-left: 5px solid #e11d48;
        }

        @keyframes memberToastIn {
            from { opacity: 0; transform: translateX(30px); }
            to { opacity: 1; transform: translateX(0); }
        }

        @media (max-width: 992px) {
            .main-content {
                padding: 28px 24px;
            }

            .welcome-card {
                padding: 35px;
            }
        }

        @media (max-width: 768px) {
            .sidebar {
                position: relative;
                width: 100%;
                min-height: auto;
                padding: 20px;
            }

            .brand {
                padding-bottom: 20px;
            }

            .sidebar .logout {
                margin-top: 15px;
            }

            .main-content {
                margin-left: 0;
                padding: 22px 16px;
            }

            .topbar {
                align-items: flex-start;
                gap: 12px;
            }

            .topbar h4 {
                font-size: 20px;
            }

            .user-info {
                gap: 7px;
            }

            .user-info strong {
                max-width: 110px;
                overflow-wrap: anywhere;
            }

            .welcome-card {
                min-height: 310px;
                padding: 28px 22px;
                background-position: center;
            }

            .welcome-card h2 {
                font-size: 29px;
            }

            .welcome-decoration {
                right: -20px;
                font-size: 120px;
            }

            .profile-item {
                border-right: 0;
                border-bottom: 1px solid var(--border);
                padding: 13px 10px;
            }

            #memberNotificationToast {
                right: 10px;
                top: 10px;
                width: calc(100% - 20px);
            }
        }

        /* MEMBER DASHBOARD STATISTICS */
        .member-stats {
            margin: 30px 0 38px;
        }

        .member-stat-card {
            height: 100%;
            padding: 22px;
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: 16px;
            box-shadow: 0 5px 20px rgba(20,40,63,.04);
            transition: .25s;
        }

        .member-stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 25px rgba(20,40,63,.09);
        }

        .member-stat-icon {
            width: 45px;
            height: 45px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 13px;
            background: #f3eee2;
            color: var(--navy);
            font-size: 21px;
            margin-bottom: 15px;
        }

        .member-stat-card strong {
            display: block;
            font-size: 27px;
            font-weight: 800;
            color: var(--navy);
        }

        .member-stat-card small {
            color: var(--muted);
            font-size: 12px;
        }

        .member-history {
            margin: 30px 0 38px;
            padding: 25px;
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: 17px;
            box-shadow: 0 5px 20px rgba(20,40,63,.04);
        }

        .member-history .table {
            margin-bottom: 0;
            vertical-align: middle;
            font-size: 13px;
        }

        .member-history .table thead th {
            padding: 14px 12px;
            color: var(--muted);
            background: #f8f6f0;
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
        }

        .member-history .table tbody td {
            padding: 15px 12px;
            border-color: #f0eee8;
        }

        .member-history .book-title {
            color: var(--navy);
            font-weight: 700;
        }

        .member-history .empty-history {
            padding: 35px 15px;
            color: var(--muted);
            text-align: center;
        }

        @media (max-width: 767px) {
            .member-stats {
                margin: 22px 0 30px;
            }

            .member-history {
                padding: 16px;
            }
        }
    </style>
</head>

<body>

<!-- SIDEBAR -->
<aside class="sidebar">

    <div class="brand">
        <i class="bi bi-book-half"></i> SmartLibrary
        <small>KNOWLEDGE & DISCOVERY</small>
    </div>

    <div class="menu-label">MENU UTAMA</div>

    <a href="{{ route('member.dashboard') }}" class="active">
        <i class="bi bi-grid-fill"></i>
        Dashboard
    </a>

    <a href="{{ route('member.books.index') }}">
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

    <div class="logout">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit">
                <i class="bi bi-box-arrow-left me-2"></i>
                Logout
            </button>
        </form>
    </div>

</aside>

<!-- KONTEN UTAMA -->
<main class="main-content">

    <!-- HEADER -->
    <div class="topbar">
        <div>
            <h4>Dashboard Anggota</h4>
            <p>Selamat datang kembali di SmartLibrary</p>
        </div>

        <div class="user-info">
            <div class="avatar">
                <i class="bi bi-person-fill"></i>
            </div>

            <div>
                <strong>{{ auth()->user()->name }}</strong>
                <small>Member SmartLibrary</small>
            </div>
        </div>
    </div>

    <!-- HERO PERPUSTAKAAN -->
    <section class="welcome-card">
        <div class="welcome-content">
            <div class="welcome-label">
                WELCOME TO SMARTLIBRARY
            </div>

            <h2>
                Halo, {{ auth()->user()->name }}!<br>
                Selamat Membaca.
            </h2>

            <p>
                Temukan dunia baru melalui setiap halaman.
                Jelajahi koleksi buku pilihan, nikmati pengalaman
                membaca yang nyaman, dan perluas wawasanmu bersama SmartLibrary.
            </p>

            <a href="{{ route('member.books.index') }}" class="btn-gold">
                Jelajahi Koleksi Buku
                <i class="bi bi-arrow-right"></i>
            </a>
        </div>

        <div class="welcome-decoration">
            <i class="bi bi-book-half"></i>
        </div>
    </section>

    <!-- RINGKASAN PEMINJAMAN MEMBER -->
    <section class="member-stats">
        <div class="section-heading">
            <div>
                <h5 class="section-title">Ringkasan Peminjaman</h5>
                <div class="section-subtitle">
                    Statistik aktivitas peminjaman akun Anda
                </div>
            </div>
            <i class="bi bi-bar-chart-line fs-3" style="color:var(--gold);"></i>
        </div>

        <div class="row g-3">
            <div class="col-xl col-md-4 col-6">
                <div class="member-stat-card">
                    <div class="member-stat-icon"><i class="bi bi-journal-bookmark"></i></div>
                    <strong>{{ $totalPeminjaman }}</strong>
                    <small>Total Pengajuan</small>
                </div>
            </div>

            <div class="col-xl col-md-4 col-6">
                <div class="member-stat-card">
                    <div class="member-stat-icon"><i class="bi bi-book-half"></i></div>
                    <strong>{{ $peminjamanAktif }}</strong>
                    <small>Sedang Dipinjam</small>
                </div>
            </div>

            <div class="col-xl col-md-4 col-6">
                <div class="member-stat-card">
                    <div class="member-stat-icon"><i class="bi bi-hourglass-split"></i></div>
                    <strong>{{ $menungguPersetujuan }}</strong>
                    <small>Menunggu Persetujuan</small>
                </div>
            </div>

            <div class="col-xl col-md-4 col-6">
                <div class="member-stat-card">
                    <div class="member-stat-icon"><i class="bi bi-check-circle"></i></div>
                    <strong>{{ $bukuDikembalikan }}</strong>
                    <small>Buku Dikembalikan</small>
                </div>
            </div>

            <div class="col-xl col-md-4 col-6">
                <div class="member-stat-card">
                    <div class="member-stat-icon"><i class="bi bi-x-circle"></i></div>
                    <strong>{{ $pengajuanDitolak }}</strong>
                    <small>Pengajuan Ditolak</small>
                </div>
            </div>
        </div>
    </section>

    <!-- INFORMASI PROFIL -->
    <div class="section-heading">
        <div>
            <h5 class="section-title">Informasi Anggota</h5>
            <div class="section-subtitle">
                Informasi akun dan keanggotaan perpustakaan
            </div>
        </div>

        <i class="bi bi-person-vcard fs-3" style="color:var(--gold);"></i>
    </div>

    <div class="profile-card" id="profil">
        <div class="row">

            <div class="col-md-3 col-6 profile-item">
                <small>Nama Anggota</small>
                <strong>{{ auth()->user()->name }}</strong>
            </div>

            <div class="col-md-3 col-6 profile-item">
                <small>Email</small>
                <strong>{{ auth()->user()->email }}</strong>
            </div>

            <div class="col-md-3 col-6 profile-item">
                <small>Kode Anggota</small>
                <strong>
                    {{ auth()->user()->member?->member_code ?? '-' }}
                </strong>
            </div>

            <div class="col-md-3 col-6 profile-item">
                <small>Status Anggota</small>

                @if(auth()->user()->member?->status === 'active')
                    <span class="badge bg-success">Aktif</span>
                @else
                    <span class="badge bg-secondary">Tidak Aktif</span>
                @endif
            </div>

        </div>
    </div>

    <!-- KUTIPAN INSPIRATIF -->
    <section class="reading-quote">
        <div class="quote-text">
            <span class="quote-mark"><i class="bi bi-quote"></i></span>
            "Membaca adalah jendela dunia.
            Setiap halaman membawa kita menuju pengetahuan baru."
        </div>
    </section>
    <!-- PEMINJAMAN TERBARU -->
    <section class="member-history">
        <div class="section-heading">
            <div>
                <h5 class="section-title">Peminjaman Terbaru</h5>
                <div class="section-subtitle">
                    Lima aktivitas peminjaman terakhir Anda
                </div>
            </div>

            <a href="{{ route('member.loans.index') }}"
               class="btn-navy">
                Lihat Semua <i class="bi bi-arrow-right"></i>
            </a>
        </div>

        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Buku</th>
                        <th>Tanggal Pinjam</th>
                        <th>Jatuh Tempo</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentLoans as $loan)
                        <tr>
                            <td>
                                <span class="book-title">
                                    {{ $loan->book?->title ?? 'Buku tidak tersedia' }}
                                </span>
                            </td>
                            <td>
                                {{ $loan->loan_date?->format('d/m/Y') ?? '-' }}
                            </td>
                            <td>
                                {{ $loan->due_date?->format('d/m/Y') ?? '-' }}
                            </td>
                            <td>
                                @if($loan->status === 'borrowed')
                                    <span class="badge bg-primary">Dipinjam</span>
                                @elseif($loan->status === 'overdue')
                                    <span class="badge bg-danger">Terlambat</span>
                                @elseif($loan->status === 'returned')
                                    <span class="badge bg-success">Dikembalikan</span>
                                @elseif($loan->status === 'pending')
                                    <span class="badge bg-warning text-dark">Menunggu</span>
                                @elseif($loan->status === 'rejected')
                                    <span class="badge bg-secondary">Ditolak</span>
                                @else
                                    <span class="badge bg-secondary">{{ ucfirst($loan->status) }}</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4">
                                <div class="empty-history">
                                    <i class="bi bi-journal-x fs-2 d-block mb-2"></i>
                                    Belum ada riwayat peminjaman buku.
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <!-- LAYANAN -->
    <div class="section-heading">
        <div>
            <h5 class="section-title">Layanan Perpustakaan</h5>
            <div class="section-subtitle">
                Akses layanan SmartLibrary dengan mudah
            </div>
        </div>

        <i class="bi bi-stars fs-3" style="color:var(--gold);"></i>
    </div>

    <div class="row g-4">

        <!-- KATALOG -->
        <div class="col-lg-4 col-md-6">
            <div class="service-card">
                <div class="service-icon">
                    <i class="bi bi-book-half"></i>
                </div>

                <h5>Katalog Buku</h5>

                <p>
                    Jelajahi berbagai koleksi buku dan temukan
                    bacaan menarik sesuai minatmu.
                </p>

                <a href="{{ route('member.books.index') }}" class="btn-navy">
                    Lihat Katalog
                    <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>

        <!-- PEMINJAMAN -->
        <div class="col-lg-4 col-md-6">
            <div class="service-card">
                <div class="service-icon">
                    <i class="bi bi-journal-check"></i>
                </div>

                <h5>Peminjaman Saya</h5>

                <p>
                    Pantau pengajuan dan status buku
                    yang sedang kamu pinjam.
                </p>

                <a href="{{ route('member.loans.index') }}" class="btn-navy">
                    Lihat Peminjaman
                    <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>

        <!-- RIWAYAT -->
        <div class="col-lg-4 col-md-6">
            <div class="service-card">
                <div class="service-icon">
                    <i class="bi bi-clock-history"></i>
                </div>

                <h5>Riwayat Peminjaman</h5>

                <p>
                    Lihat catatan pengajuan, peminjaman,
                    dan pengembalian buku.
                </p>

                <a href="{{ route('member.loans.index') }}" class="btn-navy">
                    Lihat Riwayat
                    <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>

    </div>

    <!-- FOOTER -->
    <div class="footer">
        <i class="bi bi-book-half me-1" style="color:var(--gold);"></i>
        &copy; {{ date('Y') }} SmartLibrary. All Rights Reserved.
    </div>

</main>

<!-- POP-UP NOTIFIKASI MEMBER -->
<div id="memberNotificationToast" class="hidden">

    <div class="d-flex align-items-center gap-3 p-3">

        <div id="memberToastIcon"
             class="rounded-circle d-flex align-items-center justify-content-center"
             style="width:48px;height:48px;background:#e8f8ee;color:#16a34a;font-size:23px;flex-shrink:0;">

            <i class="bi bi-check-circle-fill"></i>
        </div>

        <div class="flex-grow-1">
            <strong id="memberToastTitle" style="color:#14283f;">
                Notifikasi Baru
            </strong>

            <p id="memberToastMessage"
               class="text-secondary small mt-1 mb-0">
                Ada pemberitahuan baru.
            </p>

            <small class="text-muted">SmartLibrary</small>
        </div>

        <button type="button"
                onclick="closeMemberToast()"
                class="btn-close">
        </button>
    </div>

    <a href="{{ route('member.loans.index') }}"
       class="d-block text-center py-3 text-decoration-none"
       style="background:#f3eee2;color:#14283f;font-size:13px;font-weight:600;">
        Lihat Peminjaman
    </a>
</div>

<!-- JAVASCRIPT NOTIFIKASI MEMBER -->
<script>
    let knownMemberNotificationIds = new Set();
    let firstMemberNotificationCheck = true;
    let memberToastTimer = null;

    function closeMemberToast() {
        document.getElementById('memberNotificationToast')
            .classList.add('hidden');

        if (memberToastTimer) {
            clearTimeout(memberToastTimer);
        }
    }

    function showMemberToast(notification) {
        const toast = document.getElementById('memberNotificationToast');
        const title = notification.title || 'Notifikasi Baru';

        const isRejected = title.toLowerCase().includes('ditolak');
        const icon = document.getElementById('memberToastIcon');

        document.getElementById('memberToastTitle').textContent = title;

        document.getElementById('memberToastMessage').textContent =
            notification.message || 'Ada pemberitahuan baru.';

        toast.classList.remove('hidden', 'success', 'danger');

        if (isRejected) {
            toast.classList.add('danger');

            icon.style.background = '#ffe4e6';
            icon.style.color = '#e11d48';
            icon.innerHTML = '<i class="bi bi-x-circle-fill"></i>';
        } else {
            toast.classList.add('success');

            icon.style.background = '#e8f8ee';
            icon.style.color = '#16a34a';
            icon.innerHTML = '<i class="bi bi-check-circle-fill"></i>';
        }

        if (memberToastTimer) {
            clearTimeout(memberToastTimer);
        }

        memberToastTimer = setTimeout(function () {
            toast.classList.add('hidden');
        }, 7000);
    }

    async function checkMemberNotifications() {
        try {
            const response = await fetch(
                "{{ route('member.notifications.latest') }}",
                {
                    method: 'GET',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    credentials: 'same-origin'
                }
            );

            if (!response.ok) {
                return;
            }

            const data = await response.json();
            const notifications = data.notifications || [];

            if (firstMemberNotificationCheck) {
                notifications.forEach(function(notification) {
                    knownMemberNotificationIds.add(
                        Number(notification.id)
                    );
                });

                firstMemberNotificationCheck = false;
                return;
            }

            notifications.reverse().forEach(function(notification) {
                const id = Number(notification.id);

                if (!knownMemberNotificationIds.has(id)) {
                    knownMemberNotificationIds.add(id);
                    showMemberToast(notification);
                }
            });

        } catch (error) {
            console.error('Gagal mengambil notifikasi Member:', error);
        }
    }

    checkMemberNotifications();
    setInterval(checkMemberNotifications, 5000);
</script>

</body>
</html>
