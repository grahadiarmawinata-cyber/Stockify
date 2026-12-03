<?php

namespace App\Http\Controllers;

use App\Models\StockIn;
use App\Models\StockOut;

class TransactionHistoryController extends Controller
{
    public function index()
    {
        $stockIns = StockIn::with(['product', 'user'])
            ->get()
            ->map(function ($item) {
                $item->type = 'Barang Masuk';
                $item->sort_date = $item->transaction_date;

                return $item;
            });

        $stockOuts = StockOut::with(['product', 'user'])
            ->get()
            ->map(function ($item) {
                $item->type = 'Barang Keluar';
                $item->sort_date = $item->transaction_date;

                return $item;
            });

        $transactions = $stockIns
            ->concat($stockOuts)
            ->sortByDesc('sort_date')
            ->values();

        return view('transactions.history', compact('transactions'));
    }
}
