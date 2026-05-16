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
use Filament\Navigation\NavigationGroup;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('manage')
            ->login()
            ->brandLogo(fn () => view('filament.logo'))
            ->brandLogoHeight('2.5rem')
            ->favicon(asset('favicon.ico'))
            ->userMenuItems([
                \Filament\Navigation\MenuItem::make()
                    ->label('Kunjungi Berita/Home')
                    ->url(fn (): string => url('/'))
                    ->icon('heroicon-o-globe-alt'),
            ])
            ->colors([
                'primary' => Color::Orange,
                'danger' => Color::Red,
                'info' => Color::Blue,
                'success' => Color::Green,
                'warning' => Color::Amber,
            ])
            ->font('Poppins')
            ->sidebarCollapsibleOnDesktop()
            ->renderHook(
                \Filament\View\PanelsRenderHook::HEAD_END,
                fn (): string => \Illuminate\Support\Facades\Blade::render('<style>
                    /* Premium App Background */
                    .fi-body { background-color: #f8fafc !important; }
                    .dark .fi-body { background-color: #020617 !important; }
                    
                    .fi-topbar { background-color: rgba(255, 255, 255, 0.8) !important; backdrop-filter: blur(12px) !important; border-bottom: 1px solid rgba(226, 232, 240, 0.8) !important; }
                    .dark .fi-topbar { background-color: rgba(15, 23, 42, 0.8) !important; border-bottom: 1px solid rgba(30, 41, 59, 0.8) !important; }

                    /* Sidebar Restyling (Light/Dark) */
                    .fi-sidebar { background-color: #ffffff !important; border-right: 1px solid #e2e8f0 !important; box-shadow: 4px 0 24px rgba(0,0,0,0.03) !important; z-index: 40 !important; }
                    .dark .fi-sidebar { background-color: #020617 !important; border-right: 1px solid #1e293b !important; box-shadow: 4px 0 24px rgba(0,0,0,0.5) !important; }
                    
                    .fi-sidebar-header { background-color: #ffffff !important; border-bottom: 1px solid #e2e8f0 !important; }
                    .dark .fi-sidebar-header { background-color: #020617 !important; border-bottom: 1px solid rgba(255,255,255,0.05) !important; }
                    
                    .fi-sidebar-nav { background-color: transparent !important; }
                    
                    /* Sidebar Items (Light) */
                    .fi-sidebar-item-button { color: #475569 !important; transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1) !important; border-radius: 0.5rem !important; margin: 0.125rem 0.5rem !important; padding: 0.5rem 0.75rem !important; }
                    .fi-sidebar-item-button:hover { background-color: #f1f5f9 !important; color: #0f172a !important; transform: translateX(4px); }
                    .fi-sidebar-group-label { color: #64748b !important; font-weight: 700 !important; font-size: 0.75rem !important; letter-spacing: 0.05em !important; text-transform: uppercase !important; padding-left: 0.75rem !important; }
                    .fi-sidebar-item-active > .fi-sidebar-item-button { background-color: rgba(249, 115, 22, 0.1) !important; color: #f97316 !important; }
                    .fi-sidebar-item-active > .fi-sidebar-item-button:hover { transform: none; }
                    .fi-sidebar-item-icon { color: #94a3b8 !important; transition: color 0.2s !important; }
                    .fi-sidebar-item-button:hover .fi-sidebar-item-icon { color: #475569 !important; }
                    .fi-sidebar-item-active .fi-sidebar-item-icon { color: #f97316 !important; }

                    /* Sidebar Items (Dark) */
                    .dark .fi-sidebar-item-button { color: #94a3b8 !important; }
                    .dark .fi-sidebar-item-button:hover { background-color: rgba(255,255,255,0.05) !important; color: #f8fafc !important; }
                    .dark .fi-sidebar-group-label { color: #475569 !important; }
                    .dark .fi-sidebar-item-icon { color: #64748b !important; }
                    .dark .fi-sidebar-item-button:hover .fi-sidebar-item-icon { color: #cbd5e1 !important; }
                    
                    /* Modern Cards & Widgets */
                    .fi-ta-ctn, .fi-wi-stats-overview-stat, .fi-wi-chart, .fi-fo-wizard {
                        background-color: white !important;
                        border: 1px solid rgba(226, 232, 240, 0.8) !important;
                        border-radius: 1rem !important;
                        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.02), 0 2px 4px -2px rgba(0, 0, 0, 0.02), 0 10px 15px -3px rgba(0, 0, 0, 0.03) !important;
                        transition: transform 0.2s ease, box-shadow 0.2s ease !important;
                    }
                    .dark .fi-ta-ctn, .dark .fi-wi-stats-overview-stat, .dark .fi-wi-chart, .dark .fi-fo-wizard {
                        background-color: #0f172a !important;
                        border-color: #1e293b !important;
                        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.2) !important;
                    }
                    
                    .fi-wi-stats-overview-stat:hover {
                        transform: translateY(-2px) !important;
                        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.05), 0 4px 6px -4px rgba(0, 0, 0, 0.05) !important;
                    }
                    .dark .fi-wi-stats-overview-stat:hover {
                        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.3) !important;
                    }
                    
                    /* Professional Tables */
                    .fi-ta-header { padding: 1.5rem 1.5rem 1rem !important; }
                    .fi-ta-content { border-top: 1px solid #f1f5f9 !important; }
                    .dark .fi-ta-content { border-top-color: #1e293b !important; }
                    
                    .fi-ta-row { transition: background-color 0.15s !important; }
                    .fi-ta-row:hover { background-color: #f8fafc !important; }
                    .dark .fi-ta-row:hover { background-color: #1e293b !important; }
                    
                    th.fi-ta-header-cell { background-color: #fff !important; color: #64748b !important; font-weight: 600 !important; font-size: 0.8125rem !important; text-transform: uppercase !important; letter-spacing: 0.025em !important; padding-top: 1rem !important; padding-bottom: 1rem !important; }
                    .dark th.fi-ta-header-cell { background-color: #0f172a !important; color: #94a3b8 !important; }
                    
                    /* Elegant Inputs & Forms */
                    .fi-fo-field-wrp .fi-input, .fi-fo-field-wrp select, .fi-fo-field-wrp textarea {
                        border-radius: 0.5rem !important;
                        border: 1px solid #e2e8f0 !important;
                        background-color: #f8fafc !important;
                        transition: all 0.2s !important;
                        box-shadow: inset 0 1px 2px rgba(0,0,0,0.01) !important;
                        color: #0f172a !important;
                    }
                    .dark .fi-fo-field-wrp .fi-input, .dark .fi-fo-field-wrp select, .dark .fi-fo-field-wrp textarea {
                        border-color: #334155 !important;
                        background-color: #1e293b !important;
                        color: #f8fafc !important;
                    }
                    
                    .fi-fo-field-wrp .fi-input:focus, .fi-fo-field-wrp select:focus, .fi-fo-field-wrp textarea:focus {
                        background-color: white !important;
                        border-color: #f97316 !important;
                        box-shadow: 0 0 0 3px rgba(249, 115, 22, 0.1) !important;
                    }
                    .dark .fi-fo-field-wrp .fi-input:focus, .dark .fi-fo-field-wrp select:focus, .dark .fi-fo-field-wrp textarea:focus {
                        background-color: #0f172a !important;
                    }
                    
                    /* "Bengkel" Buttons */
                    .fi-btn-color-primary {
                        background: linear-gradient(135deg, #f97316 0%, #ea580c 100%) !important;
                        border: none !important;
                        box-shadow: 0 4px 6px -1px rgba(234, 88, 12, 0.2), 0 2px 4px -2px rgba(234, 88, 12, 0.1) !important;
                        transition: all 0.2s ease !important;
                        color: white !important;
                    }
                    .fi-btn-color-primary:hover {
                        background: linear-gradient(135deg, #fb923c 0%, #f97316 100%) !important;
                        box-shadow: 0 6px 8px -1px rgba(234, 88, 12, 0.3), 0 4px 6px -2px rgba(234, 88, 12, 0.2) !important;
                        transform: translateY(-1px) !important;
                    }
                    
                    /* Badges */
                    .fi-badge { border-radius: 9999px !important; font-weight: 600 !important; padding: 0.125rem 0.625rem !important; }
                </style>')
            )
            ->navigationGroups([
                NavigationGroup::make()
                    ->label('Transaksi')
                    ->icon('heroicon-o-clipboard-document-check')
                    ->collapsed(false),
                NavigationGroup::make()
                    ->label('Master Data')
                    ->icon('heroicon-o-circle-stack')
                    ->collapsed(false),
                NavigationGroup::make()
                    ->label('Manajemen')
                    ->icon('heroicon-o-adjustments-horizontal')
                    ->collapsed(false),
            ])
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\\Filament\\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\\Filament\\Pages')
            ->pages([
                Pages\Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\\Filament\\Widgets')
            ->widgets([])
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
            ->spa();
    }
}
