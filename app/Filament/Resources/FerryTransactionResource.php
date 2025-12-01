<?php

namespace App\Filament\Resources;

use App\Filament\Resources\FerryTransactionResource\Pages;
use App\Filament\Resources\FerryTransactionResource\RelationManagers;
use App\Models\FerryTransaction;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class FerryTransactionResource extends Resource
{
    protected static ?string $model = FerryTransaction::class;

    protected static ?string $navigationIcon = 'maki-ferry';
    protected static ?string $navigationGroup = 'Tiket Kapal';
    protected static ?string $navigationLabel = 'Batam Fast Ferry';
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
                TextColumn::make('contact_name'),
                TextColumn::make('contact_email'),
                TextColumn::make('contact_phone'),
                TextColumn::make('cabin_class'),
                TextColumn::make('depart_date'),
                TextColumn::make('return_date'),
                TextColumn::make('depart_port_origin_name'),
                TextColumn::make('depart_port_destination_name'),
                TextColumn::make('return_port_origin_name'),
                TextColumn::make('return_port_destination_name'),
                TextColumn::make('country_origin'),
                TextColumn::make('adult_qty'),
                TextColumn::make('child_qty'),
                TextColumn::make('infant_qty'),
                TextColumn::make('total_price')
                    ->formatStateUsing(fn($state) => 'Rp.' . number_format($state, 0, '', '.')),
                TextColumn::make('diskon'),
                TextColumn::make('normal_price')
                    ->formatStateUsing(fn($state) => 'Rp.' . number_format($state, 0, '', '.')),
                TextColumn::make('reserve_booking_id')
                    ->searchable()
                    ->copyable(),
                TextColumn::make('total_price')
                    ->formatStateUsing(fn($state) => 'Rp.' . number_format($state, 0, '', '.')),
                TextColumn::make('status_transaction')
                ->badge()
                ->color(fn (string $state): string => match($state) {
                    'paid' => 'success',
                    'paid_but_failed' => 'warning',
                    'pending' => 'danger',
                })
                ->formatStateUsing(fn (string $state): string => match($state) {
                    'paid' => 'Lunas',
                    'paid_but_failed' => 'Lunas & Gagal',
                    'pending' => 'Belum Dibayar',
                })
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
            'index' => Pages\ListFerryTransactions::route('/'),
            // 'create' => Pages\CreateFerryTransaction::route('/create'),
            // 'edit' => Pages\EditFerryTransaction::route('/{record}/edit'),
        ];
    }
}
