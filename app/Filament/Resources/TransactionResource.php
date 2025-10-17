<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TransactionResource\Pages;
use App\Filament\Resources\TransactionResource\RelationManagers;
use App\Models\Transaction;
use Filament\Forms;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use pxlrbt\FilamentExcel\Actions\Tables\ExportBulkAction;
use pxlrbt\FilamentExcel\Actions\Tables\ExportAction;
use pxlrbt\FilamentExcel\Exports\ExcelExport;


class TransactionResource extends Resource
{
    protected static ?string $model = Transaction::class;

    protected static ?string $navigationIcon = 'heroicon-o-currency-dollar';

    public static function getNavigationLabel(): string
    {
        return 'Data Transaksi';
    }

    public static function getPluralLabel(): string
    {
        return 'Data Transaksi';
    }

    public static function getModelLabel(): string
    {
        return 'Transaksi';
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                //
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('code')->label('Kode Transaksi')->searchable()->sortable(),
                TextColumn::make('user.name')->label('Pelanggan')->searchable(),
                TextColumn::make('room.name')->label('Kamar'),
                TextColumn::make('status')->badge()->sortable()->color(fn(string $state): string => match ($state) {
                    'cancelled' => 'danger', // merah
                    'pending' => 'warning',  // kuning
                    'active' => 'success',   // hijau
                    'completed' => 'info',   
                    default => 'secondary',
                }),
                TextColumn::make('total_amount')->money('IDR')->label('Total'),
                TextColumn::make('start_date')->date()->sortable(),
                TextColumn::make('duration')->label('Durasi (bln)'),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->options([
                        'active' => 'Aktif',
                        'completed' => 'Selesai',
                        'cancelled' => 'Dibatalkan',
                    ]),
                Filter::make('month')
                    ->label('Filter Bulan')
                    ->form([
                        DatePicker::make('start_month')
                            ->label('Pilih Bulan')
                            ->format('Y-m') // Input hanya bulan & tahun (mis. 2025-07)
                            ->displayFormat('F Y') // Ditampilkan dalam bentuk Juli 2025
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        if (empty($data['start_month'])) {
                            return $query; // saat clear, tampilkan semua
                        }

                        return $query
                            ->whereMonth('start_date', '=', date('m', strtotime($data['start_month'])))
                            ->whereYear('start_date', '=', date('Y', strtotime($data['start_month'])));
                    }),
            ])
            ->headerActions([
                ExportAction::make()
                    ->label('Export ke Excel')
                    ->exports([
                        ExcelExport::make()
                            ->fromTable()
                            ->withFilename('transaksi_export_' . now()->format('Y-m-d_H-i-s'))
                    ]),
            ])
            ->actions([
                Tables\Actions\Action::make('endRental')
                    ->label('Akhiri Masa Sewa')
                    ->requiresConfirmation()
                    ->visible(fn($record) => $record->status === 'active')
                    ->action(function (Transaction $record) {
                        $record->status = 'completed';
                        $record->save();

                        $record->room->update(['is_available' => true]);
                    }),
                Tables\Actions\Action::make('cancelTransaction')
                    ->label('Batalkan Transaksi')
                    ->requiresConfirmation()
                    ->color('danger')
                    ->icon('heroicon-o-x-circle')
                    ->visible(fn($record) => $record->status === 'pending')
                    ->action(function (Transaction $record) {
                        $record->status = 'cancelled';
                        $record->save();

                        // Jika perlu tandai kamar tersedia kembali
                        $record->room->update(['is_available' => true]);
                    }),
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                ExportBulkAction::make()
                    ->label('Export ke Excel')
                    ->exports([
                        ExcelExport::make()
                            ->fromTable()
                            ->withFilename('transaksi_export_' . now()->format('Y-m-d_H-i-s'))
                    ]),
                Tables\Actions\DeleteBulkAction::make(),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListTransactions::route('/'),
            'create' => Pages\CreateTransaction::route('/create'),
            'edit' => Pages\EditTransaction::route('/{record}/edit'),
        ];
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canEdit(Model $record): bool
    {
        return false;
    }

    public static function canDelete(Model $record): bool
    {
        return false;
    }
}
