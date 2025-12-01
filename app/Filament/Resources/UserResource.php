<?php

namespace App\Filament\Resources;

use Filament\Forms;
use App\Models\User;
use Filament\Tables;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Filament\Resources\Resource;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Group;
use Filament\Forms\Components\Section;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\TextInput;
use Filament\Tables\Columns\ImageColumn;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Illuminate\Database\Eloquent\Builder;
use App\Filament\Resources\UserResource\Pages;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Resources\UserResource\RelationManagers;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static ?string $navigationIcon = 'heroicon-o-users';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Grid::make(3) // grid dengan 3 kolom
                    ->schema([
                        Section::make('Masukkan data pengguna')
                            ->description('Silahkan isi data pengguna di bawah ini untuk membuat pengguna baru')
                            ->schema([
                                TextInput::make('name'),
                                TextInput::make('email'),
                                TextInput::make('nohp'),
                                DatePicker::make('tanggal_lahir'),
                                TextInput::make('password')
                                    ->visibleOn('create')
                                    ->password()
                                    ->columnSpan(2),
                            ])
                            ->columnSpan(2)->columns(2),

                        Section::make('Masukkan Profil Pengguna')
                            ->schema([
                                FileUpload::make('profile_picture')
                                    ->required()
                                    ->disk('public_path')
                                    ->directory('img/profile/')
                                    ->image()
                                    ->imageEditor()
                                    ->panelAspectRatio('1:1')
                                    ->imagePreviewHeight('auto')
                                    ->extraAttributes([
                                        'class' => 'h-full w-full object-cover'
                                    ]),
                            ])
                            ->columnSpan(1)
                    ])
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(
                fn($query) =>
                $query->where('role_id', '!=', 2)
            )
            ->columns([
                TextColumn::make('name'),
                TextColumn::make('email'),
                TextColumn::make('role_id'),
                TextColumn::make('nohp'),
                TextColumn::make('tanggal_lahir'),

                TextColumn::make('email_verified_at')
                    ->getStateUsing(fn($record) => $record->email_verified_at == null ? 'Belum Diverifikasi' : 'Terverifikasi')
                    ->label('Email DiVerifikasi')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'Belum Diverifikasi' => 'danger',
                        'Terverifikasi' => 'success',
                    }),
                ImageColumn::make('profile_picture')
                    ->getStateUsing(fn($record) => asset($record->profile_picture))
                    ->label('Foto')
                    ->width(100)
                    ->height(100),
            ])
            ->filters([
                //
            ])
            ->actions([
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
            'index' => Pages\ListUsers::route('/'),
            'create' => Pages\CreateUser::route('/create'),
            'edit' => Pages\EditUser::route('/{record}/edit'),
        ];
    }
}
