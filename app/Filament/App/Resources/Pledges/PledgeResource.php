<?php

namespace App\Filament\App\Resources\Pledges;

use App\Filament\App\Resources\Pledges\Pages\CreatePledge;
use App\Filament\App\Resources\Pledges\Pages\EditPledge;
use App\Filament\App\Resources\Pledges\Pages\ListPledges;
use App\Filament\App\Resources\Pledges\Schemas\PledgeForm;
use App\Filament\App\Resources\Pledges\Tables\PledgesTable;
use App\Models\Pledge;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class PledgeResource extends Resource
{
    use \App\Filament\Concerns\HasModulePermission;

    protected static ?string $model = Pledge::class;

    protected static ?string $modulePermission = 'manage campaigns';

    protected static string | \UnitEnum | null $navigationGroup = 'Fundraising';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return PledgeForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PledgesTable::configure($table);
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
            'index' => ListPledges::route('/'),
            'create' => CreatePledge::route('/create'),
            'edit' => EditPledge::route('/{record}/edit'),
        ];
    }
}
