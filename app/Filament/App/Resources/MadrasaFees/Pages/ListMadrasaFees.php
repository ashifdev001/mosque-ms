<?php

namespace App\Filament\App\Resources\MadrasaFees\Pages;

use App\Filament\App\Resources\MadrasaFees\MadrasaFeeResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListMadrasaFees extends ListRecords
{
    protected static string $resource = MadrasaFeeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
