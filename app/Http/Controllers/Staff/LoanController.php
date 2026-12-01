<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Loan;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class LoanController extends Controller
{
    // Menampilkan semua pengajuan peminjaman
    public function index()
    {
        $loans = Loan::with(['book', 'member'])
            ->latest()
            ->paginate(10);

        return view('staff.loans.index', compact('loans'));
    }

    // Menyetujui pengajuan dan mengirim notifikasi kepada Member
    public function approve(Loan $loan)
    {
        $result = DB::transaction(function () use ($loan) {
            $lockedLoan = Loan::with('member')
                ->whereKey($loan->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedLoan->status !== 'pending') {
                return 'processed';
            }

            if (!$lockedLoan->due_date) {
                return 'missing_due_date';
            }

            $member = $lockedLoan->member;

            if (!$member) {
                return 'missing_data';
            }

            $book = $lockedLoan->book()
                ->lockForUpdate()
                ->firstOrFail();

            if ($book->stock < 1) {
                return 'empty';
            }

            $user = User::where('member_id', $member->id)
                ->where('role', 'member')
                ->first();

            if (!$user) {
                return 'missing_user';
            }

            // Mengubah status peminjaman
            $lockedLoan->update([
                'loan_date' => now()->toDateString(),
                'status' => 'borrowed',
            ]);

            // Mengurangi stok buku
            $book->decrement('stock');

            // Membuat notifikasi untuk Member
            Notification::create([
                'user_id' => $user->id,
                'member_id' => $member->id,
                'loan_id' => $lockedLoan->id,
                'type' => 'loan_approved',
                'title' => 'Pengajuan Peminjaman Disetujui',
                'message' => 'Selamat, pengajuan peminjaman buku "' .
                    $book->title . '" telah disetujui oleh Staff.',
                'status' => 'sent',
                'sent_at' => now(),
            ]);

            return 'success';
        });

        if ($result === 'empty') {
            return back()->with('error', 'Stok buku habis. Pengajuan tidak dapat disetujui.');
        }

        if ($result === 'processed') {
            return back()->with('error', 'Pengajuan ini sudah diproses.');
        }

        if ($result === 'missing_due_date') {
            return back()->with('error', 'Tanggal jatuh tempo belum ditentukan oleh Member.');
        }

        if ($result === 'missing_data') {
            return back()->with('error', 'Data anggota tidak ditemukan.');
        }

        if ($result === 'missing_user') {
            return back()->with('error', 'Akun Member tidak ditemukan. Notifikasi tidak dapat dikirim.');
        }

        return back()->with(
            'success',
            'Pengajuan berhasil disetujui dan notifikasi telah dikirim kepada Member.'
        );
    }

    // Menolak pengajuan dan mengirim notifikasi kepada Member
    public function reject(Request $request, Loan $loan)
    {
        $validated = $request->validate([
            'reason' => 'required|string|max:1000',
        ], [
            'reason.required' => 'Alasan penolakan wajib diisi.',
            'reason.max' => 'Alasan penolakan maksimal 1000 karakter.',
        ]);

        $reason = trim($validated['reason']);

        if ($reason === '') {
            return back()
                ->withErrors(['reason' => 'Alasan penolakan wajib diisi.'])
                ->withInput();
        }

        $result = DB::transaction(function () use ($loan, $reason) {
            $lockedLoan = Loan::with(['member', 'book'])
                ->whereKey($loan->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedLoan->status !== 'pending') {
                return 'processed';
            }

            $member = $lockedLoan->member;
            $book = $lockedLoan->book;

            if (!$member || !$book) {
                return 'missing_data';
            }

            $user = User::where('member_id', $member->id)
                ->where('role', 'member')
                ->first();

            if (!$user) {
                return 'missing_user';
            }

            $lockedLoan->update([
                'status' => 'rejected',
                'rejection_reason' => $reason,
            ]);

            Notification::create([
                'user_id' => $user->id,
                'member_id' => $member->id,
                'loan_id' => $lockedLoan->id,
                'type' => 'loan_rejected',
                'title' => 'Pengajuan Peminjaman Ditolak',
                'message' => 'Maaf, pengajuan peminjaman buku "' .
                    $book->title . '" ditolak oleh Staff. Alasan: ' . $reason,
                'status' => 'sent',
                'sent_at' => now(),
            ]);

            return 'success';
        });

        if ($result === 'processed') {
            return back()->with('error', 'Hanya pengajuan yang masih menunggu persetujuan yang dapat ditolak.');
        }

        if ($result === 'missing_data') {
            return back()->with('error', 'Data anggota atau buku tidak ditemukan.');
        }

        if ($result === 'missing_user') {
            return back()->with('error', 'Akun Member tidak ditemukan. Notifikasi tidak dapat dikirim.');
        }

        return back()->with(
            'success',
            'Pengajuan berhasil ditolak dan alasan penolakan telah dikirim kepada Member.'
        );
    }
}
