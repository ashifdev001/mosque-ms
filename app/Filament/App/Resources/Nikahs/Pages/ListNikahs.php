<?php

namespace App\Filament\App\Resources\Nikahs\Pages;

use App\Filament\App\Resources\Nikahs\NikahResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListNikahs extends ListRecords
{
    protected static string $resource = NikahResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
