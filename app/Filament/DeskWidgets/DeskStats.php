<?php

namespace App\Filament\DeskWidgets;

use App\Models\BackupJob;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Backups', (string) BackupJob::query()->count())
                ->description('Backupdesk records')
                ->color('primary'),
        ];
    }
}
