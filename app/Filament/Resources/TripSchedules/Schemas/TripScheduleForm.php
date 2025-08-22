<?php

namespace App\Filament\Resources\TripSchedules\Schemas;

use App\Models\Trip;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Get;
use Filament\Forms\Components\Actions;
use Filament\Forms\Components\Actions\Action;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Fieldset;
use Carbon\CarbonPeriod;

class TripScheduleForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->schema([
            Fieldset::make('Date Range')
                ->schema([
                    Grid::make(2)->schema([
                        DatePicker::make('start_date')
                            ->label('Start Date')
                            ->native(false)
                            ->reactive(),

                        DatePicker::make('end_date')
                            ->label('End Date (Optional)')
                            ->native(false)
                            ->reactive(),
                    ]),
                ]),

            // 👇 Wrap Action inside Actions::make([])
            Actions::make([
                Action::make('specific_days')
                    ->label('Select Specific Days')
                    ->modalHeading('Choose Specific Days')
                    ->modalSubmitActionLabel('Save Days')
                    ->slideOver()
                    ->form(function (Get $get) {
                        $start = $get('start_date');
                        $end   = $get('end_date');

                        if (! $start || ! $end) {
                            return [
                                Placeholder::make('no_dates')
                                    ->content('Please select a Start Date and End Date first.'),
                            ];
                        }

                        $period = CarbonPeriod::create($start, $end);
                        $options = [];

                        foreach ($period as $date) {
                            $options[$date->toDateString()] = $date->format('l, F d');
                        }

                        return [
                            Select::make('specific_days')
                                ->label('Available Days')
                                ->multiple()
                                ->options($options)
                                ->searchable()
                                ->columnSpanFull(),
                        ];
                    }),
            ]),

            Select::make('trip_id')
                ->label('Trip')
                ->options(Trip::all()->pluck('name', 'id'))
                ->required()
                ->searchable(),
        ]);
    }
}
