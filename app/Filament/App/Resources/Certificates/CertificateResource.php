<?php

namespace App\Filament\App\Resources\Certificates;

use App\Filament\App\Resources\Certificates\Pages\CreateCertificate;
use App\Filament\App\Resources\Certificates\Pages\EditCertificate;
use App\Filament\App\Resources\Certificates\Pages\ListCertificates;
use App\Filament\App\Resources\Certificates\Schemas\CertificateForm;
use App\Filament\App\Resources\Certificates\Tables\CertificatesTable;
use App\Models\Certificate;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class CertificateResource extends Resource
{
    use \App\Filament\Concerns\HasModulePermission;

    protected static ?string $model = Certificate::class;

    protected static ?string $modulePermission = 'manage certificates';

    protected static string | \UnitEnum | null $navigationGroup = 'Services';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return CertificateForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CertificatesTable::configure($table);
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
            'index' => ListCertificates::route('/'),
            'create' => CreateCertificate::route('/create'),
            'edit' => EditCertificate::route('/{record}/edit'),
        ];
    }
}
