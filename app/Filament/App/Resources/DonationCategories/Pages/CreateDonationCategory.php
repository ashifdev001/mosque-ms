<?php

namespace App\Filament\App\Resources\DonationCategories\Pages;

use App\Filament\App\Resources\DonationCategories\DonationCategoryResource;
use Filament\Resources\Pages\CreateRecord;

class CreateDonationCategory extends CreateRecord
{
    protected static string $resource = DonationCategoryResource::class;
}
