<?php

namespace App\Providers\Filament;

use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use App\Filament\Pages\Auth\EditProfile;
use App\Filament\Widgets\ActiveBatchesWidget;
use App\Filament\Widgets\FeedAndMortalityChart;
use App\Filament\Widgets\FlockByShedChart;
use App\Filament\Widgets\PoultryStatsOverview;
use App\Models\PoultrySettings;
use Filament\Actions\Action;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Support\Enums\Width;
use Filament\Support\Icons\Heroicon;
use Filament\View\PanelsRenderHook;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->login()
            ->databaseNotifications()
            ->databaseNotificationsPolling('30s')
            ->profile(EditProfile::class, isSimple: false)
            ->userMenuItems([
                'change_password' => Action::make('change_password')
                    ->label('Change Password')
                    ->icon(Heroicon::OutlinedKey)
                    ->schema([
                        TextInput::make('current_password')
                            ->label('Current Password')
                            ->password()
                            ->revealable()
                            ->required()
                            ->currentPassword(),
                        TextInput::make('new_password')
                            ->label('New Password')
                            ->password()
                            ->revealable()
                            ->required()
                            ->minLength(8)
                            ->same('new_password_confirmation'),
                        TextInput::make('new_password_confirmation')
                            ->label('Confirm New Password')
                            ->password()
                            ->revealable()
                            ->required(),
                    ])
                    ->action(function (array $data): void {
                        auth()->user()->update([
                            'password' => Hash::make($data['new_password']),
                        ]);

                        Notification::make()
                            ->title('Password updated successfully')
                            ->success()
                            ->send();
                    }),
            ])
            ->brandName('Birnihigo Farms')
            ->brandLogo(fn () => view('filament.brand-logo'))
            ->brandLogoHeight('2.25rem')
            ->favicon(function (): string {
                try {
                    $logo = PoultrySettings::query()->with('company')->first()?->company?->logo;
                    if ($logo) {
                        return Storage::disk('public')->url($logo);
                    }
                } catch (\Throwable) {
                    // Fallback before migrations run
                }

                return asset('favicon.ico');
            })
            ->sidebarCollapsibleOnDesktop()
            ->maxContentWidth(Width::Full)
            ->renderHook(
                PanelsRenderHook::HEAD_END,
                fn () => '<style>html { font-size: 13.5px; } .fi-wi-stats-overview-stat-value { font-size: 1.35rem !important; }</style>',
            )
            ->colors([
                'primary' => Color::Emerald,
                'warning' => Color::Amber,
            ])
            ->navigationGroups([
                'Flock Management',
                'Vaccination',
                'Feed Mill',
                'Hatchery',
                'Contract Farming',
                'Processing & Cold Chain',
                'Sales & Parties',
                'Inventory & Manufacturing',
                'Reports',
                'Setup & Settings',
            ])
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\Filament\Widgets')
            ->widgets([
                PoultryStatsOverview::class,
                FeedAndMortalityChart::class,
                FlockByShedChart::class,
                ActiveBatchesWidget::class,
            ])
            ->middleware([
                DisableBladeIconComponents::class,
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                ShareErrorsFromSession::class,
                PreventRequestForgery::class,
                AuthenticateSession::class,
                SubstituteBindings::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}
