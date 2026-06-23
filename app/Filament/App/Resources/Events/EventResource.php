<?php

namespace App\Filament\App\Resources\Events;

use App\Filament\App\Resources\Events\Pages\CreateEvent;
use App\Filament\App\Resources\Events\Pages\EditEvent;
use App\Filament\App\Resources\Events\Pages\ListEvents;
use App\Filament\App\Resources\Events\Schemas\EventForm;
use App\Filament\App\Resources\Events\Tables\EventsTable;
use App\Models\Event;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class EventResource extends Resource
{
    use \App\Filament\Concerns\HasModulePermission;

    protected static ?string $model = Event::class;

    protected static ?string $modulePermission = 'manage events';

    protected static string | \UnitEnum | null $navigationGroup = 'Worship';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return EventForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return EventsTable::configure($table);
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
            'index' => ListEvents::route('/'),
            'create' => CreateEvent::route('/create'),
            'edit' => EditEvent::route('/{record}/edit'),
        ];
    }
}
