<?php

namespace App\Filament\Resources;

use Filament\Forms;
use Filament\Tables;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Filament\Resources\Resource;
use App\Models\FlightTransaction;
use Filament\Forms\Components\Section;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DatePicker;
use Illuminate\Database\Eloquent\Builder;
use Filament\Infolists\Components\TextEntry;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Resources\FlightTransactionResource\Pages;
use App\Filament\Resources\FlightTransactionResource\RelationManagers;
use App\Filament\Resources\FlightTransactionResource\RelationManagers\PassengersRelationManager;

class FlightTransactionResource extends Resource
{
    protected static ?string $model = FlightTransaction::class;


    protected static ?string $navigationGroup = 'Flight';
    protected static ?string $navigationLabel = 'Flight Ticket Transactions';
    protected static ?string $navigationIcon = 'carbon-flight-roster';
    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Form Data Penerbangan')
                    ->description()
                    ->schema([
                        TextInput::make('booking_code')
                            ->readOnly(),
                        TextInput::make('buyer_phone')
                            ->readOnly()
                            ->numeric(),
                        TextInput::make('buyer_email')
                            ->readOnly()
                            ->email(),
                        TextInput::make('buyer_name')
                            ->readOnly(),
                        TextInput::make('origin_name')
                            ->readOnly(),
                        TextInput::make('departure_date')
                            ->readOnly(),
                        TextInput::make('destination_name')
                            ->readOnly(),
                        TextInput::make('price')
                            ->readOnly(),

                    ])->columns(2)
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id'),
                TextColumn::make('user.name')->searchable(),
                TextColumn::make('booking_code')
                    ->label('Kode Booking')
                    ->copyable()
                    ->copyMessage('Kode Booking berhasil dicopy')
                    ->copyMessageDuration(1500)
                    ->searchable(),
                TextColumn::make('buyer_name')
                    ->label('Nama Pemesan')
                    ->searchable(),
                TextColumn::make('buyer_email')
                    ->label('Email Pemesan')
                    ->icon('heroicon-m-envelope')
                    ->copyable()
                    ->copyMessage('Email berhasil dicopy')
                    ->copyMessageDuration(1500)
                    ->searchable(),
                TextColumn::make('buyer_phone')
                    ->label('Nomor Telepon Pemesan')
                    ->searchable(),
                TextColumn::make('origin_name')
                    ->label('Bandara Asal')
                    ->searchable(),
                TextColumn::make('destination_name')
                    ->label('Bandara Tujuan')
                    ->searchable(),
                TextColumn::make('price')
                    ->formatStateUsing(fn($state) => 'Rp.' . number_format($state, 0, '', '.') . ',-')
                    ->label('Total Harga'),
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
                Tables\Actions\ViewAction::make()
                    ->infolist([
                        // field-field transaksi
                        TextEntry::make('booking_code')->label('Kode Booking')
                            ->copyable(),
                        TextEntry::make('buyer_name')->label('Nama Pemesan'),

                        // tampilkan relasi passengers di dalam modal
                        \Filament\Infolists\Components\RepeatableEntry::make('passengers')
                            ->schema([
                                TextEntry::make('first_name')->label('Nama Depan'),
                                TextEntry::make('last_name')->label('Nama Belakang'),
                                TextEntry::make('passport_number')->label('Nomor Paspor'),
                                TextEntry::make('date_of_birth')->label('Tanggal Lahir'),
                            ])
                            ->label('Penumpang'),
                    ])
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
            PassengersRelationManager::class
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListFlightTransactions::route('/'),
            // 'create' => Pages\CreateFlightTransaction::route('/create'),
            // 'edit' => Pages\EditFlightTransaction::route('/{record}/edit'),
        ];
    }
}
