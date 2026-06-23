<?php

namespace App\Filament\App\Resources\HifzProgress\Pages;

use App\Filament\App\Resources\HifzProgress\HifzProgressResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditHifzProgress extends EditRecord
{
    protected static string $resource = HifzProgressResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
