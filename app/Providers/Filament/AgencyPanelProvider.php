<?php

namespace App\Providers\Filament;

use Filament\Pages;
use Filament\Panel;
use App\Models\Company;
use Filament\PanelProvider;
use App\Filament\Pages\AddPayment;
use Filament\View\PanelsRenderHook;
use Filament\Support\Enums\MaxWidth;
use Illuminate\Support\Facades\Blade;
use Filament\Navigation\NavigationGroup;
use Filament\Http\Middleware\Authenticate;
use App\Filament\Agency\Widgets\TransportChart;
use App\Filament\Pages\Tenancy\EditTeamProfile;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Filament\Http\Middleware\AuthenticateSession;
use App\Filament\Agency\Widgets\CompanyOverviewStats;
use App\Filament\Agency\Widgets\RevenuePerMonthChart;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use App\Filament\Agency\Widgets\TransportsPerMonthChart;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use App\Filament\Agency\Widgets\VehicleTypeDistributionChart;
use Althinect\FilamentSpatieRolesPermissions\Middleware\SyncSpatiePermissionsWithFilamentTenants;

class AgencyPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->id('agency')
            ->path('partner')
            ->tenantRoutePrefix('account')
            ->favicon(asset('favicon.ico'))
            ->brandLogoHeight('3rem')
            ->brandLogo(asset('logo.png'))
            ->brandName('Loban')
            ->darkModeBrandLogo(asset('logo.png'))
            ->login()
            ->sidebarCollapsibleOnDesktop()
            ->colors([
                'primary' => '#673de6',
            ])

            ->userMenuItems([

            ])

            ->discoverResources(in: app_path(path: 'Filament/Agency/Resources'), for: 'App\\Filament\\Agency\\Resources')
            ->discoverPages(in: app_path('Filament/Agency/Pages'), for: 'App\\Filament\\Agency\\Pages')
            ->pages([
                Pages\Dashboard::class,
                \App\Filament\Agency\Pages\AddPayment::class
            ])
            ->unsavedChangesAlerts()
            ->navigationGroups([
                NavigationGroup::make()
                    ->label('Gestion des resources')
                    ->icon('heroicon-o-folder')
                    ->collapsed(true)
                    ->extraSidebarAttributes(['class' => 'partner-group']),
                NavigationGroup::make()
                    ->label('Corridors')
                    ->icon('heroicon-o-globe-europe-africa')
                    ->collapsed(true)
                    ->extraSidebarAttributes(['class' => 'corridor-group']),
                NavigationGroup::make()
                    ->label('Paramètres')
                    ->icon('heroicon-o-cog-6-tooth')
                    ->collapsed(true)
                    ->extraSidebarAttributes(['class' => 'settings-group']),
            ])
            ->maxContentWidth(MaxWidth::Full)
            ->discoverWidgets(in: app_path('Filament/Agency/Widgets'), for: 'App\\Filament\\Agency\\Widgets')
            ->widgets([
                CompanyOverviewStats::class,
                TransportChart::class,
                RevenuePerMonthChart::class,
                VehicleTypeDistributionChart::class,
                TransportsPerMonthChart::class,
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
            ])
            ->tenantMiddleware([
                SyncSpatiePermissionsWithFilamentTenants::class,
            ], isPersistent: true)
            ->tenant(Company::class, slugAttribute: 'slug')
            ->tenantProfile(EditTeamProfile::class);
    }
}
