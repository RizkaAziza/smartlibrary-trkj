<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    // Menampilkan seluruh notifikasi milik Member yang sedang login
    public function index()
    {
        $userId = Auth::id();

        $notifications = Notification::with(['loan.book'])
            ->where('user_id', $userId)
            ->latest()
            ->paginate(10);

        $unreadCount = Notification::where('user_id', $userId)
            ->whereNull('read_at')
            ->count();

        $totalCount = Notification::where('user_id', $userId)
            ->count();

        return view('member.notifications.index', compact(
            'notifications',
            'unreadCount',
            'totalCount'
        ));
    }

    // Mengambil notifikasi terbaru untuk dashboard Member
    public function latestNotifications()
    {
        $notifications = Notification::where('user_id', Auth::id())
            ->whereNull('read_at')
            ->latest()
            ->take(10)
            ->get([
                'id',
                'title',
                'message',
                'created_at',
            ]);

        $unreadCount = Notification::where('user_id', Auth::id())
            ->whereNull('read_at')
            ->count();

        return response()->json([
            'notifications' => $notifications,
            'unreadCount' => $unreadCount,
        ]);
    }

    // Menandai satu notifikasi sebagai sudah dibaca
    public function markAsRead(Notification $notification)
    {
        if ((int) $notification->user_id !== (int) Auth::id()) {
            abort(403, 'Kamu tidak memiliki akses ke notifikasi ini.');
        }

        if ($notification->read_at === null) {
            $notification->update([
                'read_at' => now(),
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Notifikasi berhasil dibaca.',
        ]);
    }

    // Menandai seluruh notifikasi milik Member sebagai sudah dibaca
    public function markAllAsRead()
    {
        $updated = Notification::where('user_id', Auth::id())
            ->whereNull('read_at')
            ->update([
                'read_at' => now(),
            ]);

        return response()->json([
            'success' => true,
            'message' => $updated > 0
                ? 'Semua notifikasi berhasil ditandai sudah dibaca.'
                : 'Tidak ada notifikasi baru.',
            'updated' => $updated,
        ]);
    }
}