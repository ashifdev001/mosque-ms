<?php

namespace App\Filament\App\Resources\HifzProgress\Pages;

use App\Filament\App\Resources\HifzProgress\HifzProgressResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListHifzProgress extends ListRecords
{
    protected static string $resource = HifzProgressResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
