
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notifikasi Staff - SmartLibrary</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --navy: #14283f;
            --navy-light: #203b59;
            --gold: #c9a45c;
            --cream: #f8f6f0;
            --muted: #788392;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            background: var(--cream);
            color: var(--navy);
            font-family: 'DM Sans', sans-serif;
        }

        .sidebar {
            width: 260px;
            min-height: 100vh;
            position: fixed;
            inset: 0 auto 0 0;
            background: var(--navy);
            color: white;
            padding: 30px 20px;
            z-index: 10;
        }

        .brand {
            font-family: 'Playfair Display', serif;
            font-size: 25px;
            font-weight: 700;
            margin-bottom: 38px;
            color: white;
        }

        .brand i { color: var(--gold); }

        .menu-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 15px;
            margin-bottom: 7px;
            color: #d9e0e8;
            text-decoration: none;
            border-radius: 10px;
            transition: .2s;
            font-size: 14px;
        }

        .menu-link:hover, .menu-link.active {
            background: var(--navy-light);
            color: white;
        }

        .menu-link.active {
            border-left: 3px solid var(--gold);
        }

        .menu-link i { font-size: 17px; }

        .main-content {
            margin-left: 260px;
            padding: 38px;
            min-height: 100vh;
        }

        .eyebrow {
            color: var(--gold);
            font-size: 11px;
            letter-spacing: 2px;
            font-weight: 700;
            text-transform: uppercase;
        }

        h1, h2, h3, h4 {
            font-family: 'Playfair Display', serif;
        }

        .page-title {
            font-size: 34px;
            font-weight: 700;
            margin: 5px 0;
        }

        .muted { color: var(--muted); }

        .profile-box {
            background: white;
            border: 1px solid #eee9df;
            border-radius: 14px;
            padding: 12px 18px;
            min-width: 190px;
        }

        .profile-name {
            color: var(--navy);
            font-weight: 700;
        }

        .hero {
            min-height: 190px;
            border-radius: 20px;
            overflow: hidden;
            background:
                linear-gradient(90deg, rgba(20,40,63,.96), rgba(20,40,63,.65)),
                url('https://images.unsplash.com/photo-1507842217343-583bb7270b66?auto=format&fit=crop&w=1600&q=85') center 45%/cover;
            color: white;
            padding: 30px;
            display: flex;
            align-items: center;
            margin: 28px 0;
        }

        .hero h2 {
            font-size: 28px;
            margin: 8px 0;
        }

        .hero p {
            color: #e2e7ec;
            margin: 0;
            max-width: 560px;
        }

        .premium-card {
            background: white;
            border: 1px solid #eee9df;
            border-radius: 17px;
            box-shadow: 0 8px 25px rgba(20,40,63,.04);
        }

        .summary-card {
            padding: 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
        }

        .summary-number {
            font-size: 34px;
            font-weight: 700;
            color: var(--navy);
        }

        .icon-box {
            width: 52px;
            height: 52px;
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f5efe2;
            color: #a27b35;
            font-size: 23px;
        }

        .btn-gold {
            background: var(--gold);
            color: var(--navy);
            border: 0;
            border-radius: 10px;
            padding: 11px 17px;
            font-weight: 700;
        }

        .btn-gold:hover {
            background: #b58e47;
            color: var(--navy);
        }

        .notification-item {
            padding: 23px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            border-bottom: 1px solid #f0ede7;
        }

        .notification-item:last-child { border-bottom: 0; }

        .notification-item.unread {
            background: #fbf9f4;
        }

        .notification-icon {
            flex: 0 0 48px;
            width: 48px;
            height: 48px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f5efe2;
            color: #a27b35;
            font-size: 20px;
        }

        .notification-title {
            color: var(--navy);
            font-weight: 700;
            margin-bottom: 5px;
        }

        .notification-message {
            color: #66717e;
            margin: 0;
            line-height: 1.6;
        }

        .notification-time {
            color: #9aa2aa;
            font-size: 12px;
            margin-top: 8px;
        }

        .status-badge {
            display: inline-block;
            border-radius: 30px;
            padding: 5px 11px;
            font-size: 11px;
            font-weight: 700;
        }

        .status-new {
            background: #f5ead1;
            color: #8c682b;
        }

        .status-read {
            background: #edf0f2;
            color: #687481;
        }

        .btn-read {
            white-space: nowrap;
            color: var(--navy);
            background: white;
            border: 1px solid #d9c79f;
            border-radius: 9px;
            padding: 9px 13px;
            font-size: 13px;
            font-weight: 600;
        }

        .btn-read:hover {
            background: #f8f3e8;
        }

        .section-heading {
            padding: 22px 24px;
            border-bottom: 1px solid #eee9df;
        }

        .empty-state {
            padding: 65px 20px;
            text-align: center;
        }

        .empty-state i {
            font-size: 48px;
            color: #c9a45c;
        }

        .pagination { margin: 0; }

        .page-link {
            color: var(--navy);
            border-color: #eee9df;
        }

        .page-item.active .page-link {
            background: var(--navy);
            border-color: var(--navy);
        }

        footer {
            color: #9aa2aa;
            font-size: 12px;
            text-align: center;
            margin-top: 35px;
        }

        @media (max-width: 767px) {
            .sidebar {
                position: relative;
                width: 100%;
                min-height: auto;
            }

            .main-content {
                margin-left: 0;
                padding: 22px 15px;
            }

            .page-title { font-size: 28px; }

            .notification-item {
                align-items: flex-start;
                flex-direction: column;
            }

            .hero { padding: 23px; }
        }
    </style>
</head>

<body>

<aside class="sidebar">
    <div class="brand">
        <i class="bi bi-book-half me-2"></i>SmartLibrary
    </div>

    <nav>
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
            <i class="bi bi-journal-arrow-up"></i> Peminjaman Buku
        </a>

        <a href="{{ route('staff.returns.index') }}" class="menu-link">
            <i class="bi bi-arrow-return-left"></i> Pengembalian
        </a>

        <a href="{{ route('staff.returns.history') }}" class="menu-link">
            <i class="bi bi-clock-history"></i> Riwayat Pengembalian
        </a>

        <a href="{{ route('staff.fines.index') }}" class="menu-link">
            <i class="bi bi-cash-coin"></i> Data Denda
        </a>

        <a href="{{ route('staff.reports.index') }}" class="menu-link">
            <i class="bi bi-file-earmark-bar-graph"></i> Laporan Keuangan
        </a>
        <a href="{{ route('staff.notifications.index') }}" class="menu-link active">
            <i class="bi bi-bell"></i> Notifikasi
            @if($unreadCount > 0)
                <span class="badge rounded-pill bg-warning text-dark ms-auto">
                    {{ $unreadCount }}
                </span>
            @endif
        </a>

        <form action="{{ route('logout') }}" method="POST" class="mt-4">
            @csrf
            <button type="submit" class="menu-link w-100 border-0 bg-transparent text-start">
                <i class="bi bi-box-arrow-right"></i> Logout
            </button>
        </form>
    </nav>
</aside>

<main class="main-content">

    <header class="d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div>
            <div class="eyebrow">Pusat Informasi</div>
            <h1 class="page-title">Notifikasi</h1>
            <p class="muted mb-0">Informasi pengajuan peminjaman dari anggota SmartLibrary.</p>
        </div>

        <div class="profile-box">
            <div class="small muted">Login sebagai Staff</div>
            <div class="profile-name">{{ Auth::user()->name }}</div>
        </div>
    </header>

    <section class="hero">
        <div>
            <div class="eyebrow">SmartLibrary Staff Center</div>
            <h2>Informasi Penting Perpustakaan</h2>
            <p>Pantau pemberitahuan pengajuan peminjaman dan aktivitas anggota melalui satu halaman.</p>
        </div>
    </section>

    @if(session('success'))
        <div class="alert alert-success rounded-3 mb-4">
            <i class="bi bi-check-circle-fill me-2"></i>
            {{ session('success') }}
        </div>
    @endif

    <section class="premium-card summary-card mb-4">
        <div>
            <div class="eyebrow">Ringkasan Notifikasi</div>
            <div class="summary-number">{{ $unreadCount }}</div>
            <div class="muted small">Notifikasi belum dibaca</div>
        </div>

        <div class="d-flex align-items-center gap-3 flex-wrap">
            <div class="icon-box">
                <i class="bi bi-bell-fill"></i>
            </div>

            @if($unreadCount > 0)
                <form action="{{ route('staff.notifications.readAll') }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="btn-gold">
                        <i class="bi bi-check2-all me-1"></i>
                        Tandai Semua Dibaca
                    </button>
                </form>
            @endif
        </div>
    </section>

    <section class="premium-card overflow-hidden">
        <div class="section-heading">
            <div class="eyebrow">Aktivitas Terbaru</div>
            <h3 class="h4 mb-0 mt-1">Daftar Notifikasi</h3>
        </div>

        @forelse($notifications as $notification)
            <div class="notification-item {{ $notification->read_at ? '' : 'unread' }}">
                <div class="d-flex align-items-start gap-3">
                    <div class="notification-icon">
                        <i class="bi bi-bell-fill"></i>
                    </div>

                    <div>
                        <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                            <div class="notification-title">
                                {{ $notification->title }}
                            </div>

                            @if(!$notification->read_at)
                                <span class="status-badge status-new">Baru</span>
                            @else
                                <span class="status-badge status-read">Sudah dibaca</span>
                            @endif
                        </div>

                        <p class="notification-message">
                            {{ $notification->message }}
                        </p>

                        <div class="notification-time">
                            <i class="bi bi-clock me-1"></i>
                            {{ $notification->created_at->format('d-m-Y H:i') }}
                        </div>
                    </div>
                </div>

                @if(!$notification->read_at)
                    <form action="{{ route('staff.notifications.read', $notification->id) }}"
                          method="POST">
                        @csrf
                        @method('PATCH')

                        <button type="submit" class="btn-read">
                            <i class="bi bi-check2 me-1"></i>
                            Tandai Dibaca
                        </button>
                    </form>
                @endif
            </div>
        @empty
            <div class="empty-state">
                <i class="bi bi-bell-slash"></i>
                <h4 class="mt-3">Belum Ada Notifikasi</h4>
                <p class="muted mb-0">
                    Notifikasi pengajuan peminjaman dari anggota akan muncul di sini.
                </p>
            </div>
        @endforelse

        @if($notifications->hasPages())
            <div class="p-4 border-top">
                {{ $notifications->links() }}
            </div>
        @endif
    </section>

    <footer>
        &copy; {{ date('Y') }} SmartLibrary. All Rights Reserved.
    </footer>

</main>

</body>
</html>