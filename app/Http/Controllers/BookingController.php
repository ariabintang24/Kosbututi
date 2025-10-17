<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Midtrans\Snap;

class BookingController extends Controller
{
    public function index()
    {
        $rooms = Room::with([
            'facilities',
            'transactions' => function ($query) {
                // butuh scope open() di model Transaction
                $query->open()->latest();
            },
        ])->paginate(9);

        return view('booking.index', compact('rooms'));
    }

    public function form(Room $room)
    {
        // ❗ Form TIDAK diblokir — user boleh melihat & mengisi
        $room->load('facilities', 'room_images');
        return view('booking.form', compact('room'));
    }

    public function submit(Request $request, Room $room)
    {
        $request->validate([
            'start_date' => 'required|date|after_or_equal:today',
            'duration'   => 'required|integer|min:1',
        ]);

        // ✅ Pesan spesifik: bedakan PENDING vs ACTIVE
        $userId     = Auth::id();
        $hasPending = Transaction::where('user_id', $userId)->where('status', 'pending')->exists();
        $hasActive  = Transaction::where('user_id', $userId)->where('status', 'active')->exists();

        if ($hasPending || $hasActive) {
            $msg = $hasPending
                ? 'Booking tidak dapat dilakukan karena terdapat transaksi yang sedang menunggu pembayaran.'
                : 'Booking tidak dapat dilakukan karena karena status booking masih aktif. Mohon tunggu hingga masa sewa berakhir, kemudian lakukan booking kembali.';

            return back()->withInput()->with('error', $msg);
        }

        // ❌ Kamar tidak tersedia
        if (!$room->is_available) {
            return back()
                ->withInput()
                ->with('error', 'Kamar tidak tersedia.');
        }

        // ❌ (Opsional) Cegah double-book kamar yang sama juga + pesan spesifik
        $existingSameRoom = Transaction::where('user_id', $userId)
            ->where('room_id', $room->id)
            ->whereIn('status', ['pending', 'active'])
            ->first();

        if ($existingSameRoom) {
            $msg = $existingSameRoom->status === 'pending'
                ? 'Booking tidak dapat dilakukan karena terdapat transaksi yang sedang menunggu pembayaran.'
                : 'Booking tidak dapat dilakukan karena karena status booking masih aktif. Mohon tunggu hingga masa sewa berakhir, kemudian lakukan booking kembali.';
            return back()->withInput()->with('error', $msg);
        }

        // 💰 Hitung total
        $amount = $room->price_per_month * (int) $request->duration;

        // 🔑 Buat kode transaksi
        $code = 'TRX-' . date('Ymd') . '-' . strtoupper(uniqid());

        // 📝 Simpan transaksi (status awal: pending)
        $transaction = Transaction::create([
            'code'         => $code,
            'user_id'      => $userId,
            'room_id'      => $room->id,
            'start_date'   => $request->start_date,
            'duration'     => $request->duration,
            'total_amount' => $amount,
            'status'       => 'pending',
        ]);

        // 🧾 Payload Snap
        $midtransPayload = [
            'transaction_details' => [
                'order_id'     => 'TX-' . $transaction->id . '-' . uniqid(),
                'gross_amount' => $amount,
            ],
            'customer_details' => [
                'first_name' => Auth::user()->name,
                'email'      => Auth::user()->email,
                'phone'      => Auth::user()->phone_number ?? 'N/A',
            ],
            'callbacks' => [
                // setelah selesai bayar, arahkan ke halaman order/history
                'finish' => route('orders.index'),
            ],
        ];

        // 🎫 Ambil Snap Token
        $snapToken = Snap::getSnapToken($midtransPayload);

        // ➜ Tampilkan halaman pembayaran (Snap akan dipanggil di view)
        return view('booking.payment', [
            'snapToken'   => $snapToken,
            'transaction' => $transaction,
        ]);
    }
}
