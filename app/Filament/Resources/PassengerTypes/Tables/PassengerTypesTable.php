<?php

namespace App\Filament\Resources\PassengerTypes\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Actions\DeleteAction;
use Filament\Tables\Table;
use Filament\Tables;
use App\Models\PassengerType;

class PassengerTypesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                  Tables\Columns\TextColumn::make('name')
                  ->searchable(),
            ])
          ->filters([
                Tables\Filters\SelectFilter::make('name')
                    ->label('Passenger Type')
                    ->options(
                        \App\Models\PassengerType::pluck('name', 'name')->toArray()
                    ),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
