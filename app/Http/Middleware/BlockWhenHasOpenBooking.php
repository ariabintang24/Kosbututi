<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Transaction;

class BlockWhenHasOpenBooking
{
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::check()) {
            return $next($request);
        }

        // Hanya blokir saat submit; form tetap boleh dibuka
        if ($request->routeIs('booking.submit')) {
            $userId    = Auth::id();
            $hasPending = Transaction::where('user_id', $userId)->where('status', 'pending')->exists();
            $hasActive  = Transaction::where('user_id', $userId)->where('status', 'active')->exists();

            if ($hasPending || $hasActive) {
                $message = $hasPending
                    ? 'Booking tidak dapat dilakukan karena terdapat transaksi yang sedang menunggu pembayaran.'
                    : 'Booking tidak dapat dilakukan karena karena status booking masih aktif. Mohon tunggu hingga masa sewa berakhir, kemudian lakukan booking kembali';

                return back()->withInput()->with('error', $message);
            }
        }

        return $next($request);
    }
}
