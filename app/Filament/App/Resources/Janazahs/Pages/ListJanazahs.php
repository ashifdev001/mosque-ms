<?php

namespace App\Filament\App\Resources\Janazahs\Pages;

use App\Filament\App\Resources\Janazahs\JanazahResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListJanazahs extends ListRecords
{
    protected static string $resource = JanazahResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
