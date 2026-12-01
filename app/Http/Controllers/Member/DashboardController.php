<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\Loan;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $member = $user->member;

        if (!$member) {
            abort(403, 'Data anggota tidak ditemukan.');
        }

        $loans = Loan::where('member_id', $member->id);

        $totalPeminjaman = (clone $loans)->count();

        $peminjamanAktif = (clone $loans)
            ->whereIn('status', ['borrowed', 'overdue'])
            ->count();

        $menungguPersetujuan = (clone $loans)
            ->where('status', 'pending')
            ->count();

        $pengajuanDitolak = (clone $loans)
            ->where('status', 'rejected')
            ->count();

        $bukuDikembalikan = (clone $loans)
            ->where('status', 'returned')
            ->count();

        $recentLoans = Loan::with(['book', 'returnBook'])
            ->where('member_id', $member->id)
            ->latest()
            ->take(5)
            ->get();

        return view('member.dashboard', compact(
            'member',
            'totalPeminjaman',
            'peminjamanAktif',
            'menungguPersetujuan',
            'pengajuanDitolak',
            'bukuDikembalikan',
            'recentLoans'
        ));
    }
}