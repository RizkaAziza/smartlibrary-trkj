<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Penyesuaian Stok - SmartLibrary</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        :root {
            --navy: #14283f;
            --navy-light: #203b58;
            --gold: #c9a45c;
            --cream: #f8f6f0;
            --muted: #788391;
        }

        * { box-sizing: border-box; }

        body {
            background: var(--cream);
            color: var(--navy);
            font-family: 'DM Sans', sans-serif;
            min-height: 100vh;
        }

        .main {
            max-width: 1150px;
            margin: 0 auto;
            padding: 38px 24px 60px;
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            color: #687587;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
        }

        .back-link:hover { color: var(--gold); }

        .page-title {
            font-family: 'Playfair Display', serif;
            font-size: 34px;
            font-weight: 700;
            margin-top: 22px;
            margin-bottom: 8px;
        }

        .page-subtitle {
            color: var(--muted);
            font-size: 14px;
            margin-bottom: 28px;
        }

        .panel {
            background: #fff;
            border: 1px solid #eee9df;
            border-radius: 18px;
            padding: 26px;
            margin-bottom: 24px;
            box-shadow: 0 8px 25px rgba(20,40,63,.04);
        }

        .panel-title {
            font-size: 17px;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .panel-subtitle {
            color: var(--muted);
            font-size: 13px;
            margin-bottom: 22px;
        }

        .book-name {
            font-family: 'Playfair Display', serif;
            font-size: 22px;
            font-weight: 700;
        }

        .stock-box {
            background: var(--navy);
            color: white;
            border-radius: 15px;
            padding: 22px;
            height: 100%;
        }

        .stock-number {
            color: var(--gold);
            font-size: 36px;
            font-weight: 700;
            line-height: 1.2;
        }

        .stock-label {
            color: #d7dfE8;
            font-size: 13px;
        }

        .form-label {
            font-size: 13px;
            font-weight: 700;
            color: var(--navy);
            margin-bottom: 8px;
        }

        .form-control, .form-select {
            border: 1px solid #e4e7eb;
            border-radius: 10px;
            padding: 11px 13px;
            font-size: 14px;
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--gold);
            box-shadow: 0 0 0 3px rgba(201,164,92,.13);
        }

        .btn-gold {
            background: var(--gold);
            color: var(--navy);
            border: none;
            border-radius: 10px;
            padding: 11px 20px;
            font-weight: 700;
            font-size: 14px;
        }

        .btn-gold:hover {
            background: #b89149;
            color: var(--navy);
        }

        .btn-light-custom {
            background: #f1f3f5;
            color: var(--navy);
            border: 1px solid #e5e8eb;
            border-radius: 10px;
            padding: 10px 16px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 700;
        }

        .table thead th {
            background: #f7f5ef;
            color: #687587;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: .5px;
            padding: 14px 12px;
            white-space: nowrap;
            border-bottom: 1px solid #eee9df;
        }

        .table tbody td {
            padding: 14px 12px;
            font-size: 13px;
            vertical-align: middle;
            border-color: #f0eee8;
        }

        .type-badge {
            display: inline-block;
            padding: 5px 9px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
        }

        .addition {
            background: #e8f5ed;
            color: #267447;
        }

        .subtraction {
            background: #fbeceb;
            color: #b14c48;
        }

        .empty-state {
            text-align: center;
            color: var(--muted);
            padding: 35px 15px;
        }

        .empty-state i {
            font-size: 30px;
            display: block;
            margin-bottom: 10px;
            color: #b8bec6;
        }

        .pagination { margin-bottom: 0; }
        .pagination .page-link {
            color: var(--navy);
            border-color: #eee9df;
            font-size: 13px;
        }

        .pagination .active .page-link {
            background: var(--navy);
            border-color: var(--navy);
        }

        @media (max-width: 576px) {
            .main { padding: 25px 14px 40px; }
            .page-title { font-size: 28px; }
            .panel { padding: 19px; }
        }
    </style>
</head>
<body>
<div class="main">

    <a href="{{ route('staff.books.index') }}" class="back-link">
        <i class="bi bi-arrow-left"></i> Kembali ke Daftar Buku
    </a>

    <h1 class="page-title">Penyesuaian Stok</h1>
    <p class="page-subtitle">
        Kelola penambahan dan pengurangan stok serta pantau riwayat perubahannya.
    </p>

    @if(session('success'))
        <div class="alert alert-success border-0 rounded-3">
            <i class="bi bi-check-circle-fill me-2"></i>
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger border-0 rounded-3">
            <strong>Periksa kembali data yang dimasukkan:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="panel">
        <div class="row align-items-center g-4">
            <div class="col-lg-8">
                <div class="text-uppercase small fw-bold mb-2" style="color:var(--gold); letter-spacing:1px;">
                    Informasi Buku
                </div>
                <div class="book-name">{{ $book->title }}</div>
                <div class="text-secondary small mt-2">
                    <span class="me-3"><i class="bi bi-person me-1"></i>{{ $book->author }}</span>
                    <span><i class="bi bi-upc me-1"></i>{{ $book->isbn }}</span>
                </div>
                <div class="mt-3">
                    <a href="{{ route('staff.books.edit', $book->id) }}" class="btn-light-custom">
                        <i class="bi bi-pencil-square me-1"></i> Edit Informasi Buku
                    </a>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="stock-box">
                    <div class="stock-label mb-2">Stok Tersedia Saat Ini</div>
                    <div class="stock-number">{{ $book->stock }}</div>
                    <div class="stock-label mt-1">Buku</div>
                </div>
            </div>
        </div>
    </div>

    <div class="panel">
        <h2 class="panel-title">
            <i class="bi bi-arrow-left-right me-2" style="color:var(--gold);"></i>
            Form Penyesuaian Stok
        </h2>
        <p class="panel-subtitle">
            Setiap perubahan akan dicatat dalam riwayat stok.
        </p>

        <form action="{{ route('staff.books.stock.update', $book->id) }}" method="POST">
            @csrf
            @method('PATCH')

            <div class="row g-3">
                <div class="col-md-6">
                    <label for="type" class="form-label">Jenis Penyesuaian</label>
                    <select name="type" id="type" class="form-select" required>
                        <option value="">-- Pilih Jenis --</option>
                        <option value="addition" {{ old('type') === 'addition' ? 'selected' : '' }}>
                            Tambah Stok
                        </option>
                        <option value="subtraction" {{ old('type') === 'subtraction' ? 'selected' : '' }}>
                            Kurangi Stok
                        </option>
                    </select>
                </div>

                <div class="col-md-6">
                    <label for="quantity" class="form-label">Jumlah Buku</label>
                    <input
                        type="number"
                        name="quantity"
                        id="quantity"
                        class="form-control"
                        min="1"
                        max="1000000"
                        value="{{ old('quantity') }}"
                        placeholder="Masukkan jumlah buku"
                        required
                    >
                </div>

                <div class="col-12">
                    <label for="reason" class="form-label">Alasan Penyesuaian</label>
                    <textarea
                        name="reason"
                        id="reason"
                        class="form-control"
                        rows="3"
                        maxlength="500"
                        placeholder="Contoh: Penambahan buku dari pembelian baru atau pengurangan karena buku rusak."
                        required
                    >{{ old('reason') }}</textarea>
                </div>

                <div class="col-12 d-flex justify-content-end gap-2 flex-wrap mt-3">
                    <a href="{{ route('staff.books.index') }}" class="btn-light-custom">
                        Batal
                    </a>
                    <button type="submit" class="btn-gold">
                        <i class="bi bi-save me-1"></i> Simpan Penyesuaian
                    </button>
                </div>
            </div>
        </form>
    </div>

    <div class="panel">
        <h2 class="panel-title">
            <i class="bi bi-clock-history me-2" style="color:var(--gold);"></i>
            Riwayat Penyesuaian Stok
        </h2>
        <p class="panel-subtitle">
            Catatan seluruh perubahan stok untuk buku ini.
        </p>

        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Jenis</th>
                        <th>Jumlah</th>
                        <th>Stok Sebelum</th>
                        <th>Stok Sesudah</th>
                        <th>Alasan</th>
                        <th>Petugas</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($adjustments as $adjustment)
                        <tr>
                            <td class="text-nowrap">
                                {{ $adjustment->created_at ? $adjustment->created_at->format('d/m/Y H:i') : '-' }}
                            </td>
                            <td>
                                @if($adjustment->type === 'addition')
                                    <span class="type-badge addition">
                                        <i class="bi bi-plus-circle me-1"></i> Penambahan
                                    </span>
                                @else
                                    <span class="type-badge subtraction">
                                        <i class="bi bi-dash-circle me-1"></i> Pengurangan
                                    </span>
                                @endif
                            </td>
                            <td class="fw-bold">{{ number_format($adjustment->quantity, 0, ',', '.') }}</td>
                            <td>{{ number_format($adjustment->stock_before, 0, ',', '.') }}</td>
                            <td class="fw-bold">{{ number_format($adjustment->stock_after, 0, ',', '.') }}</td>
                            <td>{{ $adjustment->reason }}</td>
                            <td>{{ $adjustment->user->name ?? 'Tidak tersedia' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">
                                <div class="empty-state">
                                    <i class="bi bi-journal-text"></i>
                                    Belum ada riwayat penyesuaian stok untuk buku ini.
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($adjustments->hasPages())
            <div class="mt-3">
                {{ $adjustments->links() }}
            </div>
        @endif
    </div>

</div>
</body>
</html>