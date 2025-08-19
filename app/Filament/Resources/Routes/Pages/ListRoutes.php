<?php


namespace App\Filament\Resources\Routes\Pages;

use App\Filament\Resources\Routes\RouteResource;
use App\Models\Route;
use Filament\Resources\Pages\ListRecords;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Placeholder;
use Filament\Notifications\Notification;

class ListRoutes extends ListRecords
{
    protected static string $resource = RouteResource::class;

    protected function getHeaderActions(): array
    {
        $locations = [
            'Hilongos' => 'Hilongos',
            'Ubay'     => 'Ubay',
            'Marangog' => 'Marangog',
        ];

        return [
            Action::make('addRoute')
                ->label('New Route')
                ->icon('heroicon-o-plus')
                ->color('success')
                ->modalHeading('Create route')
                ->modalSubmitActionLabel('Create')
                ->modalWidth('2x1')
                ->form([
                    Placeholder::make('info')
                        ->content('
                            ## Route Information
                            Creating a new route will automatically generate its reverse route.
                        ')
                        ->extraAttributes(['class' => 'prose-sm text-sm mb-4'])
                        ->columnSpan(2),

                    Select::make('origin')
                        ->label('Origin')
                        ->placeholder('Select or create an origin')
                        ->required()
                        ->options($locations)
                        ->searchable()
                        ->reactive()                                                                                                                                      
                        ->extraAttributes(['class' => 'text-sm'])
                        ->columnSpan(1)
                        ->createOptionForm([
                            TextInput::make('name')->required()->label('Location name')->extraAttributes(['class' => 'text-sm']),
                        ]),

                    Select::make('destination')
                        ->label('Destination')
                        ->placeholder('Select a destination')
                        ->required()
                        ->options(fn (callable $get) => array_filter(
                            $locations,
                            fn ($label) => $label !== $get('origin')
                        ))
                        ->searchable()
                        ->extraAttributes(['class' => 'text-sm'])
                        ->columnSpan(1)
                        ->createOptionForm([
                            TextInput::make('name')->required()->label('Location name')->extraAttributes(['class' => 'text-sm']),
                        ]),

                    FileUpload::make('origin_image')
                        ->label('Origin Image')
                        ->image()
                        ->imagePreviewHeight(120)
                        ->maxSize(2048)
                        ->helperText('PNG/JPG up to 2MB.')
                        ->extraAttributes(['class' => 'transition-shadow duration-150 rounded-lg'])
                        ->columnSpan(1),

                    FileUpload::make('destination_image')
                        ->label('Destination Image')
                        ->image()
                        ->imagePreviewHeight(120)
                        ->maxSize(2048)
                        ->helperText('PNG/JPG up to 2MB.')
                        ->extraAttributes(['class' => 'transition-shadow duration-150 rounded-lg'])
                        ->columnSpan(1),
                ])
                ->action(function (array $data) {
                    if (isset($data['origin'], $data['destination']) && $data['origin'] === $data['destination']) {
                        Notification::make()
                            ->title('Origin and destination must be different.')
                            ->danger()
                            ->send();

                        return;
                    }

                    if (!empty($data['origin_image']) && is_object($data['origin_image']) && method_exists($data['origin_image'], 'store')) {
                        $data['origin_image'] = $data['origin_image']->store('routes', 'public');
                    }

                    if (!empty($data['destination_image']) && is_object($data['destination_image']) && method_exists($data['destination_image'], 'store')) {
                        $data['destination_image'] = $data['destination_image']->store('routes', 'public');
                    }

                    $route = Route::create($data);

                    Notification::make()
                        ->title('Route Created')
                        ->body('Route "' . ($route->origin ?? '—') . ' → ' . ($route->destination ?? '—') . '" created successfully.')
                        ->icon('heroicon-o-check-circle')
                        ->success()
                        ->send();
                }),
            ];
    }
}