<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Pusat Notifikasi | SmartLibrary</title>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --navy: #14283f;
            --navy-light: #203d5b;
            --gold: #c9a45c;
            --gold-light: #f3e8cf;
            --cream: #f8f6f0;
            --white: #ffffff;
            --muted: #7c8793;
            --border: #ece9e1;
            --green: #23845b;
            --red: #b84a52;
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
            display: flex;
            flex-direction: column;
            z-index: 10;
        }

        .brand {
            padding: 0 12px 35px;
            font-family: 'Playfair Display', serif;
            font-size: 23px;
            font-weight: 700;
        }

        .brand i {
            color: var(--gold);
            margin-right: 7px;
        }

        .brand small {
            display: block;
            margin-top: 7px;
            font-family: 'DM Sans', sans-serif;
            font-size: 9px;
            letter-spacing: 3px;
            color: var(--gold);
        }

        .menu-label {
            padding: 0 13px;
            margin-bottom: 14px;
            color: #8fa0b2;
            font-size: 10px;
            letter-spacing: 2px;
            font-weight: 700;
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
            cursor: pointer;
        }

        .logout button:hover {
            background: #9b3545;
            border-color: #9b3545;
        }

        .main-content {
            margin-left: 260px;
            padding: 35px 42px;
            max-width: 1700px;
        }

        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            margin-bottom: 35px;
        }

        .topbar h1 {
            font-family: 'Playfair Display', serif;
            font-size: 29px;
            margin: 0;
        }

        .topbar p {
            color: var(--muted);
            font-size: 13px;
            margin: 7px 0 0;
        }

        .user-avatar {
            width: 46px;
            height: 46px;
            border-radius: 50%;
            background: var(--gold-light);
            color: var(--navy);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 21px;
        }

        .welcome-banner {
            padding: 30px 35px;
            border-radius: 18px;
            background: linear-gradient(115deg, var(--navy), var(--navy-light));
            color: white;
            margin-bottom: 28px;
            position: relative;
            overflow: hidden;
        }

        .welcome-banner h2 {
            font-family: 'Playfair Display', serif;
            font-size: 25px;
            margin: 0 0 9px;
        }

        .welcome-banner p {
            color: #d5dfeb;
            font-size: 13px;
            margin: 0;
        }

        .welcome-banner i {
            position: absolute;
            right: 35px;
            top: 20px;
            font-size: 75px;
            color: rgba(201,164,92,.2);
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
            margin-bottom: 28px;
        }

        .stat-card {
            background: white;
            padding: 23px;
            border-radius: 15px;
            border: 1px solid var(--border);
            display: flex;
            align-items: center;
            gap: 17px;
        }

        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 13px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--gold-light);
            color: var(--navy);
            font-size: 22px;
        }

        .stat-card small {
            color: var(--muted);
            font-size: 11px;
        }

        .stat-card strong {
            display: block;
            font-size: 23px;
            margin-top: 4px;
        }

        .notification-panel {
            background: white;
            border: 1px solid var(--border);
            border-radius: 17px;
            padding: 26px;
            box-shadow: 0 8px 25px rgba(20,40,63,.035);
        }

        .panel-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 22px;
        }

        .panel-header h3 {
            font-family: 'Playfair Display', serif;
            font-size: 21px;
            margin: 0;
        }

        .btn-read-all {
            border: 0;
            border-radius: 9px;
            background: var(--navy);
            color: white;
            padding: 11px 16px;
            font-size: 11px;
            font-weight: 600;
            cursor: pointer;
        }

        .btn-read-all:hover {
            background: var(--navy-light);
        }

        .notification-item {
            display: flex;
            align-items: flex-start;
            gap: 16px;
            padding: 21px 15px;
            border-bottom: 1px solid var(--border);
            border-radius: 10px;
            transition: .2s;
        }

        .notification-item:last-of-type {
            border-bottom: 0;
        }

        .notification-item.unread {
            background: #fcfaf5;
        }

        .notification-icon {
            width: 46px;
            height: 46px;
            min-width: 46px;
            border-radius: 13px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--gold-light);
            color: var(--navy);
            font-size: 20px;
        }

        .notification-icon.approved {
            background: #e5f4ec;
            color: var(--green);
        }

        .notification-icon.rejected {
            background: #fae9e9;
            color: var(--red);
        }

        .notification-content {
            flex: 1;
            min-width: 0;
        }

        .notification-title {
            font-size: 14px;
            font-weight: 700;
            margin: 0 0 7px;
        }

        .notification-message {
            color: #65717d;
            font-size: 12px;
            line-height: 1.7;
            margin: 0 0 9px;
            overflow-wrap: anywhere;
        }

        .notification-meta {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
            color: var(--muted);
            font-size: 10px;
        }

        .status-new {
            color: #a0782e;
            background: var(--gold-light);
            border-radius: 20px;
            padding: 4px 9px;
            font-weight: 700;
        }

        .status-read {
            color: var(--green);
            background: #e5f4ec;
            border-radius: 20px;
            padding: 4px 9px;
        }

        .btn-read {
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 8px 11px;
            background: white;
            color: var(--navy);
            font-size: 10px;
            cursor: pointer;
            white-space: nowrap;
        }

        .btn-read:hover {
            border-color: var(--gold);
            background: var(--gold-light);
        }

        .empty-state {
            text-align: center;
            padding: 65px 20px;
        }

        .empty-state i {
            display: block;
            font-size: 55px;
            color: var(--gold);
            margin-bottom: 17px;
        }

        .empty-state h4 {
            font-family: 'Playfair Display', serif;
            margin: 0 0 8px;
            font-size: 21px;
        }

        .empty-state p {
            color: var(--muted);
            font-size: 12px;
        }

        .pagination-wrap {
            margin-top: 23px;
        }

        .pagination-wrap nav > div:first-child {
            display: none;
        }

        .pagination-wrap nav > div:last-child {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
        }

        .pagination-wrap a,
        .pagination-wrap span[aria-current="page"] span,
        .pagination-wrap span[aria-disabled="true"] span {
            display: inline-block;
            padding: 8px 12px;
            border: 1px solid var(--border);
            border-radius: 7px;
            color: var(--navy);
            font-size: 11px;
            margin: 2px;
        }

        .pagination-wrap span[aria-current="page"] span {
            background: var(--navy);
            color: white;
        }

        .alert-message {
            padding: 13px 16px;
            border-radius: 9px;
            margin-bottom: 18px;
            font-size: 12px;
        }

        .alert-success {
            background: #e5f4ec;
            color: var(--green);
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

            .topbar h1 {
                font-size: 23px;
            }

            .welcome-banner {
                padding: 25px;
            }

            .welcome-banner i {
                right: 15px;
                font-size: 50px;
            }

            .stats {
                grid-template-columns: 1fr;
            }

            .notification-panel {
                padding: 17px;
            }

            .notification-item {
                flex-wrap: wrap;
                padding: 17px 5px;
            }

            .btn-read {
                margin-left: 61px;
            }
        }
    </style>
</head>

<body>

<aside class="sidebar">
    <div class="brand">
        <i class="bi bi-book-half"></i> SmartLibrary
        <small>KNOWLEDGE & DISCOVERY</small>
    </div>

    <div class="menu-label">MENU UTAMA</div>

    <a href="{{ route('member.dashboard') }}">
        <i class="bi bi-grid"></i> Dashboard
    </a>

    <a href="{{ route('member.books.index') }}">
        <i class="bi bi-book"></i> Katalog Buku
    </a>

    <a href="{{ route('member.loans.index') }}">
        <i class="bi bi-journal-check"></i> Peminjaman Saya
    </a>

    <a href="{{ route('member.notifications.index') }}" class="active">
        <i class="bi bi-bell"></i> Notifikasi
        @if($unreadCount > 0)
            <span style="margin-left:auto;background:#c9a45c;color:#14283f;padding:3px 8px;border-radius:20px;font-size:10px;">
                {{ $unreadCount }}
            </span>
        @endif
    </a>

    <a href="{{ route('member.dashboard') }}#profil">
        <i class="bi bi-person-circle"></i> Profil Saya
    </a>

    <div class="logout">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit">
                <i class="bi bi-box-arrow-left"></i> Logout
            </button>
        </form>
    </div>
</aside>

<main class="main-content">

    <header class="topbar">
        <div>
            <h1>Pusat Notifikasi</h1>
            <p>Informasi terbaru mengenai aktivitas peminjaman buku Anda.</p>
        </div>

        <div class="user-avatar">
            <i class="bi bi-person-fill"></i>
        </div>
    </header>

    <section class="welcome-banner">
        <h2>Halo, {{ Auth::user()->name }}!</h2>
        <p>Tetap terhubung dengan setiap informasi dan pembaruan dari SmartLibrary.</p>
        <i class="bi bi-bell-fill"></i>
    </section>

    @if(session('success'))
        <div class="alert-message alert-success">
            <i class="bi bi-check-circle"></i>
            {{ session('success') }}
        </div>
    @endif

    <section class="stats">
        <div class="stat-card">
            <div class="stat-icon">
                <i class="bi bi-bell"></i>
            </div>
            <div>
                <small>Total Notifikasi</small>
                <strong>{{ $totalCount }}</strong>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon">
                <i class="bi bi-envelope"></i>
            </div>
            <div>
                <small>Belum Dibaca</small>
                <strong>{{ $unreadCount }}</strong>
            </div>
        </div>
    </section>

    <section class="notification-panel">
        <div class="panel-header">
            <h3>Semua Notifikasi</h3>

            @if($unreadCount > 0)
                <button type="button" class="btn-read-all" id="readAllButton">
                    <i class="bi bi-check2-all"></i>
                    Tandai Semua Dibaca
                </button>
            @endif
        </div>

        <div id="notificationList">
            @forelse($notifications as $notification)

                @php
                    $type = $notification->type;

                    $icon = match($type) {
                        'loan_approved', 'loan_extension_approved' => 'bi-check-circle-fill',
                        'loan_rejected', 'loan_extension_rejected' => 'bi-x-circle-fill',
                        'loan_request' => 'bi-journal-plus',
                        'loan_due_reminder' => 'bi-calendar-check',
                        'loan_overdue_reminder' => 'bi-exclamation-triangle-fill',
                        'book_returned' => 'bi-journal-check',
                        'book_repaired' => 'bi-tools',
                        default => 'bi-bell-fill',
                    };

                    $iconClass = match($type) {
                        'loan_approved', 'loan_extension_approved', 'book_returned', 'book_repaired' => 'approved',
                        'loan_rejected', 'loan_extension_rejected' => 'rejected',
                        default => '',
                    };
                @endphp

                <article class="notification-item {{ $notification->read_at ? '' : 'unread' }}"
                    id="notification-{{ $notification->id }}">

                    <div class="notification-icon {{ $iconClass }}">
                        <i class="bi {{ $icon }}"></i>
                    </div>

                    <div class="notification-content">
                        <h4 class="notification-title">
                            {{ $notification->title }}
                        </h4>

                        <p class="notification-message">
                            {{ $notification->message }}
                        </p>

                        @if($notification->loan && $notification->loan->book)
                            <div class="notification-meta">
                                <i class="bi bi-book"></i>
                                Buku: {{ $notification->loan->book->title }}
                            </div>
                        @endif

                        <div class="notification-meta">
                            <span>
                                <i class="bi bi-clock"></i>
                                {{ $notification->created_at->format('d M Y, H:i') }}
                            </span>

                            @if($notification->read_at)
                                <span class="status-read">Sudah dibaca</span>
                            @else
                                <span class="status-new">Belum dibaca</span>
                            @endif
                        </div>
                    </div>

                    @if(!$notification->read_at)
                        <button type="button"
                            class="btn-read"
                            onclick="markAsRead({{ $notification->id }})">
                            <i class="bi bi-check2"></i>
                            Tandai Dibaca
                        </button>
                    @endif

                </article>

            @empty
                <div class="empty-state">
                    <i class="bi bi-bell-slash"></i>
                    <h4>Belum Ada Notifikasi</h4>
                    <p>Notifikasi aktivitas peminjaman akan muncul di halaman ini.</p>
                </div>
            @endforelse
        </div>

        @if($notifications->hasPages())
            <div class="pagination-wrap">
                {{ $notifications->links() }}
            </div>
        @endif
    </section>

</main>

<script>
    const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

    async function markAsRead(id) {
        try {
            const response = await fetch(
                `{{ url('/member/notifications') }}/${id}/read`,
                {
                    method: 'PATCH',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json'
                    }
                }
            );

            const data = await response.json();

            if (!response.ok || !data.success) {
                throw new Error(data.message || 'Gagal memperbarui notifikasi.');
            }

            window.location.reload();
        } catch (error) {
            alert(error.message);
        }
    }

    const readAllButton = document.getElementById('readAllButton');

    if (readAllButton) {
        readAllButton.addEventListener('click', async function () {
            if (!confirm('Tandai semua notifikasi sebagai sudah dibaca?')) {
                return;
            }

            readAllButton.disabled = true;
            readAllButton.textContent = 'Memproses...';

            try {
                const response = await fetch(
                    '{{ route("member.notifications.readAll") }}',
                    {
                        method: 'PATCH',
                        headers: {
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json'
                        }
                    }
                );

                const data = await response.json();

                if (!response.ok || !data.success) {
                    throw new Error(data.message || 'Gagal memperbarui notifikasi.');
                }

                window.location.reload();
            } catch (error) {
                alert(error.message);
                readAllButton.disabled = false;
                readAllButton.textContent = 'Tandai Semua Dibaca';
            }
        });
    }
</script>

</body>
</html>