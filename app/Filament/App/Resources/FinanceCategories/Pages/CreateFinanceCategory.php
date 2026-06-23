<?php

namespace App\Filament\App\Resources\FinanceCategories\Pages;

use App\Filament\App\Resources\FinanceCategories\FinanceCategoryResource;
use Filament\Resources\Pages\CreateRecord;

class CreateFinanceCategory extends CreateRecord
{
    protected static string $resource = FinanceCategoryResource::class;
}
