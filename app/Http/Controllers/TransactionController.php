<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $query = Transaction::latest();

        if ($request->filled('from') && $request->filled('to')) {
            $query->whereBetween('transaction_date', [$request->from, $request->to]);
        }

        $transactions = $query->paginate(10)->withQueryString();
        return view('transactions.index', compact('transactions'));
    }

    public function create()
    {
        $products = Product::with('category')->where('stock', '>', 0)->get();
        return view('transactions.create', compact('products'));
    }

    // API: cari produk berdasarkan kode (untuk scan QR)
    public function getProductByCode($code)
    {
        $product = Product::with('category')->where('code', $code)->first();

        if (!$product) {
            return response()->json(['error' => 'Produk tidak ditemukan'], 404);
        }

        if ($product->stock <= 0) {
            return response()->json(['error' => 'Stok produk habis'], 400);
        }

        return response()->json([
            'id'         => $product->id,
            'name'       => $product->name,
            'code'       => $product->code,
            'sell_price' => $product->sell_price,
            'stock'      => $product->stock,
            'unit'       => $product->unit,
            'category'   => $product->category->name,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'items'              => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.qty'        => 'required|integer|min:1',
            'note'               => 'nullable|string',
        ]);

        DB::transaction(function () use ($request) {
            $totalAmount = 0;
            $totalModal  = 0;

            $transaction = Transaction::create([
                'invoice'          => 'INV-' . date('YmdHis'),
                'transaction_date' => now()->toDateString(),
                'total_amount'     => 0,
                'total_modal'      => 0,
                'profit'           => 0,
                'note'             => $request->note,
            ]);

            foreach ($request->items as $item) {
                $product  = Product::findOrFail($item['product_id']);
                $subtotal = $product->sell_price * $item['qty'];
                $modal    = $product->buy_price  * $item['qty'];

                TransactionDetail::create([
                    'transaction_id' => $transaction->id,
                    'product_id'     => $product->id,
                    'qty'            => $item['qty'],
                    'buy_price'      => $product->buy_price,
                    'sell_price'     => $product->sell_price,
                    'subtotal'       => $subtotal,
                ]);

                // Kurangi stok saat transaksi
                $product->decrement('stock', $item['qty']);

                $totalAmount += $subtotal;
                $totalModal  += $modal;
            }

            $transaction->update([
                'total_amount' => $totalAmount,
                'total_modal'  => $totalModal,
                'profit'       => $totalAmount - $totalModal,
            ]);
        });

        return redirect()->route('transactions.index')
            ->with('success', 'Transaksi berhasil disimpan!');
    }

    public function show(Transaction $transaction)
    {
        $transaction->load('details.product.category');
        return view('transactions.show', compact('transaction'));
    }

    public function destroy(Transaction $transaction)
    {
        // Hapus detail transaksi dan transaksi
        // STOK TIDAK dikembalikan — barang dianggap sudah terjual
        $transaction->details()->delete();
        $transaction->delete();

        return redirect()->route('transactions.index')
            ->with('success', 'Transaksi berhasil dihapus!');
    }
}