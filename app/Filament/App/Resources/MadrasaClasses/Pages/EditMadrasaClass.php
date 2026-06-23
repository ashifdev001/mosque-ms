<?php

namespace App\Filament\App\Resources\MadrasaClasses\Pages;

use App\Filament\App\Resources\MadrasaClasses\MadrasaClassResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditMadrasaClass extends EditRecord
{
    protected static string $resource = MadrasaClassResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
