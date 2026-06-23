<?php

namespace App\Filament\App\Resources\FinanceTransactions\Pages;

use App\Filament\App\Resources\FinanceTransactions\FinanceTransactionResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListFinanceTransactions extends ListRecords
{
    protected static string $resource = FinanceTransactionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
