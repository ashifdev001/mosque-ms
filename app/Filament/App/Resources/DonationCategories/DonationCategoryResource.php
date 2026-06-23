<?php

namespace App\Filament\App\Resources\DonationCategories;

use App\Filament\App\Resources\DonationCategories\Pages\CreateDonationCategory;
use App\Filament\App\Resources\DonationCategories\Pages\EditDonationCategory;
use App\Filament\App\Resources\DonationCategories\Pages\ListDonationCategories;
use App\Filament\App\Resources\DonationCategories\Schemas\DonationCategoryForm;
use App\Filament\App\Resources\DonationCategories\Tables\DonationCategoriesTable;
use App\Models\DonationCategory;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class DonationCategoryResource extends Resource
{
    use \App\Filament\Concerns\HasModulePermission;

    protected static ?string $model = DonationCategory::class;

    protected static ?string $modulePermission = 'manage donations';

    protected static string | \UnitEnum | null $navigationGroup = 'Fundraising';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return DonationCategoryForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return DonationCategoriesTable::configure($table);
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
            'index' => ListDonationCategories::route('/'),
            'create' => CreateDonationCategory::route('/create'),
            'edit' => EditDonationCategory::route('/{record}/edit'),
        ];
    }
}
