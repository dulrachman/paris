<?php

namespace App\Filament\Resources;

use Filament\Forms;
use Filament\Tables;
use Filament\Forms\Form;
use Filament\Tables\Table;
use App\Models\TopUpTransaction;
use Filament\Resources\Resource;
use Filament\Tables\Columns\TextColumn;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Resources\TopUpTransactionResource\Pages;
use App\Filament\Resources\TopUpTransactionResource\RelationManagers;

class TopUpTransactionResource extends Resource
{
    protected static ?string $model = TopUpTransaction::class;

    protected static ?string $navigationGroup = 'Transaksi Top Up';
    protected static ?string $navigationLabel = 'Saldo Digital';
    protected static ?string $navigationIcon = 'majestic-iphone-x-apps-line';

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
                TextColumn::make('idPel')
                    ->searchable(),
                TextColumn::make('user.name')
                    ->searchable(),
                TextColumn::make('ref'),
                TextColumn::make('trxID'),
                TextColumn::make('category'),
                TextColumn::make('productCode'),
                TextColumn::make('totalPrice')
                    ->formatStateUsing(fn(string $state): string => 'Rp ' . number_format($state, 0, ',', '.')),
                TextColumn::make('transaction_status')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'paid_but_failed' => 'warning',
                        'paid' => 'success',
                        'pending' => 'danger',
                    })
                    ->formatStateUsing(fn(string $state): string => match ($state) {
                        'paid_but_failed' => 'Lunas Namun Gagal',
                        'paid' => 'Lunas',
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
            'index' => Pages\ListTopUpTransactions::route('/'),
            // 'create' => Pages\CreateTopUpTransaction::route('/create'),
            // 'edit' => Pages\EditTopUpTransaction::route('/{record}/edit'),
        ];
    }
}
