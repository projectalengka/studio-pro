<?php

namespace App\Filament\Widgets;
use App\Filament\Resources\ProjectResource;
use Saade\FilamentFullCalendar\Widgets\FullCalendarWidget;
use App\Models\Project;
use Filament\Forms;
use Illuminate\Database\Eloquent\Model;

class ProjectCalendarWidget extends FullCalendarWidget
{
    // Konfigurasi Model yang dipakai
    public string|null|Model $model = Project::class;
protected static ?int $sort = 3; // Urutan ke-3 (Setelah Statistik & Grafik)
    // Logic mengambil data Project untuk ditampilkan di Kalender
    public function fetchEvents(array $fetchInfo): array
    {
        return Project::query()
            ->whereNotNull('deadline') // Hanya yang ada deadline
            ->get()
            ->map(function (Project $project) {
                return [
                    'id'    => $project->id,
                    'title' => $project->title . ' (' . $project->client_name . ')', // Judul Event
                    'start' => $project->deadline, // Tanggal di kalender
                    'url'   => ProjectResource::getUrl('edit', ['record' => $project]), // Klik lari ke edit
                    'color' => match ($project->status) { // Warna event beda-beda
                        'todo' => '#64748b',       // Abu (Baru)
                        'inprogress' => '#eab308', // Kuning (Proses)
                        'done' => '#22c55e',       // Hijau (Selesai)
                        default => '#3b82f6',
                    },
                ];
            })
            ->all();
    }

    // FORM EDIT CEPAT (Saat tanggal diklik)
    public function getFormSchema(): array
    {
        return [
            Forms\Components\TextInput::make('title')
                ->required()
                ->label('Nama Project'),
                
            Forms\Components\DatePicker::make('deadline')
                ->required()
                ->label('Tanggal Deadline'),
                
            Forms\Components\Select::make('status')
                ->options([
                    'todo' => 'Baru',
                    'inprogress' => 'Proses',
                    'done' => 'Selesai',
                ])
                ->required(),
        ];
    }
    
    // Supaya widget ini lebar full (keren)
    protected int | string | array $columnSpan = 'full';
}