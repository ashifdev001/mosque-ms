<?php

namespace App\Filament\App\Resources\ZakatRecords\Pages;

use App\Filament\App\Resources\ZakatRecords\ZakatRecordResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditZakatRecord extends EditRecord
{
    protected static string $resource = ZakatRecordResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
