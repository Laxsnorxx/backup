<?php

namespace App\Providers\Filament;
use App\Filament\Resources\Discounts\DiscountResource;
use App\Filament\Resources\Fares\FareResource;
use App\Filament\Resources\Routes\RouteResource;
use App\Filament\Resources\Trips\TripResource;
use App\Filament\Resources\TripSchedules\TripScheduleResource;
use App\Filament\Resources\Vessels\VesselResource;

use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Widgets\AccountWidget;
use Filament\Widgets\FilamentInfoWidget;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use Filament\Navigation\NavigationGroup;
use Filament\Navigation\NavigationItem;
use Filament\Navigation\NavigationBuilder;


class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
return $panel
    ->default()
    ->id('admin')
    ->path('admin')
    ->login()
    ->colors([
        'primary' => Color::Amber,
    ])
    ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
    ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
    ->pages([
        Dashboard::class,
    ])
    ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\Filament\Widgets')
    ->widgets([
        AccountWidget::class,
        FilamentInfoWidget::class,
    ])

        ->navigation(function (NavigationBuilder $builder): NavigationBuilder {
                return $builder
                    ->items([
                        NavigationItem::make('Dashboard')
                            ->icon('heroicon-o-home')
                            ->url(fn() => route('filament.admin.pages.dashboard'))
                            ->sort(0),
                    ])
                    ->groups([
                        NavigationGroup::make('Management')
                            ->items([
                                NavigationItem::make('Discounts')
                                    ->icon('heroicon-o-tag')
                                    ->url(fn() => DiscountResource::getUrl('index'))
                                    ->sort(1),

                                NavigationItem::make('Fares')
                                    ->icon('heroicon-o-currency-dollar')
                                    ->url(fn() => FareResource::getUrl('index'))
                                    ->sort(2),

                                NavigationItem::make('Routes')
                                    ->icon('heroicon-o-map')
                                    ->url(fn() => RouteResource::getUrl('index'))
                                    ->sort(3),
                                NavigationItem::make('Trips Schedules')
                                    ->icon('heroicon-o-calendar')
                                    ->url(fn() => TripScheduleResource::getUrl('index'))
                                    ->sort(4),
                                NavigationItem::make('Trips')
                                    ->icon('heroicon-o-map-pin')
                                    ->url(fn() => TripResource::getUrl('index'))
                                    ->sort(5),
                                NavigationItem::make('Vessels')
                                        ->icon('<svg class="fi-sidebar-item-icon h-6 w-6 text-gray-400 dark:text-gray-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" fill="none" stroke="currentColor"><path d="M461.93,261.05c-2-4.76-6.71-7.83-11.67-9.49L263.08,177.08a23.78,23.78,0,0,0-14.17,0l-187,74.52c-5,1.56-9.83,4.77-11.81,9.53s-2.94,9.37-1,15.08L95.63,395.36A7.46,7.46,0,0,0,103.1,400c26.69-1.68,50.31-15.23,68.38-32.5a7.66,7.66,0,0,1,10.49,0C201.29,386,227,400,256,400s54.56-14,73.88-32.54a7.67,7.67,0,0,1,10.5,0c18.07,17.28,41.69,30.86,68.38,32.54a7.45,7.45,0,0,0,7.46-4.61l46.7-119.16C464.9,271.45,463.91,265.82,461.93,261.05Z" style="fill:none;stroke:currentColor;stroke-miterlimit:10;stroke-width:32px"></path><path d="M416,473.14a6.84,6.84,0,0,0-3.56-6c-27.08-14.55-51.77-36.82-62.63-48a10.05,10.05,0,0,0-12.72-1.51c-50.33,32.42-111.61,32.44-161.95.05a10.09,10.09,0,0,0-12.82,1.56c-10.77,11.28-35.19,33.3-62.43,47.75A7.15,7.15,0,0,0,96,472.72a6.73,6.73,0,0,0,7.92,7.15c20.85-4.18,41-13.68,60.2-23.83a8.71,8.71,0,0,1,8-.06A185.14,185.14,0,0,0,340,456a8.82,8.82,0,0,1,8.09.06c19.1,10,39.22,19.59,60,23.8a6.72,6.72,0,0,0,7.95-6.71Z"></path><path d="M320,96V72a24.07,24.07,0,0,0-24-24H216a24.07,24.07,0,0,0-24,24V96"></path><path d="M416,233V144a48.14,48.14,0,0,0-48-48H144a48.14,48.14,0,0,0-48,48v92"></path><line x1="256" y1="183.6" x2="256" y2="396.45"></line></svg>')
                                        ->url(fn() => VesselResource::getUrl('index'))
                                        ->sort(6),
                    ]),

                // You can add more groups if needed...
            ]);
        })
    ->middleware([
        EncryptCookies::class,
        AddQueuedCookiesToResponse::class,
        StartSession::class,
        AuthenticateSession::class,
        ShareErrorsFromSession::class,
        VerifyCsrfToken::class,
        SubstituteBindings::class,
        DisableBladeIconComponents::class,
        DispatchServingFilamentEvent::class,
    ])
    ->authMiddleware([
        Authenticate::class,
    ]);

    }
}
