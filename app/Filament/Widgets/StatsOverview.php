<?php

namespace App\Filament\Widgets;

use App\Models\Category;
use App\Models\Ebook;
use App\Models\User;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        $stats = Ebook::getStatsCached();
        $total    = $stats['total'];
        $active   = $stats['active'];
        $categories = Category::has('ebooks')->count();
        $users    = User::count();

        return [
            Stat::make('Total E-Book', $total)
                ->icon('heroicon-o-book-open')
                ->description('Semua e-book yang tersimpan'),

            Stat::make('E-Book Aktif', $active)
                ->icon('heroicon-o-check-circle')
                ->color('success')
                ->description($total > 0 ? round(($active / $total) * 100) . '% dari total' : '0% dari total'),

            Stat::make('Kategori', $categories)
                ->icon('heroicon-o-tag')
                ->color('warning')
                ->description('Kategori dengan e-book aktif'),

            Stat::make('Total Pengguna', $users)
                ->icon('heroicon-o-users')
                ->color('info')
                ->description('Pengguna terdaftar'),
        ];
    }
}
