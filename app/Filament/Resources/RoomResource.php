<?php

namespace App\Filament\Resources;

use App\Filament\Resources\RoomResource\Pages;
use App\Filament\Resources\RoomResource\RelationManagers;
use App\Models\Room;
use Filament\Forms;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class RoomResource extends Resource
{
    protected static ?string $model = Room::class;

    protected static ?string $navigationIcon = 'heroicon-o-home-modern';

    public static function getNavigationLabel(): string
    {
        return 'Data Kamar';
    }

    public static function getPluralLabel(): string
    {
        return 'Data Kamar';
    }

    public static function getModelLabel(): string
    {
        return 'Kamar';
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Informasi Kamar')
                    ->schema([
                        TextInput::make('name')->label('Nama Kamar')->required(),
                        TextInput::make('number')->label('Nomor Kamar')->required(),
                        TextInput::make('square_feet')->label('Luas (m2)')->numeric()->minValue(0)->required(),
                        TextInput::make('price_per_month')->label('Harga per Bulan')->numeric()->prefix('Rp')->required(),
                        Toggle::make('is_available')->label('Tersedia')->default(true),
                        FileUpload::make('thumbnail')->disk('public')->image()->directory('rooms/thumbnails')->visibility('public') ->required(),
                    ])->columns(2),

                Section::make('Fasilitas')
                    ->schema([
                        CheckboxList::make('facilities')
                            ->relationship('facilities', 'name')
                            ->columns(2)
                            ->label('Pilih Fasilitas')
                    ]),

                Section::make('Foto Tambahan')
                    ->schema([
                        Repeater::make('room_images')
                            ->relationship()
                            ->schema([
                                FileUpload::make('image')
                                    ->disk('public')
                                    ->image()
                                    ->directory('rooms/images')
                                    ->visibility('public')
                                    ->required(),
                            ])
                            ->columns(1)
                            ->label('Upload Foto Tambahan')
                            ->createItemButtonLabel('Tambah Foto')
                    ])
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->searchable()->sortable(),
                TextColumn::make('number')->sortable(),
                TextColumn::make('price_per_month')->money('IDR')->sortable(),
                IconColumn::make('is_available')->boolean()->label('Tersedia'),
                TextColumn::make('facilities.name')->label('Fasilitas')->limitList(2)->bulleted(),
            ])
            ->filters([
                Filter::make('is_available')
                    ->query(fn($query) => $query->where('is_available', true))
                    ->label('Tersedia'),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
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
            'index' => Pages\ListRooms::route('/'),
            'create' => Pages\CreateRoom::route('/create'),
            'edit' => Pages\EditRoom::route('/{record}/edit'),
        ];
    }
}
