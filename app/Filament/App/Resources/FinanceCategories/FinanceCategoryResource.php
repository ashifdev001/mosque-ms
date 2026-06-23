<?php

namespace App\Filament\App\Resources\FinanceCategories;

use App\Filament\App\Resources\FinanceCategories\Pages\CreateFinanceCategory;
use App\Filament\App\Resources\FinanceCategories\Pages\EditFinanceCategory;
use App\Filament\App\Resources\FinanceCategories\Pages\ListFinanceCategories;
use App\Filament\App\Resources\FinanceCategories\Schemas\FinanceCategoryForm;
use App\Filament\App\Resources\FinanceCategories\Tables\FinanceCategoriesTable;
use App\Models\FinanceCategory;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class FinanceCategoryResource extends Resource
{
    use \App\Filament\Concerns\HasModulePermission;

    protected static ?string $model = FinanceCategory::class;

    protected static ?string $modulePermission = 'manage finance';

    protected static string | \UnitEnum | null $navigationGroup = 'Fundraising';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return FinanceCategoryForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return FinanceCategoriesTable::configure($table);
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
            'index' => ListFinanceCategories::route('/'),
            'create' => CreateFinanceCategory::route('/create'),
            'edit' => EditFinanceCategory::route('/{record}/edit'),
        ];
    }
}
