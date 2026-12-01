
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pengembalian Buku - SmartLibrary</title>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700;800&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        :root {
            --navy: #14283f;
            --navy-light: #203b58;
            --gold: #c9a45c;
            --gold-light: #ead8ae;
            --cream: #f8f6f0;
            --white: #ffffff;
            --text: #26364a;
            --muted: #84909d;
            --border: #e9e5dc;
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
            top: 0;
            left: 0;
            z-index: 100;
            padding: 28px 19px;
            color: white;
            background: var(--navy);
            display: flex;
            flex-direction: column;
            box-shadow: 5px 0 25px rgba(20, 40, 63, .08);
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 5px 8px 28px;
            border-bottom: 1px solid rgba(255,255,255,.12);
            margin-bottom: 25px;
        }

        .brand-icon {
            width: 43px;
            height: 43px;
            border-radius: 13px;
            background: var(--gold);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--navy);
            font-size: 22px;
        }

        .brand-name {
            font-family: 'Playfair Display', serif;
            font-size: 21px;
            font-weight: 700;
            margin: 0;
        }

        .brand-caption {
            color: #b8c4d0;
            font-size: 11px;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            margin: 2px 0 0;
        }

        .nav-label {
            color: #8fa0b2;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.8px;
            padding: 0 12px;
            margin: 4px 0 13px;
            text-transform: uppercase;
        }

        .menu-link {
            display: flex;
            align-items: center;
            gap: 13px;
            color: #d0d9e2;
            text-decoration: none;
            padding: 12px 14px;
            border-radius: 10px;
            margin-bottom: 6px;
            font-size: 13px;
            font-weight: 500;
            transition: .2s ease;
        }

        .menu-link i {
            font-size: 17px;
        }

        .menu-link:hover {
            color: white;
            background: rgba(255,255,255,.09);
        }

        .menu-link.active {
            color: var(--navy);
            background: var(--gold);
            font-weight: 700;
            box-shadow: 0 5px 15px rgba(201,164,92,.2);
        }

        .sidebar-bottom {
            margin-top: auto;
        }

        .sidebar-note {
            padding: 15px;
            border-radius: 12px;
            background: rgba(255,255,255,.07);
            border: 1px solid rgba(255,255,255,.1);
            margin-bottom: 18px;
        }

        .sidebar-note i {
            color: var(--gold);
            font-size: 20px;
        }

        .sidebar-note p {
            color: #c3ced8;
            font-size: 11px;
            line-height: 1.6;
            margin: 8px 0 0;
        }

        .logout-button {
            width: 100%;
            padding: 11px;
            border: 1px solid rgba(255,255,255,.2);
            color: #e6edf3;
            background: transparent;
            border-radius: 9px;
            font-size: 13px;
            transition: .2s;
        }

        .logout-button:hover {
            color: white;
            background: rgba(255,255,255,.1);
            border-color: var(--gold);
        }

        .main-content {
            margin-left: 260px;
            padding: 32px 38px;
            min-height: 100vh;
        }

        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 25px;
        }

        .breadcrumb-text {
            color: var(--muted);
            font-size: 12px;
        }

        .staff-label {
            display: flex;
            align-items: center;
            gap: 10px;
            color: var(--navy);
            font-size: 12px;
            font-weight: 700;
        }

        .staff-avatar {
            width: 37px;
            height: 37px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: var(--navy);
            color: var(--gold);
            font-size: 16px;
        }

        .hero {
            position: relative;
            overflow: hidden;
            min-height: 215px;
            border-radius: 18px;
            padding: 30px 34px;
            margin-bottom: 27px;
            color: white;
            background:
                linear-gradient(90deg, rgba(15,32,51,.96), rgba(15,32,51,.76), rgba(15,32,51,.35)),
                url('https://images.unsplash.com/photo-1507842217343-583bb7270b66?auto=format&fit=crop&w=1600&q=85');
            background-size: cover;
            background-position: center;
            display: flex;
            align-items: center;
        }

        .hero-content {
            position: relative;
            z-index: 2;
            max-width: 600px;
        }

        .hero-tag {
            display: inline-block;
            padding: 6px 11px;
            border: 1px solid rgba(234,216,174,.5);
            border-radius: 30px;
            color: var(--gold-light);
            font-size: 10px;
            letter-spacing: 1.6px;
            font-weight: 700;
            text-transform: uppercase;
            margin-bottom: 13px;
        }

        .hero h1 {
            font-family: 'Playfair Display', serif;
            font-size: 32px;
            font-weight: 700;
            margin: 0 0 9px;
        }

        .hero p {
            color: #d8e0e7;
            font-size: 13px;
            line-height: 1.7;
            margin: 0;
        }

        .section-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 17px;
        }

        .section-title {
            color: var(--navy);
            font-family: 'Playfair Display', serif;
            font-size: 21px;
            font-weight: 700;
            margin: 0 0 5px;
        }

        .section-subtitle {
            color: var(--muted);
            font-size: 12px;
            margin: 0;
        }

        .total-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 9px 14px;
            border-radius: 30px;
            background: #f0e8d7;
            color: #80652f;
            font-size: 12px;
            font-weight: 700;
        }

        .content-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 15px;
            padding: 23px;
            box-shadow: 0 7px 25px rgba(20,40,63,.035);
        }

        .table {
            margin-bottom: 0;
            vertical-align: middle;
        }

        .table thead th {
            background: #f5f2ea;
            color: #526176;
            padding: 14px 12px;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: .7px;
            text-transform: uppercase;
            white-space: nowrap;
            border-bottom: 1px solid var(--border);
        }

        .table tbody td {
            padding: 15px 12px;
            color: #455468;
            font-size: 12px;
            border-color: #f0eee8;
        }

        .table tbody tr:hover {
            background: #fcfbf8;
        }

        .number-cell {
            color: var(--gold) !important;
            font-weight: 800;
        }

        .member-name,
        .book-name {
            display: block;
            color: var(--navy);
            font-weight: 700;
            font-size: 12px;
        }

        .sub-text {
            display: block;
            color: var(--muted);
            font-size: 10px;
            margin-top: 4px;
        }

        .date-text {
            white-space: nowrap;
            font-weight: 600;
            color: #536176;
        }

        .status-badge {
            display: inline-block;
            padding: 7px 10px;
            border-radius: 30px;
            font-size: 10px;
            font-weight: 700;
            white-space: nowrap;
        }

        .status-late {
            color: #a43e3e;
            background: #fae9e7;
        }

        .status-active {
            color: #315c83;
            background: #e8f0f8;
        }

        .form-label {
            color: #59677a;
            font-size: 10px;
            font-weight: 700;
            margin-bottom: 6px;
        }

        .form-control {
            border: 1px solid #e5e3dc;
            border-radius: 8px;
            padding: 9px 10px;
            color: var(--text);
            font-family: 'DM Sans', sans-serif;
            font-size: 11px;
        }

        .form-control:focus {
            border-color: var(--gold);
            box-shadow: 0 0 0 3px rgba(201,164,92,.12);
        }

        .btn-return {
            width: 100%;
            padding: 9px 10px;
            border: none;
            border-radius: 8px;
            background: var(--navy);
            color: white;
            font-size: 11px;
            font-weight: 700;
            transition: .2s;
        }

        .btn-return:hover {
            background: #274765;
            color: white;
        }

        .empty-state {
            padding: 55px 20px !important;
            text-align: center;
        }

        .empty-icon {
            width: 65px;
            height: 65px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            margin: 0 auto 15px;
            background: #f5f1e8;
            color: var(--gold);
            font-size: 27px;
        }

        .empty-state strong {
            color: var(--navy);
            display: block;
            font-size: 14px;
        }

        .empty-state small {
            display: block;
            color: var(--muted);
            margin-top: 6px;
        }

        .alert {
            border: none;
            border-radius: 10px;
            font-size: 13px;
        }

        footer {
            color: #9ba3ad;
            font-size: 11px;
            padding: 22px 0 5px;
        }

        @media (max-width: 991px) {
            .sidebar {
                width: 220px;
            }

            .main-content {
                margin-left: 220px;
                padding: 25px 20px;
            }

            .hero h1 {
                font-size: 27px;
            }
        }

        @media (max-width: 767px) {
            .sidebar {
                position: relative;
                width: 100%;
                min-height: auto;
                padding: 18px;
            }

            .brand {
                padding-bottom: 15px;
                margin-bottom: 15px;
            }

            .sidebar-note {
                display: none;
            }

            .sidebar-bottom {
                margin-top: 10px;
            }

            .main-content {
                margin-left: 0;
                padding: 20px 14px;
            }

            .hero {
                min-height: 190px;
                padding: 23px;
            }

            .hero h1 {
                font-size: 25px;
            }

            .content-card {
                padding: 15px;
            }

            .topbar {
                margin-bottom: 18px;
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
        <div>
            <h3 class="brand-name">SmartLibrary</h3>
            <p class="brand-caption">Staff Panel</p>
        </div>
    </div>

    <div class="nav-label">Menu Utama</div>

    <nav>
        <a href="{{ route('staff.dashboard') }}" class="menu-link">
            <i class="bi bi-grid"></i>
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

        <a href="{{ route('staff.returns.index') }}" class="menu-link active">
            <i class="bi bi-arrow-return-left"></i>
            Pengembalian Buku
        </a>
    </nav>

    <div class="sidebar-bottom">
        <div class="sidebar-note">
            <i class="bi bi-journal-bookmark"></i>
            <p>Kelola pengembalian buku dengan teliti untuk menjaga kualitas layanan perpustakaan.</p>
        </div>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="logout-button">
                <i class="bi bi-box-arrow-left me-2"></i>
                Logout
            </button>
        </form>
    </div>

</aside>

<main class="main-content">

    <div class="topbar">
        <div class="breadcrumb-text">
            SmartLibrary <i class="bi bi-chevron-right mx-1"></i> Staff
            <i class="bi bi-chevron-right mx-1"></i> Pengembalian
        </div>

        <div class="staff-label">
            <div class="staff-avatar">
                <i class="bi bi-person"></i>
            </div>
            <span>Panel Petugas</span>
        </div>
    </div>

    <section class="hero">
        <div class="hero-content">
            <span class="hero-tag">
                <i class="bi bi-bookmark-check me-1"></i>
                Layanan Perpustakaan
            </span>

            <h1>Pengembalian Buku</h1>

            <p>
                Kelola transaksi pengembalian buku anggota,
                periksa kondisi buku, dan pastikan setiap transaksi tercatat.
            </p>
        </div>
    </section>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-circle-fill me-2"></i>
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <strong><i class="bi bi-exclamation-triangle me-1"></i> Periksa kembali data:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="section-heading">
        <div>
            <h4 class="section-title">Daftar Pengembalian</h4>
            <p class="section-subtitle">
                Daftar buku yang masih dipinjam oleh anggota perpustakaan.
            </p>
        </div>

        <div class="total-pill">
            <i class="bi bi-journal-arrow-down"></i>
            {{ $loans->total() }} Peminjaman
        </div>
    </div>

    <div class="content-card">

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
            <div>
                <h5 class="fw-bold mb-1" style="color:var(--navy); font-size:15px;">
                    <i class="bi bi-list-check me-2" style="color:var(--gold);"></i>
                    Buku Belum Dikembalikan
                </h5>
                <small class="text-secondary" style="font-size:11px;">
                    Isi formulir untuk memproses pengembalian buku.
                </small>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Anggota</th>
                        <th>Buku</th>
                        <th>Tanggal Pinjam</th>
                        <th>Jatuh Tempo</th>
                        <th>Status</th>
                        <th style="min-width:260px;">Proses Pengembalian</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($loans as $loan)
                        <tr>
                            <td class="number-cell">
                                {{ $loop->iteration + ($loans->currentPage() - 1) * $loans->perPage() }}
                            </td>

                            <td>
                                <span class="member-name">
                                    {{ $loan->member->name ?? '-' }}
                                </span>
                                <span class="sub-text">
                                    {{ $loan->member->member_code ?? '-' }}
                                </span>
                            </td>

                            <td>
                                <span class="book-name">
                                    {{ $loan->book->title ?? '-' }}
                                </span>
                                <span class="sub-text">
                                    {{ $loan->book->author ?? '-' }}
                                </span>
                            </td>

                            <td>
                                <span class="date-text">
                                    {{ $loan->loan_date?->format('d-m-Y') ?? '-' }}
                                </span>
                            </td>

                            <td>
                                <span class="date-text">
                                    {{ $loan->due_date?->format('d-m-Y') ?? '-' }}
                                </span>
                            </td>

                            <td>
                                @if($loan->status === 'overdue' ||
                                    ($loan->due_date && $loan->due_date->lt(today())))
                                    <span class="status-badge status-late">
                                        <i class="bi bi-exclamation-circle me-1"></i>
                                        Terlambat
                                    </span>
                                @else
                                    <span class="status-badge status-active">
                                        <i class="bi bi-clock me-1"></i>
                                        Sedang Dipinjam
                                    </span>
                                @endif
                            </td>

                            <td>
                                <form action="{{ route('staff.returns.store', $loan->id) }}"
                                      method="POST">
                                    @csrf

                                    <div class="mb-2">
                                        <label class="form-label">
                                            <i class="bi bi-calendar-event me-1"></i>
                                            Tanggal Pengembalian
                                        </label>

                                        <input type="date"
                                               name="return_date"
                                               class="form-control form-control-sm"
                                               value="{{ old('return_date', now()->format('Y-m-d')) }}"
                                               max="{{ now()->format('Y-m-d') }}"
                                               required>
                                    </div>

                                    <div class="mb-2">
    <label class="form-label">
        <i class="bi bi-clipboard-check me-1"></i>
        Kondisi Buku
    </label>
    <select name="book_condition" class="form-control form-control-sm condition-select" required>
        <option value="good" {{ old('book_condition', 'good') === 'good' ? 'selected' : '' }}>Baik</option>
        <option value="damaged" {{ old('book_condition') === 'damaged' ? 'selected' : '' }}>Rusak</option>
        <option value="lost" {{ old('book_condition') === 'lost' ? 'selected' : '' }}>Hilang</option>
    </select>
</div>

<div class="mb-2">
    <label class="form-label">
        <i class="bi bi-journal-text me-1"></i>
        Catatan Kondisi
    </label>
    <textarea name="condition_note" class="form-control form-control-sm"
              rows="2" maxlength="2000"
              placeholder="Jelaskan kondisi buku jika diperlukan">{{ old('condition_note') }}</textarea>
</div>

<div class="compensation-fields" style="display:none;"
     data-default-price="{{ $loan->book->price ?? 0 }}">
    <div class="mb-2">
        <label class="form-label">Nominal Kompensasi (Rp)</label>
        <input type="number" name="compensation_amount"
               class="form-control form-control-sm compensation-amount"
               min="0" max="9999999999.99" step="0.01"
               value="{{ old('compensation_amount', $loan->book->price ?? 0) }}">
        <small class="text-secondary">Nilai awal mengikuti harga buku. Petugas dapat mengubahnya.</small>
    </div>

    <div class="mb-2">
        <label class="form-label">Status Pembayaran Kompensasi</label>
        <select name="compensation_status" class="form-control form-control-sm">
            <option value="unpaid" {{ old('compensation_status', 'unpaid') === 'unpaid' ? 'selected' : '' }}>Belum Dibayar</option>
            <option value="paid" {{ old('compensation_status') === 'paid' ? 'selected' : '' }}>Sudah Dibayar</option>
        </select>
    </div>
</div>

                                    <button type="submit"
                                            class="btn btn-return"
                                            onclick="return confirm('Apakah buku ini sudah benar-benar dikembalikan?')">
                                        <i class="bi bi-check-circle me-1"></i>
                                        Proses Pengembalian
                                    </button>
                                </form>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="7" class="empty-state">
                                <div class="empty-icon">
                                    <i class="bi bi-inbox"></i>
                                </div>

                                <strong>Belum Ada Buku yang Perlu Dikembalikan</strong>

                                <small>
                                    Daftar akan terisi ketika ada peminjaman yang disetujui.
                                </small>
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

        <div class="mt-4">
            {{ $loans->links() }}
        </div>

    </div>

    <footer class="text-center">
        &copy; {{ date('Y') }} SmartLibrary. All Rights Reserved.
    </footer>

</main>

<script>
document.querySelectorAll('form').forEach(function (form) {
    const condition = form.querySelector('.condition-select');
    const compensationFields = form.querySelector('.compensation-fields');

    if (!condition || !compensationFields) {
        return;
    }

    const amountInput = compensationFields.querySelector('.compensation-amount');
    const defaultPrice = compensationFields.dataset.defaultPrice || '0';

    function updateCompensationFields() {
        const needsCompensation =
            condition.value === 'damaged' || condition.value === 'lost';

        compensationFields.style.display = needsCompensation ? 'block' : 'none';

        if (needsCompensation && amountInput && amountInput.value === '') {
            amountInput.value = defaultPrice;
        }
    }

    condition.addEventListener('change', updateCompensationFields);
    updateCompensationFields();
});
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
