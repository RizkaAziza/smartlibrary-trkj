
<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;

use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Staff\DashboardController as StaffDashboard;
use App\Http\Controllers\Member\DashboardController as MemberDashboard;

use App\Http\Controllers\Staff\BookController;
use App\Http\Controllers\Staff\CategoryController;
use App\Http\Controllers\Staff\MemberController;
use App\Http\Controllers\Staff\LoanController as StaffLoanController;
use App\Http\Controllers\Staff\LoanExtensionController as StaffLoanExtensionController;
use App\Http\Controllers\Staff\ReturnBookController;
use App\Http\Controllers\Staff\ReturnHistoryController;
use App\Http\Controllers\Staff\FineController;
use App\Http\Controllers\Staff\NotificationController;
use App\Http\Controllers\Staff\ReportController;
use App\Http\Controllers\Staff\StockAdjustmentController;

use App\Http\Controllers\Member\BookController as MemberBookController;
use App\Http\Controllers\Member\LoanController as MemberLoanController;
use App\Http\Controllers\Member\LoanExtensionController;
use App\Http\Controllers\Member\NotificationController as MemberNotificationController;

// Halaman utama
Route::get('/', function () {
    if (!Auth::check()) {
        return redirect()->route('login');
    }

    return match (Auth::user()->role) {
        'admin' => redirect()->route('admin.dashboard'),
        'staff' => redirect()->route('staff.dashboard'),
        'member' => redirect()->route('member.dashboard'),
        default => abort(403, 'Role pengguna tidak dikenali.'),
    };
});

// Login dan Registrasi Anggota Umum
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [LoginController::class, 'login'])
        ->name('login.process');

    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])
        ->name('register');

    Route::post('/register', [RegisterController::class, 'register'])
        ->name('register.process');
});

// Logout
Route::post('/logout', [LoginController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Dashboard Admin
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', [AdminDashboard::class, 'index'])
            ->name('dashboard');
    });

// Dashboard Staff
Route::middleware(['auth', 'role:staff'])
    ->prefix('staff')
    ->name('staff.')
    ->group(function () {

        // Dashboard Staff
        Route::get('/dashboard', [StaffDashboard::class, 'index'])
            ->name('dashboard');

        // Notifikasi Staff
        Route::get('/notifications', [NotificationController::class, 'index'])
            ->name('notifications.index');

        Route::get('/notifications/latest', [NotificationController::class, 'latestNotifications'])
            ->name('notifications.latest');

        Route::patch('/notifications/{notification}/read', [NotificationController::class, 'markAsRead'])
            ->name('notifications.read');

        Route::patch('/notifications/read-all', [NotificationController::class, 'markAllAsRead'])
            ->name('notifications.readAll');

        // Manajemen Perpanjangan Peminjaman
        Route::get('/loan-extensions', [StaffLoanExtensionController::class, 'index'])
            ->name('loan-extensions.index');

        Route::patch('/loan-extensions/{extension}/approve', [StaffLoanExtensionController::class, 'approve'])
            ->name('loan-extensions.approve');

        Route::patch('/loan-extensions/{extension}/reject', [StaffLoanExtensionController::class, 'reject'])
            ->name('loan-extensions.reject');
        // Manajemen Peminjaman
        Route::get('/loans', [StaffLoanController::class, 'index'])
            ->name('loans.index');

        Route::patch('/loans/{loan}/approve', [StaffLoanController::class, 'approve'])
            ->name('loans.approve');

        Route::patch('/loans/{loan}/reject', [StaffLoanController::class, 'reject'])
            ->name('loans.reject');

        // Manajemen Pengembalian Buku
        Route::get('/returns', [ReturnBookController::class, 'index'])
            ->name('returns.index');

        Route::post('/returns/{loan}', [ReturnBookController::class, 'store'])
            ->name('returns.store');

        // Daftar Buku Rusak dan Perbaikan
        Route::get('/returns/repairs', [ReturnBookController::class, 'repairs'])
            ->name('returns.repairs');

        Route::patch('/returns/{returnBook}/repaired', [ReturnBookController::class, 'markRepaired'])
            ->name('returns.repaired');

        // Riwayat Pengembalian Buku
        Route::get('/returns/history', [ReturnHistoryController::class, 'index'])
            ->name('returns.history');

        // Ekspor Laporan Keuangan
        Route::get('/reports/export', [ReportController::class, 'export'])->name('reports.export');

        // Laporan Keuangan Staff
        Route::get('/reports', [ReportController::class, 'index'])
            ->name('reports.index');
        // Manajemen Denda
        Route::get('/fines', [FineController::class, 'index'])
            ->name('fines.index');

        Route::patch('/fines/{fine}/pay', [FineController::class, 'pay'])
            ->name('fines.pay');

        // Penyesuaian dan Riwayat Stok Buku
        Route::get('/books/{book}/stock', [StockAdjustmentController::class, 'edit'])
            ->name('books.stock.edit');

        Route::patch('/books/{book}/stock', [StockAdjustmentController::class, 'update'])
            ->name('books.stock.update');

        // Manajemen Buku
        Route::resource('/books', BookController::class)
            ->names('books');

        // Manajemen Kategori
        Route::resource('/categories', CategoryController::class)
            ->except(['show'])
            ->names('categories');

        // Manajemen Anggota
        Route::resource('/members', MemberController::class)
            ->except(['show'])
            ->names('members');
    });

// Dashboard dan Fitur Member
Route::middleware(['auth', 'role:member'])
    ->prefix('member')
    ->name('member.')
    ->group(function () {

        // Dashboard Member
        Route::get('/dashboard', [MemberDashboard::class, 'index'])
            ->name('dashboard');

        // Notifikasi Member
        Route::get('/notifications', [MemberNotificationController::class, 'index'])->name('notifications.index');
        Route::patch('/notifications/read-all', [MemberNotificationController::class, 'markAllAsRead'])->name('notifications.readAll');
        Route::get('/notifications/latest', [MemberNotificationController::class, 'latestNotifications'])
            ->name('notifications.latest');

        Route::patch('/notifications/{notification}/read', [MemberNotificationController::class, 'markAsRead'])
            ->name('notifications.read');

        // Katalog Buku
        Route::get('/books', [MemberBookController::class, 'index'])
            ->name('books.index');

        Route::get('/books/{book}', [MemberBookController::class, 'show'])
            ->name('books.show');

        // Peminjaman Saya
        Route::get('/loans', [MemberLoanController::class, 'index'])
            ->name('loans.index');

        // Pengajuan Perpanjangan Peminjaman
        Route::post('/loans/{loan}/extensions', [LoanExtensionController::class, 'store'])
            ->name('loans.extensions.store');
        // Pengajuan Peminjaman
        Route::post('/books/{book}/loans', [MemberLoanController::class, 'store'])
            ->name('loans.store');
    });
