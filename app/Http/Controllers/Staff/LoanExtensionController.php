<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Loan;
use App\Models\LoanExtension;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class LoanExtensionController extends Controller
{
    public function index()
    {
        $extensions = LoanExtension::with([
            'loan.book',
            'loan.member',
            'requester',
            'processor',
        ])->latest()->paginate(10);

        $pendingCount = LoanExtension::where('status', 'pending')->count();

        return view('staff.loan-extensions.index', compact(
            'extensions',
            'pendingCount'
        ));
    }

    public function approve(LoanExtension $extension): RedirectResponse
    {
        $result = DB::transaction(function () use ($extension) {
            $lockedExtension = LoanExtension::whereKey($extension->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedExtension->status !== 'pending') {
                return 'not_pending';
            }

            $loan = Loan::whereKey($lockedExtension->loan_id)
                ->lockForUpdate()
                ->firstOrFail();

            if (
                $loan->status !== 'borrowed' ||
                !$loan->due_date ||
                !$loan->due_date->equalTo($lockedExtension->old_due_date) ||
                $loan->returnBook()->exists() ||
                $loan->extensions()
                    ->where('status', 'approved')
                    ->exists()
            ) {
                return 'invalid_loan';
            }

            $loan->update([
                'due_date' => $lockedExtension->requested_due_date,
            ]);

            $lockedExtension->update([
                'status' => 'approved',
                'processed_by' => Auth::id(),
                'processed_at' => now(),
                'rejection_reason' => null,
            ]);

            $memberUser = User::where('member_id', $loan->member_id)
                ->where('role', 'member')
                ->first();

            if ($memberUser) {
                Notification::create([
                    'user_id' => $memberUser->id,
                    'member_id' => $loan->member_id,
                    'loan_id' => $loan->id,
                    'type' => 'loan_extension_approved',
                    'title' => 'Perpanjangan Peminjaman Disetujui',
                    'message' => 'Permintaan perpanjangan buku ' .
                        ($loan->book?->title ?? '') .
                        ' disetujui. Tanggal jatuh tempo baru: ' .
                        $lockedExtension->requested_due_date->format('d-m-Y') . '.',
                    'status' => 'sent',
                    'sent_at' => now(),
                ]);
            }

            return 'success';
        });

        return match ($result) {
            'success' => back()->with('success', 'Permintaan perpanjangan berhasil disetujui.'),
            'not_pending' => back()->with('error', 'Permintaan ini sudah diproses sebelumnya.'),
            'invalid_loan' => back()->with('error', 'Peminjaman tidak lagi memenuhi syarat untuk diperpanjang.'),
            default => back()->with('error', 'Permintaan gagal diproses.'),
        };
    }

    public function reject(Request $request, LoanExtension $extension): RedirectResponse
    {
        $validated = $request->validate([
            'rejection_reason' => ['nullable', 'string', 'max:1000'],
        ]);

        $result = DB::transaction(function () use ($extension, $validated) {
            $lockedExtension = LoanExtension::whereKey($extension->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedExtension->status !== 'pending') {
                return 'not_pending';
            }

            $loan = Loan::with('book')
                ->whereKey($lockedExtension->loan_id)
                ->firstOrFail();

            $lockedExtension->update([
                'status' => 'rejected',
                'processed_by' => Auth::id(),
                'processed_at' => now(),
                'rejection_reason' => $validated['rejection_reason'] ?? null,
            ]);

            $memberUser = User::where('member_id', $loan->member_id)
                ->where('role', 'member')
                ->first();

            if ($memberUser) {
                $reason = $lockedExtension->rejection_reason
                    ? ' Alasan: ' . $lockedExtension->rejection_reason
                    : '';

                Notification::create([
                    'user_id' => $memberUser->id,
                    'member_id' => $loan->member_id,
                    'loan_id' => $loan->id,
                    'type' => 'loan_extension_rejected',
                    'title' => 'Perpanjangan Peminjaman Ditolak',
                    'message' => 'Permintaan perpanjangan buku ' .
                        ($loan->book?->title ?? '') .
                        ' ditolak.' . $reason,
                    'status' => 'sent',
                    'sent_at' => now(),
                ]);
            }

            return 'success';
        });

        return match ($result) {
            'success' => back()->with('success', 'Permintaan perpanjangan berhasil ditolak.'),
            'not_pending' => back()->with('error', 'Permintaan ini sudah diproses sebelumnya.'),
            default => back()->with('error', 'Permintaan gagal diproses.'),
        };
    }
}
