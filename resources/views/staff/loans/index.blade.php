
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Manajemen Peminjaman - SmartLibrary</title>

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

        * {
            box-sizing: border-box;
        }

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

        .sidebar a i {
            font-size: 17px;
        }

        .logout-btn {
            margin-top: 20px;
            border: 1px solid rgba(255,255,255,.25);
            color: white;
            border-radius: 10px;
            padding: 11px;
            background: transparent;
        }

        .logout-btn:hover {
            background: #ffffff;
            color: var(--navy);
        }

        .main-content {
            margin-left: 250px;
            padding: 35px;
            min-height: 100vh;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 28px;
        }

        .page-label {
            color: var(--gold);
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        .page-title {
            font-family: 'Playfair Display', serif;
            font-size: 30px;
            font-weight: 700;
            color: var(--navy);
            margin: 5px 0;
        }

        .page-subtitle {
            color: var(--muted);
            font-size: 13px;
            margin: 0;
        }

        .staff-label {
            display: flex;
            align-items: center;
            gap: 10px;
            background: white;
            padding: 10px 15px;
            border: 1px solid var(--border);
            border-radius: 12px;
            font-size: 12px;
            font-weight: 600;
        }

        .staff-avatar {
            width: 35px;
            height: 35px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--navy);
            color: var(--gold);
            border-radius: 50%;
            font-size: 16px;
        }

        .hero-banner {
            position: relative;
            overflow: hidden;
            min-height: 190px;
            display: flex;
            align-items: center;
            padding: 30px 35px;
            border-radius: 18px;
            color: white;
            background:
                linear-gradient(90deg, rgba(13,32,52,.96), rgba(13,32,52,.65)),
                url('https://images.unsplash.com/photo-1507842217343-583bb7270b66?auto=format&fit=crop&w=1600&q=85') center 45%/cover;
            margin-bottom: 28px;
        }

        .hero-content {
            position: relative;
            z-index: 1;
            max-width: 570px;
        }

        .hero-content span {
            color: var(--gold);
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        .hero-content h2 {
            font-family: 'Playfair Display', serif;
            font-size: 27px;
            margin: 10px 0;
        }

        .hero-content p {
            color: #dce3e9;
            font-size: 13px;
            margin: 0;
            line-height: 1.7;
        }

        .main-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 17px;
            box-shadow: 0 5px 20px rgba(20,40,63,.04);
            overflow: hidden;
        }

        .card-heading {
            padding: 23px 25px;
            border-bottom: 1px solid var(--border);
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
        }

        .card-heading h5 {
            font-family: 'Playfair Display', serif;
            font-weight: 700;
            font-size: 19px;
            margin: 0;
        }

        .card-heading p {
            font-size: 12px;
            color: var(--muted);
            margin: 5px 0 0;
        }

        .table-wrap {
            padding: 10px 20px 20px;
        }

        .table {
            margin: 0;
            font-size: 12px;
            vertical-align: middle;
            min-width: 950px;
        }

        .table thead th {
            background: #f5f2e9;
            color: var(--navy);
            border: none;
            padding: 15px 12px;
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: .6px;
            white-space: nowrap;
        }

        .table tbody td {
            padding: 15px 12px;
            border-color: #f0eee8;
            color: #526071;
        }

        .table tbody tr:hover {
            background: #fcfbf7;
        }

        .member-name,
        .book-name {
            color: var(--navy);
            font-weight: 700;
        }

        .due-date {
            color: #a17b36;
            font-weight: 700;
        }

        .status-badge {
            display: inline-block;
            padding: 7px 10px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 700;
            white-space: nowrap;
        }

        .status-pending {
            color: #946200;
            background: #fff1cc;
        }

        .status-borrowed {
            color: #245b91;
            background: #e4f0ff;
        }

        .status-returned {
            color: #24734b;
            background: #e1f5e9;
        }

        .status-overdue {
            color: #a72d38;
            background: #fde7e8;
        }

        .status-rejected {
            color: #667085;
            background: #edf0f3;
        }

        .action-buttons {
            min-width: 125px;
        }

        .btn-approve {
            background: #24734b;
            color: white;
            border: none;
            border-radius: 7px;
            padding: 7px 10px;
            font-size: 11px;
            font-weight: 600;
        }

        .btn-approve:hover {
            background: #195b39;
            color: white;
        }

        .btn-reject {
            background: #fff;
            color: #b13b43;
            border: 1px solid #e6b9bd;
            border-radius: 7px;
            padding: 7px 10px;
            font-size: 11px;
            font-weight: 600;
        }

        .btn-reject:hover {
            background: #b13b43;
            color: white;
        }

        .empty-state {
            padding: 45px 15px !important;
            text-align: center;
            color: var(--muted) !important;
        }

        .empty-state i {
            display: block;
            font-size: 35px;
            color: var(--gold);
            margin-bottom: 10px;
        }

        .alert {
            border: none;
            border-radius: 12px;
            font-size: 13px;
        }

        .pagination {
            margin-top: 20px;
        }

        .page-link {
            color: var(--navy);
            border-color: var(--border);
            font-size: 12px;
        }

        .page-item.active .page-link {
            background: var(--navy);
            border-color: var(--navy);
        }

        @media(max-width: 767px) {
            .sidebar {
                position: relative;
                width: 100%;
                min-height: auto;
            }

            .sidebar-caption {
                margin-top: 20px;
            }

            .main-content {
                margin-left: 0;
                padding: 20px 14px;
            }

            .topbar {
                align-items: flex-start;
                gap: 15px;
                flex-direction: column;
            }

            .page-title {
                font-size: 25px;
            }

            .hero-banner {
                padding: 25px 22px;
                min-height: 175px;
            }

            .hero-content h2 {
                font-size: 22px;
            }

            .card-heading {
                align-items: flex-start;
                flex-direction: column;
                padding: 20px;
            }

            .table-wrap {
                padding: 10px;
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

    <p class="sidebar-caption">Staff Panel</p>

    <a href="{{ route('staff.dashboard') }}">
        <i class="bi bi-grid-1x2"></i> Dashboard
    </a>

    <a href="{{ route('staff.books.index') }}">
        <i class="bi bi-book"></i> Data Buku
    </a>

    <a href="{{ route('staff.categories.index') }}">
        <i class="bi bi-tags"></i> Data Kategori
    </a>

    <a href="{{ route('staff.members.index') }}">
        <i class="bi bi-people"></i> Data Anggota
    </a>

    <a href="{{ route('staff.loans.index') }}" class="active">
        <i class="bi bi-journal-arrow-up"></i> Peminjaman Buku
    </a>

        <a href="{{ route('staff.loan-extensions.index') }}">
        <i class="bi bi-calendar2-plus"></i> Perpanjangan Peminjaman
    </a>
<hr style="border-color:rgba(255,255,255,.2); margin-top:25px;">

    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button class="logout-btn w-100" type="submit">
            <i class="bi bi-box-arrow-left me-2"></i> Logout
        </button>
    </form>
</aside>

<main class="main-content">

    <div class="topbar">
        <div>
            <div class="page-label">Manajemen Perpustakaan</div>
            <h1 class="page-title">Manajemen Peminjaman</h1>
            <p class="page-subtitle">
                Kelola dan tinjau pengajuan peminjaman buku dari anggota.
            </p>
        </div>

        <div class="staff-label">
            <div class="staff-avatar">
                <i class="bi bi-person-fill"></i>
            </div>
            <span>Staff SmartLibrary</span>
        </div>
    </div>

    <section class="hero-banner">
        <div class="hero-content">
            <span>Loan Management</span>
            <h2>Kelola Peminjaman dengan Mudah</h2>
            <p>
                Periksa pengajuan anggota, tinjau tanggal jatuh tempo pilihan
                anggota, dan proses persetujuan peminjaman melalui satu halaman.
            </p>
        </div>
    </section>

    @if(session('success'))
        <div class="alert alert-success">
            <i class="bi bi-check-circle-fill me-2"></i>
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            <i class="bi bi-exclamation-circle-fill me-2"></i>
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Periksa kembali data berikut:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <section class="main-card">
        <div class="card-heading">
            <div>
                <h5><i class="bi bi-journal-text me-2" style="color:#c9a45c"></i>Daftar Pengajuan Peminjaman</h5>
                <p>Informasi pengajuan dan status peminjaman anggota.</p>
            </div>
            <span class="badge rounded-pill text-bg-light">
                <i class="bi bi-list-check me-1"></i> Data Peminjaman
            </span>
        </div>

        <div class="table-wrap">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Nama Anggota</th>
                            <th>Judul Buku</th>
                            <th>Tanggal Pinjam</th>
                            <th>Jatuh Tempo</th>
                            <th>Status</th>
                            <th style="min-width:140px">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($loans as $loan)
                            <tr>
                                <td>{{ $loans->firstItem() + $loop->index }}</td>

                                <td>
                                    <span class="member-name">
                                        {{ $loan->member->name ?? '-' }}
                                    </span>
                                </td>

                                <td>
                                    <span class="book-name">
                                        {{ $loan->book->title ?? '-' }}
                                    </span>
                                </td>

                                <td>
                                    {{ $loan->loan_date ? $loan->loan_date->format('d-m-Y') : '-' }}
                                </td>

                                <td>
                                    @if($loan->due_date)
                                        <span class="due-date">
                                            {{ $loan->due_date->format('d-m-Y') }}
                                        </span>

                                        @if($loan->status === 'pending')
                                            <div class="small text-muted mt-1">
                                                <i class="bi bi-info-circle"></i>
                                                Dipilih oleh Member
                                            </div>
                                        @endif
                                    @else
                                        <span class="text-danger">Belum ditentukan</span>
                                    @endif
                                </td>

                                <td>
                                    @if($loan->status === 'pending')
                                        <span class="status-badge status-pending">
                                            Menunggu Persetujuan
                                        </span>
                                    @elseif($loan->status === 'borrowed')
                                        <span class="status-badge status-borrowed">
                                            Sedang Dipinjam
                                        </span>
                                    @elseif($loan->status === 'returned')
                                        <span class="status-badge status-returned">
                                            Dikembalikan
                                        </span>
                                    @elseif($loan->status === 'overdue')
                                        <span class="status-badge status-overdue">
                                            Terlambat
                                        </span>
                                    @elseif($loan->status === 'rejected')
                                        <span class="status-badge status-rejected">
                                            Ditolak
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    @if($loan->status === 'pending')
                                        <div class="action-buttons">

                                            <form
                                                action="{{ route('staff.loans.approve', $loan->id) }}"
                                                method="POST"
                                                onsubmit="return confirm('Setujui pengajuan peminjaman ini dengan tanggal jatuh tempo pilihan Member?')">

                                                @csrf
                                                @method('PATCH')

                                                <button type="submit" class="btn-approve w-100">
                                                    <i class="bi bi-check-lg me-1"></i> Setujui
                                                </button>
                                            </form>

                                            <button
    type="button"
    class="btn-reject w-100 mt-2"
    data-action="{{ route('staff.loans.reject', $loan->id) }}"
    data-member="{{ $loan->member->name ?? '-' }}"
    data-book="{{ $loan->book->title ?? '-' }}"
    onclick="openRejectModal(this)">
    <i class="bi bi-x-lg me-1"></i> Tolak
</button>

                                        </div>
                                    @else
                                        <span class="text-muted small">
                                            <i class="bi bi-check-circle me-1"></i>
                                            Sudah diproses
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="empty-state">
                                    <i class="bi bi-journal-x"></i>
                                    Belum ada pengajuan peminjaman.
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
    </section>

</main>


<dialog id="rejectLoanModal" class="reject-modal">
    <div class="reject-modal-header">
        <h5><i class="bi bi-x-circle me-2"></i> Tolak Pengajuan</h5>
        <button type="button" onclick="closeRejectModal()" aria-label="Tutup">&times;</button>
    </div>

    <div class="reject-modal-body">
        <p class="text-muted small mb-3">
            Masukkan alasan penolakan agar Member mengetahui penyebab pengajuannya ditolak.
        </p>

        <div class="mb-3">
            <label class="form-label">Nama Member</label>
            <div id="rejectMember" class="form-control bg-light"></div>
        </div>

        <div class="mb-3">
            <label class="form-label">Buku</label>
            <div id="rejectBook" class="form-control bg-light"></div>
        </div>

        <form id="rejectLoanForm" method="POST">
            @csrf
            @method('PATCH')

            <label for="rejectReason" class="form-label">
                Alasan Penolakan <span class="text-danger">*</span>
            </label>

            <textarea
                id="rejectReason"
                name="reason"
                class="form-control"
                rows="4"
                maxlength="1000"
                required
                placeholder="Contoh: Buku sedang digunakan untuk keperluan perpustakaan."></textarea>

            <div class="d-flex justify-content-end gap-2 mt-4">
                <button type="button" class="btn btn-light" onclick="closeRejectModal()">
                    Batal
                </button>
                <button type="submit" class="btn-reject px-4">
                    <i class="bi bi-x-circle me-1"></i> Konfirmasi Penolakan
                </button>
            </div>
        </form>
    </div>
</dialog>

<style>
.reject-modal {
    width: min(500px, calc(100% - 30px));
    border: none;
    border-radius: 18px;
    padding: 0;
    box-shadow: 0 20px 60px rgba(0,0,0,.25);
}

.reject-modal::backdrop {
    background: rgba(13,32,52,.65);
    backdrop-filter: blur(3px);
}

.reject-modal-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 20px 24px;
    background: #14283f;
    color: white;
}

.reject-modal-header h5 {
    margin: 0;
    font-weight: 700;
}

.reject-modal-header button {
    border: none;
    background: transparent;
    color: white;
    font-size: 26px;
}

.reject-modal-body {
    padding: 24px;
}

.reject-modal .form-label {
    font-weight: 600;
    color: #14283f;
}

.reject-modal .form-control {
    border-radius: 9px;
}

.reject-modal textarea {
    resize: vertical;
    min-height: 110px;
}

.reject-modal .btn-reject {
    border: none;
    border-radius: 9px;
    padding: 10px 15px;
    background: #a83232;
    color: white;
    font-weight: 600;
}
</style>

<script>
function openRejectModal(button) {
    const modal = document.getElementById('rejectLoanModal');
    document.getElementById('rejectLoanForm').action = button.dataset.action;
    document.getElementById('rejectMember').textContent = button.dataset.member;
    document.getElementById('rejectBook').textContent = button.dataset.book;
    document.getElementById('rejectReason').value = '';
    modal.showModal();
}

function closeRejectModal() {
    document.getElementById('rejectLoanModal').close();
}
</script>

</body>
</html>
