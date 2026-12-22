<?php

declare(strict_types=1);

namespace App\Providers\Filament;

use App\Filament\Auth\AppAuthentication;
use App\Filament\AvatarProviders\LocalAvatarProvider;
use App\Http\Controllers\LegalDocumentController;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Widgets\AccountWidget;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\Facades\Route;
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
            // Drugi składnik jest obowiązkowy: bez aplikacji z kodami panel prowadzi najpierw do jej dodania (D121).
            // Własna klasa aplikacji z kodami, żeby kod odzyskiwania przechodził za pierwszym kliknięciem (#112).
            ->multiFactorAuthentication([AppAuthentication::make()->recoverable()], isRequired: true)
            ->profile()
            ->strictAuthorization()
            ->brandName('EraCampera')
            ->colors([
                'primary' => '#A85712',
            ])
            // Awatar bez zewnętrznej usługi: domyślny dostawca wysyłał inicjał i adres IP do ui-avatars.com (#113).
            ->defaultAvatarProvider(LocalAvatarProvider::class)
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\Filament\Widgets')
            ->widgets([
                AccountWidget::class,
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
            ])
            // Projekt dokumentu widać tylko tutaj, po zalogowaniu (s14-2). Wymaganego kodu z aplikacji
            // Filament pilnuje tylko na swoich stronach, więc własna trasa dokłada go sama (#30).
            ->authenticatedRoutes(function (Panel $panel): void {
                Route::get('/legal-documents/{document}/preview', [LegalDocumentController::class, 'preview'])
                    ->middleware($panel->getMultiFactorAuthenticationRequiredMiddleware())
                    ->name('legal-documents.preview');
            });
    }
}
