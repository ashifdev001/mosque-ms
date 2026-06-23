<?php

namespace App\Filament\App\Resources\FinanceTransactions;

use App\Filament\App\Resources\FinanceTransactions\Pages\CreateFinanceTransaction;
use App\Filament\App\Resources\FinanceTransactions\Pages\EditFinanceTransaction;
use App\Filament\App\Resources\FinanceTransactions\Pages\ListFinanceTransactions;
use App\Filament\App\Resources\FinanceTransactions\Schemas\FinanceTransactionForm;
use App\Filament\App\Resources\FinanceTransactions\Tables\FinanceTransactionsTable;
use App\Models\FinanceTransaction;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class FinanceTransactionResource extends Resource
{
    use \App\Filament\Concerns\HasModulePermission;

    protected static ?string $model = FinanceTransaction::class;

    protected static ?string $modulePermission = 'manage finance';

    protected static string | \UnitEnum | null $navigationGroup = 'Fundraising';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return FinanceTransactionForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return FinanceTransactionsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListFinanceTransactions::route('/'),
            'create' => CreateFinanceTransaction::route('/create'),
            'edit' => EditFinanceTransaction::route('/{record}/edit'),
        ];
    }
}
