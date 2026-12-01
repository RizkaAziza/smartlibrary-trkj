<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Member;
use App\Models\Loan;
use App\Models\ReturnBook;
use App\Models\StockAdjustment;
use App\Models\Fine;
use App\Models\Notification;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        // Statistik utama perpustakaan
        $totalBuku = Book::count();
        $totalStok = (int) Book::sum('stock');
        $totalAnggota = Member::count();
        $totalPeminjaman = Loan::count();
        $totalPengembalian = ReturnBook::count();

        // Aktivitas peminjaman
        $peminjamanAktif = Loan::whereIn('status', [
            'borrowed',
            'overdue',
        ])->count();

        $permintaanPeminjaman = Loan::where('status', 'pending')->count();

        // Kondisi buku yang masih memerlukan perhatian
        $bukuPerluPerbaikan = ReturnBook::where('book_condition', 'damaged')
            ->where('repair_status', 'pending')
            ->count();

        $bukuHilang = ReturnBook::where('book_condition', 'lost')->count();

        // Ringkasan keuangan denda
        $totalDendaLunas = Fine::where('status', 'paid')
            ->whereNotNull('paid_at')
            ->sum('amount');

        $totalDendaBelumDibayar = Fine::where('status', 'unpaid')
            ->sum('amount');

        $jumlahTransaksiDenda = Fine::count();

        // Notifikasi Staff yang belum dibaca
        $unreadCount = Notification::where('user_id', Auth::id())
            ->whereNull('read_at')
            ->count();

        // Aktivitas peminjaman terbaru
        $aktivitasPeminjaman = Loan::with(['book', 'member'])
            ->latest()
            ->take(5)
            ->get()
            ->map(function ($loan) {
                $status = match ($loan->status) {
                    'pending' => 'Pengajuan peminjaman',
                    'borrowed' => 'Peminjaman disetujui',
                    'overdue' => 'Peminjaman terlambat',
                    'returned' => 'Peminjaman selesai',
                    'rejected' => 'Pengajuan ditolak',
                    default => 'Aktivitas peminjaman',
                };

                return [
                    'sort_at' => $loan->created_at,
                    'date' => $loan->created_at?->format('d M Y, H:i'),
                    'title' => $status,
                    'description' => ($loan->member?->name ?? 'Anggota tidak tersedia')
                        . ' • '
                        . ($loan->book?->title ?? 'Buku tidak tersedia'),
                    'icon' => 'bi-journal-check',
                    'url' => route('staff.loans.index'),
                ];
            });

        // Aktivitas pengembalian terbaru
        $aktivitasPengembalian = ReturnBook::with(['loan.book', 'loan.member'])
            ->latest()
            ->take(5)
            ->get()
            ->map(function ($return) {
                $kondisi = match ($return->book_condition) {
                    'good' => 'Kondisi baik',
                    'damaged' => 'Buku rusak',
                    'lost' => 'Buku hilang',
                    default => 'Kondisi tidak diketahui',
                };

                return [
                    'sort_at' => $return->created_at,
                    'date' => $return->created_at?->format('d M Y, H:i'),
                    'title' => 'Pengembalian buku - ' . $kondisi,
                    'description' => ($return->loan?->member?->name ?? 'Anggota tidak tersedia')
                        . ' • '
                        . ($return->loan?->book?->title ?? 'Buku tidak tersedia'),
                    'icon' => 'bi-arrow-return-left',
                    'url' => route('staff.returns.history'),
                ];
            });

        // Aktivitas penyesuaian stok terbaru
        $aktivitasStok = StockAdjustment::with(['book', 'user'])
            ->latest()
            ->take(5)
            ->get()
            ->map(function ($adjustment) {
                $jenis = $adjustment->type === 'addition'
                    ? 'Penambahan stok'
                    : 'Pengurangan stok';

                return [
                    'sort_at' => $adjustment->created_at,
                    'date' => $adjustment->created_at?->format('d M Y, H:i'),
                    'title' => $jenis,
                    'description' => ($adjustment->book?->title ?? 'Buku tidak tersedia')
                        . ' • '
                        . $adjustment->quantity
                        . ' buku oleh '
                        . ($adjustment->user?->name ?? 'Staff'),
                    'icon' => 'bi-box-seam',
                    'url' => $adjustment->book
                        ? route('staff.books.stock.edit', $adjustment->book_id)
                        : route('staff.books.index'),
                ];
            });

        // Aktivitas pembayaran denda terbaru
        $aktivitasDenda = Fine::with(['loan.book', 'loan.member'])
            ->where('status', 'paid')
            ->whereNotNull('paid_at')
            ->latest('paid_at')
            ->take(5)
            ->get()
            ->map(function ($fine) {
                return [
                    'sort_at' => $fine->paid_at,
                    'date' => $fine->paid_at?->format('d M Y, H:i'),
                    'title' => 'Pembayaran denda diterima',
                    'description' => ($fine->loan?->member?->name ?? 'Anggota tidak tersedia')
                        . ' - '
                        . ($fine->loan?->book?->title ?? 'Buku tidak tersedia')
                        . ' - Rp '
                        . number_format((float) $fine->amount, 0, ',', '.'),
                    'icon' => 'bi-cash-coin',
                    'url' => route('staff.reports.index'),
                ];
            });

        // Gabungkan aktivitas dan urutkan dari yang terbaru
        $aktivitasTerbaru = $aktivitasPeminjaman
            ->merge($aktivitasPengembalian)
            ->merge($aktivitasStok)
            ->merge($aktivitasDenda)
            ->sortByDesc('sort_at')
            ->take(8)
            ->values();

        return view('staff.dashboard', compact(
            'totalBuku',
            'totalStok',
            'totalAnggota',
            'totalPeminjaman',
            'totalPengembalian',
            'peminjamanAktif',
            'permintaanPeminjaman',
            'bukuPerluPerbaikan',
            'bukuHilang',
            'totalDendaLunas',
            'totalDendaBelumDibayar',
            'jumlahTransaksiDenda',
            'unreadCount',
            'aktivitasTerbaru'
        ));
    }
}
