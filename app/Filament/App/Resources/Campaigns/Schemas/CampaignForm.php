<?php

namespace App\Filament\App\Resources\Campaigns\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class CampaignForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->required(),
                Textarea::make('description')
                    ->columnSpanFull(),
                TextInput::make('goal_amount')
                    ->required()
                    ->numeric()
                    ->default(0),
                TextInput::make('raised_amount')
                    ->required()
                    ->numeric()
                    ->default(0),
                DatePicker::make('starts_on'),
                DatePicker::make('ends_on'),
                TextInput::make('status')
                    ->required()
                    ->default('active'),
            ]);
    }
}
