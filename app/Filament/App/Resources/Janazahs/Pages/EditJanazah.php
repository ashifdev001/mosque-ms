<?php

namespace App\Filament\App\Resources\Janazahs\Pages;

use App\Filament\App\Resources\Janazahs\JanazahResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditJanazah extends EditRecord
{
    protected static string $resource = JanazahResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
