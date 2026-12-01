<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Fine;
use App\Models\ReturnBook;
use Illuminate\Support\Facades\DB;

class FineController extends Controller
{
    // Menampilkan daftar denda dan kompensasi.
    public function index()
    {
        $fines = Fine::with([
            'loan.book',
            'loan.member',
            'returnBook',
        ])
            ->latest()
            ->paginate(10);

        $totalDenda = Fine::sum('amount');

        $dendaBelumDibayar = Fine::where('status', 'unpaid')
            ->sum('amount');

        $dendaLunas = Fine::where('status', 'paid')
            ->sum('amount');

        return view('staff.fines.index', compact(
            'fines',
            'totalDenda',
            'dendaBelumDibayar',
            'dendaLunas'
        ));
    }

    // Menandai denda atau kompensasi sebagai lunas.
    public function pay(Fine $fine)
    {
        $result = DB::transaction(function () use ($fine) {
            $lockedFine = Fine::whereKey($fine->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedFine->status === 'paid') {
                return 'already_paid';
            }

            $lockedFine->update([
                'status' => 'paid',
                'paid_at' => now(),
            ]);

            // Sinkronkan status kompensasi jika tagihan terkait buku rusak/hilang.
            if ($lockedFine->return_book_id) {
                $returnBook = ReturnBook::whereKey($lockedFine->return_book_id)
                    ->lockForUpdate()
                    ->first();

                if ($returnBook) {
                    $returnBook->update([
                        'compensation_status' => 'paid',
                    ]);
                }
            }

            return 'success';
        });

        if ($result === 'already_paid') {
            return back()->with('info', 'Tagihan ini sudah dibayar.');
        }

        return back()->with(
            'success',
            'Pembayaran denda atau kompensasi berhasil dicatat.'
        );
    }
}