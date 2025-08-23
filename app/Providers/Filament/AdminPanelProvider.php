<?php
namespace App\Providers\Filament;
use App\Filament\Resources\Discounts\DiscountResource;
use App\Filament\Resources\Fares\FareResource;
use App\Filament\Resources\Routes\RouteResource;
use App\Filament\Resources\Trips\TripResource;
use App\Filament\Resources\TripSchedules\TripScheduleResource;
use App\Filament\Resources\Vessels\VesselResource;
use App\Filament\Resources\PassengerTypes\PassengerTypeResource;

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
use App\Filament\Widgets\TripCalendar;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
return $panel
    ->default()
    ->id('admin')
    ->path('admin')
    ->login()
    ->viteTheme('resources/css/filament-theme.css')
    ->brandLogo(fn () => view('components.brand-logo'))
    ->plugin(\Andreia\FilamentNordTheme\FilamentNordThemePlugin::make())
    ->theme(BriskTheme::class)
    ->colors([
        'primary' => Color::Amber,
    ])
    ->font('Poppins')
    ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
    ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
    ->pages([
        Dashboard::class,
    ])
    ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\Filament\Widgets')
    ->widgets([
        AccountWidget::class,
        FilamentInfoWidget::class,
        TripCalendar::class,
    ])

        ->navigation(function (NavigationBuilder $builder): NavigationBuilder {
                return $builder
                    ->items([
                        NavigationItem::make('Dashboard')
                            ->icon('heroicon-o-home')
                            ->url(fn() => route('filament.admin.pages.dashboard'))
                            ->sort(0),
                    ])
                    ->groups(
                    [
                        NavigationGroup::make('Manage Booking')
                            ->items(
                            [
                                NavigationItem::make('Bookings')
                                    ->icon('heroicon-o-ticket')
                                    ->url(fn() => DiscountResource::getUrl('index'))
                                    ->sort(1),  
                                NavigationItem::make('Cancellation Requests')
                                    ->icon('heroicon-o-x-circle')
                                    ->url(fn() => DiscountResource::getUrl('index'))
                                    ->sort(2),
                                NavigationItem::make('Reschedule Bookings')
                                    ->icon('heroicon-o-arrow-path')
                                    ->url(fn() => DiscountResource::getUrl('index'))
                                    ->sort(3),   
                            ]),
                        NavigationGroup::make('Payments')
                            ->items(
                            [
                                NavigationItem::make('Payment List')
                                    ->icon('heroicon-o-credit-card')
                                    ->url(fn() => DiscountResource::getUrl('index'))
                                    ->sort(1),  
                                NavigationItem::make('Payment Method')
                                    ->icon('heroicon-o-banknotes')
                                    ->url(fn() => DiscountResource::getUrl('index'))
                                    ->sort(2),  
                            ]),
                        NavigationGroup::make('Management')
                            ->items(
                            [
                                NavigationItem::make('Discounts')
                                    ->icon('heroicon-o-tag')
                                    ->url(fn() => DiscountResource::getUrl('index'))
                                    ->isActiveWhen(fn () => url()->current() === DiscountResource::getUrl('index'))
                                    ->sort(1),

                                NavigationItem::make('Fares')
                                    ->icon('heroicon-o-currency-dollar')
                                    ->url(fn() => FareResource::getUrl('index'))
                                    ->isActiveWhen(fn () => url()->current() === FareResource::getUrl('index'))
                                    ->sort(2),
                                NavigationItem::make('Passenger Types')
                                    ->icon('heroicon-o-users') 
                                    ->url(fn() => PassengerTypeResource::getUrl('index'))
                                    ->isActiveWhen(fn () => url()->current() === PassengerTypeResource::getUrl('index'))
                                    ->sort(3),
                                NavigationItem::make('Routes')
                                    ->icon('heroicon-o-map')
                                    ->url(fn() => RouteResource::getUrl('index'))
                                    ->isActiveWhen(fn () => url()->current() === RouteResource::getUrl('index'))
                                    ->sort(4),
                                NavigationItem::make('Trips Schedules')
                                    ->icon('heroicon-o-calendar')
                                    ->url(fn() => TripScheduleResource::getUrl('index'))
                                    ->sort(5),
                                NavigationItem::make('Trips')
                                    ->icon('heroicon-o-map-pin')
                                    ->url(fn() => TripResource::getUrl('index'))
                                    ->sort(6),
                                NavigationItem::make('Vessels')
                                ->icon('heroicon-o-map-pin') 
                                    ->url(fn() => VesselResource::getUrl('index'))
                                    ->sort(7),
                            ]),
                            NavigationGroup::make('Reports')
                            ->items(
                            [
                                NavigationItem::make('Stations')
                                    ->icon('heroicon-o-building-office')
                                    ->url(fn() => DiscountResource::getUrl('index'))
                                    ->sort(1),  
                                NavigationItem::make('Passengers')
                                    ->icon('heroicon-o-users')
                                    ->url(fn() => DiscountResource::getUrl('index'))
                                    ->sort(2),
                                NavigationItem::make('Manifest')
                                    ->icon('heroicon-o-clipboard-document-list')
                                    ->url(fn() => DiscountResource::getUrl('index'))
                                    ->sort(3),  
                                NavigationItem::make('Sales')
                                    ->icon('heroicon-o-chart-bar')
                                    ->url(fn() => DiscountResource::getUrl('index'))
                                    ->sort(4),
                                NavigationItem::make('Voyage Histories')
                                    ->icon('heroicon-o-archive-box')
                                    ->url(fn() => DiscountResource::getUrl('index'))
                                    ->sort(5),  
                                    
                            ]),
                            NavigationGroup::make('Guideliness & Updates')
                            ->items(
                            [
                                NavigationItem::make('FAQs')
                                    ->icon('heroicon-o-question-mark-circle')
                                    ->url(fn() => DiscountResource::getUrl('index'))
                                    ->sort(1),  
                                NavigationItem::make('Policies')
                                    ->icon('heroicon-o-document-text')
                                    ->url(fn() => DiscountResource::getUrl('index'))
                                    ->sort(2),
                                NavigationItem::make('Posts')
                                    ->icon('heroicon-o-newspaper')
                                    ->url(fn() => DiscountResource::getUrl('index'))
                                    ->sort(2), 
                                NavigationItem::make('Ticket Contents')
                                    ->icon('heroicon-o-ticket')
                                    ->url(fn() => DiscountResource::getUrl('index'))
                                    ->sort(2),   
                            ]),

                            NavigationGroup::make('Settings')
                            ->items(
                            [
                                NavigationItem::make('General Settings')
                                    ->icon('heroicon-o-cog')
                                    ->url(fn() => DiscountResource::getUrl('index'))
                                    ->sort(1),  
                                NavigationItem::make('Passenger List')
                                    ->icon('heroicon-o-user-group')
                                    ->url(fn() => DiscountResource::getUrl('index'))
                                    ->sort(2),
                                NavigationItem::make('Roles & Permissions')
                                    ->icon('heroicon-o-key')
                                    ->url(fn() => DiscountResource::getUrl('index'))
                                    ->sort(3), 
                                NavigationItem::make(' SMS Message')
                                    ->icon('heroicon-o-envelope')
                                    ->url(fn() => DiscountResource::getUrl('index'))
                                    ->sort(4),
                                NavigationItem::make(' Users')
                                    ->icon('heroicon-o-users')
                                    ->url(fn() => DiscountResource::getUrl('index'))
                                    ->sort(5),
                                NavigationItem::make(' Voyage')
                                    ->icon('heroicon-o-map')
                                    ->url(fn() => DiscountResource::getUrl('index'))
                                    ->sort(6),   
                            ]),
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
