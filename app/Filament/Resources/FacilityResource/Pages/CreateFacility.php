<?php

namespace App\Filament\Resources\FacilityResource\Pages;

use App\Filament\Resources\FacilityResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateFacility extends CreateRecord
{
    protected static string $resource = FacilityResource::class;

    // H1 di dalam halaman
    public function getHeading(): string
    {
        return 'Tambah Fasilitas';
    }

    // Title di tab browser (biasanya ikut heading)
    public function getTitle(): string
    {
        return $this->getHeading();
    }

    // Breadcrumb terakhir
    public function getBreadcrumb(): string
    {
        return 'Tambah';
    }

    // (Opsional) Ubah label tombol di form create
    protected function getFormActions(): array
    {
        return [
            $this->getCreateFormAction()->label('Simpan'),
            $this->getCancelFormAction()->label('Batal'),
        ];
    }
}


