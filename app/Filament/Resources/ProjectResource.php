<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProjectResource\Pages;
use App\Filament\Resources\ProjectResource\RelationManagers;
use App\Models\Project;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Pelmered\FilamentMoneyField\Forms\Components\MoneyEntry;
class ProjectResource extends Resource
{
    protected static ?string $model = Project::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
protected static ?string $navigationGroup = 'Manajemen Studio';
protected static ?int $navigationSort = 1; // Urutan ke-1
   public static function form(Form $form): Form
{
    return $form
        ->schema([
            // Input Nama Project
            Forms\Components\TextInput::make('title')
                ->required()
                ->label('Nama Project'),
            
            // Input Nama Klien
            // GANTI TextInput::make('client_name') DENGAN INI:
Forms\Components\Toggle::make('is_published')
    ->label('Tampilkan di Portfolio Web')
    ->onColor('success')
    ->offColor('danger')
    ->default(false),
Forms\Components\Select::make('client_name')
    ->label('Klien')
    ->searchable()
    ->preload()
    // Ambil data dari tabel clients, kolom 'name'
    ->options(\App\Models\Client::all()->pluck('name', 'name')) 
    // Fitur Tambahan: Tombol "+" untuk tambah klien baru langsung di sini
    ->createOptionForm([
        Forms\Components\TextInput::make('name')->required()->label('Nama'),
        Forms\Components\TextInput::make('phone')->label('WhatsApp'),
    ])
    ->createOptionUsing(function (array $data) {
        // Simpan ke database Client
        $client = \App\Models\Client::create($data);
        return $client->name; // Kembalikan nama untuk disimpan di project
    })
    ->required(),
    
// INPUT NO HP (Otomatis terisi jika pilih klien)
Forms\Components\TextInput::make('client_phone')
    ->label('Nomor WA (Auto)')
    // Logic: Saat user memilih 'client_name', cari no hp-nya
    ->disabled(), 
    // (Opsional: Kalau mau fitur auto-fill no hp agak panjang kodenya, 
    // untuk sekarang kita biarkan manual atau ambil dari database klien saat invoice dicetak)

            // Pilihan Kategori
           // --- GANTI DROPDOWN KATEGORI LAMA DENGAN INI ---

Forms\Components\Select::make('category')
    ->label('Kategori Desain')
    ->searchable()
    ->preload()
    // Ambil data dari tabel design_categories
    ->options(\App\Models\DesignCategory::all()->pluck('name', 'name'))
    
    // Fitur Plus (+): Tambah kategori baru langsung di sini
    ->createOptionForm([
        Forms\Components\TextInput::make('name')
            ->required()
            ->label('Nama Kategori Baru'),
    ])
    ->createOptionUsing(function (array $data) {
        return \App\Models\DesignCategory::create($data)->name;
    })
    ->required(),

// ----------------------------------------------

            // Pilihan Status (Ada Warnanya!)
            Forms\Components\Select::make('status')
                ->options([
                    'todo' => 'Baru Masuk',
                    'inprogress' => 'Sedang Dikerjakan',
                    'done' => 'Selesai',
                ])
                ->default('todo'),

            // Input Harga
            Forms\Components\TextInput::make('price')
                ->numeric()
                ->prefix('Rp')
                ->label('Harga Project'),

            // Tanggal Deadline
            Forms\Components\DatePicker::make('deadline')
                ->required(),

            // Upload File (Otomatis!)
            Forms\Components\FileUpload::make('brief_file')
                ->directory('briefs') // Folder penyimpan
                ->downloadable(),
        ]);
}

    public static function table(Table $table): Table
{
    return $table
        ->columns([
            // Kolom Nama Project (Bisa di-search)
            Tables\Columns\TextColumn::make('title')
                ->searchable()
                ->sortable()
                ->weight('bold'),
Tables\Columns\IconColumn::make('is_published')
    ->label('Public')
    ->boolean(),
            // Kolom Klien
            Tables\Columns\TextColumn::make('client_name')
                ->searchable(),

            // Kolom Kategori (Badge warna-warni)
            Tables\Columns\TextColumn::make('category')
                ->badge()
                ->color('info'),

            // Kolom Harga (Format Rupiah Otomatis)
            Tables\Columns\TextColumn::make('price')
                ->money('IDR')
                ->sortable(),

            // Kolom Status (Badge Status)
            Tables\Columns\TextColumn::make('status')
                ->badge()
                ->color(fn (string $state): string => match ($state) {
                    'todo' => 'gray',
                    'inprogress' => 'warning',
                    'done' => 'success',
                }),

            // Kolom Deadline
            Tables\Columns\TextColumn::make('deadline')
                ->date('d M Y')
                ->sortable(),
                
        ])
         
       ->filters([
    // Filter Berdasarkan Kategori
    Tables\Filters\SelectFilter::make('category')
        ->options([
            'Logo' => 'Logo Design',
            'Website' => 'Website',
            'Socmed' => 'Social Media',
            'Print' => 'Print',
        ]),

    // Filter Berdasarkan Status
    Tables\Filters\SelectFilter::make('status')
        ->options([
            'todo' => 'Baru Masuk',
            'inprogress' => 'Sedang Dikerjakan',
            'done' => 'Selesai',
        ]),
])
// --- 🟢 TEMPEL KODE EXPORT DI SINI (HEADER ACTIONS) ---
        ->headerActions([
            \pxlrbt\FilamentExcel\Actions\Tables\ExportAction::make()
                ->label('Download Excel')
                ->color('success') 
                ->exports([
                    \pXLrbt\FilamentExcel\Exports\ExcelExport::make()
                        ->fromTable()
                        ->withFilename('Laporan-Project-' . date('Y-m-d'))
                ]),
        ])
       ->actions([
    // TOMBOL INVOICE BARU
    Tables\Actions\Action::make('invoice')
        ->icon('heroicon-o-printer') // Ikon Printer
        ->color('success') // Warna Hijau
        ->url(fn (Project $record) => route('invoice.print', $record)) // Arahkan ke rute tadi
        ->openUrlInNewTab(), // Buka tab baru
    
    // Tombol Edit bawaan
    Tables\Actions\EditAction::make(),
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
            'index' => Pages\ListProjects::route('/'),
            'create' => Pages\CreateProject::route('/create'),
            'edit' => Pages\EditProject::route('/{record}/edit'),
        ];
    }
}
