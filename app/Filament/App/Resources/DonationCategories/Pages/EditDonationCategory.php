<?php

namespace App\Filament\App\Resources\DonationCategories\Pages;

use App\Filament\App\Resources\DonationCategories\DonationCategoryResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditDonationCategory extends EditRecord
{
    protected static string $resource = DonationCategoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
