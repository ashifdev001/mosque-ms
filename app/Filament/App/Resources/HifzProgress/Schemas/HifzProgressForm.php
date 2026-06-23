<?php

namespace App\Filament\App\Resources\HifzProgress\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class HifzProgressForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('student_id')
                    ->relationship('student', 'id')
                    ->required(),
                TextInput::make('surah'),
                TextInput::make('ayah_from')
                    ->numeric(),
                TextInput::make('ayah_to')
                    ->numeric(),
                TextInput::make('juz')
                    ->numeric(),
                TextInput::make('status')
                    ->required()
                    ->default('memorizing'),
                DatePicker::make('assessed_on'),
                TextInput::make('grade'),
                Textarea::make('notes')
                    ->columnSpanFull(),
            ]);
    }
}
