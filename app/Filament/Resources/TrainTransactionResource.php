<?php

namespace App\Filament\Resources;

use Filament\Forms;
use Filament\Tables;
use Filament\Forms\Form;
use Filament\Tables\Table;
use App\Models\TrainTransaction;
use Filament\Resources\Resource;
use Filament\Tables\Columns\TextColumn;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Resources\TrainTransactionResource\Pages;
use App\Filament\Resources\TrainTransactionResource\RelationManagers;

class TrainTransactionResource extends Resource
{
    protected static ?string $model = TrainTransaction::class;


    protected static ?string $navigationGroup = 'Train';
    protected static ?string $navigationLabel = 'Train Ticket Transactions';
    protected static ?string $navigationIcon = 'fontisto-train-ticket';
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
                TextColumn::make('bookingcode')
                    ->label('Kode Booking')
                    ->copyable()
                    ->copyMessage('Kode Booking berhasil dicopy')
                    ->copyMessageDuration(1500)
                    ->searchable(),
                TextColumn::make('stationorigincode')
                    ->label('Kode Stasiun Asal')
                    ->searchable(),
                TextColumn::make('stationdestinationcode')
                    ->label('Kode Stasiun Tujuan')
                    ->searchable(),
                TextColumn::make('customername')
                    ->label('Nama Pemesan')
                    ->searchable(),
                TextColumn::make('customerphone')
                    ->label('Nomor Telepon Pemesan')
                    ->searchable(),
                TextColumn::make('customeremail')
                    ->label('Email Pemesan')
                    ->copyable()
                    ->copyMessage('Email berhasil dicopy')
                    ->copyMessageDuration(1500)
                    ->icon('heroicon-m-envelope')
                    ->searchable(),
                TextColumn::make('totalamount')
                    ->formatStateUsing(fn($state) => 'Rp.' . number_format($state, 0, '', '.') . ',-')
                    ->label('Total Harga')
                    ->searchable(),
                TextColumn::make('stasiun_origin_name')
                    ->label('Stasiun Asal')
                    ->searchable(),
                TextColumn::make('stasiun_dest_name')
                    ->label('Stasiun Tujuan')
                    ->searchable(),
                TextColumn::make('eticketpdf')
                    ->label('Tiket Tersimpan')
                    ->formatStateUsing(fn($state) => $state ? 'Tersimpan' : 'Tidak Tersimpan'),
                TextColumn::make('status')
                    ->label('Status Transaksi')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'pending' => 'info',
                        'belum_dibayar' => 'warning',
                        'lunas' => 'success',
                        'gagal' => 'danger',
                    }),
                TextColumn::make('created_at')
                    ->label('Tanggal Pemesanan')
                    ->dateTime()
                    ->searchable(),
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
            'index' => Pages\ListTrainTransactions::route('/'),
            // 'create' => Pages\CreateTrainTransaction::route('/create'),
            // 'edit' => Pages\EditTrainTransaction::route('/{record}/edit'),
        ];
    }
}
