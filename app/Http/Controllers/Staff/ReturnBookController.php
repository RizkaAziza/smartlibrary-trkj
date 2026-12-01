<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Loan;
use App\Models\ReturnBook;
use App\Models\Fine;
use App\Models\User;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReturnBookController extends Controller
{
    public function index()
    {
        $loans = Loan::with(['book', 'member'])
            ->whereIn('status', ['borrowed', 'overdue'])
            ->latest()
            ->paginate(10);

        return view('staff.returns.index', compact('loans'));
    }

    public function store(Request $request, Loan $loan)
    {
        $loanDate = $loan->loan_date?->format('Y-m-d');

        $rules = [
            'return_date' => [
                'required',
                'date',
                'before_or_equal:today',
            ],
            'condition_note' => [
                'nullable',
                'string',
                'max:2000',
            ],
            'book_condition' => [
                'required',
                'in:good,damaged,lost',
            ],
            'compensation_amount' => [
                'nullable',
                'numeric',
                'min:0',
                'max:9999999999.99',
            ],
            'compensation_status' => [
                'nullable',
                'in:unpaid,paid',
            ],
        ];

        if ($loanDate) {
            $rules['return_date'][] = 'after_or_equal:' . $loanDate;
        }

        $validated = $request->validate($rules, [
            'return_date.required' => 'Tanggal pengembalian wajib diisi.',
            'return_date.date' => 'Format tanggal pengembalian tidak valid.',
            'return_date.before_or_equal' => 'Tanggal pengembalian tidak boleh melebihi hari ini.',
            'return_date.after_or_equal' => 'Tanggal pengembalian tidak boleh lebih awal dari tanggal peminjaman.',
            'book_condition.required' => 'Kondisi buku wajib dipilih.',
            'book_condition.in' => 'Pilihan kondisi buku tidak valid.',
            'compensation_amount.numeric' => 'Nominal kompensasi harus berupa angka.',
            'compensation_amount.min' => 'Nominal kompensasi tidak boleh negatif.',
            'compensation_status.in' => 'Status pembayaran kompensasi tidak valid.',
            'condition_note.max' => 'Catatan kondisi buku maksimal 2000 karakter.',
        ]);

        $result = DB::transaction(function () use ($loan, $validated) {
            $lockedLoan = Loan::whereKey($loan->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (!in_array($lockedLoan->status, ['borrowed', 'overdue'])) {
                return ['status' => 'processed'];
            }

            if (ReturnBook::where('loan_id', $lockedLoan->id)->exists()) {
                return ['status' => 'processed'];
            }

            $book = $lockedLoan->book()
                ->lockForUpdate()
                ->firstOrFail();

            $lateDays = 0;

            if ($lockedLoan->due_date) {
                $dueDate = new \DateTimeImmutable(
                    $lockedLoan->due_date->format('Y-m-d')
                );

                $returnDate = new \DateTimeImmutable(
                    $validated['return_date']
                );

                if ($returnDate > $dueDate) {
                    $lateDays = (int) $dueDate->diff($returnDate)->days;
                }
            }

            $fineAmount = $lateDays * 5000;
            $condition = $validated['book_condition'];

            if ($condition === 'good') {
                $compensationAmount = 0;
                $compensationStatus = 'not_required';
                $repairStatus = 'not_required';
            } else {
                $compensationAmount = $validated['compensation_amount']
                    ?? $book->price
                    ?? 0;

                $compensationStatus = $validated['compensation_status']
                    ?? 'unpaid';

                $repairStatus = $condition === 'damaged'
                    ? 'pending'
                    : 'not_required';
            }

            $returnRecord = ReturnBook::create([
                'loan_id' => $lockedLoan->id,
                'return_date' => $validated['return_date'],
                'condition_note' => $validated['condition_note'] ?? null,
                'book_condition' => $condition,
                'compensation_amount' => $compensationAmount,
                'compensation_status' => $compensationStatus,
                'repair_status' => $repairStatus,
            ]);

            // Catat kompensasi buku rusak atau hilang ke tabel fines.
            if ($condition !== 'good' && $compensationAmount > 0) {
                Fine::create([
                    'loan_id' => $lockedLoan->id,
                    'fine_type' => $condition,
                    'return_book_id' => $returnRecord->id,
                    'late_days' => 0,
                    'amount' => $compensationAmount,
                    'status' => $compensationStatus,
                    'paid_at' => $compensationStatus === 'paid' ? now() : null,
                ]);
            }

            if ($lateDays > 0) {
                Fine::create([
                    'loan_id' => $lockedLoan->id,
                    'late_days' => $lateDays,
                    'amount' => $fineAmount,
                    'status' => 'unpaid',
                ]);
            }

            $lockedLoan->update([
                'status' => 'returned',
            ]);

            if ($condition === 'good') {
                $book->increment('stock');
            }

            $lockedLoan->loadMissing('book');

            $memberUser = User::where('member_id', $lockedLoan->member_id)
                ->where('role', 'member')
                ->first();

            if ($memberUser) {
                $bookTitle = $lockedLoan->book?->title ?? 'buku';

                $notificationMessage = 'Pengembalian buku "' . $bookTitle .
                    '" berhasil diproses pada tanggal ' .
                    \Carbon\Carbon::parse($validated['return_date'])->format('d-m-Y') . '.';

                if ($condition === 'good') {
                    $notificationMessage .= ' Kondisi buku baik.';
                } elseif ($condition === 'damaged') {
                    $notificationMessage .= ' Kondisi buku rusak dan menunggu perbaikan.';
                    $notificationMessage .= ' Kompensasi: Rp' .
                        number_format($compensationAmount, 0, ',', '.') . '.';
                } else {
                    $notificationMessage .= ' Buku dinyatakan hilang.';
                    $notificationMessage .= ' Kompensasi: Rp' .
                        number_format($compensationAmount, 0, ',', '.') . '.';
                }

                if ($lateDays > 0) {
                    $notificationMessage .= ' Keterlambatan: ' .
                        $lateDays . ' hari.';
                    $notificationMessage .= ' Denda: Rp' .
                        number_format($fineAmount, 0, ',', '.') . '.';
                } else {
                    $notificationMessage .= ' Tidak ada denda keterlambatan.';
                }

                Notification::create([
                    'user_id' => $memberUser->id,
                    'member_id' => $lockedLoan->member_id,
                    'loan_id' => $lockedLoan->id,
                    'type' => 'book_returned',
                    'title' => 'Pengembalian Buku Berhasil',
                    'message' => $notificationMessage,
                    'status' => 'sent',
                    'sent_at' => now(),
                ]);
            }
            return [
                'status' => 'success',
                'condition' => $condition,
                'late_days' => $lateDays,
                'fine_amount' => $fineAmount,
                'compensation_amount' => $compensationAmount,
            ];
        });

        if ($result['status'] === 'processed') {
            return back()->with(
                'error',
                'Peminjaman ini sudah diproses atau tidak dapat dikembalikan.'
            );
        }

        $message = 'Pengembalian buku berhasil diproses.';

        if ($result['condition'] === 'good') {
            $message .= ' Kondisi baik, stok buku bertambah satu.';
        } elseif ($result['condition'] === 'damaged') {
            $message .= ' Buku rusak, stok tidak bertambah dan masuk daftar perbaikan.';
            $message .= ' Kompensasi: Rp' .
                number_format($result['compensation_amount'], 0, ',', '.') . '.';
        } else {
            $message .= ' Buku hilang, stok tidak bertambah.';
            $message .= ' Kompensasi: Rp' .
                number_format($result['compensation_amount'], 0, ',', '.') . '.';
        }

        if ($result['late_days'] > 0) {
            $message .= ' Terlambat ' . $result['late_days'] . ' hari.';
            $message .= ' Denda keterlambatan: Rp' .
                number_format($result['fine_amount'], 0, ',', '.') . '.';
        } else {
            $message .= ' Tidak ada denda keterlambatan.';
        }

        return redirect()
            ->route('staff.returns.index')
            ->with('success', $message);
    }
    public function repairs()
    {
        $repairs = ReturnBook::with(['loan.book', 'loan.member'])
            ->where('book_condition', 'damaged')
            ->where('repair_status', 'pending')
            ->latest()
            ->paginate(10);

        return view('staff.returns.repairs', compact('repairs'));
    }

    public function markRepaired(ReturnBook $returnBook)
    {
        $result = DB::transaction(function () use ($returnBook) {
            $record = ReturnBook::whereKey($returnBook->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (
                $record->book_condition !== 'damaged' ||
                $record->repair_status !== 'pending'
            ) {
                return false;
            }

            $loan = $record->loan()->firstOrFail();

            $book = $loan->book()
                ->lockForUpdate()
                ->firstOrFail();

            $record->update([
                'repair_status' => 'repaired',
            ]);

            $book->increment('stock');

            $memberUser = User::where('member_id', $loan->member_id)
                ->where('role', 'member')
                ->first();

            if ($memberUser) {
                Notification::create([
                    'user_id' => $memberUser->id,
                    'member_id' => $loan->member_id,
                    'loan_id' => $loan->id,
                    'type' => 'book_repaired',
                    'title' => 'Buku Selesai Diperbaiki',
                    'message' => 'Buku "' . ($book->title ?? 'buku') .
                        '" telah selesai diperbaiki. Stok perpustakaan sudah diperbarui dan buku siap dipinjam kembali.',
                    'status' => 'sent',
                    'sent_at' => now(),
                ]);
            }

            return true;
        });

        if (!$result) {
            return back()->with(
                'error',
                'Buku ini sudah diproses atau tidak menunggu perbaikan.'
            );
        }

        return redirect()
            ->route('staff.returns.repairs')
            ->with('success', 'Buku berhasil ditandai sudah diperbaiki. Stok bertambah satu.');
    }
}
