
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard Staff - SmartLibrary</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --navy: #14283f;
            --navy-light: #203d5c;
            --gold: #c9a45c;
            --cream: #f8f6f0;
            --text: #27384b;
            --muted: #84909d;
        }

        * {
            box-sizing: border-box;
        }

        body {
            background: var(--cream);
            color: var(--text);
            font-family: 'DM Sans', sans-serif;
        }

        .sidebar {
            background: linear-gradient(180deg, #14283f 0%, #0d1c2d 100%);
            width: 260px;
            min-height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            z-index: 20;
            padding: 28px 20px;
            box-shadow: 8px 0 30px rgba(15, 31, 49, .08);
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            color: #fff;
            text-decoration: none;
            margin-bottom: 8px;
        }

        .brand-icon {
            width: 43px;
            height: 43px;
            border-radius: 13px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--navy);
            background: var(--gold);
            font-size: 23px;
        }

        .brand-name {
            font-family: 'Playfair Display', serif;
            font-size: 23px;
            font-weight: 700;
            letter-spacing: .2px;
        }

        .brand-subtitle {
            color: #b9c5d1;
            font-size: 9px;
            letter-spacing: 2px;
            margin-left: 55px;
            margin-bottom: 42px;
        }

        .sidebar-label {
            color: #9aaabd;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 2px;
            padding: 0 12px;
            margin-bottom: 13px;
        }

        .menu-link {
            display: flex;
            align-items: center;
            gap: 13px;
            color: #d5dee7;
            padding: 13px 14px;
            border-radius: 11px;
            margin-bottom: 7px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 500;
            transition: .25s;
        }

        .menu-link:hover,
        .menu-link.active {
            background: rgba(201, 164, 92, .16);
            color: #f0d69e;
        }

        .menu-link.active {
            border-left: 3px solid var(--gold);
        }

        .menu-link i {
            font-size: 18px;
            width: 22px;
            text-align: center;
        }

        .sidebar-divider {
            border-color: rgba(255,255,255,.13);
            margin: 25px 0 20px;
        }

        .logout-button {
            width: 100%;
            color: #e4c9c9;
            border: 1px solid rgba(255,255,255,.2);
            padding: 12px;
            border-radius: 10px;
            background: transparent;
            font-size: 13px;
            transition: .2s;
        }

        .logout-button:hover {
            background: rgba(255,255,255,.09);
            color: white;
        }

        .main-content {
            margin-left: 260px;
            padding: 32px 38px;
            min-height: 100vh;
        }

        .page-heading {
            color: var(--navy);
            font-family: 'Playfair Display', serif;
            font-size: 29px;
            font-weight: 700;
        }

        .profile-box {
            background: white;
            border: 1px solid #eee9dd;
            border-radius: 14px;
            padding: 10px 17px;
            display: flex;
            align-items: center;
            gap: 12px;
            box-shadow: 0 5px 18px rgba(20,40,63,.04);
        }

        .profile-avatar {
            width: 43px;
            height: 43px;
            border-radius: 50%;
            background: #f1e8d6;
            color: #94743d;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 21px;
        }

        .notification-bell {
            position: relative;
            width: 46px;
            height: 46px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: white;
            color: var(--navy);
            border: 1px solid #eee9dd;
            border-radius: 13px;
            font-size: 21px;
            text-decoration: none;
            transition: .2s;
        }

        .notification-bell:hover {
            background: #f4ecd9;
            color: #98783f;
        }

        .notification-badge {
            position: absolute;
            top: -7px;
            right: -7px;
            min-width: 21px;
            height: 21px;
            padding: 0 5px;
            border-radius: 50px;
            background: #b84b48;
            color: white;
            font-size: 11px;
            font-weight: bold;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 2px solid white;
        }

        .welcome-banner {
            position: relative;
            overflow: hidden;
            border-radius: 19px;
            min-height: 235px;
            padding: 36px;
            color: white;
            background:
                linear-gradient(90deg, rgba(13,28,45,.96) 0%, rgba(20,40,63,.86) 48%, rgba(20,40,63,.25) 100%),
                url('https://images.unsplash.com/photo-1507842217343-583bb7270b66?auto=format&fit=crop&w=1600&q=85') center 48%/cover;
            box-shadow: 0 12px 28px rgba(20,40,63,.13);
        }

        .welcome-label {
            color: #e5c987;
            font-size: 10px;
            letter-spacing: 3px;
            font-weight: 800;
            margin-bottom: 13px;
        }

        .welcome-title {
            font-family: 'Playfair Display', serif;
            font-size: 30px;
            font-weight: 700;
            margin-bottom: 12px;
        }

        .welcome-description {
            color: #e0e6ed;
            font-size: 13px;
            line-height: 1.9;
            max-width: 570px;
        }

        .section-title {
            color: var(--navy);
            font-family: 'Playfair Display', serif;
            font-size: 21px;
            font-weight: 700;
        }

        .section-subtitle {
            color: var(--muted);
            font-size: 12px;
            margin-top: 4px;
        }

        .stat-card,
        .menu-card {
            background: white;
            border-radius: 16px;
            border: 1px solid #eee9dd;
            box-shadow: 0 5px 20px rgba(20,40,63,.035);
            transition: .25s;
        }

        .stat-card:hover,
        .menu-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 25px rgba(20,40,63,.09);
            border-color: #dfc995;
        }

        .stat-icon {
            width: 49px;
            height: 49px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            background: #f3ecdc;
            color: #96763d;
        }

        .stat-number {
            color: var(--navy);
            font-family: 'Playfair Display', serif;
            font-size: 31px;
            font-weight: 700;
            margin-top: 9px;
        }

        .stat-caption {
            color: #9aa2aa;
            font-size: 11px;
            margin-top: 13px;
        }

        .menu-card {
            display: block;
            padding: 23px;
            text-decoration: none;
        }

        .menu-icon {
            width: 49px;
            height: 49px;
            background: #f3ecdc;
            color: #98783e;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            margin-bottom: 17px;
        }

        .menu-card h4 {
            color: var(--navy);
            font-size: 15px;
            font-weight: 800;
        }

        .menu-card p {
            color: #87919b;
            font-size: 12px;
            line-height: 1.8;
        }

        .menu-card .menu-action {
            color: #9a7b43;
            font-size: 12px;
            font-weight: 700;
            margin-top: 18px;
        }

        .menu-card .menu-action i {
            transition: .2s;
        }

        .menu-card:hover .menu-action i {
            margin-left: 7px;
        }

        #notificationToast {
            animation: slideIn .35s ease;
            border-color: #e7d8b6;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateX(30px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @media (max-width: 1024px) {
            .sidebar {
                width: 230px;
            }

            .main-content {
                margin-left: 230px;
                padding: 26px 22px;
            }
        }

        @media (max-width: 767px) {
            .sidebar {
                position: relative;
                width: 100%;
                min-height: auto;
            }

            .brand-subtitle {
                margin-bottom: 25px;
            }

            .main-content {
                margin-left: 0;
                padding: 22px 16px;
            }

            .welcome-banner {
                padding: 27px 22px;
            }

            .welcome-title {
                font-size: 25px;
            }

            .page-heading {
                font-size: 25px;
            }
        }
    </style>
</head>

<body>

<!-- SIDEBAR -->
<aside class="sidebar text-white">

    <a href="{{ route('staff.dashboard') }}" class="brand">
        <span class="brand-icon">
            <i class="bi bi-book-half"></i>
        </span>
        <span class="brand-name">SmartLibrary</span>
    </a>

    <p class="brand-subtitle">KNOWLEDGE & DISCOVERY</p>

    <p class="sidebar-label">MENU UTAMA</p>

    <nav>
        <a href="{{ route('staff.dashboard') }}" class="menu-link active">
            <i class="bi bi-grid-fill"></i>
            Dashboard
        </a>

        <a href="{{ route('staff.books.index') }}" class="menu-link">
            <i class="bi bi-book"></i>
            Data Buku
        </a>

        <a href="{{ route('staff.categories.index') }}" class="menu-link">
            <i class="bi bi-tags"></i>
            Data Kategori
        </a>

        <a href="{{ route('staff.members.index') }}" class="menu-link">
            <i class="bi bi-people"></i>
            Data Anggota
        </a>

        <a href="{{ route('staff.loans.index') }}" class="menu-link">
            <i class="bi bi-journal-check"></i>
            Peminjaman Buku
        </a>

        <a href="{{ route('staff.returns.index') }}" class="menu-link">
            <i class="bi bi-arrow-return-left"></i>
            Pengembalian Buku
        </a>

        <a href="{{ route('staff.returns.history') }}" class="menu-link">
            <i class="bi bi-clock-history"></i>
            Riwayat Pengembalian
        </a>

        <a href="{{ route('staff.fines.index') }}" class="menu-link">
            <i class="bi bi-cash-coin"></i>
            Data Denda
        </a>

        <a href="{{ route('staff.reports.index') }}" class="menu-link">
            <i class="bi bi-file-earmark-bar-graph"></i>
            Laporan Keuangan
        </a>

        <a href="{{ route('staff.notifications.index') }}" class="menu-link">
            <i class="bi bi-bell"></i>
            Notifikasi

            <span id="sidebarNotificationBadge"
                  class="ml-auto bg-white text-slate-900 rounded-full px-2 py-1 text-xs font-bold {{ $unreadCount > 0 ? '' : 'hidden' }}">
                {{ $unreadCount > 99 ? '99+' : $unreadCount }}
            </span>
        </a>
    </nav>

    <hr class="sidebar-divider">

    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit" class="logout-button">
            <i class="bi bi-box-arrow-left mr-2"></i>
            Logout
        </button>
    </form>

</aside>

<!-- MAIN CONTENT -->
<main class="main-content">

    <!-- HEADER -->
    <header class="flex flex-wrap justify-between items-center gap-4 mb-8">

        <div>
            <h2 class="page-heading">Dashboard Staff</h2>
            <p class="text-slate-500 text-sm mt-2">
                Ringkasan aktivitas operasional SmartLibrary.
            </p>
        </div>

        <div class="flex items-center gap-3">

            <a href="{{ route('staff.notifications.index') }}"
               class="notification-bell"
               title="Lihat Notifikasi">

                <i class="bi bi-bell-fill"></i>

                <span id="bellNotificationBadge"
                      class="notification-badge {{ $unreadCount > 0 ? '' : 'hidden' }}">
                    {{ $unreadCount > 99 ? '99+' : $unreadCount }}
                </span>
            </a>

            <div class="profile-box">
                <div class="profile-avatar">
                    <i class="bi bi-person-fill"></i>
                </div>

                <div>
                    <p class="text-xs text-slate-400">Login sebagai Staff</p>
                    <p class="font-bold text-sm text-slate-800">
                        {{ Auth::user()->name }}
                    </p>
                </div>
            </div>

        </div>
    </header>

    <!-- WELCOME -->
    <section class="welcome-banner mb-9">

        <p class="welcome-label">STAFF DASHBOARD</p>

        <h3 class="welcome-title">
            Selamat Datang, {{ Auth::user()->name }}!
        </h3>

        <p class="welcome-description">
            Kelola operasional perpustakaan melalui dashboard ini.
            Pantau koleksi buku, data anggota, transaksi peminjaman,
            pengembalian, dan riwayat transaksi buku dengan mudah.
        </p>

    </section>

    <!-- STATISTIK -->
    <section class="mb-10">

        <div class="mb-5">
            <h3 class="section-title">Ringkasan Perpustakaan</h3>
            <p class="section-subtitle">Informasi koleksi, stok, anggota, dan aktivitas operasional.</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-5">

            <div class="stat-card p-6">
                <div class="flex justify-between items-center">
                    <div>
                        <p class="text-sm text-slate-500">Total Buku</p>
                        <h3 class="stat-number">{{ number_format($totalBuku, 0, ',', '.') }}</h3>
                    </div>
                    <div class="stat-icon"><i class="bi bi-book"></i></div>
                </div>
                <p class="stat-caption">Judul koleksi perpustakaan</p>
            </div>

            <div class="stat-card p-6">
                <div class="flex justify-between items-center">
                    <div>
                        <p class="text-sm text-slate-500">Stok Tersedia</p>
                        <h3 class="stat-number">{{ number_format($totalStok, 0, ',', '.') }}</h3>
                    </div>
                    <div class="stat-icon"><i class="bi bi-box-seam"></i></div>
                </div>
                <p class="stat-caption">Jumlah buku yang tersedia dipinjam</p>
            </div>

            <div class="stat-card p-6">
                <div class="flex justify-between items-center">
                    <div>
                        <p class="text-sm text-slate-500">Total Anggota</p>
                        <h3 class="stat-number">{{ number_format($totalAnggota, 0, ',', '.') }}</h3>
                    </div>
                    <div class="stat-icon"><i class="bi bi-people"></i></div>
                </div>
                <p class="stat-caption">Anggota terdaftar</p>
            </div>

            <div class="stat-card p-6">
                <div class="flex justify-between items-center">
                    <div>
                        <p class="text-sm text-slate-500">Total Peminjaman</p>
                        <h3 class="stat-number">{{ number_format($totalPeminjaman, 0, ',', '.') }}</h3>
                    </div>
                    <div class="stat-icon"><i class="bi bi-journal-arrow-up"></i></div>
                </div>
                <p class="stat-caption">Seluruh transaksi peminjaman</p>
            </div>

            <div class="stat-card p-6">
                <div class="flex justify-between items-center">
                    <div>
                        <p class="text-sm text-slate-500">Peminjaman Aktif</p>
                        <h3 class="stat-number">{{ number_format($peminjamanAktif, 0, ',', '.') }}</h3>
                    </div>
                    <div class="stat-icon"><i class="bi bi-journal-check"></i></div>
                </div>
                <p class="stat-caption">Buku sedang dipinjam atau terlambat</p>
            </div>

            <div class="stat-card p-6">
                <div class="flex justify-between items-center">
                    <div>
                        <p class="text-sm text-slate-500">Menunggu Persetujuan</p>
                        <h3 class="stat-number">{{ number_format($permintaanPeminjaman, 0, ',', '.') }}</h3>
                    </div>
                    <div class="stat-icon"><i class="bi bi-hourglass-split"></i></div>
                </div>
                <p class="stat-caption">Permintaan peminjaman baru</p>
            </div>

            <div class="stat-card p-6">
                <div class="flex justify-between items-center">
                    <div>
                        <p class="text-sm text-slate-500">Pengembalian</p>
                        <h3 class="stat-number">{{ number_format($totalPengembalian, 0, ',', '.') }}</h3>
                    </div>
                    <div class="stat-icon"><i class="bi bi-arrow-return-left"></i></div>
                </div>
                <p class="stat-caption">Transaksi buku dikembalikan</p>
            </div>

            <div class="stat-card p-6">
                <div class="flex justify-between items-center">
                    <div>
                        <p class="text-sm text-slate-500">Buku Rusak</p>
                        <h3 class="stat-number">{{ number_format($bukuPerluPerbaikan, 0, ',', '.') }}</h3>
                    </div>
                    <div class="stat-icon"><i class="bi bi-tools"></i></div>
                </div>
                <p class="stat-caption">Menunggu proses perbaikan</p>
            </div>

            <div class="stat-card p-6">
                <div class="flex justify-between items-center">
                    <div>
                        <p class="text-sm text-slate-500">Buku Hilang</p>
                        <h3 class="stat-number">{{ number_format($bukuHilang, 0, ',', '.') }}</h3>
                    </div>
                    <div class="stat-icon"><i class="bi bi-exclamation-triangle"></i></div>
                </div>
                <p class="stat-caption">Catatan pengembalian buku hilang</p>
            </div>

        </div>
    </section>

        <!-- RINGKASAN KEUANGAN -->
    <section class="mb-10">
        <div class="mb-5">
            <h3 class="section-title">Ringkasan Keuangan</h3>
            <p class="section-subtitle">Pantau pembayaran dan tagihan denda perpustakaan.</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-5">

            <div class="stat-card p-6">
                <div class="flex justify-between items-center">
                    <div>
                        <p class="text-sm text-slate-500">Denda Lunas</p>
                        <h3 class="stat-number">Rp {{ number_format((float) $totalDendaLunas, 0, ',', '.') }}</h3>
                    </div>
                    <div class="stat-icon"><i class="bi bi-cash-coin"></i></div>
                </div>
                <p class="stat-caption">Total denda yang sudah dibayarkan</p>
            </div>

            <div class="stat-card p-6">
                <div class="flex justify-between items-center">
                    <div>
                        <p class="text-sm text-slate-500">Denda Belum Dibayar</p>
                        <h3 class="stat-number">Rp {{ number_format((float) $totalDendaBelumDibayar, 0, ',', '.') }}</h3>
                    </div>
                    <div class="stat-icon"><i class="bi bi-wallet2"></i></div>
                </div>
                <p class="stat-caption">Total tagihan yang masih tertunggak</p>
            </div>

            <div class="stat-card p-6">
                <div class="flex justify-between items-center">
                    <div>
                        <p class="text-sm text-slate-500">Transaksi Denda</p>
                        <h3 class="stat-number">{{ number_format($jumlahTransaksiDenda, 0, ',', '.') }}</h3>
                    </div>
                    <div class="stat-icon"><i class="bi bi-receipt"></i></div>
                </div>
                <p class="stat-caption">Total seluruh transaksi denda</p>
            </div>

        </div>
    </section>
<!-- AKTIVITAS TERBARU -->
    <section class="mb-10">

        <div class="mb-5">
            <h3 class="section-title">Aktivitas Terbaru</h3>
            <p class="section-subtitle">Pantau aktivitas peminjaman, pengembalian, dan perubahan stok.</p>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">

            @forelse ($aktivitasTerbaru as $aktivitas)
                <a href="{{ $aktivitas['url'] }}"
                   class="flex items-center gap-4 p-5 border-b border-slate-100 last:border-b-0 hover:bg-amber-50 transition">

                    <div class="w-11 h-11 rounded-xl bg-amber-50 text-amber-700 flex items-center justify-center text-xl flex-shrink-0">
                        <i class="bi {{ $aktivitas['icon'] }}"></i>
                    </div>

                    <div class="flex-1 min-w-0">
                        <p class="font-bold text-sm text-slate-800">
                            {{ $aktivitas['title'] }}
                        </p>
                        <p class="text-xs text-slate-500 mt-1 truncate">
                            {{ $aktivitas['description'] }}
                        </p>
                    </div>

                    <div class="text-right flex-shrink-0">
                        <p class="text-xs text-slate-400">
                            {{ $aktivitas['date'] ?? '-' }}
                        </p>
                        <i class="bi bi-chevron-right text-slate-300 text-sm"></i>
                    </div>

                </a>
            @empty
                <div class="text-center py-10 px-5">
                    <i class="bi bi-inbox text-4xl text-slate-300"></i>
                    <p class="font-semibold text-slate-600 mt-3">Belum ada aktivitas</p>
                    <p class="text-xs text-slate-400 mt-1">Aktivitas terbaru akan muncul di bagian ini.</p>
                </div>
            @endforelse

        </div>
    </section>

    <!-- MENU OPERASIONAL -->
    <section>

        <div class="mb-5">
            <h3 class="section-title">Menu Operasional</h3>
            <p class="section-subtitle">Pilih layanan untuk mengelola perpustakaan.</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">

            <a href="{{ route('staff.books.index') }}"
               class="menu-card">

                <div class="menu-icon">
                    <i class="bi bi-book"></i>
                </div>

                <h4>Data Buku</h4>

                <p class="mt-2">
                    Melihat dan mengelola koleksi buku perpustakaan.
                </p>

                <p class="menu-action">
                    Buka menu <i class="bi bi-arrow-right ml-1"></i>
                </p>
            </a>

            <a href="{{ route('staff.categories.index') }}"
               class="menu-card">

                <div class="menu-icon">
                    <i class="bi bi-tags"></i>
                </div>

                <h4>Data Kategori</h4>

                <p class="mt-2">
                    Mengatur kategori koleksi buku.
                </p>

                <p class="menu-action">
                    Buka menu <i class="bi bi-arrow-right ml-1"></i>
                </p>
            </a>

            <a href="{{ route('staff.members.index') }}"
               class="menu-card">

                <div class="menu-icon">
                    <i class="bi bi-people"></i>
                </div>

                <h4>Data Anggota</h4>

                <p class="mt-2">
                    Mengelola informasi anggota perpustakaan.
                </p>

                <p class="menu-action">
                    Buka menu <i class="bi bi-arrow-right ml-1"></i>
                </p>
            </a>

            <a href="{{ route('staff.loans.index') }}"
               class="menu-card">

                <div class="menu-icon">
                    <i class="bi bi-journal-check"></i>
                </div>

                <h4>Peminjaman Buku</h4>

                <p class="mt-2">
                    Memeriksa, menyetujui, dan menolak pengajuan.
                </p>

                <p class="menu-action">
                    Buka menu <i class="bi bi-arrow-right ml-1"></i>
                </p>
            </a>

            <a href="{{ route('staff.returns.index') }}"
               class="menu-card">

                <div class="menu-icon">
                    <i class="bi bi-arrow-return-left"></i>
                </div>

                <h4>Pengembalian Buku</h4>

                <p class="mt-2">
                    Mencatat tanggal dan kondisi buku yang dikembalikan anggota.
                </p>

                <p class="menu-action">
                    Buka menu <i class="bi bi-arrow-right ml-1"></i>
                </p>
            </a>

            <a href="{{ route('staff.returns.history') }}"
               class="menu-card">

                <div class="menu-icon">
                    <i class="bi bi-clock-history"></i>
                </div>

                <h4>Riwayat Pengembalian</h4>

                <p class="mt-2">
                    Melihat seluruh transaksi buku yang sudah dikembalikan.
                </p>

                <p class="menu-action">
                    Buka menu <i class="bi bi-arrow-right ml-1"></i>
                </p>
            </a>

            <a href="{{ route('staff.fines.index') }}" class="menu-card">

                <div class="menu-icon">
                    <i class="bi bi-cash-coin"></i>
                </div>

                <h4>Data Denda</h4>

                <p class="mt-2">
                    Mengelola denda keterlambatan dan pembayaran anggota perpustakaan.
                </p>

                <p class="menu-action">
                    Buka menu <i class="bi bi-arrow-right ml-1"></i>
                </p>
            </a>

        </div>
    </section>

    <!-- FOOTER -->
    <footer class="text-center text-slate-400 text-xs mt-12 pb-4">
        &copy; {{ date('Y') }} SmartLibrary. All Rights Reserved.
    </footer>

</main>

<!-- POP-UP NOTIFIKASI -->
<div id="notificationToast"
     class="fixed top-5 right-5 z-50 hidden w-full max-w-sm bg-white rounded-xl shadow-2xl border overflow-hidden">

    <div class="flex items-center gap-3 p-4">

        <div class="w-12 h-12 rounded-full bg-amber-50 text-amber-700 flex items-center justify-center text-2xl">
            <i class="bi bi-bell-fill"></i>
        </div>

        <div class="flex-1 min-w-0">
            <p class="font-bold text-slate-800" id="toastTitle">
                Notifikasi Baru
            </p>

            <p class="text-sm text-slate-600 mt-1" id="toastMessage">
                Ada pemberitahuan baru.
            </p>

            <p class="text-xs text-slate-400 mt-2">
                SmartLibrary
            </p>
        </div>

        <button type="button"
                onclick="closeNotificationToast()"
                class="text-slate-400 hover:text-red-500 text-xl">
            <i class="bi bi-x-lg"></i>
        </button>

    </div>

    <a href="{{ route('staff.notifications.index') }}"
       class="block text-center bg-amber-50 text-amber-900 py-3 text-sm font-semibold hover:bg-amber-100">
        Lihat Notifikasi
    </a>

</div>

<!-- JAVASCRIPT NOTIFIKASI OTOMATIS -->
<script>
    let knownNotificationIds = new Set();
    let firstNotificationCheck = true;
    let toastTimer = null;

    function closeNotificationToast() {
        document.getElementById('notificationToast').classList.add('hidden');

        if (toastTimer) {
            clearTimeout(toastTimer);
        }
    }

    function showNotificationToast(notification) {
        const toast = document.getElementById('notificationToast');

        document.getElementById('toastTitle').textContent =
            notification.title || 'Notifikasi Baru';

        document.getElementById('toastMessage').textContent =
            notification.message || 'Ada pemberitahuan baru.';

        toast.classList.remove('hidden');

        if (toastTimer) {
            clearTimeout(toastTimer);
        }

        toastTimer = setTimeout(function () {
            toast.classList.add('hidden');
        }, 7000);
    }

    function updateNotificationBadge(count) {
        const sidebarBadge = document.getElementById('sidebarNotificationBadge');
        const bellBadge = document.getElementById('bellNotificationBadge');

        const displayCount = count > 99 ? '99+' : count;

        [sidebarBadge, bellBadge].forEach(function (badge) {
            if (!badge) return;

            badge.textContent = displayCount;
            badge.classList.toggle('hidden', count < 1);
        });
    }

    async function checkNewNotifications() {
        try {
            const response = await fetch(
                "{{ route('staff.notifications.latest') }}",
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

            updateNotificationBadge(Number(data.unreadCount || 0));

            const notifications = data.notifications || [];

            if (firstNotificationCheck) {
                notifications.forEach(function (notification) {
                    knownNotificationIds.add(notification.id);
                });

                firstNotificationCheck = false;
                return;
            }

            notifications.reverse().forEach(function (notification) {
                if (!knownNotificationIds.has(notification.id)) {
                    knownNotificationIds.add(notification.id);
                    showNotificationToast(notification);
                }
            });

        } catch (error) {
            console.error('Gagal memeriksa notifikasi:', error);
        }
    }

    checkNewNotifications();

    setInterval(checkNewNotifications, 5000);
</script>

</body>
</html>
