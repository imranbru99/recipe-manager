<?php

namespace App\Filament\DeskWidgets;

use App\Models\Recipe;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Recipes', (string) Recipe::query()->count())
                ->description('Recipebox records')
                ->color('primary'),
        ];
    }
}
