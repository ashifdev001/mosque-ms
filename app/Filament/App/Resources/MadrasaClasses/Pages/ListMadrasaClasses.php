<?php

namespace App\Filament\App\Resources\MadrasaClasses\Pages;

use App\Filament\App\Resources\MadrasaClasses\MadrasaClassResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListMadrasaClasses extends ListRecords
{
    protected static string $resource = MadrasaClassResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
