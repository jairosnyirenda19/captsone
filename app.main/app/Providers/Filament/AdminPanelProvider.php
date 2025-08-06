<?php

namespace App\Providers\Filament;

use Filament\Pages;
use Filament\Panel;
use Filament\Widgets;
use Filament\PanelProvider;
use App\Filament\Auth\Login;
use Filament\Navigation\MenuItem;
use Filament\Support\Colors\Color;
use Filament\Http\Middleware\Authenticate;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\AuthenticateSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use CharrafiMed\GlobalSearchModal\GlobalSearchModalPlugin;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->id('admin')
            ->path('admin')
            ->login(action: Login::class)
            ->passwordReset()
            ->userMenuItems([ 
                // 'profile' => MenuItem::make()
                //     ->icon('heroicon-o-user-circle')
                //     ->url(fn (): string => UserProfile::getUrl()),
                MenuItem::make()
                    ->label('Dashboard')
                    ->icon('heroicon-o-chart-pie')
                    ->url('/app'),
                MenuItem::make()
                    ->label('System Monitoring')
                    ->icon('heroicon-o-cpu-chip')
                    ->url('/admin/system-monitoring/pulse')
                    ->openUrlInNewTab()
            ])
            ->colors([
                'primary' => Color::Purple,
            ])
            ->favicon(asset('dist/images/logos/favicon.png'))
            ->discoverResources(in: app_path('Filament/Admin/Resources'), for: 'App\\Filament\\Admin\\Resources')
            ->discoverPages(in: app_path('Filament/Admin/Pages'), for: 'App\\Filament\\Admin\\Pages')
            ->pages([
                Pages\Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Admin/Widgets'), for: 'App\\Filament\\Admin\\Widgets')
            ->widgets([
                Widgets\AccountWidget::class,
                Widgets\FilamentInfoWidget::class,
            ])
            ->plugins([
                GlobalSearchModalPlugin::make(),
                //FilamentShieldPlugin::make()
            ])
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
                \App\Http\Middleware\UpgradeToHttpsUnderNgrok::class,
                \App\Http\Middleware\VerifyIsAdmin::class
            ])
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}
