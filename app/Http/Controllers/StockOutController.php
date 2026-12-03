<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockOut;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class StockOutController extends Controller
{
    public function index()
    {
        $stockOuts = StockOut::with(['product', 'user'])
            ->latest('transaction_date')
            ->paginate(10);

        return view('stock-outs.index', compact('stockOuts'));
    }

    public function create()
    {
        $products = Product::orderBy('name')->get();

        return view('stock-outs.create', compact('products'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'quantity' => ['required', 'integer', 'min:1'],
            'recipient' => ['nullable', 'string', 'max:255'],
            'transaction_date' => ['required', 'date'],
            'notes' => ['nullable', 'string'],
        ]);

        DB::transaction(function () use ($validated) {
            $product = Product::whereKey($validated['product_id'])
                ->lockForUpdate()
                ->firstOrFail();

            if ($product->stock < $validated['quantity']) {
                throw ValidationException::withMessages([
                    'quantity' => 'Stok tidak mencukupi. Stok tersedia: ' . $product->stock,
                ]);
            }

            StockOut::create([
                'product_id' => $product->id,
                'user_id' => Auth::id(),
                'quantity' => $validated['quantity'],
                'recipient' => $validated['recipient'] ?? null,
                'transaction_date' => $validated['transaction_date'],
                'notes' => $validated['notes'] ?? null,
            ]);

            $product->decrement('stock', $validated['quantity']);
        });

        return redirect()->route('stock-outs.index')
            ->with('success', 'Transaksi barang keluar berhasil disimpan dan stok produk telah diperbarui.');
    }
}
