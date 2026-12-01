<?php

namespace App\Console\Commands;

use App\Models\Loan;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Console\Command;

class SendLoanDueReminders extends Command
{
    protected $signature = 'loans:send-due-reminders';

    protected $description = 'Mengirim pengingat jatuh tempo peminjaman buku kepada Member';

    public function handle(): int
    {
        $today = now()->toDateString();
        $tomorrow = now()->addDay()->toDateString();

        $sent = 0;
        $skipped = 0;

        // Pengingat satu hari sebelum jatuh tempo.
        $dueSoonLoans = Loan::with('book')
            ->whereIn('status', ['borrowed', 'overdue'])
            ->whereDoesntHave('returnBook')
            ->whereDate('due_date', $tomorrow)
            ->get();

        foreach ($dueSoonLoans as $loan) {
            $result = $this->sendReminder(
                $loan,
                'loan_due_reminder',
                'Pengingat Jatuh Tempo',
                'Pengingat: buku "' . $loan->book->title .
                '" harus dikembalikan besok, tanggal ' .
                $loan->due_date->format('d-m-Y') . '.'
            );

            $result ? $sent++ : $skipped++;
        }

        // Pemberitahuan peminjaman yang sudah melewati jatuh tempo.
        $overdueLoans = Loan::with('book')
            ->whereIn('status', ['borrowed', 'overdue'])
            ->whereDoesntHave('returnBook')
            ->whereDate('due_date', '<', $today)
            ->get();

        foreach ($overdueLoans as $loan) {
            $result = $this->sendReminder(
                $loan,
                'loan_overdue_reminder',
                'Peminjaman Melewati Jatuh Tempo',
                'Buku "' . $loan->book->title .
                '" sudah melewati tanggal jatuh tempo ' .
                $loan->due_date->format('d-m-Y') .
                '. Segera kembalikan buku ke perpustakaan.'
            );

            $result ? $sent++ : $skipped++;
        }

        $this->info("Notifikasi berhasil dibuat: {$sent}");
        $this->info("Notifikasi dilewati (sudah ada): {$skipped}");

        return self::SUCCESS;
    }

    private function sendReminder(
        Loan $loan,
        string $type,
        string $title,
        string $message
    ): bool {
        $user = User::where('member_id', $loan->member_id)
            ->where('role', 'member')
            ->first();

        if (!$user) {
            $this->warn("Akun Member untuk peminjaman ID {$loan->id} tidak ditemukan.");
            return false;
        }

        $notification = Notification::firstOrCreate(
            [
                'user_id' => $user->id,
                'loan_id' => $loan->id,
                'type' => $type,
            ],
            [
                'member_id' => $loan->member_id,
                'title' => $title,
                'message' => $message,
                'scheduled_at' => now(),
                'sent_at' => now(),
                'status' => 'sent',
            ]
        );

        return $notification->wasRecentlyCreated;
    }
}