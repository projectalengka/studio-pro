<?php

namespace App\Filament\Resources;

use App\Filament\Resources\DesignCategoryResource\Pages;
use App\Filament\Resources\DesignCategoryResource\RelationManagers;
use App\Models\DesignCategory;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class DesignCategoryResource extends Resource
{
    protected static ?string $model = DesignCategory::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
protected static ?string $navigationGroup = 'Manajemen Studio';
protected static ?int $navigationSort = 3;
    public static function form(Form $form): Form
{
    return $form
        ->schema([
            Forms\Components\TextInput::make('name')
                ->label('Nama Kategori')
                ->placeholder('Contoh: UI/UX Design')
                ->required()
                ->unique(ignoreRecord: true), // Gak boleh ada nama kembar
        ]);
}

   public static function table(Table $table): Table
{
    return $table
        ->columns([
            Tables\Columns\TextColumn::make('name')
                ->label('Kategori')
                ->searchable()
                ->sortable()
                ->weight('bold'),
        ])
        ->actions([
            Tables\Actions\EditAction::make(),
            Tables\Actions\DeleteAction::make(),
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
            'index' => Pages\ListDesignCategories::route('/'),
            'create' => Pages\CreateDesignCategory::route('/create'),
            'edit' => Pages\EditDesignCategory::route('/{record}/edit'),
        ];
    }
}
