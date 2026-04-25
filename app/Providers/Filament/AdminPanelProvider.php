<?php

namespace App\Providers\Filament;

use Filament\Pages;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Enums\MaxWidth;
use Filament\Navigation\NavigationGroup;
use Filament\Http\Middleware\Authenticate;
use App\Filament\Widgets\TopCompaniesTable;
use App\Filament\Widgets\VehicleUsagePieChart;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Cookie\Middleware\EncryptCookies;
use App\Filament\Widgets\SuperAdminStatsOverview;
use App\Filament\Widgets\TransportsPerMonthChart;
use Filament\Http\Middleware\AuthenticateSession;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use App\Filament\Widgets\TransportsStatusBreakdownChart;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;


class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->sidebarCollapsibleOnDesktop()
            ->profile()
            ->sidebarFullyCollapsibleOnDesktop()
            ->favicon(asset('favicon.ico'))
            ->brandLogoHeight('3rem')
            ->brandLogo(asset('logo.png'))
            ->brandName('Loban')
            ->darkModeBrandLogo(asset('logo.png'))
            ->id('admin')
            ->path('our-team-core')
            ->login()
            ->colors([
                'primary' => '#673de6',
            ])
            ->navigationGroups([
                NavigationGroup::make()
                    ->label('Comptes & Transactions')
                    ->icon('heroicon-o-wallet')
                    ->collapsed(true)
                    ->extraSidebarAttributes(['class' => 'transaction-group']),
                NavigationGroup::make()
                    ->label('Partenaires & Gestion')
                    ->icon('heroicon-o-user-group')
                    ->collapsed(true)
                    ->extraSidebarAttributes(['class' => 'partner-group']),
                NavigationGroup::make()
                    ->label('Paramètres')
                    ->icon('heroicon-o-cog-6-tooth')
                    ->collapsed(true)
                    ->extraSidebarAttributes(['class' => 'settings-group']),
                NavigationGroup::make()
                    ->label('Accès & Sécurité')
                    ->icon('heroicon-o-finger-print')
                    ->collapsed(true)
                    ->extraSidebarAttributes(['class' => 'security-group']),
            ])
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\\Filament\\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\\Filament\\Pages')
            ->pages([
                Pages\Dashboard::class,
            ])
            ->unsavedChangesAlerts()
            ->maxContentWidth(MaxWidth::Full)
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\\Filament\\Widgets')
            ->widgets([
                SuperAdminStatsOverview::class,
                TransportsPerMonthChart::class,
                TransportsStatusBreakdownChart::class,
                VehicleUsagePieChart::class,
                TopCompaniesTable::class,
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
            ])
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}
