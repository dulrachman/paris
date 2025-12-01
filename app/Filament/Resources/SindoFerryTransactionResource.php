<?php

namespace App\Filament\Resources;

use Filament\Forms;
use Filament\Tables;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Faker\Provider\ar_EG\Text;
use Filament\Resources\Resource;
use App\Models\SindoFerryTransaction;
use Filament\Tables\Columns\TextColumn;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Resources\SindoFerryTransactionResource\Pages;
use App\Filament\Resources\SindoFerryTransactionResource\RelationManagers;

class SindoFerryTransactionResource extends Resource
{
    protected static ?string $model = SindoFerryTransaction::class;

    protected static ?string $navigationIcon = 'mdi-ferry';
    protected static ?string $navigationGroup = 'Tiket Kapal';
    protected static ?string $navigationLabel = 'Sindo Ferry';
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
                TextColumn::make('booking_code')
                ->searchable(),
                TextColumn::make('name'),
                TextColumn::make('is_return_trip'),
                TextColumn::make('departure_date'),
                TextColumn::make('departure_code'),
                TextColumn::make('return_code'),
                TextColumn::make('nama_pemesan_tiket'),
                TextColumn::make('dewasa'),
                TextColumn::make('anak'),
                TextColumn::make('balita'),
                TextColumn::make('total_price'),
                TextColumn::make('transaction_status')
                ->badge()
                ->color(fn (string $state): string => match($state) {
                    'paid' => 'success',
                    'paid_but_failed' => 'warning',
                    'pending' => 'danger',
                    default => 'primary',
                })
                ->formatStateUsing(fn (string $state): string => match($state) {
                    'paid' => 'Lunas',
                    'paid_but_failed' => 'Lunas & Gagal',
                    'pending' => 'Belum Dibayar',
                }),
                TextColumn::make('gate_open'),
                TextColumn::make('gate_close'),
            ])
            ->filters([
                //
            ])
            ->actions([
                // Tables\Actions\EditAction::make(),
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
            'index' => Pages\ListSindoFerryTransactions::route('/'),
            // 'create' => Pages\CreateSindoFerryTransaction::route('/create'),
            // 'edit' => Pages\EditSindoFerryTransaction::route('/{record}/edit'),
        ];
    }
}
