<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\KategoriController;
use App\Http\Controllers\Admin\ProdukController;
use App\Http\Controllers\Admin\DiskonController;
use App\Http\Controllers\Admin\MemberController as AdminMemberController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Kasir\DashboardController as KasirDashboardController;
use App\Http\Controllers\Kasir\TransaksiController;
use App\Http\Controllers\Kasir\MemberController as KasirMemberController;
use App\Http\Controllers\Kasir\ProdukController as KasirProdukController;

Route::get('/', function () {
    return view('welcome');
})->name('welcome');

// Auth Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Admin Routes
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    // User Management
    Route::resource('users', UserController::class);

    // Kategori Management
    Route::resource('kategoris', KategoriController::class);

    // Produk Management
    Route::get('/produks/add-stock-form', [ProdukController::class, 'addStockForm'])->name('produks.addStockForm');
    Route::post('/produks/{produk}/add-stock', [ProdukController::class, 'addStock'])->name('produks.addStock');
    Route::resource('produks', ProdukController::class);

    // Diskon Management
    Route::resource('diskons', DiskonController::class);

    // Member Management
    Route::resource('members', AdminMemberController::class);

    // Reports
    Route::get('/report/transaksi', [ReportController::class, 'laporanTransaksi'])->name('report.transaksi');
    Route::get('/report/transaksi/{transaksi}', [ReportController::class, 'showTransaksi'])->name('report.transaksi.show');
    Route::get('/report/transaksi/{transaksi}/edit', [ReportController::class, 'editTransaksi'])->name('report.transaksi.edit');
    Route::put('/report/transaksi/{transaksi}', [ReportController::class, 'updateTransaksi'])->name('report.transaksi.update');
    Route::get('/report/transaksi/{transaksi}/print', [ReportController::class, 'printTransaksi'])->name('report.transaksi.print');
    // PDF Export Routes
    Route::get('/report/transaksi/export-pdf', [ReportController::class, 'exportTransaksiPdf'])->name('report.transaksi.pdf');
    Route::get('/report/stok', [ReportController::class, 'laporanStok'])->name('report.stok');
    Route::get('/report/stok/export-pdf', [ReportController::class, 'exportStokPdf'])->name('report.stok.pdf');
    Route::get('/report/keuangan', [ReportController::class, 'laporanKeuangan'])->name('report.keuangan');
    Route::get('/report/keuangan/export-pdf', [ReportController::class, 'exportKeuanganPdf'])->name('report.keuangan.pdf');
});

// Kasir Routes
Route::middleware(['auth', 'kasir'])->prefix('kasir')->name('kasir.')->group(function () {
    Route::get('/dashboard', [KasirDashboardController::class, 'index'])->name('dashboard');

    // Transaksi Management
    Route::get('/transaksi/history', [TransaksiController::class, 'history'])->name('transaksi.history');
    Route::get('/transaksi/create', [TransaksiController::class, 'create'])->name('transaksi.create');
    Route::post('/transaksi', [TransaksiController::class, 'store'])->name('transaksi.store');
    Route::get('/transaksi/{transaksi}', [TransaksiController::class, 'show'])->name('transaksi.show');
    Route::get('/transaksi/{transaksi}/edit', [TransaksiController::class, 'edit'])->name('transaksi.edit');
    Route::put('/transaksi/{transaksi}', [TransaksiController::class, 'update'])->name('transaksi.update');
    Route::get('/transaksi/{transaksi}/print', [TransaksiController::class, 'printStruk'])->name('transaksi.print');

    // Member Management - Added show route for detail view
    Route::resource('member', KasirMemberController::class)->only(['index', 'create', 'store', 'show']);
    Route::post('/member-api', [KasirMemberController::class, 'store'])->name('member.api.store');

    // Produk Management
    Route::get('/produk', [KasirProdukController::class, 'index'])->name('produk.index');

    // Produk Search
    Route::get('/produk/search', [KasirProdukController::class, 'search'])->name('produk.search');
});

// Redirect root to login
// Route::redirect('/', '/login');
