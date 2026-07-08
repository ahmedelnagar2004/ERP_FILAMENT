<?php

namespace Modules\ActivityLogs\Filament\Resources\ActivityResource\Pages;

use Filament\Resources\Pages\ListRecords;
use Modules\ActivityLogs\Filament\Resources\ActivityResource;

class ListActivities extends ListRecords
{
    protected static string $resource = ActivityResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }
}
