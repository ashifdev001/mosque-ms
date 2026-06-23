<?php

namespace App\Filament\App\Resources\FinanceTransactions\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class FinanceTransactionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('finance_category_id')
                    ->numeric(),
                TextInput::make('type')
                    ->required()
                    ->default('expense'),
                TextInput::make('amount')
                    ->required()
                    ->numeric(),
                DatePicker::make('occurred_on')
                    ->required(),
                TextInput::make('description'),
                TextInput::make('reference'),
            ]);
    }
}
