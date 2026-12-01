<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Perpanjangan Peminjaman - SmartLibrary</title>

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
            --muted: #7b8794;
            --border: #e9e5db;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            background: var(--cream);
            font-family: 'DM Sans', sans-serif;
            color: var(--navy);
        }

        .sidebar {
            width: 250px;
            min-height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 100;
            padding: 30px 20px;
            color: white;
            background: var(--navy);
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 8px;
        }

        .brand-icon {
            width: 43px;
            height: 43px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 13px;
            background: var(--gold);
            color: var(--navy);
            font-size: 23px;
        }

        .brand-name {
            font-family: 'Playfair Display', serif;
            font-size: 22px;
            font-weight: 700;
        }

        .sidebar-caption {
            color: #aab6c3;
            font-size: 11px;
            letter-spacing: 2px;
            text-transform: uppercase;
            margin: 35px 0 13px;
        }

        .sidebar a {
            display: flex;
            align-items: center;
            gap: 12px;
            color: #d5dce4;
            text-decoration: none;
            padding: 13px 14px;
            border-radius: 10px;
            margin-bottom: 7px;
            font-size: 13px;
            transition: .2s;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: var(--navy-light);
            color: var(--gold);
        }

        .sidebar a.active {
            border-left: 3px solid var(--gold);
        }

        .main-content {
            margin-left: 250px;
            padding: 30px 35px;
            min-height: 100vh;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 28px;
        }

        .topbar small { color: var(--muted); }

        .hero {
            background: linear-gradient(120deg, var(--navy), #294766);
            color: white;
            border-radius: 18px;
            padding: 28px 30px;
            margin-bottom: 25px;
        }

        .hero h1 {
            font-family: 'Playfair Display', serif;
            font-size: 27px;
            margin-bottom: 8px;
        }

        .hero p {
            color: #d5dce4;
            margin: 0;
            font-size: 13px;
        }

        .summary-card,
        .content-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 15px;
            box-shadow: 0 4px 18px rgba(20,40,63,.04);
        }

        .summary-card { padding: 20px; }

        .summary-number {
            font-size: 30px;
            font-weight: 700;
            color: var(--navy);
        }

        .content-card {
            padding: 23px;
            margin-top: 22px;
        }

        .table thead th {
            background: #f5f3ed;
            color: var(--navy);
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: .5px;
            padding: 15px 12px;
            white-space: nowrap;
        }

        .table tbody td {
            padding: 15px 12px;
            font-size: 13px;
            vertical-align: middle;
            border-color: #eeeae2;
        }

        .badge-status {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
        }

        .status-pending { background: #fff3cd; color: #856404; }
        .status-approved { background: #d1e7dd; color: #0f5132; }
        .status-rejected { background: #f8d7da; color: #842029; }

        .btn-gold {
            background: var(--gold);
            border-color: var(--gold);
            color: var(--navy);
            font-weight: 700;
        }

        .btn-gold:hover {
            background: #b89149;
            border-color: #b89149;
            color: var(--navy);
        }

        .form-control {
            font-size: 12px;
            border-color: var(--border);
        }

        .action-form {
            min-width: 145px;
            margin-bottom: 8px;
        }

        @media (max-width: 900px) {
            .sidebar {
                position: relative;
                width: 100%;
                min-height: auto;
            }

            .main-content {
                margin-left: 0;
                padding: 22px 15px;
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

    <div class="sidebar-caption">Menu Staff</div>

    <a href="{{ route('staff.dashboard') }}">
        <i class="bi bi-grid"></i> Dashboard
    </a>

    <a href="{{ route('staff.books.index') }}">
        <i class="bi bi-book"></i> Manajemen Buku
    </a>

    <a href="{{ route('staff.loans.index') }}">
        <i class="bi bi-journal-check"></i> Manajemen Peminjaman
    </a>

    <a href="{{ route('staff.loan-extensions.index') }}" class="active">
        <i class="bi bi-calendar2-plus"></i> Perpanjangan Peminjaman
    </a>

    <a href="{{ route('staff.returns.history') }}">
        <i class="bi bi-arrow-return-left"></i> Riwayat Pengembalian
    </a>

    <a href="{{ route('staff.reports.index') }}">
        <i class="bi bi-bar-chart"></i> Laporan
    </a>
</aside>

<main class="main-content">

    <div class="topbar">
        <div>
            <small>Manajemen Perpustakaan</small>
            <div class="fw-bold">Panel Petugas Perpustakaan</div>
        </div>

        <div class="text-end">
            <i class="bi bi-person-circle fs-4"></i>
            <div class="small fw-semibold">{{ Auth::user()->name }}</div>
        </div>
    </div>

    <section class="hero">
        <h1>Perpanjangan Peminjaman</h1>
        <p>Kelola dan tinjau permintaan perpanjangan masa peminjaman buku dari anggota.</p>
    </section>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <div class="row g-3">
        <div class="col-md-4">
            <div class="summary-card">
                <div class="text-muted small">Menunggu Persetujuan</div>
                <div class="summary-number">{{ $pendingCount }}</div>
                <div class="small text-warning">
                    <i class="bi bi-clock-history"></i> Permintaan perlu ditinjau
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="summary-card">
                <div class="text-muted small">Total Permintaan</div>
                <div class="summary-number">{{ $extensions->total() }}</div>
                <div class="small text-muted">Seluruh riwayat permintaan</div>
            </div>
        </div>
    </div>

    <div class="content-card">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
            <div>
                <h5 class="fw-bold mb-1">Daftar Permintaan Perpanjangan</h5>
                <p class="text-muted small mb-0">
                    Setiap perpanjangan yang disetujui menambah masa pinjam selama 7 hari.
                </p>
            </div>

            <a href="{{ route('staff.loans.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left"></i> Kembali ke Peminjaman
            </a>
        </div>

        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Anggota</th>
                        <th>Buku</th>
                        <th>Jatuh Tempo Lama</th>
                        <th>Jatuh Tempo Baru</th>
                        <th>Status</th>
                        <th>Alasan Penolakan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($extensions as $extension)
                        <tr>
                            <td>{{ $extensions->firstItem() + $loop->index }}</td>

                            <td>
                                <div class="fw-semibold">
                                    {{ $extension->loan?->member?->name ?? $extension->requester?->name ?? '-' }}
                                </div>
                                <small class="text-muted">
                                    {{ $extension->requester?->email ?? '' }}
                                </small>
                            </td>

                            <td>
                                {{ $extension->loan?->book?->title ?? 'Buku tidak tersedia' }}
                            </td>

                            <td>
                                {{ $extension->old_due_date?->format('d-m-Y') ?? '-' }}
                            </td>

                            <td class="fw-semibold">
                                {{ $extension->requested_due_date?->format('d-m-Y') ?? '-' }}
                            </td>

                            <td>
                                @if($extension->status === 'pending')
                                    <span class="badge-status status-pending">Menunggu</span>
                                @elseif($extension->status === 'approved')
                                    <span class="badge-status status-approved">Disetujui</span>
                                @else
                                    <span class="badge-status status-rejected">Ditolak</span>
                                @endif
                            </td>

                            <td>
                                <small class="text-muted">
                                    {{ $extension->rejection_reason ?: '-' }}
                                </small>
                            </td>

                            <td>
                                @if($extension->status === 'pending')
                                    <form
                                        action="{{ route('staff.loan-extensions.approve', $extension) }}"
                                        method="POST"
                                        class="action-form"
                                        onsubmit="return confirm('Setujui perpanjangan peminjaman ini selama 7 hari?')"
                                    >
                                        @csrf
                                        @method('PATCH')

                                        <button type="submit" class="btn btn-gold btn-sm w-100">
                                            <i class="bi bi-check-circle"></i> Setujui
                                        </button>
                                    </form>

                                    <form
                                        action="{{ route('staff.loan-extensions.reject', $extension) }}"
                                        method="POST"
                                        class="action-form"
                                        onsubmit="return confirm('Tolak permintaan perpanjangan ini?')"
                                    >
                                        @csrf
                                        @method('PATCH')

                                        <textarea
                                            name="rejection_reason"
                                            class="form-control mb-2"
                                            rows="2"
                                            maxlength="1000"
                                            placeholder="Alasan penolakan (opsional)"
                                        ></textarea>

                                        <button type="submit" class="btn btn-outline-danger btn-sm w-100">
                                            <i class="bi bi-x-circle"></i> Tolak
                                        </button>
                                    </form>
                                @else
                                    <small class="text-muted">
                                        {{ $extension->processed_at?->format('d-m-Y H:i') ?? '-' }}
                                        @if($extension->processor)
                                            <br>Oleh: {{ $extension->processor->name }}
                                        @endif
                                    </small>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-5 text-muted">
                                <i class="bi bi-calendar-x fs-2 d-block mb-2"></i>
                                Belum ada permintaan perpanjangan peminjaman.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $extensions->links('pagination::bootstrap-5') }}
        </div>
    </div>

</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>