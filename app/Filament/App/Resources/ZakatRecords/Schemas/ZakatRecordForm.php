<?php

namespace App\Filament\App\Resources\ZakatRecords\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class ZakatRecordForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('member_id')
                    ->relationship('member', 'id'),
                TextInput::make('donor_name'),
                TextInput::make('amount')
                    ->required()
                    ->numeric(),
                TextInput::make('type')
                    ->required()
                    ->default('zakat'),
                TextInput::make('year')
                    ->required()
                    ->numeric(),
                DatePicker::make('paid_at'),
                Textarea::make('notes')
                    ->columnSpanFull(),
            ]);
    }
}
