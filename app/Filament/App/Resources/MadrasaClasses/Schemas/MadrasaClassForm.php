<?php

namespace App\Filament\App\Resources\MadrasaClasses\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class MadrasaClassForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                TextInput::make('teacher_name'),
                TextInput::make('schedule'),
                TextInput::make('capacity')
                    ->numeric(),
                TextInput::make('level'),
                Toggle::make('is_active')
                    ->required(),
            ]);
    }
}
