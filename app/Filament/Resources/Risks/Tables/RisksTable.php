<?php

namespace App\Filament\Resources\Risks\Tables;

use Filament\Tables;
use Filament\Tables\Table;

class RisksTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('code')->sortable()->searchable(),
                Tables\Columns\TextColumn::make('title')->searchable()->limit(40),
                Tables\Columns\TextColumn::make('likelihood')->sortable(),
                Tables\Columns\TextColumn::make('impact')->sortable(),
                Tables\Columns\TextColumn::make('score')->sortable(),

                Tables\Columns\BadgeColumn::make('level')->colors([
                    'success' => 'Low',
                    'warning' => 'Medium',
                    'danger'  => 'High',
                    'primary' => 'Critical',
                ]),

                Tables\Columns\BadgeColumn::make('status')->colors([
                    'warning' => 'Open',
                    'success' => 'Closed',
                ]),
            ])
           ->actions([
    // TablesActions\Action::make('edit')
        // ->label('Edit')
        // ->url(fn ($record) => route('filament.admin.resources.risks.edit', $record))
        // ->icon('heroicon-o-pencil-square'),
]);
    }
}
