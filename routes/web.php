<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\TransactionController;
use Illuminate\Support\Facades\Route;

// ══════════════════════════════════════════════════
//  AUTH
// ══════════════════════════════════════════════════
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ══════════════════════════════════════════════════
//  PROTECTED
// ══════════════════════════════════════════════════
Route::middleware('auth')->group(function () {

    Route::get('/', fn() => redirect()->route('dashboard'));

    // ── Dashboard ──────────────────────────────
    Route::get('/dashboard', function () {
        $totalProduk    = \App\Models\Product::count();
        $totalKategori  = \App\Models\Category::count();
        $totalTransaksi = \App\Models\Transaction::whereDate('transaction_date', today())->count();
        $labaHariIni    = \App\Models\Transaction::whereDate('transaction_date', today())->sum('profit');
        $labaBulanIni   = \App\Models\Transaction::whereMonth('transaction_date', now()->month)
                            ->whereYear('transaction_date', now()->year)
                            ->sum('profit');
        $stokMenipis    = \App\Models\Product::where('stock', '<', 15)
                            ->with('category')
                            ->orderBy('stock', 'asc')
                            ->get();

        $grafikHarian = collect(range(6, 0))->map(function ($i) {
            $tanggal = now()->subDays($i)->toDateString();
            return [
                'tanggal'    => now()->subDays($i)->format('d M'),
                'pendapatan' => \App\Models\Transaction::whereDate('transaction_date', $tanggal)->sum('total_amount'),
                'laba'       => \App\Models\Transaction::whereDate('transaction_date', $tanggal)->sum('profit'),
            ];
        });

        $grafikBulanan = collect(range(5, 0))->map(function ($i) {
            $bulan = now()->subMonths($i);
            return [
                'bulan'      => $bulan->locale('id')->isoFormat('MMM YYYY'),
                'pendapatan' => \App\Models\Transaction::whereMonth('transaction_date', $bulan->month)
                                ->whereYear('transaction_date', $bulan->year)->sum('total_amount'),
                'modal'      => \App\Models\Transaction::whereMonth('transaction_date', $bulan->month)
                                ->whereYear('transaction_date', $bulan->year)->sum('total_modal'),
                'laba'       => \App\Models\Transaction::whereMonth('transaction_date', $bulan->month)
                                ->whereYear('transaction_date', $bulan->year)->sum('profit'),
            ];
        });

        $grafikKategori = \App\Models\Category::select('categories.id', 'categories.name')
            ->leftJoin('products', 'categories.id', '=', 'products.category_id')
            ->leftJoin('transaction_details', 'products.id', '=', 'transaction_details.product_id')
            ->leftJoin('transactions', function ($join) {
                $join->on('transaction_details.transaction_id', '=', 'transactions.id')
                     ->whereMonth('transactions.transaction_date', now()->month)
                     ->whereYear('transactions.transaction_date', now()->year);
            })
            ->selectRaw('categories.id, categories.name, COALESCE(SUM(transaction_details.qty), 0) as total_terjual')
            ->groupBy('categories.id', 'categories.name')
            ->get();

        return view('dashboard', compact(
            'totalProduk', 'totalKategori', 'totalTransaksi',
            'labaHariIni', 'labaBulanIni', 'stokMenipis',
            'grafikHarian', 'grafikBulanan', 'grafikKategori'
        ));
    })->name('dashboard');

    // ── Profil & Password ──────────────────────
    Route::get('/profile', [AuthController::class, 'profile'])->name('profile');
    Route::post('/profile/update', [AuthController::class, 'updateProfile'])->name('profile.update');
    Route::post('/profile/password', [AuthController::class, 'updatePassword'])->name('profile.password');

    // ── Kategori ───────────────────────────────
    Route::resource('categories', CategoryController::class)->except(['show']);

    // ── Produk ─────────────────────────────────
    Route::resource('products', ProductController::class);
    Route::get('/products/{product}/qrcode', [ProductController::class, 'qrcode'])->name('products.qrcode');
    Route::get('/products/{product}/barcode', [ProductController::class, 'barcode'])->name('products.barcode');

    // ── Transaksi ──────────────────────────────
    Route::resource('transactions', TransactionController::class)->except(['edit', 'update']);
    Route::get('/api/product-by-code/{code}', [TransactionController::class, 'getProductByCode'])->name('api.product.by.code');

    // ── Laporan ────────────────────────────────
    Route::prefix('reports')->name('reports.')->group(function () {
        Route::get('/',             [ReportController::class, 'index'])       ->name('index');
        Route::get('/export-pdf',   [ReportController::class, 'exportPdf'])   ->name('export.pdf');
        Route::get('/export-excel', [ReportController::class, 'exportExcel']) ->name('export.excel');
    });

});