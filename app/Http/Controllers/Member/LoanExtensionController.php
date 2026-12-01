<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\Loan;
use App\Models\LoanExtension;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class LoanExtensionController extends Controller
{
    public function store(Loan $loan): RedirectResponse
    {
        $user = Auth::user();

        if (!$user || !$user->isMember() || !$user->member_id) {
            abort(403);
        }

        $result = DB::transaction(function () use ($loan, $user) {
            $lockedLoan = Loan::whereKey($loan->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ((int) $lockedLoan->member_id !== (int) $user->member_id) {
                abort(403);
            }

            if ($lockedLoan->status !== 'borrowed') {
                return 'invalid_status';
            }

            if (!$lockedLoan->due_date ||
                !$lockedLoan->due_date->isAfter(today())) {
                return 'expired';
            }

            if ($lockedLoan->returnBook()->exists()) {
                return 'returned';
            }

            if ($lockedLoan->extensions()->where('status', 'approved')->exists()) {
                return 'already_extended';
            }

            if ($lockedLoan->extensions()->where('status', 'pending')->exists()) {
                return 'pending';
            }

            $oldDueDate = $lockedLoan->due_date->copy();
            $newDueDate = $oldDueDate->copy()->addDays(7);

            $extension = LoanExtension::create([
                'loan_id' => $lockedLoan->id,
                'requested_by' => $user->id,
                'old_due_date' => $oldDueDate,
                'requested_due_date' => $newDueDate,
                'status' => 'pending',
            ]);

            $staffUsers = User::where('role', 'staff')->get();

            foreach ($staffUsers as $staff) {
                Notification::create([
                    'user_id' => $staff->id,
                    'member_id' => $lockedLoan->member_id,
                    'loan_id' => $lockedLoan->id,
                    'type' => 'loan_extension_request',
                    'title' => 'Permintaan Perpanjangan Peminjaman',
                    'message' => $user->name .
                        ' mengajukan perpanjangan peminjaman buku ' .
                        ($lockedLoan->book?->title ?? 'buku') .
                        ' selama 7 hari.',
                    'status' => 'sent',
                    'sent_at' => now(),
                ]);
            }

            return 'success';
        });

        return match ($result) {
            'success' => back()->with('success', 'Permintaan perpanjangan berhasil dikirim. Silakan tunggu persetujuan petugas.'),
            'invalid_status' => back()->with('error', 'Hanya peminjaman yang sedang berlangsung yang dapat diperpanjang.'),
            'expired' => back()->with('error', 'Permintaan harus diajukan sebelum tanggal jatuh tempo.'),
            'returned' => back()->with('error', 'Buku sudah dikembalikan sehingga tidak dapat diperpanjang.'),
            'already_extended' => back()->with('error', 'Peminjaman ini sudah pernah mendapatkan perpanjangan.'),
            'pending' => back()->with('error', 'Permintaan perpanjangan masih menunggu keputusan petugas.'),
            default => back()->with('error', 'Permintaan perpanjangan gagal diproses.'),
        };
    }
}