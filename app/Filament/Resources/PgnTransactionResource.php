<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PgnTransactionResource\Pages;
use App\Filament\Resources\PgnTransactionResource\RelationManagers;
use App\Models\PgnTransaction;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class PgnTransactionResource extends Resource
{
    protected static ?string $model = PgnTransaction::class;

    protected static ?string $navigationGroup = 'PPOB Transaction';
    protected static ?string $navigationIcon = 'gmdi-gas-meter';
    protected static ?string $navigationLabel = 'PGN';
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
                TextColumn::make('idPel'),
                TextColumn::make('refID')
                    ->searchable(),
                TextColumn::make('nama'),
                TextColumn::make('alamat'),
                TextColumn::make('periode'),
                TextColumn::make('standAwal'),
                TextColumn::make('standAkhir'),
                TextColumn::make('pemakaian'),
                TextColumn::make('ref'),
                TextColumn::make('tagihan')
                    ->formatStateUsing(fn($state) => 'Rp.' . number_format($state, 0, '', '.')),
                TextColumn::make('admin')
                    ->formatStateUsing(fn($state) => 'Rp.' . number_format($state, 0, '', '.')),
                TextColumn::make('totalTagihan')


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
            'index' => Pages\ListPgnTransactions::route('/'),
            // 'create' => Pages\CreatePgnTransaction::route('/create'),
            // 'edit' => Pages\EditPgnTransaction::route('/{record}/edit'),
        ];
    }
}
