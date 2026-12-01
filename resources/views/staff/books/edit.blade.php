
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Buku - SmartLibrary</title>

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

        * {
            box-sizing: border-box;
        }

        body {
            background: var(--cream);
            color: var(--navy);
            font-family: 'DM Sans', sans-serif;
            min-height: 100vh;
        }

        .main {
            max-width: 1100px;
            margin: 0 auto;
            padding: 40px 24px 60px;
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            color: #687587;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            transition: .2s;
        }

        .back-link:hover {
            color: var(--gold);
        }

        .page-title {
            font-family: 'Playfair Display', serif;
            font-size: 34px;
            font-weight: 700;
            color: var(--navy);
            margin-top: 22px;
            margin-bottom: 8px;
        }

        .page-subtitle {
            color: var(--muted);
            font-size: 14px;
            margin-bottom: 28px;
        }

        .form-card {
            background: #fff;
            border: 1px solid #eee9dd;
            border-radius: 20px;
            box-shadow: 0 12px 35px rgba(20, 40, 63, .06);
            overflow: hidden;
        }

        .form-header {
            background: var(--navy);
            color: white;
            padding: 25px 32px;
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .form-header-icon {
            width: 48px;
            height: 48px;
            border-radius: 14px;
            background: rgba(201, 164, 92, .17);
            color: var(--gold);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 23px;
        }

        .form-header h5 {
            font-family: 'Playfair Display', serif;
            font-size: 20px;
            margin: 0;
        }

        .form-header p {
            color: #c5cfda;
            font-size: 12px;
            margin: 4px 0 0;
        }

        .form-body {
            padding: 32px;
        }

        .section-title {
            color: var(--navy);
            font-size: 13px;
            font-weight: 700;
            letter-spacing: .8px;
            text-transform: uppercase;
            margin-bottom: 22px;
        }

        .form-label {
            font-size: 13px;
            font-weight: 700;
            color: #34465a;
            margin-bottom: 9px;
        }

        .required {
            color: #bd6a55;
        }

        .form-control,
        .form-select {
            border: 1px solid #e5e7eb;
            border-radius: 11px;
            padding: 12px 14px;
            font-size: 14px;
            color: var(--navy);
            background-color: #fff;
            min-height: 47px;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--gold);
            box-shadow: 0 0 0 3px rgba(201, 164, 92, .13);
        }

        textarea.form-control {
            min-height: 125px;
            resize: vertical;
        }

        .form-control::placeholder {
            color: #aab1ba;
        }

        .form-text {
            color: #8993a0;
            font-size: 12px;
            margin-top: 8px;
        }

        .cover-box {
            display: inline-flex;
            flex-direction: column;
            gap: 10px;
            padding: 14px;
            border: 1px solid #eee9dd;
            border-radius: 14px;
            background: #fcfbf8;
        }

        .cover-preview {
            width: 130px;
            height: 170px;
            object-fit: cover;
            border-radius: 9px;
            background: #eee;
        }

        .no-cover {
            width: 130px;
            height: 170px;
            border-radius: 9px;
            background: #f1f0ec;
            color: #929ba6;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 10px;
            font-size: 12px;
        }

        .no-cover i {
            font-size: 35px;
        }

        .alert-danger {
            border: 1px solid #f1d2cd;
            border-radius: 12px;
            font-size: 13px;
        }

        .form-footer {
            border-top: 1px solid #eeeae2;
            padding-top: 24px;
            margin-top: 30px;
        }

        .btn-gold {
            background: var(--gold);
            color: var(--navy);
            border: 1px solid var(--gold);
            border-radius: 10px;
            padding: 12px 23px;
            font-size: 14px;
            font-weight: 700;
            transition: .2s;
        }

        .btn-gold:hover {
            background: #b58d45;
            border-color: #b58d45;
            color: white;
            transform: translateY(-1px);
        }

        .btn-cancel {
            background: white;
            color: #687587;
            border: 1px solid #dce1e7;
            border-radius: 10px;
            padding: 12px 23px;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
        }

        .btn-cancel:hover {
            background: #f4f5f6;
            color: var(--navy);
        }

        .bottom-note {
            text-align: center;
            color: #929ba6;
            font-size: 12px;
            margin-top: 22px;
        }

        @media (max-width: 576px) {
            .main {
                padding: 25px 15px 40px;
            }

            .page-title {
                font-size: 28px;
            }

            .form-header {
                padding: 20px;
            }

            .form-body {
                padding: 22px 18px;
            }

            .form-footer .btn {
                width: 100%;
            }
        }
    </style>
</head>

<body>

<div class="main">

    <a href="{{ route('staff.books.index') }}" class="back-link">
        <i class="bi bi-arrow-left"></i>
        Kembali ke Data Buku
    </a>

    <h1 class="page-title">Edit Data Buku</h1>
    <p class="page-subtitle">
        Perbarui informasi koleksi buku perpustakaan SmartLibrary.
    </p>

    @if($errors->any())
        <div class="alert alert-danger mb-4">
            <strong>
                <i class="bi bi-exclamation-circle me-2"></i>
                Periksa kembali data yang dimasukkan:
            </strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="form-card">

        <div class="form-header">
            <div class="form-header-icon">
                <i class="bi bi-pencil-square"></i>
            </div>
            <div>
                <h5>Informasi Buku</h5>
                <p>Perbarui detail buku yang tersimpan</p>
            </div>
        </div>

        <div class="form-body">

            <form action="{{ route('staff.books.update', $book->id) }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf
                @method('PUT')

                <h6 class="section-title">
                    <i class="bi bi-card-text me-2"></i>Detail Koleksi Buku
                </h6>

                <div class="row g-4">

                    <div class="col-md-6">
                        <label class="form-label">
                            Judul Buku <span class="required">*</span>
                        </label>
                        <input type="text" name="title"
                               class="form-control"
                               value="{{ old('title', $book->title) }}"
                               placeholder="Masukkan judul buku" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">ISBN</label>
                        <input type="text" name="isbn"
                               class="form-control"
                               value="{{ old('isbn', $book->isbn) }}"
                               placeholder="Masukkan ISBN">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">
                            Penulis <span class="required">*</span>
                        </label>
                        <input type="text" name="author"
                               class="form-control"
                               value="{{ old('author', $book->author) }}"
                               placeholder="Nama penulis" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">
                            Kategori <span class="required">*</span>
                        </label>
                        <select name="category_id" class="form-select" required>
                            <option value="">-- Pilih Kategori --</option>

                            @foreach($categories as $category)
                                <option value="{{ $category->id }}"
                                    {{ old('category_id', $book->category_id) == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Penerbit</label>
                        <input type="text" name="publisher"
                               class="form-control"
                               value="{{ old('publisher', $book->publisher) }}"
                               placeholder="Nama penerbit">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Tahun Terbit</label>
                        <input type="number" name="publication_year"
                               class="form-control"
                               min="1000" max="2155"
                               value="{{ old('publication_year', $book->publication_year) }}"
                               placeholder="Contoh: 2025">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Stok Tersedia</label>
                        <div class="form-control d-flex align-items-center bg-light">
                            <i class="bi bi-box-seam me-2"></i>
                            <strong>{{ $book->stock }} buku</strong>
                        </div>
                        <div class="form-text">
                            Stok tidak diubah melalui halaman edit. Gunakan fitur Penyesuaian Stok.
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Harga Buku (Rp) <span class="required">*</span></label>
                        <input type="number" name="price"
                               class="form-control"
                               value="{{ old('price', $book->price) }}"
                               min="0" step="0.01" required>
                        <div class="form-text">
                            <i class="bi bi-info-circle me-1"></i>
                            Digunakan sebagai nilai awal kompensasi jika buku rusak atau hilang.
                            Nominal dapat disesuaikan oleh Staff.
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Lokasi Rak</label>
                        <input type="text" name="shelf_location"
                               class="form-control"
                               value="{{ old('shelf_location', $book->shelf_location) }}"
                               placeholder="Contoh: Rak A-01">
                    </div>

                    <div class="col-12">
                        <label class="form-label">Cover Buku Saat Ini</label>

                        <div class="mb-3">
                            @if($book->cover)
                                <div class="cover-box">
                                    <img src="{{ asset('storage/' . $book->cover) }}"
                                         class="cover-preview"
                                         alt="Cover buku">
                                    <span class="form-text">Cover buku tersimpan</span>
                                </div>
                            @else
                                <div class="no-cover">
                                    <i class="bi bi-image"></i>
                                    Belum ada cover
                                </div>
                            @endif
                        </div>

                        <label class="form-label">Ganti Cover Buku</label>
                        <input type="file" name="cover"
                               class="form-control"
                               accept=".jpg,.jpeg,.png,.webp">

                        <div class="form-text">
                            <i class="bi bi-info-circle me-1"></i>
                            JPG, JPEG, PNG, WEBP. Maksimal 2 MB.
                            Kosongkan jika tidak ingin mengganti cover.
                        </div>
                    </div>

                    <div class="col-12">
                        <label class="form-label">Deskripsi Buku</label>
                        <textarea name="description"
                                  class="form-control"
                                  rows="4"
                                  placeholder="Tuliskan deskripsi buku...">{{ old('description', $book->description) }}</textarea>
                    </div>

                </div>

                <div class="form-footer d-flex flex-wrap justify-content-end gap-2">

                    <a href="{{ route('staff.books.index') }}"
                       class="btn btn-cancel">
                        <i class="bi bi-x-lg me-1"></i>
                        Batal
                    </a>

                    <button type="submit" class="btn btn-gold">
                        <i class="bi bi-floppy me-2"></i>
                        Simpan Perubahan
                    </button>

                </div>

            </form>

        </div>
    </div>

    <div class="bottom-note">
        SmartLibrary &copy; {{ date('Y') }} Â· Sistem Informasi Perpustakaan
    </div>

</div>

</body>
</html>
