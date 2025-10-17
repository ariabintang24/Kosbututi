<?php

namespace App\Filament\Widgets;

use App\Models\Room;
use App\Models\User;
use App\Models\Facility;
use App\Models\Transaction;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Card;

class Overview extends BaseWidget
{
    protected function getCards(): array
    {
        $totalKamar = Room::count();
        $kamarTersedia = Room::where('is_available', true)->count();
        $totalUser = User::count();
        $totalFasilitas = Facility::count();
        $totalPendapatan = Transaction::whereIn('status', ['completed', 'active'])->sum('total_amount');

        return [
            Card::make('Total Kamar', $totalKamar),
            Card::make('Kamar Tersedia', $kamarTersedia),
            Card::make('Total Customer', $totalUser),
            Card::make('Total Fasilitas', $totalFasilitas),
            Card::make('Total Pendapatan', 'Rp ' . number_format($totalPendapatan, 0, ',', '.')),
        ];
    }
}
