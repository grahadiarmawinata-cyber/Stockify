<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockIn;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class StockInController extends Controller
{
    public function index()
    {
        $stockIns = StockIn::with(['product', 'user'])
            ->latest('transaction_date')
            ->paginate(10);

        return view('stock-ins.index', compact('stockIns'));
    }

    public function create()
    {
        $products = Product::orderBy('name')->get();

        return view('stock-ins.create', compact('products'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'quantity' => ['required', 'integer', 'min:1'],
            'reference_number' => ['nullable', 'string', 'max:100'],
            'transaction_date' => ['required', 'date'],
            'notes' => ['nullable', 'string'],
        ], [
            'product_id.required' => 'Produk wajib dipilih.',
            'product_id.exists' => 'Produk tidak ditemukan.',
            'quantity.required' => 'Jumlah barang wajib diisi.',
            'quantity.min' => 'Jumlah barang minimal 1.',
            'transaction_date.required' => 'Tanggal transaksi wajib diisi.',
        ]);

        DB::transaction(function () use ($validated) {
            $product = Product::whereKey($validated['product_id'])
                ->lockForUpdate()
                ->firstOrFail();

            StockIn::create([
                'product_id' => $product->id,
                'user_id' => Auth::id(),
                'quantity' => $validated['quantity'],
                'reference_number' => $validated['reference_number'] ?? null,
                'transaction_date' => $validated['transaction_date'],
                'notes' => $validated['notes'] ?? null,
            ]);

            $product->increment('stock', $validated['quantity']);
        });

        return redirect()->route('stock-ins.index')
            ->with('success', 'Transaksi barang masuk berhasil disimpan dan stok produk telah diperbarui.');
    }
}
