<?php

namespace App\Filament\App\Resources\PrayerTimes\Pages;

use App\Filament\App\Resources\PrayerTimes\PrayerTimeResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListPrayerTimes extends ListRecords
{
    protected static string $resource = PrayerTimeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
