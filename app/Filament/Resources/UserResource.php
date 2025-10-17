<?php

namespace App\Filament\Resources;

use App\Filament\Resources\UserResource\Pages;
use App\Filament\Resources\UserResource\RelationManagers;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static ?string $navigationIcon = 'heroicon-o-users';

    public static function getNavigationLabel(): string
    {
        return 'Data Customer';
    }

    public static function getPluralLabel(): string
    {
        return 'Data Customer';
    }

    public static function getModelLabel(): string
    {
        return 'Customer';
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->whereNotNull('phone_number')
            ->where('phone_number', '!=', '')
            ->whereNotNull('address')
            ->where('address', '!=', '')
            ->whereIn('gender', ['male', 'female'])
            ->whereIn('marital_status', ['single', 'married']);
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('name')->label('Nama')->disabled(),
                Forms\Components\TextInput::make('email')->disabled(),
                Forms\Components\TextInput::make('phone_number')->label('No HP')->disabled(),
                Forms\Components\Textarea::make('address')->label('Alamat')->disabled(),
                Forms\Components\TextInput::make('gender')->disabled(),
                Forms\Components\TextInput::make('marital_status')->label('Status Nikah')->disabled(),
                Forms\Components\Toggle::make('is_active')->label('Aktif')->disabled(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->label('Nama')->searchable()->sortable(),
                TextColumn::make('email')->sortable(),
                TextColumn::make('phone_number')->label('No HP'),
                TextColumn::make('address')
                    ->label('Alamat')
                    ->limit(30)
                    ->wrap(),
                TextColumn::make('gender')->badge()->sortable(),
                TextColumn::make('marital_status')->label('Status Nikah')->sortable(),
                IconColumn::make('is_active')
                    ->label('Aktif')
                    ->boolean()
                    ->sortable(),

            ])
            ->filters([
                Filter::make('is_active')
                    ->query(fn($query) => $query->where('is_active', true))
                    ->label('Aktif Saja'),
                SelectFilter::make('gender')
                    ->options([
                        'male' => 'Laki-laki',
                        'female' => 'Perempuan',
                    ]),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\Action::make('toggleStatus')
                    ->label(fn($record) => $record->is_active ? 'Nonaktifkan' : 'Aktifkan')
                    ->requiresConfirmation()
                    ->icon(fn($record) => $record->is_active ? 'heroicon-o-user-minus' : 'heroicon-o-user-plus')
                    ->color(fn($record) => $record->is_active ? 'danger' : 'success')
                    ->action(function (User $record) {
                        $record->update(['is_active' => !$record->is_active]);
                    }),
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
            'index' => Pages\ListUsers::route('/'),
            'create' => Pages\CreateUser::route('/create'),
            'edit' => Pages\EditUser::route('/{record}/edit'),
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
