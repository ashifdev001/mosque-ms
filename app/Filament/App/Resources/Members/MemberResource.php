<?php

namespace App\Filament\App\Resources\Members;

use App\Filament\App\Resources\Members\Pages\CreateMember;
use App\Filament\App\Resources\Members\Pages\EditMember;
use App\Filament\App\Resources\Members\Pages\ListMembers;
use App\Filament\App\Resources\Members\Schemas\MemberForm;
use App\Filament\App\Resources\Members\Tables\MembersTable;
use App\Models\Member;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class MemberResource extends Resource
{
    use \App\Filament\Concerns\HasModulePermission;

    protected static ?string $model = Member::class;

    protected static ?string $modulePermission = 'manage members';

    protected static string | \UnitEnum | null $navigationGroup = 'Congregation';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return MemberForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return MembersTable::configure($table);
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
            'index' => ListMembers::route('/'),
            'create' => CreateMember::route('/create'),
            'edit' => EditMember::route('/{record}/edit'),
        ];
    }
}
