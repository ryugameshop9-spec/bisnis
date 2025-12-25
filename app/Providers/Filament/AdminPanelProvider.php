<?php

namespace App\Providers\Filament;

use App\Filament\Pages\Settings;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Pages\Dashboard;
use Filament\Support\Enums\Width;
use Filament\Support\Colors\Color;
use Filament\Navigation\NavigationItem;
use Filament\Navigation\NavigationGroup;
use Filament\Http\Middleware\Authenticate;
use Filament\Navigation\NavigationBuilder;
use App\Filament\Resources\Users\UserResource;
use function Filament\Support\original_request;
use Illuminate\Session\Middleware\StartSession;
use App\Filament\Resources\Orders\OrderResource;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Filament\Http\Middleware\AuthenticateSession;
use App\Filament\Resources\Products\ProductResource;
use App\Filament\Resources\Vouchers\VoucherResource;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use App\Filament\Resources\Categories\CategoryResource;
use Filament\Http\Middleware\DisableBladeIconComponents;
use App\Filament\Resources\QnaSections\QnaSectionResource;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use App\Filament\Resources\VariantTypes\VariantTypeResource;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use App\Filament\Resources\PaymentMethods\PaymentMethodResource;
use App\Filament\Pages\TermsCondition; // add page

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
                'primary' => Color::Sky,
            ])
            ->font('poppins')
            ->maxContentWidth(Width::Full)
            ->sidebarCollapsibleOnDesktop()
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\Filament\Widgets')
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
            ->navigation(function (NavigationBuilder $builder): NavigationBuilder {
                return $builder
                    ->items([
                        NavigationItem::make('Dashboard')
                            ->icon('heroicon-o-home')
                            ->isActiveWhen(fn(): bool => original_request()->routeIs('filament.admin.pages.dashboard'))
                            ->url(fn(): string => Dashboard::getUrl()),
                    ])
                    ->groups([
                        NavigationGroup::make('Management Product')
                            ->items([
                                ...CategoryResource::getNavigationItems(),
                                ...ProductResource::getNavigationItems(),
                                ...VariantTypeResource::getNavigationItems(),
                            ]),
                        NavigationGroup::make('Management Order')
                            ->items([
                                ...OrderResource::getNavigationItems(),
                                ...PaymentMethodResource::getNavigationItems(),
                                ...VoucherResource::getNavigationItems(),
                            ]),
                        NavigationGroup::make('Management Store')
                                ->items([
                                ...UserResource::getNavigationItems(),
                                NavigationItem::make('Settings')
                                    ->icon('heroicon-o-cog-6-tooth')
                                    ->isActiveWhen(fn(): bool => original_request()->routeIs('filament.admin.pages.settings'))
                                    ->url(fn(): string => Settings::getUrl()),
                            ]),
                        NavigationGroup::make('Management Website')
                            ->items([
                                ...QnaSectionResource::getNavigationItems(),
                                NavigationItem::make('Syarat & Ketentuan')
                                    ->icon('heroicon-o-document-text')
                                    ->isActiveWhen(fn(): bool => original_request()->routeIs('filament.admin.pages.terms-condition'))
                                    ->url(fn(): string => TermsCondition::getUrl()),
                            ]),
                    ]);
            })
            ->plugins([
                //...
            ]);;
    }
}
