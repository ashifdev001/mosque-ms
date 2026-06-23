<?php

namespace App\Filament\App\Resources\FinanceTransactions\Pages;

use App\Filament\App\Resources\FinanceTransactions\FinanceTransactionResource;
use Filament\Resources\Pages\CreateRecord;

class CreateFinanceTransaction extends CreateRecord
{
    protected static string $resource = FinanceTransactionResource::class;
}
