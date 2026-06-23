<?php

namespace App\Filament\App\Resources\FinanceTransactions\Pages;

use App\Filament\App\Resources\FinanceTransactions\FinanceTransactionResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditFinanceTransaction extends EditRecord
{
    protected static string $resource = FinanceTransactionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
