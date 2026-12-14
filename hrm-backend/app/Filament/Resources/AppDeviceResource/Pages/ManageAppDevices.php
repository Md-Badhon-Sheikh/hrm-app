<?php

namespace App\Filament\Resources\AppDeviceResource\Pages;

use App\Filament\Resources\AppDeviceResource;
use App\Filament\Resources\AppDeviceResource\Widgets\AppDeviceStats;
use Filament\Resources\Pages\ManageRecords;

class ManageAppDevices extends ManageRecords
{
    protected static string $resource = AppDeviceResource::class;

    protected function getHeaderWidgets(): array
    {
        return [AppDeviceStats::class];
    }
}
