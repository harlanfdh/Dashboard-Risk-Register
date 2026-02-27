<?php

namespace App\Filament\Resources\Risks\Schemas;

use App\Models\Risk;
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
                    ->disabled()
                    ->dehydrated(false)
                    ->visible(fn (?Risk $record) => filled($record)),

                Forms\Components\TextInput::make('title')
                    ->label('Risk Title')
                    ->required()
                    ->maxLength(200),

                Forms\Components\Select::make('likelihood')
                    ->required()
                    ->options([
                        1 => '1 Very Low',
                        2 => '2 Low',
                        3 => '3 Medium',
                        4 => '4 High',
                        5 => '5 Very High',
                    ])
                    ->live(),

                Forms\Components\Select::make('impact')
                    ->required()
                    ->options([
                        1 => '1 Very Low',
                        2 => '2 Low',
                        3 => '3 Medium',
                        4 => '4 High',
                        5 => '5 Very High',
                    ])
                    ->live(),

               Forms\Components\Placeholder::make('score_preview')
                 ->label('Score Preview')
                 ->content(function ($get): string {
                     $l = (int) ($get('likelihood') ?? 0);
                         $i = (int) ($get('impact') ?? 0);

                              return ($l && $i) ? (string) ($l * $i) : 'Select likelihood and impact';
                     }),


               Forms\Components\Placeholder::make('level_preview')
                 ->label('Level Preview')
                 ->content(function ($get): string {
                      $l = (int) ($get('likelihood') ?? 0);
                        $i = (int) ($get('impact') ?? 0);

                             if (! $l || ! $i) {
                         return 'Select likelihood and impact';
                       }

        $score = $l * $i;
        return \App\Models\Risk::levelFromScore($score);
    }),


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
