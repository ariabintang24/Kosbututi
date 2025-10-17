<?php

namespace App\Filament\Resources\RoomResource\Pages;

use App\Filament\Resources\RoomResource;
use Filament\Resources\Pages\CreateRecord;

class CreateRoom extends CreateRecord
{
    protected static string $resource = RoomResource::class;

    // Ubah judul halaman (heading H1)
    public function getHeading(): string
    {
        return 'Tambah Kamar';
    }

    // Title di tab browser (biasanya ikut heading)
    public function getTitle(): string
    {
        return $this->getHeading();
    }

    // Ubah breadcrumb terakhir
    public function getBreadcrumb(): string
    {
        return 'Tambah';
    }

    protected function getFormActions(): array
    {
        return [
            $this->getCreateFormAction()->label('Simpan'),
            $this->getCancelFormAction()->label('Batal'),
        ];
    }
}
