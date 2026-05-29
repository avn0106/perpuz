<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\MemberRegisterController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LoanApprovalController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\Member\MemberBookController;
use App\Http\Controllers\Member\MemberDashboardController;
use App\Http\Controllers\Member\MemberLoanController;
use App\Http\Controllers\Member\MemberReviewController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (auth()->check()) {
        return auth()->user()->role === 'member'
            ? redirect()->route('member.dashboard')
            : redirect()->route('dashboard');
    }
    return redirect()->route('login');
});

// ── Auth ──────────────────────────────────────────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/login',           [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login',          [LoginController::class, 'login']);
    Route::get('/register',        [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register',       [RegisterController::class, 'register']);
    Route::get('/daftar-anggota',  [MemberRegisterController::class, 'showForm'])->name('member.register');
    Route::post('/daftar-anggota', [MemberRegisterController::class, 'register']);
});

Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

// ── Portal Anggota ────────────────────────────────────────────────────────────
Route::middleware(['auth', 'member'])->prefix('portal')->name('member.')->group(function () {

    Route::get('/dashboard', [MemberDashboardController::class, 'index'])->name('dashboard');

    // Katalog
    Route::get('/buku',        [MemberBookController::class, 'index'])->name('books.index');
    Route::get('/buku/{book}', [MemberBookController::class, 'show'])->name('books.show');

    // Peminjaman
    Route::get('/pinjam',                        [MemberLoanController::class, 'index'])->name('loans.index');
    Route::get('/pinjam/ajukan',                 [MemberLoanController::class, 'create'])->name('loans.create');
    Route::post('/pinjam',                       [MemberLoanController::class, 'store'])->name('loans.store');
    Route::delete('/pinjam/{loan}/batal',        [MemberLoanController::class, 'cancel'])->name('loans.cancel');

    // Pengembalian oleh user
    Route::post('/pinjam/{loan}/ajukan-kembali', [MemberLoanController::class, 'requestReturn'])->name('loans.request-return');
    Route::post('/pinjam/{loan}/batal-kembali',  [MemberLoanController::class, 'cancelReturn'])->name('loans.cancel-return');

    // Bukti
    Route::get('/pinjam/{loan}/bukti',           [MemberLoanController::class, 'receipt'])->name('loans.receipt');

    // Ulasan
    Route::post('/buku/{book}/ulasan',   [MemberReviewController::class, 'store'])->name('reviews.store');
    Route::put('/buku/{book}/ulasan',    [MemberReviewController::class, 'update'])->name('reviews.update');
    Route::delete('/buku/{book}/ulasan', [MemberReviewController::class, 'destroy'])->name('reviews.destroy');

    // Profil
    Route::get('/profil/password',  [UserController::class, 'editPassword'])->name('profile.password');
    Route::post('/profil/password', [UserController::class, 'updatePassword'])->name('profile.update-password');
});

// ── Panel Admin/Staff ─────────────────────────────────────────────────────────
Route::middleware('auth')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('books',      BookController::class);
    Route::resource('members',    MemberController::class);
    Route::resource('categories', CategoryController::class)->only(['index','store','update','destroy']);
    Route::get('/reviews',            [ReviewController::class, 'index'])->name('reviews.index');
    Route::delete('/reviews/{review}',[ReviewController::class, 'destroy'])->name('reviews.destroy');

    // Persetujuan — HARUS sebelum resource loans
    Route::get('/loans/approvals',              [LoanApprovalController::class, 'index'])->name('loans.approvals');
    Route::post('/loans/{loan}/approve',        [LoanApprovalController::class, 'approve'])->name('loans.approve');
    Route::post('/loans/{loan}/reject',         [LoanApprovalController::class, 'reject'])->name('loans.reject');
    Route::post('/loans/{loan}/confirm-return', [LoanApprovalController::class, 'confirmReturn'])->name('loans.confirm-return');
    Route::post('/loans/{loan}/reject-return',  [LoanApprovalController::class, 'rejectReturn'])->name('loans.reject-return');

    // Bukti peminjaman (admin) — HARUS sebelum resource loans
    Route::get('/loans/{loan}/receipt', [LoanController::class, 'receipt'])->name('loans.admin-receipt');

    // Laporan
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');

    Route::resource('loans', LoanController::class)->except(['edit','update']);
    Route::get('/loans/{loan}/return',  [LoanController::class, 'returnBook'])->name('loans.return');
    Route::post('/loans/{loan}/return', [LoanController::class, 'processReturn'])->name('loans.process-return');

    Route::get('/profile/password',  [UserController::class, 'editPassword'])->name('profile.password');
    Route::post('/profile/password', [UserController::class, 'updatePassword'])->name('profile.update-password');

    // Laporan & Bukti
    Route::get('/reports/books',          [ReportController::class, 'books'])->name('reports.books');
    Route::get('/reports/loans',          [ReportController::class, 'loans'])->name('reports.loans');
    Route::get('/reports/loan/{loan}/receipt', [ReportController::class, 'loanReceipt'])->name('reports.loan-receipt');
});

// ── Admin Only ────────────────────────────────────────────────────────────────
Route::middleware(['auth','admin'])->group(function () {
    Route::resource('users', UserController::class);
    Route::post('/users/{user}/reset-password', [UserController::class, 'resetPassword'])->name('users.reset-password');

    Route::get('/staff',                        [StaffController::class, 'index'])->name('staff.index');
    Route::post('/staff',                       [StaffController::class, 'store'])->name('staff.store');
    Route::put('/staff/{user}',                 [StaffController::class, 'update'])->name('staff.update');
    Route::delete('/staff/{user}',              [StaffController::class, 'destroy'])->name('staff.destroy');
    Route::post('/staff/{user}/reset-password', [StaffController::class, 'resetPassword'])->name('staff.reset-password');
    Route::post('/staff/{user}/toggle-status',  [StaffController::class, 'toggleStatus'])->name('staff.toggle-status');
});
