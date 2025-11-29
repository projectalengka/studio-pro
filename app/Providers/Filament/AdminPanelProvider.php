<?php

namespace App\Providers\Filament;

use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Widgets;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminPanelProvider extends PanelProvider
{
   public function panel(Panel $panel): Panel
{
    return $panel
    ->sidebarCollapsibleOnDesktop()
        ->default()
        ->id('admin')
        ->path('admin')
        ->login()
        ->profile() // <--- TAMBAHKAN INI (Halaman Edit Profile)
       ->plugin(\Saade\FilamentFullCalendar\FilamentFullCalendarPlugin::make())
        ->darkMode(true) // Wajib Dark Mode biar futuristik
        ->spa() // Single Page App (Pindah halaman tanpa loading browser)
        ->renderHook(
            'panels::head.end',
            fn (): string => '<link rel="stylesheet" href="' . asset('css/futuristic.css') . '">'
        )
        // ----------------------------
        // --- TAMBAHAN BRANDING DI SINI ---
        ->brandName('Studio Pro') // Nama Studio Anda
        ->brandLogo(asset('images/logo.png')) // Logo Gambar
        ->brandLogoHeight('3rem') // Ukuran Logo
        ->favicon(asset('images/logo.png')) // Ikon di Tab Browser
        // ---------------------------------
        ->colors([
            'primary' => \Filament\Support\Colors\Color::Indigo, // Bisa ganti warna tema (Amber, Blue, Rose, dll)
        ])
        // ... (kode lainnya biarkan)
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\\Filament\\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\\Filament\\Pages')
            ->pages([
                Pages\Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\\Filament\\Widgets')
            ->widgets([
                Widgets\AccountWidget::class,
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
