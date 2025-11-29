<?php

namespace App\Filament\Widgets;

use App\Models\Project;
use App\Models\Expense; // <--- Import Model Pengeluaran
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        // 1. Hitung Pemasukan (Hanya dari project status 'done' atau 'paid')
        // Kita asumsikan semua project dihitung sebagai omzet
        $pemasukan = Project::sum('price');

        // 2. Hitung Pengeluaran
        $pengeluaran = Expense::sum('amount');

        // 3. Hitung Profit
        $profit = $pemasukan - $pengeluaran;

        return [
            Stat::make('Total Pemasukan', 'Rp ' . number_format($pemasukan, 0, ',', '.'))
                ->description('Total Omzet Project')
                ->descriptionIcon('heroicon-m-arrow-trending-up')
                ->color('success'), // Hijau

            Stat::make('Total Pengeluaran', 'Rp ' . number_format($pengeluaran, 0, ',', '.'))
                ->description('Biaya Operasional')
                ->descriptionIcon('heroicon-m-arrow-trending-down')
                ->color('danger'), // Merah

            Stat::make('Keuntungan Bersih', 'Rp ' . number_format($profit, 0, ',', '.'))
                ->description('Pemasukan - Pengeluaran')
                ->descriptionIcon('heroicon-m-banknotes')
                ->color('info') // Biru
                ->chart([$pemasukan, $pengeluaran, $profit]), // Grafik mini
        ];
    }
}