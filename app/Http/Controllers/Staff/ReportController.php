<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Fine;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $validated = $request->validate([
            'date_from' => ['nullable', 'date'],
            'date_to' => ['nullable', 'date'],
        ]);

        if (
            !empty($validated['date_from']) &&
            !empty($validated['date_to']) &&
            $validated['date_to'] < $validated['date_from']
        ) {
            return back()
                ->withErrors([
                    'date_to' => 'Tanggal akhir tidak boleh lebih awal dari tanggal awal.',
                ])
                ->withInput();
        }

        // Query tagihan berdasarkan tanggal pencatatan.
        $queryTagihan = Fine::query()
            ->with(['loan.book', 'loan.member', 'returnBook']);

        if (!empty($validated['date_from'])) {
            $queryTagihan->whereDate('created_at', '>=', $validated['date_from']);
        }

        if (!empty($validated['date_to'])) {
            $queryTagihan->whereDate('created_at', '<=', $validated['date_to']);
        }

        // Query pemasukan berdasarkan tanggal pembayaran.
        $queryPembayaran = Fine::query()
            ->where('status', 'paid')
            ->whereNotNull('paid_at');

        if (!empty($validated['date_from'])) {
            $queryPembayaran->whereDate('paid_at', '>=', $validated['date_from']);
        }

        if (!empty($validated['date_to'])) {
            $queryPembayaran->whereDate('paid_at', '<=', $validated['date_to']);
        }

        // Ringkasan tagihan dan pemasukan.
        $totalTagihan = (clone $queryTagihan)->sum('amount');

        $totalLunas = (clone $queryPembayaran)->sum('amount');

        $totalBelumDibayar = (clone $queryTagihan)
            ->where('status', 'unpaid')
            ->sum('amount');

        $totalTransaksi = (clone $queryTagihan)->count();

        // Rekap berdasarkan jenis tagihan.
        $hitungJenis = function (string $jenis) use ($queryTagihan, $queryPembayaran) {
            $tagihanJenis = (clone $queryTagihan)
                ->where('fine_type', $jenis);

            $pembayaranJenis = (clone $queryPembayaran)
                ->where('fine_type', $jenis);

            return [
                'total' => (clone $tagihanJenis)->sum('amount'),
                'lunas' => (clone $pembayaranJenis)->sum('amount'),
                'belum_dibayar' => (clone $tagihanJenis)
                    ->where('status', 'unpaid')
                    ->sum('amount'),
                'jumlah' => (clone $tagihanJenis)->count(),
            ];
        };

        $rekapJenis = [
            'late' => $hitungJenis('late'),
            'damaged' => $hitungJenis('damaged'),
            'lost' => $hitungJenis('lost'),
        ];

        // Riwayat transaksi mengikuti tanggal pencatatan tagihan.
        $fines = (clone $queryTagihan)
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('staff.reports.index', compact(
            'fines',
            'totalTagihan',
            'totalLunas',
            'totalBelumDibayar',
            'totalTransaksi',
            'rekapJenis',
            'validated'
        ));
    }

    public function export(Request $request)
    {
        $validated = $request->validate([
            'date_from' => ['nullable', 'date'],
            'date_to' => ['nullable', 'date'],
        ]);

        if (
            !empty($validated['date_from']) &&
            !empty($validated['date_to']) &&
            $validated['date_to'] < $validated['date_from']
        ) {
            return back()
                ->withErrors([
                    'date_to' => 'Tanggal akhir tidak boleh lebih awal dari tanggal awal.',
                ])
                ->withInput();
        }

        $query = Fine::query()
            ->with(['loan.book', 'loan.member', 'returnBook']);

        if (!empty($validated['date_from'])) {
            $query->whereDate('created_at', '>=', $validated['date_from']);
        }

        if (!empty($validated['date_to'])) {
            $query->whereDate('created_at', '<=', $validated['date_to']);
        }

        $filename = 'laporan-keuangan-' . now()->format('Ymd-His') . '.csv';

        return response()->streamDownload(function () use ($query) {
            echo "\xEF\xBB\xBF";

            $output = fopen('php://output', 'w');

            fputcsv($output, [
                'Tanggal Tagihan',
                'Nama Anggota',
                'Judul Buku',
                'Jenis Tagihan',
                'Jumlah',
                'Status',
                'Tanggal Pembayaran',
            ], ';');

            $query->latest()->chunk(500, function ($fines) use ($output) {
                foreach ($fines as $fine) {
                    $jenis = match ($fine->fine_type ?? 'late') {
                        'damaged' => 'Buku Rusak',
                        'lost' => 'Buku Hilang',
                        default => 'Keterlambatan',
                    };

                    fputcsv($output, [
                        $fine->created_at?->format('d-m-Y') ?? '-',
                        $fine->loan?->member?->name ?? '-',
                        $fine->loan?->book?->title ?? '-',
                        $jenis,
                        $fine->amount,
                        $fine->status === 'paid' ? 'Lunas' : 'Belum Dibayar',
                        $fine->paid_at?->format('d-m-Y H:i') ?? '-',
                    ], ';');
                }
            });

            fclose($output);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
