<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Toy;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class TransactionController extends Controller
{
    // User: Rent a toy
    public function rent(Request $request, Toy $toy)
    {
        // Check stock
        if ($toy->stok <= 0) {
            return back()->with('error', 'Maaf, stok mainan ini sedang habis.');
        }

        // Create transaction
        Transaction::create([
            'user_id' => Auth::id(),
            'toy_id' => $toy->id,
            'tanggal_sewa' => Carbon::now(),
            'status' => 'sewa',
        ]);

        // Decrement stock
        $toy->decrement('stok');

        return redirect()->route('user.history')->with('success', 'Berhasil menyewa mainan! Silakan ambil mainan di toko.');
    }

    // User: History
    public function history()
    {
        $transactions = Transaction::with('toy')
            ->where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();

        return view('transactions.history', compact('transactions'));
    }

    // Admin: List all transactions
    public function index()
    {
        $transactions = Transaction::with(['user', 'toy'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('transactions.index', compact('transactions'));
    }

    // Admin: Mark as returned (optional feature for completeness)
    public function returnToy(Transaction $transaction)
    {
        if ($transaction->status == 'kembali') {
            return back()->with('error', 'Mainan sudah dikembalikan.');
        }

        $transaction->update([
            'status' => 'kembali',
            'tanggal_kembali' => Carbon::now(),
        ]);

        // Increment stock back
        $transaction->toy->increment('stok');

        return back()->with('success', 'Mainan telah dikembalikan dan stok diperbarui.');
    }
}
