<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ClientResource\Pages;
use App\Filament\Resources\ClientResource\RelationManagers;
use App\Models\Client;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ClientResource extends Resource
{
    protected static ?string $model = Client::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
protected static ?string $navigationGroup = 'Manajemen Studio';
protected static ?int $navigationSort = 2; // Urutan ke-2 (di bawah Project)
    public static function form(Form $form): Form
{
    return $form
        ->schema([
            Forms\Components\TextInput::make('name')
                ->label('Nama Klien')
                ->required(),
            
            Forms\Components\TextInput::make('phone')
                ->label('WhatsApp')
                ->tel()
                ->prefix('+62'), // Biar keren ada kode negara

            Forms\Components\TextInput::make('email')
                ->email()
                ->label('Email'),

            Forms\Components\Textarea::make('address')
                ->label('Alamat Lengkap')
                ->columnSpanFull(), // Agar lebar full
        ]);
}

    public static function table(Table $table): Table
{
    return $table
        ->columns([
            Tables\Columns\TextColumn::make('name')
                ->searchable()
                ->weight('bold'),
            
            Tables\Columns\TextColumn::make('phone')
                ->icon('heroicon-m-phone'),

            Tables\Columns\TextColumn::make('email')
                ->icon('heroicon-m-envelope'),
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
            'index' => Pages\ListClients::route('/'),
            'create' => Pages\CreateClient::route('/create'),
            'edit' => Pages\EditClient::route('/{record}/edit'),
        ];
    }
}
