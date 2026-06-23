<?php

namespace App\Filament\App\Resources\MadrasaFees\Pages;

use App\Filament\App\Resources\MadrasaFees\MadrasaFeeResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditMadrasaFee extends EditRecord
{
    protected static string $resource = MadrasaFeeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
