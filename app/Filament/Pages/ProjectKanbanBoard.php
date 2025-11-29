<?php

namespace App\Filament\Pages;

use App\Models\Project;
use Illuminate\Support\Collection;
use Mokhosh\FilamentKanban\Pages\KanbanBoard;

class ProjectKanbanBoard extends KanbanBoard
{
    // Judul di Sidebar & Header
   // Judul di Sidebar & Header
    // Judul di Sidebar & Header
    protected static string $model = Project::class; // INI TIDAK PAKAI TANDA TANYA
    
    protected static ?string $navigationIcon = 'heroicon-o-view-columns'; // INI PAKAI (?)
    protected static ?string $title = 'Kanban Board'; // INI PAKAI (?)
    protected static ?string $navigationLabel = 'Kanban Board'; // INI PAKAI (?)
    protected static ?int $navigationSort = 2;

    // 1. DEFINISI KOLOM (STATUS)
    protected function statuses(): Collection
    {
        return collect([
            [
                'id' => 'todo',
                'title' => 'Baru Masuk',
                'class' => 'px-2 py-1 rounded text-sm font-semibold bg-gray-100 text-gray-600',
            ],
            [
                'id' => 'inprogress',
                'title' => 'Sedang Dikerjakan',
                'class' => 'px-2 py-1 rounded text-sm font-semibold bg-yellow-100 text-yellow-600',
            ],
            [
                'id' => 'done',
                'title' => 'Selesai',
                'class' => 'px-2 py-1 rounded text-sm font-semibold bg-green-100 text-green-600',
            ],
        ]);
    }

    // 2. AMBIL DATA PROJECT DARI DATABASE
    protected function records(): Collection
    {
        // Ambil semua project, urutkan dari yang terbaru
        return Project::latest()->get();
    }

    // 3. LOGIKA SAAT KARTU DIGESER (UPDATE OTOMATIS)
    public function onStatusChange(int $recordId, string $status, array $fromOrderedIds, array $toOrderedIds): void
    {
        // Cari project berdasarkan ID, lalu update statusnya
        Project::find($recordId)->update(['status' => $status]);
    }

    // 4. TAMPILAN KARTU (CARD VIEW)
    // Ini html singkat untuk tampilan per kartu
    protected function additionalRecordData(Model | array $record): array
    {
        return [
            'client' => $record->client_name,
            'price' => 'Rp ' . number_format($record->price, 0, ',', '.'),
            'deadline' => date('d M', strtotime($record->deadline)),
        ];
    }
}