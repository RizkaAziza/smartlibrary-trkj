
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Data Anggota - SmartLibrary</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --navy: #14283f;
            --navy-light: #203b59;
            --gold: #c9a45c;
            --cream: #f8f6f0;
            --white: #ffffff;
            --muted: #8993a0;
            --border: #e9e5dc;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            background: var(--cream);
            color: var(--navy);
            font-family: 'DM Sans', sans-serif;
        }

        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            width: 255px;
            padding: 30px 20px;
            background: var(--navy);
            color: white;
            z-index: 100;
            display: flex;
            flex-direction: column;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0 10px 35px;
        }

        .brand-icon {
            width: 43px;
            height: 43px;
            display: grid;
            place-items: center;
            background: var(--gold);
            color: var(--navy);
            border-radius: 13px;
            font-size: 21px;
        }

        .brand-name {
            font-family: 'Playfair Display', serif;
            font-size: 22px;
            font-weight: 700;
        }

        .menu-label {
            color: #9daabd;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 2px;
            padding: 0 12px;
            margin-bottom: 12px;
        }

        .sidebar a {
            display: flex;
            align-items: center;
            gap: 13px;
            color: #d5dce5;
            text-decoration: none;
            padding: 13px 14px;
            border-radius: 10px;
            margin-bottom: 6px;
            font-size: 13px;
            transition: .2s;
        }

        .sidebar a:hover,
        .sidebar a.active {
            color: white;
            background: var(--navy-light);
        }

        .sidebar a.active {
            border-left: 3px solid var(--gold);
        }

        .sidebar a i { font-size: 17px; }

        .sidebar-bottom {
            margin-top: auto;
        }

        .logout-btn {
            width: 100%;
            padding: 12px;
            border: 1px solid rgba(255,255,255,.25);
            border-radius: 10px;
            color: white;
            background: transparent;
            font-size: 13px;
            transition: .2s;
        }

        .logout-btn:hover {
            background: #ffffff;
            color: var(--navy);
        }

        .main-content {
            margin-left: 255px;
            padding: 35px 40px;
            min-height: 100vh;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .eyebrow {
            color: var(--gold);
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-bottom: 7px;
        }

        .page-title {
            font-family: 'Playfair Display', serif;
            font-size: 32px;
            font-weight: 700;
            margin: 0;
        }

        .page-subtitle {
            color: var(--muted);
            font-size: 13px;
            margin-top: 7px;
        }

        .date-label {
            background: white;
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 11px 16px;
            color: var(--navy);
            font-size: 12px;
        }

        .member-banner {
            position: relative;
            overflow: hidden;
            border-radius: 18px;
            min-height: 170px;
            padding: 30px;
            margin-bottom: 25px;
            color: white;
            background:
                linear-gradient(90deg, rgba(20,40,63,.96), rgba(20,40,63,.72)),
                url('https://images.unsplash.com/photo-1507842217343-583bb7270b66?auto=format&fit=crop&w=1400&q=85') center/cover;
        }

        .member-banner h2 {
            position: relative;
            font-family: 'Playfair Display', serif;
            font-size: 25px;
            margin-bottom: 9px;
        }

        .member-banner p {
            position: relative;
            max-width: 500px;
            color: #e0e5eb;
            font-size: 13px;
            margin: 0;
        }

        .banner-icon {
            position: absolute;
            right: 40px;
            top: 28px;
            font-size: 90px;
            color: rgba(255,255,255,.12);
        }

        .content-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 16px;
            box-shadow: 0 8px 30px rgba(20,40,63,.035);
            overflow: hidden;
        }

        .card-heading {
            padding: 23px 25px 18px;
            border-bottom: 1px solid var(--border);
        }

        .card-heading h5 {
            font-family: 'Playfair Display', serif;
            font-size: 19px;
            font-weight: 700;
            margin: 0;
        }

        .card-heading p {
            color: var(--muted);
            font-size: 12px;
            margin: 5px 0 0;
        }

        .card-body-custom {
            padding: 22px 25px;
        }

        .btn-gold {
            background: var(--gold);
            border: 1px solid var(--gold);
            color: var(--navy);
            font-size: 12px;
            font-weight: 700;
            padding: 11px 17px;
            border-radius: 9px;
        }

        .btn-gold:hover {
            background: #b68e45;
            border-color: #b68e45;
            color: var(--navy);
        }

        .search-box .form-control {
            border: 1px solid var(--border);
            border-radius: 9px 0 0 9px;
            padding: 11px 14px;
            font-size: 12px;
            box-shadow: none;
        }

        .search-box .btn {
            border-radius: 0;
            font-size: 12px;
        }

        .btn-search {
            background: var(--navy);
            color: white;
            border: 1px solid var(--navy);
        }

        .btn-search:hover {
            background: var(--navy-light);
            color: white;
        }

        .btn-reset {
            border-radius: 0 9px 9px 0 !important;
            font-size: 12px;
        }

        .table {
            margin-bottom: 0;
            font-size: 12px;
            vertical-align: middle;
        }

        .table thead th {
            background: #f5f2ea;
            color: #687486;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: .7px;
            text-transform: uppercase;
            padding: 15px 12px;
            border-bottom: 1px solid var(--border);
            white-space: nowrap;
        }

        .table tbody td {
            padding: 15px 12px;
            border-color: #f0eee8;
            color: #536174;
        }

        .table tbody tr:hover {
            background: #fcfbf8;
        }

        .member-name {
            color: var(--navy);
            font-weight: 700;
        }

        .member-code {
            display: inline-block;
            background: #f5f2ea;
            color: #8c6d35;
            padding: 5px 9px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 700;
        }

        .status-active {
            display: inline-block;
            background: #e8f4ed;
            color: #287447;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 700;
        }

        .status-inactive {
            display: inline-block;
            background: #f0f0f0;
            color: #747474;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 700;
        }

        .btn-edit {
            background: #f4ead3;
            color: #8c6d35;
            border: 0;
            border-radius: 7px;
            padding: 7px 10px;
            font-size: 11px;
        }

        .btn-edit:hover {
            background: var(--gold);
            color: var(--navy);
        }

        .btn-delete {
            background: #fbeaea;
            color: #b54444;
            border: 0;
            border-radius: 7px;
            padding: 7px 10px;
            font-size: 11px;
        }

        .btn-delete:hover {
            background: #b54444;
            color: white;
        }

        .pagination {
            margin: 20px 0 0;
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

        .alert {
            border-radius: 10px;
            font-size: 13px;
        }

        @media (max-width: 900px) {
            .sidebar {
                width: 210px;
            }

            .main-content {
                margin-left: 210px;
                padding: 25px 20px;
            }
        }

        @media (max-width: 650px) {
            .sidebar {
                position: relative;
                width: 100%;
                min-height: auto;
                padding: 18px;
            }

            .brand {
                padding-bottom: 15px;
            }

            .sidebar-bottom {
                margin-top: 15px;
            }

            .main-content {
                margin-left: 0;
                padding: 22px 14px;
            }

            .topbar {
                align-items: flex-start;
                gap: 15px;
                flex-direction: column;
            }

            .page-title {
                font-size: 26px;
            }

            .banner-icon {
                right: 15px;
                font-size: 65px;
            }

            .card-body-custom {
                padding: 16px;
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
        <div class="brand-name">SmartLibrary</div>
    </div>

    <div class="menu-label">MENU UTAMA</div>

    <a href="{{ route('staff.dashboard') }}">
        <i class="bi bi-grid"></i> Dashboard
    </a>

    <a href="{{ route('staff.books.index') }}">
        <i class="bi bi-book"></i> Data Buku
    </a>

    <a href="{{ route('staff.categories.index') }}">
        <i class="bi bi-tags"></i> Data Kategori
    </a>

    <a href="{{ route('staff.members.index') }}" class="active">
        <i class="bi bi-people"></i> Data Anggota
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

<main class="main-content">

    <div class="topbar">
        <div>
            <div class="eyebrow">Manajemen Perpustakaan</div>
            <h1 class="page-title">Data Anggota</h1>
            <p class="page-subtitle">
                Kelola informasi dan keanggotaan perpustakaan SmartLibrary.
            </p>
        </div>

        <div class="date-label">
            <i class="bi bi-calendar3 me-2"></i>
            SmartLibrary Management
        </div>
    </div>

    <section class="member-banner">
        <i class="bi bi-people-fill banner-icon"></i>
        <h2>Kelola Anggota Perpustakaan</h2>
        <p>
            Pantau data anggota, perbarui informasi, dan pastikan
            seluruh anggota mendapatkan layanan perpustakaan terbaik.
        </p>
    </section>

    @if(session('success'))
        <div class="alert alert-success">
            <i class="bi bi-check-circle me-2"></i>
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            <i class="bi bi-exclamation-circle me-2"></i>
            {{ session('error') }}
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

    <section class="content-card">
        <div class="card-heading d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <h5><i class="bi bi-person-lines-fill me-2"></i>Daftar Anggota</h5>
                <p>Informasi seluruh anggota yang terdaftar di SmartLibrary.</p>
            </div>

            <a href="{{ route('staff.members.create') }}" class="btn btn-gold">
                <i class="bi bi-person-plus me-2"></i>Tambah Anggota
            </a>
        </div>

        <div class="card-body-custom">

            <form action="{{ route('staff.members.index') }}" method="GET" class="mb-4">
                <div class="input-group search-box">
                    <span class="input-group-text bg-white border-end-0">
                        <i class="bi bi-search text-secondary"></i>
                    </span>

                    <input
                        type="text"
                        name="search"
                        class="form-control border-start-0"
                        placeholder="Cari kode, nama, atau email anggota..."
                        value="{{ $search }}"
                    >

                    <button class="btn btn-search" type="submit">
                        Cari
                    </button>

                    <a href="{{ route('staff.members.index') }}" class="btn btn-secondary btn-reset">
                        Reset
                    </a>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Kode Anggota</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>No. HP</th>
                            <th>Tanggal Bergabung</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($members as $member)
                            <tr>
                                <td>{{ $members->firstItem() + $loop->index }}</td>

                                <td>
                                    <span class="member-code">
                                        {{ $member->member_code }}
                                    </span>
                                </td>

                                <td>
                                    <span class="member-name">
                                        {{ $member->name }}
                                    </span>
                                </td>

                                <td>{{ $member->email }}</td>

                                <td>{{ $member->phone ?? '-' }}</td>

                                <td>
                                    {{ $member->join_date?->format('d-m-Y') ?? '-' }}
                                </td>

                                <td>
                                    @if($member->status === 'active')
                                        <span class="status-active">
                                            <i class="bi bi-check-circle me-1"></i>Aktif
                                        </span>
                                    @else
                                        <span class="status-inactive">
                                            <i class="bi bi-dash-circle me-1"></i>Tidak Aktif
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    <div class="d-flex gap-1">
                                        <a
                                            href="{{ route('staff.members.edit', $member->id) }}"
                                            class="btn btn-edit"
                                            title="Edit anggota"
                                        >
                                            <i class="bi bi-pencil-square"></i>
                                        </a>

                                        <form
                                            action="{{ route('staff.members.destroy', $member->id) }}"
                                            method="POST"
                                            class="d-inline"
                                            onsubmit="return confirm('Yakin ingin menghapus anggota ini?')"
                                        >
                                            @csrf
                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                class="btn btn-delete"
                                                title="Hapus anggota"
                                            >
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-5">
                                    <i class="bi bi-people display-6 d-block mb-3 text-secondary"></i>
                                    <strong>Belum ada data anggota.</strong>
                                    <div class="text-muted mt-1">
                                        Data anggota akan ditampilkan di sini.
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $members->links() }}
            </div>

        </div>
    </section>

    <div class="text-center mt-4 text-secondary" style="font-size:11px;">
        © {{ date('Y') }} SmartLibrary. All rights reserved.
    </div>

</main>

</body>
</html>
