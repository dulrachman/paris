<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PbbTransactionResource\Pages;
use App\Filament\Resources\PbbTransactionResource\RelationManagers;
use App\Models\PbbTransaction;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class PbbTransactionResource extends Resource
{
    protected static ?string $model = PbbTransaction::class;

    protected static ?string $navigationIcon = 'heroicon-o-home';
    protected static ?string $navigationGroup = 'PPOB Transaction';
    protected static ?string $navigationLabel = 'PBB ';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')->label('ID')->searchable(),
                TextColumn::make('user.name')->label('User')->searchable()->sortable(),
                TextColumn::make('ref_id')->label('Ref ID')->searchable()->sortable(),
                TextColumn::make('id_pel')->label('ID Pelanggan')->searchable()->sortable(),
                TextColumn::make('nop')->label('NOP')->searchable()->sortable(),
                TextColumn::make('tahun_pajak')->label('Tahun Pajak')->searchable()->sortable(),
                TextColumn::make('nama')->label('Nama')->searchable()->sortable(),
                TextColumn::make('lokasi_op')->label('Lokasi OP')->searchable()->sortable(),
                TextColumn::make('jumlah_tagihan')->label('Jumlah Tagihan')->searchable()->sortable(),
                TextColumn::make('product_code')->label('Product Code')->searchable()->sortable(),
                TextColumn::make('total_price')->label('Total Price')
                ->formatStateUsing(fn($state) => 'Rp.' . number_format($state, 0, '', '.'))
                ->sortable(),
                TextColumn::make('transaction_status')->label('Status')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'paid_but_failed' => 'warning',
                        'paid' => 'success',
                        'pending' => 'danger',
                    })
                    ->formatStateUsing(fn(string $state): string => match ($state) {
                        'paid_but_failed' => 'Lunas & Gagal',
                        'paid' => 'Lunas',
                        'pending' => 'Belum Dibayar',
                        default => $state,
                    })
                    ->sortable(),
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
            'index' => Pages\ListPbbTransactions::route('/'),
            // 'create' => Pages\CreatePbbTransaction::route('/create'),
            // 'edit' => Pages\EditPbbTransaction::route('/{record}/edit'),
        ];
    }
}
