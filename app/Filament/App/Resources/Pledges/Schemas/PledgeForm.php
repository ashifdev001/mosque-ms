<?php

namespace App\Filament\App\Resources\Pledges\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class PledgeForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('campaign_id')
                    ->relationship('campaign', 'title')
                    ->required(),
                Select::make('member_id')
                    ->relationship('member', 'id'),
                TextInput::make('pledger_name'),
                TextInput::make('amount')
                    ->required()
                    ->numeric(),
                TextInput::make('fulfilled_amount')
                    ->required()
                    ->numeric()
                    ->default(0),
                DatePicker::make('pledged_at')
                    ->required(),
                TextInput::make('status')
                    ->required()
                    ->default('pending'),
                Textarea::make('notes')
                    ->columnSpanFull(),
            ]);
    }
}
