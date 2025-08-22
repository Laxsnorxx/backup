<?php

namespace App\Filament\Widgets;

use Filament\Widgets\Widget;
use Illuminate\Support\Collection;
use Illuminate\Support\HtmlString;

class TripCalendar extends Widget
{
    protected string $view = 'filament.widgets.trip-calendar';

    public function getHeading(): HtmlString
    {
        return new HtmlString('<h2 class="text-2xl font-bold text-purple-600 animate-pulse">🚢 Trip Calendar</h2>');
    }

    protected function getTemporaryEvents(): array
    {
        return [
            [
                'id' => 1,
                'title' => 'Sunrise Trip',
                'starts_at' => now()->startOfDay(),
                'ends_at' => now()->startOfDay()->addHours(2),
                'color' => '#F59E0B',
            ],
            [
                'id' => 2,
                'title' => 'Evening Cruise',
                'starts_at' => now()->addDay(),
                'ends_at' => now()->addDay()->addHours(3),
                'color' => '#3B82F6',
            ],
        ];
    }
    // protected function getEvents(): array
    // {
    //     return [
    //         [
    //             'title' => 'Sunrise Trip',
    //             'allDay' => false,
    //             'start' => now()->startOfDay(),
    //             'end' => now()->startOfDay()->addHours(2),
    //             'color' => '#F59E0B',
    //         ],
    //     ];
    // }
}
