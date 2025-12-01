<?php

namespace App\Filament\Resources;

use Filament\Forms;
use Filament\Tables;
use Filament\Forms\Form;
use App\Models\PlnPrepaid;
use Filament\Tables\Table;
use Filament\Resources\Resource;
use Filament\Tables\Columns\TextColumn;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Resources\PlnPrepaidResource\Pages;
use App\Filament\Resources\PlnPrepaidResource\RelationManagers;

class PlnPrepaidResource extends Resource
{
    protected static ?string $model = PlnPrepaid::class;

    protected static ?string $navigationIcon = 'hugeicons-electric-tower-02';
    protected static ?string $navigationGroup = 'Transaksi PLN';
    protected static ?string $navigationLabel = 'PLN Pra Bayar';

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
                TextColumn::make('ref_id')
                ->searchable(),
                TextColumn::make('subscriber_id'),
                TextColumn::make('nama'),
                TextColumn::make('msn'),
                TextColumn::make('tarif'),
                TextColumn::make('daya'),
                TextColumn::make('admin'),
                TextColumn::make('power_purchase_unsold'),
                TextColumn::make('product_code'),
                TextColumn::make('power_purchase_denomination'),
                TextColumn::make('token_number'),
                TextColumn::make('total_tagihan')
                    ->formatStateUsing(fn($state) => 'Rp.' . number_format($state, 0, '', '.')),
                TextColumn::make('transaction_status')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'paid_but_failed' => 'warning',
                        'paid' => 'success',
                        'pending' => 'danger',
                    })
                    ->formatStateUsing(fn(string $state): string => match ($state) {
                        'paid' => 'Lunas',
                        'paid_but_failed' => 'Lunas & Gagal',
                        'pending' => 'Belum Dibayar',
                    }),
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
            'index' => Pages\ListPlnPrepaids::route('/'),
            // 'create' => Pages\CreatePlnPrepaid::route('/create'),
            // 'edit' => Pages\EditPlnPrepaid::route('/{record}/edit'),
        ];
    }
}
