<?php

namespace App\Filament\DeskWidgets;

use App\Models\KhidmahShift;
use App\Models\CircleMember;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Khidmah', (string) KhidmahShift::query()->count())
                ->description('Khidmahrota')
                ->color('primary'),
            Stat::make('Households', (string) CircleMember::query()->count())
                ->description('Islam')
                ->color('success'),
        ];
    }
}
