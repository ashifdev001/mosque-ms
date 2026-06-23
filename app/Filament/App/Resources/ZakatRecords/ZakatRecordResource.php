<?php

namespace App\Filament\App\Resources\ZakatRecords;

use App\Filament\App\Resources\ZakatRecords\Pages\CreateZakatRecord;
use App\Filament\App\Resources\ZakatRecords\Pages\EditZakatRecord;
use App\Filament\App\Resources\ZakatRecords\Pages\ListZakatRecords;
use App\Filament\App\Resources\ZakatRecords\Schemas\ZakatRecordForm;
use App\Filament\App\Resources\ZakatRecords\Tables\ZakatRecordsTable;
use App\Models\ZakatRecord;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class ZakatRecordResource extends Resource
{
    use \App\Filament\Concerns\HasModulePermission;

    protected static ?string $model = ZakatRecord::class;

    protected static ?string $modulePermission = 'manage zakat';

    protected static string | \UnitEnum | null $navigationGroup = 'Fundraising';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return ZakatRecordForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ZakatRecordsTable::configure($table);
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
            'index' => ListZakatRecords::route('/'),
            'create' => CreateZakatRecord::route('/create'),
            'edit' => EditZakatRecord::route('/{record}/edit'),
        ];
    }
}
