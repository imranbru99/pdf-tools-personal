<?php

namespace App\Filament\DeskWidgets;

use App\Models\PdfJob;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('PDFs', (string) PdfJob::query()->count())
                ->description('Pagepack records')
                ->color('primary'),
        ];
    }
}
