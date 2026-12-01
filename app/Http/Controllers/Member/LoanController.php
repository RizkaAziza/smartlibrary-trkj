<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Loan;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class LoanController extends Controller
{
    public function index()
    {
        $member = Auth::user()->member;

        if (!$member) {
            abort(403, 'Data anggota tidak ditemukan.');
        }

        $loans = Loan::with(['book', 'extensions', 'returnBook'])
            ->where('member_id', $member->id)
            ->latest()
            ->paginate(10);

        return view('member.loans.index', compact('loans'));
    }

    public function store(Request $request, Book $book)
    {
        $member = Auth::user()->member;

        if (!$member || $member->status !== 'active') {
            return back()->with('error', 'Akun anggota tidak aktif atau data anggota tidak ditemukan.');
        }

        $validated = $request->validate([
            'due_date' => ['required', 'date', 'after:today'],
        ], [
            'due_date.required' => 'Tanggal jatuh tempo wajib dipilih.',
            'due_date.date' => 'Format tanggal jatuh tempo tidak valid.',
            'due_date.after' => 'Tanggal jatuh tempo harus setelah hari ini.',
        ]);

        $result = DB::transaction(function () use ($member, $book, $validated) {
            $lockedBook = Book::whereKey($book->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedBook->stock < 1) {
                return 'empty';
            }

            $alreadyRequested = Loan::where('member_id', $member->id)
                ->where('book_id', $lockedBook->id)
                ->whereIn('status', ['pending', 'borrowed', 'overdue'])
                ->exists();

            if ($alreadyRequested) {
                return 'duplicate';
            }

            $loan = Loan::create([
                'member_id' => $member->id,
                'book_id' => $lockedBook->id,
                'due_date' => $validated['due_date'],
                'status' => 'pending',
            ]);

            $staffUsers = User::where('role', 'staff')->get();

            foreach ($staffUsers as $staff) {
                Notification::firstOrCreate(
                    [
                        'user_id' => $staff->id,
                        'loan_id' => $loan->id,
                        'type' => 'loan_request',
                    ],
                    [
                        'member_id' => $member->id,
                        'title' => 'Pengajuan Peminjaman Baru',
                        'message' => $member->name . ' mengajukan peminjaman buku "' . $lockedBook->title . '".',
                        'status' => 'sent',
                        'sent_at' => now(),
                    ]
                );
            }

            return 'success';
        });

        if ($result === 'empty') {
            return back()->with('error', 'Maaf, stok buku sedang habis.');
        }

        if ($result === 'duplicate') {
            return back()->with('error', 'Kamu masih memiliki pengajuan atau peminjaman aktif untuk buku ini.');
        }

        return redirect()->route('member.loans.index')
            ->with('success', 'Pengajuan berhasil dikirim. Tanggal jatuh tempo pilihanmu sudah tercatat. Silakan tunggu persetujuan Staff.');
    }
}