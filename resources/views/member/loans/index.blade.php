
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Peminjaman Saya - SmartLibrary</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700;800&display=swap" rel="stylesheet">

    <style>
        body {
            background: #f8f6f0;
            font-family: "DM Sans", sans-serif;
        }

        .sidebar {
            width: 250px;
            min-height: 100vh;
            background: #14283f;
            position: fixed;
            padding: 25px 15px;
            color: white;
        }

        .sidebar a {
            display: block;
            color: white;
            text-decoration: none;
            padding: 12px 15px;
            border-radius: 8px;
            margin-bottom: 8px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #203b59;
        }

        .main {
            margin-left: 250px;
            padding: 35px;
        }

        .content-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 3px 12px rgba(20,40,63,.07);
        }

        .summary-card {
            border: none;
            border-radius: 14px;
            box-shadow: 0 3px 12px rgba(20,40,63,.05);
        }

        .book-title {
            color: #14283f;
            font-weight: bold;
        }

        .btn-pink {
            background: #c9a45c;
            color: white;
            border: none;
        }

        .btn-pink:hover {
            background: #14283f;
            color: white;
        }

        .date-label {
            font-size: 12px;
            color: #888;
        }


        .sidebar {
            background: linear-gradient(180deg, #14283f, #203b59);
        }

        .sidebar h4 {
            font-family: "Playfair Display", serif;
            color: #e4c98f;
            font-weight: 700;
        }

        .sidebar a {
            border-radius: 10px;
            transition: .25s ease;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: rgba(201,164,92,.22);
            color: #f3d99f;
            transform: translateX(3px);
        }

        .main h3,
        .content-card h5 {
            font-family: "Playfair Display", serif;
            font-weight: 700;
        }

        .content-card {
            border: 1px solid #eee7da;
            border-radius: 20px;
            box-shadow: 0 12px 35px rgba(20,40,63,.07);
        }

        .summary-card {
            border: 1px solid #eee7da;
            border-radius: 16px;
            transition: .25s ease;
        }

        .summary-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 25px rgba(20,40,63,.09);
        }

        .book-title {
            font-weight: 700;
        }

        .btn-pink {
            background: linear-gradient(135deg, #c9a45c, #b68b43);
            color: #14283f;
            border: none;
            border-radius: 9px;
            font-weight: 700;
            padding: 9px 16px;
        }

        .btn-pink:hover {
            background: #14283f;
            color: white;
        }

        .table thead th {
            background: #f2eadb;
            color: #14283f;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: .5px;
            padding: 15px 12px;
            white-space: nowrap;
        }

        .table tbody td {
            padding: 16px 12px;
            border-color: #eee7da;
        }

        .table-hover tbody tr:hover {
            background: #fbf9f4;
        }

        .date-label {
            margin-bottom: 4px;
        }

        .alert {
            border-radius: 12px;
        }

        @media(max-width: 768px) {
            .main {
                padding: 20px;
            }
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

<div class="sidebar">
    <h4 class="text-center mb-2">SmartLibrary</h4>
    <p class="text-center small text-white-50 mb-4">Member Panel</p>

    <a href="{{ route('member.dashboard') }}">Dashboard</a>
    <a href="{{ route('member.books.index') }}">Katalog Buku</a>
    <a href="{{ route('member.loans.index') }}" class="active">
        Peminjaman Saya
    </a>

    <hr>

    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit" class="btn btn-light w-100">
            Logout
        </button>
    </form>
</div>

<div class="main">

    <div class="mb-4">
        <h3 class="fw-bold" style="color:#14283f">
            Peminjaman Saya
        </h3>

        <p class="text-muted">
            Pantau pengajuan, tanggal peminjaman, dan batas pengembalian buku.
        </p>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <div class="row g-3 mb-4">

        <div class="col-md-4">
            <div class="card summary-card p-3">
                <div class="text-muted small">Total Peminjaman</div>
                <h3 class="fw-bold mb-0" style="color:#14283f">
                    {{ $loans->total() }}
                </h3>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card summary-card p-3">
                <div class="text-muted small">Sedang Dipinjam</div>
                <h3 class="fw-bold mb-0 text-primary">
                    {{ $loans->getCollection()->where('status', 'borrowed')->count() }}
                </h3>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card summary-card p-3">
                <div class="text-muted small">Menunggu Persetujuan</div>
                <h3 class="fw-bold mb-0 text-warning">
                    {{ $loans->getCollection()->where('status', 'pending')->count() }}
                </h3>
            </div>
        </div>

    </div>

    <div class="content-card">

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
            <h5 class="fw-bold mb-0" style="color:#14283f">
                Daftar Peminjaman Buku
            </h5>

            <a href="{{ route('member.books.index') }}" class="btn btn-pink btn-sm">
                + Cari Buku
            </a>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle">

                <thead class="table-light">
                    <tr>
                        <th>No.</th>
                        <th>Judul Buku</th>
                        <th>Tanggal Pinjam</th>
                        <th>Jatuh Tempo</th>
                        <th>Status</th>
                        <th>Perpanjangan</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($loans as $loan)

                        @php
                            $status = [
                                'pending' => ['Menunggu Persetujuan', 'warning'],
                                'borrowed' => ['Sedang Dipinjam', 'primary'],
                                'returned' => ['Dikembalikan', 'success'],
                                'overdue' => ['Terlambat', 'danger'],
                                'rejected' => ['Ditolak', 'secondary'],
                            ];

                            $label = $status[$loan->status] ?? [$loan->status, 'secondary'];

                            $isLate = $loan->status === 'borrowed'
                                && $loan->due_date
                                && $loan->due_date->lt(now()->startOfDay());

                            $hasApprovedExtension = $loan->extensions->contains('status', 'approved');
                            $hasPendingExtension = $loan->extensions->contains('status', 'pending');
                            $canRequestExtension = $loan->status === 'borrowed'
                                && $loan->due_date
                                && $loan->due_date->isAfter(today())
                                && !$loan->returnBook
                                && !$hasApprovedExtension
                                && !$hasPendingExtension;
                        @endphp

                        <tr>
                            <td>
                                {{ $loans->firstItem() + $loop->index }}
                            </td>

                            <td>
                                <div class="book-title">
                                    {{ $loan->book->title ?? 'Buku tidak tersedia' }}
                                </div>
                                <small class="text-muted">
                                    {{ $loan->book->author ?? '-' }}
                                </small>
                            </td>

                            <td>
                                <div class="date-label">Tanggal Pinjam</div>
                                {{ $loan->loan_date ? $loan->loan_date->format('d-m-Y') : '-' }}
                            </td>

                            <td>
                                <div class="date-label">Batas Pengembalian</div>

                                <span class="{{ $isLate ? 'text-danger fw-bold' : '' }}">
                                    {{ $loan->due_date ? $loan->due_date->format('d-m-Y') : '-' }}
                                </span>

                                @if($isLate)
                                    <div class="small text-danger">
                                        Sudah melewati jatuh tempo
                                    </div>
                                @endif
                            </td>

                            <td>
    <span class="badge text-bg-{{ $label[1] }}">
        {{ $label[0] }}
    </span>

    @if($loan->status === 'rejected' && $loan->rejection_reason)
        <div class="small text-danger mt-1">
            <strong>Alasan:</strong> {{ $loan->rejection_reason }}
        </div>
    @endif
</td>
                            <td>
                                @if($hasApprovedExtension)
                                    <span class="badge text-bg-success">Sudah Diperpanjang</span>
                                    <div class="small text-muted mt-1">Maksimal perpanjangan tercapai</div>
                                @elseif($hasPendingExtension)
                                    <span class="badge text-bg-warning">Menunggu Persetujuan</span>
                                @elseif($canRequestExtension)
                                    <form action="{{ route('member.loans.extensions.store', $loan) }}" method="POST"
                                          onsubmit="return confirm('Ajukan perpanjangan masa pinjam selama 7 hari?')">
                                        @csrf
                                        <button type="submit" class="btn btn-pink btn-sm">
                                            @if($loan->extensions->contains('status', 'rejected'))
                                                Ajukan Kembali
                                            @else
                                                Ajukan Perpanjangan
                                            @endif
                                        </button>
                                    </form>
                                    <div class="small text-muted mt-1">Tambah masa pinjam 7 hari</div>
                                @elseif($loan->status === 'borrowed' && $isLate)
                                    <span class="small text-danger">Sudah melewati batas pengajuan</span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <h6 class="text-muted">
                                    Belum ada pengajuan peminjaman buku.
                                </h6>

                                <a href="{{ route('member.books.index') }}"
                                   class="btn btn-pink mt-3">
                                    Lihat Katalog Buku
                                </a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

        <div class="mt-3">
            {{ $loans->links('pagination::bootstrap-5') }}
        </div>

    </div>

</div>

</body>
</html>
