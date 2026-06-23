<?php

namespace App\Filament\App\Resources\Nikahs\Pages;

use App\Filament\App\Resources\Nikahs\NikahResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditNikah extends EditRecord
{
    protected static string $resource = NikahResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
