<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Twilio\Rest\Client;         
use Carbon\Carbon;              

class PaymentController extends Controller
{
    public function handleReturn(Request $request)
    {
        $serverKey = config('services.midtrans.server_key');

        $signatureKey = hash(
            'sha512',
            $request->order_id .
                $request->status_code .
                $request->gross_amount .
                $serverKey
        );

        if ($signatureKey !== $request->signature_key) {
            Log::warning('Invalid signature Midtrans', $request->all());
            return response()->json(['message' => 'Invalid signature'], 403);
        }

        // Ambil ID transaksi dari order_id dengan aman (format: TX-{id}-{uniqid})
        $txId = null;
        if (preg_match('/^TX-(\d+)/', (string) $request->order_id, $m)) {
            $txId = (int) $m[1];
        }
        if (!$txId) {
            Log::error('Order ID format tidak valid pada handleReturn', ['order_id' => $request->order_id]);
            return response()->json(['message' => 'Order ID invalid'], 422);
        }

        $transaction = Transaction::with('room')->find($txId);

        if (!$transaction) {
            return response()->json(['message' => 'Transaksi tidak ditemukan'], 404);
        }

        $status = $request->transaction_status;

        if ($status === 'settlement') {
            $transaction->update(['status' => 'active']);
            $transaction->room->update(['is_available' => false]);

            // ✅ [ADD] Kirim WhatsApp (opsional di handleReturn; utama tetap di handleCallback)
            $this->sendWhatsAppNotification($transaction);
        } elseif (in_array($status, ['cancel', 'expire', 'deny'])) {
            $transaction->update(['status' => 'cancelled']);
            $transaction->room->update(['is_available' => true]);
        }

        Log::info("Status transaksi #{$transaction->id} diupdate menjadi: {$status}");

        return response()->json(['message' => 'Callback diterima']);
    }

    public function handleCallback(Request $request)
    {
        $serverKey = config('services.midtrans.server_key');

        $signatureKey = hash(
            'sha512',
            $request->order_id .
                $request->status_code .
                $request->gross_amount .
                $serverKey
        );

        if ($signatureKey !== $request->signature_key) {
            Log::warning('❌ Midtrans Callback: Signature mismatch', $request->all());
            return response()->json(['message' => 'Invalid signature'], 403);
        }

        // Ambil ID transaksi dari order_id dengan aman (format: TX-{id}-{uniqid})
        $txId = null;
        if (preg_match('/^TX-(\d+)/', (string) $request->order_id, $m)) {
            $txId = (int) $m[1];
        }
        if (!$txId) {
            Log::error('Order ID format tidak valid pada handleCallback', ['order_id' => $request->order_id]);
            return response()->json(['message' => 'Order ID invalid'], 422);
        }

        $transaction = Transaction::with('room')->find($txId);

        if (!$transaction) {
            Log::error('❌ Midtrans Callback: Transaction not found', ['order_id' => $request->order_id]);
            return response()->json(['message' => 'Transaction not found'], 404);
        }

        $status = $request->transaction_status;

        if ($status === 'settlement') {
            $transaction->update(['status' => 'active']);
            $transaction->room->update(['is_available' => false]);

            // ✅ [ADD] Kirim WhatsApp (utama di callback karena S2S dan paling andal)
            $this->sendWhatsAppNotification($transaction);
        } elseif (in_array($status, ['cancel', 'expire', 'deny'])) {
            $transaction->update(['status' => 'cancelled']);
            $transaction->room->update(['is_available' => true]);
        }

        Log::info("✅ Midtrans Callback: Transaction #{$transaction->id} updated to {$status}");

        return response()->json(['message' => 'Callback handled successfully']);
    }

    // ✅ [ADD] Helper kirim WhatsApp via Twilio
    // Ditaruh private di controller ini agar pemanggilannya simpel dan terenkapsulasi.
    private function sendWhatsAppNotification(Transaction $transaction): void
    {
        try {
            $sid   = config('services.twilio.sid');
            $token = config('services.twilio.token');
            $from  = config('services.twilio.whatsapp_from'); // contoh: 'whatsapp:+14155238886'

            // Pastikan relasi user & room tersedia
            $transaction->loadMissing(['user', 'room']);

            $toRaw = $transaction->user->phone_number ?? null;
            if (!$sid || !$token || !$from || !$toRaw) {
                Log::warning('Twilio WA not sent: missing config or user phone', compact('sid', 'token', 'from', 'toRaw'));
                return;
            }

            // Normalisasi nomor WhatsApp ke E.164 sederhana (Indonesia: +62)
            $digits = preg_replace('/\D+/', '', $toRaw);    // ambil digit saja
            if (strpos($digits, '62') !== 0) {
                $digits = ltrim($digits, '0');              // hapus 0 di depan
                $digits = '62' . $digits;                   // jadikan 62...
            }
            $to = 'whatsapp:+' . $digits;

            $client = new Client($sid, $token);

            $start  = Carbon::parse($transaction->start_date)->translatedFormat('d M Y');
            $end    = Carbon::parse($transaction->start_date)
                ->addMonths((int) $transaction->duration)
                ->subDay()
                ->translatedFormat('d M Y');
            $amount = number_format((int) $transaction->total_amount, 0, ',', '.');

            $text = "Pembayaran Berhasil ✅\n\n"
                . "Halo {$transaction->user->name},\n"
                . "Transaksi #{$transaction->code} untuk kamar *{$transaction->room->name}* telah *BERHASIL*.\n\n"
                . "📅 Periode sewa: {$start} s.d. {$end}\n"
                . "💳 Total: Rp {$amount}\n"
                . "🟢 Status: ACTIVE\n\n"
                . "Terima kasih. Selamat menempati kamar!";

            $client->messages->create($to, [
                'from' => $from,
                'body' => $text,
            ]);

            Log::info("Twilio WA sent to {$to} for transaction #{$transaction->id}");
        } catch (\Throwable $e) {
            Log::error('Twilio WA send failed', [
                'error' => $e->getMessage(),
                'transaction_id' => $transaction->id ?? null,
            ]);
        }
    }
}
