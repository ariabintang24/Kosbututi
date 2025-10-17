<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Support\Facades\Auth;
use Midtrans\Snap;

class OrderController extends Controller
{
    public function index()
    {
        $transactions = Transaction::with('room')
            ->where('user_id', Auth::id())
            ->orderByDesc('created_at')
            ->paginate(10);

        return view('orders.index', compact('transactions'));
    }

    public function show($id)
    {
        $transaction = Transaction::with(['room.facilities', 'room.room_images'])->findOrFail($id);

        if (Auth::id() !== $transaction->user_id) {
            abort(403);
        }

        return view('orders.show', compact('transaction'));
    }

    public function cancel(Transaction $transaction)
    {
        if ($transaction->user_id !== Auth::id() || $transaction->status !== 'pending') {
            abort(403);
        }

        $transaction->update([
            'status' => 'cancelled',
        ]);

        // Set kamar tersedia lagi
        $transaction->room->update([
            'is_available' => true,
        ]);

        return redirect()->route('orders.index')->with('success', 'Transaksi dibatalkan.');
    }

    public function pay(Transaction $transaction)
    {
        if ($transaction->user_id !== Auth::id() || $transaction->status !== 'pending') {
            abort(403);
        }

        // Buat Snap Token
        $midtransPayload = [
            'transaction_details' => [
                'order_id' => 'TX-' . $transaction->id . '-' . uniqid(),
                'gross_amount' => $transaction->total_amount,
            ],
            'customer_details' => [
                'first_name' => Auth::user()->name,
                'email' => Auth::user()->email,
                'phone' => Auth::user()->phone_number ?? 'N/A',
            ],
            'callbacks' => [
                'finish' => route('orders.index'), // redirect setelah pembayaran selesai
            ],
        ];

        $snapToken = Snap::getSnapToken($midtransPayload);

        // Redirect ke Snap
        return view('booking.payment', [
            'snapToken' => $snapToken,
            'transaction' => $transaction,
        ]);
    }
}
