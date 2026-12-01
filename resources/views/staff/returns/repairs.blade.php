<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perbaikan Buku - SmartLibrary</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <style>
        body {
            margin: 0;
            background: #f8f6f0;
            color: #27364a;
            font-family: 'DM Sans', sans-serif;
        }
        .sidebar {
            width: 255px;
            min-height: 100vh;
            position: fixed;
            background: #14283f;
            color: white;
            padding: 28px 18px;
        }
        .brand {
            font-family: 'Playfair Display', serif;
            font-size: 23px;
            font-weight: 700;
            padding: 10px 12px 28px;
            border-bottom: 1px solid #ffffff25;
        }
        .sidebar a {
            display: block;
            color: #d5dce4;
            text-decoration: none;
            padding: 12px 14px;
            border-radius: 9px;
            margin-top: 7px;
            font-size: 13px;
        }
        .sidebar a:hover, .sidebar a.active {
            background: #ffffff18;
            color: #c9a45c;
        }
        .main {
            margin-left: 255px;
            padding: 38px;
        }
        .page-title {
            font-family: 'Playfair Display', serif;
            color: #14283f;
            font-weight: 700;
        }
        .panel {
            background: white;
            border: 1px solid #e9e5dc;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 5px 20px #14283f0a;
        }
        .btn-gold {
            background: #c9a45c;
            color: #14283f;
            border: 0;
            font-weight: 700;
        }
        .btn-gold:hover {
            background: #b58e45;
            color: #14283f;
        }
        .table thead th {
            color: #7b8794;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: .7px;
            white-space: nowrap;
        }
        @media(max-width: 768px) {
            .sidebar {
                width: 100%;
                min-height: auto;
                position: relative;
            }
            .main {
                margin-left: 0;
                padding: 20px;
            }
        }
    </style>
</head>
<body>
    <aside class="sidebar">
        <div class="brand"><i class="bi bi-book-half me-2" style="color:#c9a45c"></i>SmartLibrary</div>
        <div class="small text-uppercase mt-4 mb-2 px-3" style="color:#aab7c5;letter-spacing:2px">Menu Staff</div>
        <a href="{{ route('staff.dashboard') }}"><i class="bi bi-grid me-2"></i>Dashboard</a>
        <a href="{{ route('staff.returns.index') }}"><i class="bi bi-arrow-return-left me-2"></i>Pengembalian Buku</a>
        <a href="{{ route('staff.returns.history') }}"><i class="bi bi-clock-history me-2"></i>Riwayat Pengembalian</a>
        <a href="{{ route('staff.returns.repairs') }}" class="active"><i class="bi bi-tools me-2"></i>Perbaikan Buku</a>
    </aside>

    <main class="main">
        <div class="mb-4">
            <div class="text-secondary small mb-2">MANAJEMEN KOLEKSI</div>
            <h2 class="page-title">Perbaikan Buku</h2>
            <p class="text-secondary">Daftar buku rusak yang belum selesai diperbaiki.</p>
        </div>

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

        <section class="panel">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
                <h5 class="mb-0" style="color:#14283f"> <i class="bi bi-tools me-2" style="color:#c9a45c"></i>Menunggu Perbaikan</h5>
                <span class="badge rounded-pill text-bg-warning">{{ $repairs->total() }} buku</span>
            </div>

            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Judul Buku</th>
                            <th>Peminjam</th>
                            <th>Tanggal Kembali</th>
                            <th>Catatan Kondisi</th>
                            <th>Kompensasi</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($repairs as $repair)
                            <tr>
                                <td>{{ $loop->iteration + ($repairs->currentPage() - 1) * $repairs->perPage() }}</td>
                                <td class="fw-semibold">{{ $repair->loan->book->title ?? 'Buku tidak ditemukan' }}</td>
                                <td>{{ $repair->loan->member->name ?? '-' }}</td>
                                <td>{{ $repair->return_date?->format('d/m/Y') ?? '-' }}</td>
                                <td>{{ $repair->condition_note ?: 'Tidak ada catatan' }}</td>
                                <td>Rp{{ number_format((float) $repair->compensation_amount, 0, ',', '.') }}</td>
                                <td>
                                    <form action="{{ route('staff.returns.repaired', $repair) }}" method="POST"
                                          onsubmit="return confirm('Tandai buku ini sudah selesai diperbaiki? Stok akan bertambah satu.')">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-sm btn-gold">
                                            <i class="bi bi-check-circle me-1"></i>Sudah Diperbaiki
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5 text-secondary">
                                    <i class="bi bi-check2-circle fs-2 d-block mb-2"></i>
                                    Tidak ada buku yang menunggu perbaikan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">{{ $repairs->links() }}</div>
        </section>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
