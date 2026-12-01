
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Detail Buku - SmartLibrary</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700;800&display=swap" rel="stylesheet">

    <style>
        body {
            background: #f8f6f0;
            font-family: "DM Sans", sans-serif;
        }

        .sidebar {
            min-height: 100vh;
            background: linear-gradient(180deg, #14283f, #203b59);
            color: white;
            padding: 30px 18px;
        }

        .sidebar a {
            display: block;
            color: white;
            text-decoration: none;
            padding: 12px;
            border-radius: 10px;
            margin-bottom: 8px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: rgba(201,164,92,.22);
        }

        .content {
            padding: 30px;
        }

        .detail-card {
            background: white;
            border: none;
            border-radius: 22px;
            box-shadow: 0 15px 40px rgba(20,40,63,.09);
        }

        .book-cover {
            width: 100%;
            max-height: 430px;
            object-fit: contain;
            background: #f2eadb;
            border-radius: 14px;
            padding: 15px;
        }

        .page-title {
            color: #14283f;
            font-family: "Playfair Display", serif;
            font-weight: 700;
        }

        .btn-pink {
            background: linear-gradient(135deg, #c9a45c, #b68b43);
            color: white;
            border: none;
        }

        .btn-pink:hover {
            background: linear-gradient(180deg, #14283f, #203b59);
            color: white;
        }

        .info-label {
            color: #888;
            font-size: 14px;
        }

        .info-value {
            color: #14283f;
            font-weight: 700;
        }

        .loan-form {
            background: #f8f6f0;
            border: 1px solid #e5dccb;
            border-radius: 14px;
            padding: 24px;
        }


        .sidebar h4 {
            font-family: "Playfair Display", serif;
            font-weight: 700;
            color: #e4c98f;
        }

        .sidebar a {
            transition: .25s ease;
        }

        .sidebar a:hover,
        .sidebar a.active {
            color: #f3d99f;
            transform: translateX(3px);
        }

        .content > a:first-child {
            color: #a17a38 !important;
            font-weight: 700;
        }

        .detail-card {
            overflow: hidden;
        }

        .book-cover {
            border: 1px solid #e5dccb;
        }

        .loan-form {
            background: #fbf9f4;
            border-color: #e5dccb;
        }

        .btn-pink {
            color: #14283f;
            font-weight: 700;
            border-radius: 10px;
            padding-top: 11px;
            padding-bottom: 11px;
        }

        .btn-pink:hover {
            background: #14283f;
            color: #ffffff;
        }

        .form-control {
            border-color: #ded6c8;
            border-radius: 10px;
            padding: 11px 13px;
        }

        .form-control:focus {
            border-color: #c9a45c;
            box-shadow: 0 0 0 .2rem rgba(201,164,92,.16);
        }

        .info-label {
            margin-bottom: 5px;
            letter-spacing: .2px;
        }
        @media(max-width:767px) {
            .sidebar {
                min-height: auto;
            }

            .content {
                padding: 18px;
            }
        }
    </style>
</head>

<body>

<div class="container-fluid">
    <div class="row">

        <aside class="col-md-2 sidebar">
            <h4 class="mb-4">SmartLibrary</h4>

            <a href="{{ route('member.dashboard') }}">
                Dashboard
            </a>

            <a href="{{ route('member.books.index') }}" class="active">
                Katalog Buku
            </a>

            <a href="{{ route('member.dashboard') }}#peminjaman">
                Peminjaman Saya
            </a>

            <a href="{{ route('member.dashboard') }}#profil">
                Profil Saya
            </a>

            <hr>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-outline-light w-100">
                    Logout
                </button>
            </form>
        </aside>

        <main class="col-md-10 content">

            <a href="{{ route('member.books.index') }}"
               class="text-decoration-none"
               style="color:#c9a45c;">
                &larr; Kembali ke Katalog Buku
            </a>

            <div class="mt-4 mb-4">
                <h3 class="page-title">Detail Buku</h3>
                <p class="text-muted">
                    Informasi lengkap koleksi buku SmartLibrary.
                </p>
            </div>

            <div class="card detail-card p-4">
                <div class="row g-4">

                    <div class="col-md-4">
                        @if($book->cover)
                            <img
                                src="{{ asset('storage/' . $book->cover) }}"
                                class="book-cover"
                                alt="Cover {{ $book->title }}"
                            >
                        @else
                            <div class="book-cover d-flex align-items-center justify-content-center">
                                <span class="text-muted">
                                    Cover tidak tersedia
                                </span>
                            </div>
                        @endif
                    </div>

                    <div class="col-md-8">

                        <span class="badge mb-3"
                              style="background:#f2eadb;color:#14283f;">
                            {{ $book->category?->name ?? 'Tanpa Kategori' }}
                        </span>

                        <h2 class="page-title mb-3">
                            {{ $book->title }}
                        </h2>

                        <p class="text-muted mb-4">
                            {{ $book->description ?? 'Belum ada deskripsi buku.' }}
                        </p>

                        <hr>

                        <div class="row g-3">

                            <div class="col-sm-6">
                                <div class="info-label">Penulis</div>
                                <div class="info-value">{{ $book->author }}</div>
                            </div>

                            <div class="col-sm-6">
                                <div class="info-label">ISBN</div>
                                <div class="info-value">{{ $book->isbn ?? '-' }}</div>
                            </div>

                            <div class="col-sm-6">
                                <div class="info-label">Penerbit</div>
                                <div class="info-value">{{ $book->publisher ?? '-' }}</div>
                            </div>

                            <div class="col-sm-6">
                                <div class="info-label">Tahun Terbit</div>
                                <div class="info-value">{{ $book->publication_year ?? '-' }}</div>
                            </div>

                            <div class="col-sm-6">
                                <div class="info-label">Lokasi Rak</div>
                                <div class="info-value">{{ $book->shelf_location ?? '-' }}</div>
                            </div>

                            <div class="col-sm-6">
                                <div class="info-label">Stok Buku</div>

                                @if($book->stock > 0)
                                    <div class="text-success fw-bold">
                                        {{ $book->stock }} buku tersedia
                                    </div>
                                @else
                                    <div class="text-danger fw-bold">
                                        Buku sedang habis
                                    </div>
                                @endif
                            </div>

                        </div>

                        <hr class="my-4">

                        {{-- Pesan berhasil atau gagal --}}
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

                        {{-- Pesan validasi --}}
                        @if($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        {{-- Form pengajuan peminjaman --}}
                        @if($book->stock > 0)

                            <div class="loan-form">
                                <h5 class="page-title mb-2">
                                    Ajukan Peminjaman Buku
                                </h5>

                                <p class="text-muted">
                                    Silakan tentukan sendiri tanggal jatuh tempo
                                    pengembalian buku.
                                </p>

                                <form
                                    action="{{ route('member.loans.store', $book->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('Apakah kamu yakin ingin mengajukan peminjaman buku ini?');"
                                >
                                    @csrf

                                    <div class="mb-3" style="max-width:350px;">
                                        <label for="due_date" class="form-label fw-bold">
                                            Tanggal Jatuh Tempo
                                        </label>

                                        <input
                                            type="date"
                                            name="due_date"
                                            id="due_date"
                                            class="form-control @error('due_date') is-invalid @enderror"
                                            min="{{ now()->addDay()->toDateString() }}"
                                            value="{{ old('due_date') }}"
                                            required
                                        >

                                        @error('due_date')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror

                                        <small class="text-muted">
                                            Tanggal harus setelah hari ini.
                                        </small>
                                    </div>

                                    <button type="submit" class="btn btn-pink px-4">
                                        Ajukan Peminjaman
                                    </button>
                                </form>
                            </div>

                        @else

                            <button type="button" class="btn btn-secondary px-4" disabled>
                                Stok Buku Habis
                            </button>

                        @endif

                        <a href="{{ route('member.books.index') }}"
                           class="btn btn-outline-secondary px-4 mt-3">
                            Kembali ke Katalog
                        </a>

                    </div>
                </div>
            </div>

        </main>
    </div>
</div>

</body>
</html>
