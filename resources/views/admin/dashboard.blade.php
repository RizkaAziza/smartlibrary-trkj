
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard Admin - SmartLibrary</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --navy: #14283f;
            --navy-dark: #0d1c2d;
            --gold: #c9a45c;
            --cream: #f8f6f0;
            --text: #27384b;
            --muted: #84909d;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: var(--cream);
            color: var(--text);
            font-family: 'DM Sans', sans-serif;
        }

        .sidebar {
            width: 260px;
            min-height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            z-index: 20;
            padding: 28px 20px;
            background: linear-gradient(180deg, var(--navy), var(--navy-dark));
            box-shadow: 8px 0 30px rgba(15, 31, 49, .08);
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            color: white;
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
            cursor: pointer;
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

        .welcome-banner {
            position: relative;
            overflow: hidden;
            border-radius: 19px;
            min-height: 245px;
            padding: 38px;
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
            font-size: 31px;
            font-weight: 700;
            margin-bottom: 12px;
        }

        .welcome-description {
            color: #e0e6ed;
            font-size: 13px;
            line-height: 1.9;
            max-width: 590px;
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

        .stat-card {
            background: white;
            border-radius: 16px;
            border: 1px solid #eee9dd;
            box-shadow: 0 5px 20px rgba(20,40,63,.035);
            transition: .25s;
        }

        .stat-card:hover {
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

        .information-card {
            background: white;
            border: 1px solid #eee9dd;
            border-radius: 17px;
            padding: 28px;
            box-shadow: 0 5px 20px rgba(20,40,63,.035);
        }

        .information-icon {
            width: 48px;
            height: 48px;
            border-radius: 14px;
            background: #f3ecdc;
            color: #98783e;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            margin-bottom: 17px;
        }

        .information-title {
            font-family: 'Playfair Display', serif;
            color: var(--navy);
            font-size: 20px;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .information-text {
            color: #788593;
            font-size: 13px;
            line-height: 1.9;
        }

        .footer {
            color: #9aa2aa;
            font-size: 11px;
            text-align: center;
            margin-top: 42px;
            padding-bottom: 15px;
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

    <a href="{{ route('admin.dashboard') }}" class="brand">
        <span class="brand-icon">
            <i class="bi bi-book-half"></i>
        </span>
        <span class="brand-name">SmartLibrary</span>
    </a>

    <p class="brand-subtitle">KNOWLEDGE & DISCOVERY</p>

    <p class="sidebar-label">MENU UTAMA</p>

    <nav>
        <a href="{{ route('admin.dashboard') }}" class="menu-link active">
            <i class="bi bi-grid-fill"></i>
            Dashboard
        </a>

        <a href="#" class="menu-link">
            <i class="bi bi-book"></i>
            Data Buku
        </a>

        <a href="#" class="menu-link">
            <i class="bi bi-tags"></i>
            Kategori Buku
        </a>

        <a href="#" class="menu-link">
            <i class="bi bi-people"></i>
            Data Anggota
        </a>

        <a href="#" class="menu-link">
            <i class="bi bi-journal-check"></i>
            Peminjaman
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
            <h2 class="page-heading">Dashboard Admin</h2>
            <p class="text-slate-500 text-sm mt-2">
                Selamat datang di Sistem Informasi SmartLibrary.
            </p>
        </div>

        <div class="profile-box">
            <div class="profile-avatar">
                <i class="bi bi-person-fill-gear"></i>
            </div>

            <div>
                <p class="text-xs text-slate-400">Login sebagai Admin</p>
                <p class="font-bold text-sm text-slate-800">
                    {{ Auth::user()->name }}
                </p>
            </div>
        </div>

    </header>

    <!-- WELCOME -->
    <section class="welcome-banner mb-9">

        <p class="welcome-label">ADMIN DASHBOARD</p>

        <h3 class="welcome-title">
            Selamat Datang, {{ Auth::user()->name }}!
        </h3>

        <p class="welcome-description">
            Selamat bekerja di SmartLibrary. Pantau informasi koleksi buku,
            kategori, anggota, dan transaksi peminjaman melalui dashboard
            administrasi perpustakaan.
        </p>

    </section>

    <!-- STATISTIK -->
    <section class="mb-9">

        <div class="mb-5">
            <h3 class="section-title">Ringkasan Perpustakaan</h3>
            <p class="section-subtitle">
                Informasi jumlah data yang dikelola SmartLibrary.
            </p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">

            <div class="stat-card p-6">
                <div class="flex justify-between items-center">
                    <div>
                        <p class="text-sm text-slate-500">Total Buku</p>
                        <h3 class="stat-number">{{ $totalBooks }}</h3>
                    </div>

                    <div class="stat-icon">
                        <i class="bi bi-book"></i>
                    </div>
                </div>

                <p class="stat-caption">Koleksi buku perpustakaan</p>
            </div>

            <div class="stat-card p-6">
                <div class="flex justify-between items-center">
                    <div>
                        <p class="text-sm text-slate-500">Kategori Buku</p>
                        <h3 class="stat-number">{{ $totalCategories }}</h3>
                    </div>

                    <div class="stat-icon">
                        <i class="bi bi-tags"></i>
                    </div>
                </div>

                <p class="stat-caption">Kategori koleksi buku</p>
            </div>

            <div class="stat-card p-6">
                <div class="flex justify-between items-center">
                    <div>
                        <p class="text-sm text-slate-500">Total Anggota</p>
                        <h3 class="stat-number">{{ $totalMembers }}</h3>
                    </div>

                    <div class="stat-icon">
                        <i class="bi bi-people"></i>
                    </div>
                </div>

                <p class="stat-caption">Anggota terdaftar</p>
            </div>

            <div class="stat-card p-6">
                <div class="flex justify-between items-center">
                    <div>
                        <p class="text-sm text-slate-500">Total Peminjaman</p>
                        <h3 class="stat-number">{{ $totalLoans }}</h3>
                    </div>

                    <div class="stat-icon">
                        <i class="bi bi-journal-check"></i>
                    </div>
                </div>

                <p class="stat-caption">Transaksi peminjaman buku</p>
            </div>

        </div>
    </section>

    <!-- INFORMASI SISTEM -->
    <section class="information-card">

        <div class="information-icon">
            <i class="bi bi-building"></i>
        </div>

        <h3 class="information-title">
            Sistem Informasi SmartLibrary
        </h3>

        <p class="information-text">
            SmartLibrary merupakan sistem informasi perpustakaan berbasis
            web untuk membantu pengelolaan buku, kategori, anggota, dan
            transaksi peminjaman secara terintegrasi. Melalui sistem ini,
            pengelolaan informasi perpustakaan menjadi lebih terstruktur,
            mudah dipantau, dan efisien.
        </p>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mt-7">

            <div class="rounded-xl p-4" style="background:#f8f6f0;">
                <i class="bi bi-book-half text-xl" style="color:#98783e;"></i>
                <p class="text-sm font-bold mt-2" style="color:#14283f;">
                    Manajemen Buku
                </p>
                <p class="text-xs text-slate-500 mt-1">
                    Pengelolaan koleksi perpustakaan.
                </p>
            </div>

            <div class="rounded-xl p-4" style="background:#f8f6f0;">
                <i class="bi bi-people text-xl" style="color:#98783e;"></i>
                <p class="text-sm font-bold mt-2" style="color:#14283f;">
                    Manajemen Anggota
                </p>
                <p class="text-xs text-slate-500 mt-1">
                    Informasi anggota perpustakaan.
                </p>
            </div>

            <div class="rounded-xl p-4" style="background:#f8f6f0;">
                <i class="bi bi-journal-check text-xl" style="color:#98783e;"></i>
                <p class="text-sm font-bold mt-2" style="color:#14283f;">
                    Transaksi Peminjaman
                </p>
                <p class="text-xs text-slate-500 mt-1">
                    Pemantauan transaksi peminjaman.
                </p>
            </div>

        </div>

    </section>

    <!-- FOOTER -->
    <footer class="footer">
        &copy; {{ date('Y') }} SmartLibrary. All Rights Reserved.
    </footer>

</main>

</body>
</html>
