<?php

namespace App\Filament\Resources\Risks\Schemas;

use Filament\Forms;
use Filament\Schemas\Schema;

class RiskForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Forms\Components\TextInput::make('code')
                    ->label('Risk Code')
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->maxLength(20),

                Forms\Components\TextInput::make('title')
                    ->label('Risk Title')
                    ->required()
                    ->maxLength(200),

                Forms\Components\Select::make('likelihood')
                    ->required()
                    ->options([
                        1 => '1 - Very Low',
                        2 => '2 - Low',
                        3 => '3 - Medium',
                        4 => '4 - High',
                        5 => '5 - Very High',
                    ]),

                Forms\Components\Select::make('impact')
                    ->required()
                    ->options([
                        1 => '1 - Very Low',
                        2 => '2 - Low',
                        3 => '3 - Medium',
                        4 => '4 - High',
                        5 => '5 - Very High',
                    ]),

                Forms\Components\Select::make('status')
                    ->required()
                    ->options([
                        'Open' => 'Open',
                        'Closed' => 'Closed',
                    ])
                    ->default('Open'),
            ])
            ->columns(2);
    }
}
