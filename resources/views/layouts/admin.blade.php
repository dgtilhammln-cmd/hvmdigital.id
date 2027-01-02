<!DOCTYPE html>
<html lang="id" x-data="{
    sidebarOpen: false,
    mobileMenuSheet: false,
    railExpanded: localStorage.getItem('hvm_admin_rail') === '1',
    toggleRail() {
        this.railExpanded = !this.railExpanded;
        try { localStorage.setItem('hvm_admin_rail', this.railExpanded ? '1' : '0'); } catch (e) {}
    }
}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#f4f7f3">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <meta name="apple-mobile-web-app-title" content="HVM Panel">
    <link rel="manifest" href="/admin-manifest.webmanifest">
    <link rel="apple-touch-icon" sizes="180x180" href="/admin-pwa-icon-180.png">
    <title>@yield('title', 'Admin') - HVM Digital</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @php
        $faviconUrl = setting('favicon') ? get_image_url(setting('favicon')) : asset('favicon.ico');
        $faviconExt = pathinfo($faviconUrl, PATHINFO_EXTENSION);
        $faviconType = 'image/x-icon';
        if ($faviconExt === 'png') $faviconType = 'image/png';
        elseif ($faviconExt === 'svg') $faviconType = 'image/svg+xml';
        elseif ($faviconExt === 'webp') $faviconType = 'image/webp';
        elseif (in_array($faviconExt, ['jpg', 'jpeg'])) $faviconType = 'image/jpeg';

        $role = session('admin_role', 'admin');
        $allowedPages = $adminAllowedPages
            ?? session('admin_allowed_pages')
            ?? \App\Models\User::defaultPagesForRole($role);

        $adminLogoUrl = setting('logo')
            ? get_image_url(setting('logo'))
            : (setting('logo_white') ? get_image_url(setting('logo_white')) : asset('images/logohvm.png'));

        $navGroups = [
            [
                'label' => 'Utama',
                'items' => [
                    ['perm'=>'dashboard',          'route'=>'admin.dashboard',              'label'=>'Dashboard',          'icon'=>'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6'],
                    ['perm'=>'analytics',          'route'=>'admin.analytics.index',        'label'=>'Analytics',          'icon'=>'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z'],
                    ['perm'=>'leads',              'route'=>'admin.leads.index',            'label'=>'Leads CRM',          'icon'=>'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z'],
                ],
            ],
            [
                'label' => 'Konten',
                'items' => [
                    ['perm'=>'articles',           'route'=>'admin.articles.index',           'label'=>'Artikel',         'icon'=>'M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z'],
                    ['perm'=>'article-categories', 'route'=>'admin.article-categories.index', 'label'=>'Kategori',        'icon'=>'M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z'],
                    ['perm'=>'articles',           'route'=>'admin.articles.bulk-thumbnails', 'label'=>'Bulk Thumbnail',  'icon'=>'M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z'],
                ],
            ],
            [
                'label' => 'Bisnis & Layanan',
                'items' => [
                    ['perm'=>'services',           'route'=>'admin.services.index',         'label'=>'Layanan',            'icon'=>'M13 10V3L4 14h7v7l9-11h-7z'],
                    ['perm'=>'portfolios',         'route'=>'admin.portfolios.index',       'label'=>'Portfolio',          'icon'=>'M3 7a2 2 0 012-2h4l2 2h8a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2V7z'],
                    ['perm'=>'testimonials',       'route'=>'admin.testimonials.index',     'label'=>'Testimoni',          'icon'=>'M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z'],
                    ['perm'=>'pricing_packages',   'route'=>'admin.pricing_packages.index', 'label'=>'Paket Harga',        'icon'=>'M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z'],
                    ['perm'=>'faqs',               'route'=>'admin.faqs.index',             'label'=>'FAQ',                'icon'=>'M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z'],
                ],
            ],
            [
                'label' => 'Website & SEO',
                'items' => [
                    ['perm'=>'page-management',    'route'=>'admin.page-management.index',  'label'=>'Page Management',    'icon'=>'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z'],
                    ['perm'=>'landing-pages',      'route'=>'admin.landing-pages.index',    'label'=>'Landing Kota',       'icon'=>'M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z'],
                    ['perm'=>'seo',                'route'=>'admin.seo.index',              'label'=>'SEO Settings',       'icon'=>'M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z'],
                    ['perm'=>'hero-slides',        'route'=>'admin.hero-slides.index',      'label'=>'Hero Slider',        'icon'=>'M4 6h16M4 12h16M4 18h16'],
                ],
            ],
            [
                'label' => 'Tim & Program',
                'items' => [
                    ['perm'=>'internships',        'route'=>'admin.internships.index',      'label'=>'Internships',        'icon'=>'M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z'],
                    ['perm'=>'careers',            'route'=>'admin.careers.index',          'label'=>'Karir',              'icon'=>'M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z'],
                    ['perm'=>'megpreneur',         'route'=>'admin.megpreneur.index',       'label'=>'Megpreneur 2026',    'icon'=>'M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z'],
                    ['perm'=>'users',              'route'=>'admin.users.index',            'label'=>'Akses Admin',        'icon'=>'M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z'],
                    ['perm'=>'accounts',           'route'=>'admin.accounts.index',         'label'=>'Data Akun',          'icon'=>'M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0z'],
                    ['perm'=>'orders',             'route'=>'admin.orders.index',           'label'=>'Riwayat Order',      'icon'=>'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01'],
                ],
            ],
        ];

        $navGroups = array_values(array_filter(array_map(function ($group) use ($allowedPages) {
            $group['items'] = array_values(array_filter($group['items'], fn ($item) => in_array($item['perm'], $allowedPages, true)));
            return $group;
        }, $navGroups), fn ($group) => count($group['items']) > 0));

        $topTabs = array_values(array_filter([
            ['perm'=>'dashboard',  'route'=>'admin.dashboard',        'label'=>'Dashboard'],
            ['perm'=>'analytics',  'route'=>'admin.analytics.index',  'label'=>'Analytics'],
            ['perm'=>'articles',   'route'=>'admin.articles.index',   'label'=>'Artikel'],
            ['perm'=>'portfolios', 'route'=>'admin.portfolios.index', 'label'=>'Portfolio'],
            ['perm'=>'leads',      'route'=>'admin.leads.index',      'label'=>'Leads'],
        ], fn ($item) => in_array($item['perm'], $allowedPages, true)));
    @endphp
    <link rel="icon" href="{{ $faviconUrl }}" type="{{ $faviconType }}">
    <link rel="shortcut icon" href="{{ $faviconUrl }}" type="{{ $faviconType }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
    <style>
        [x-cloak] { display: none !important; }
        body, button, input, select, textarea {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
        }
        body.hvm-admin-body {
            background-color: #f4f7f3;
            background-image:
                radial-gradient(640px 360px at 4% 0%, rgba(163, 247, 40, 0.18), transparent 70%),
                radial-gradient(480px 320px at 96% 6%, rgba(163, 247, 40, 0.10), transparent 70%);
            background-attachment: fixed;
            color: #111813;
            margin: 0;
            min-height: 100vh;
        }

        /* Floating Pill Rail (Desktop) & Drawer (Mobile) */
        .hvm-rail {
            position: fixed;
            top: 84px;
            left: 16px;
            bottom: 16px;
            width: 68px;
            z-index: 45;
            display: flex;
            flex-direction: column;
            gap: 10px;
            transition: width 0.24s cubic-bezier(0.22, 1, 0.36, 1), transform 0.28s cubic-bezier(0.22, 1, 0.36, 1);
        }
        .hvm-rail.expanded {
            width: 236px;
        }
        .hvm-rail-pill {
            background: rgba(255, 255, 255, 0.94);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            border: 1px solid #e7ece7;
            border-radius: 999px;
            padding: 8px;
            box-shadow: 0 12px 32px -12px rgba(17, 24, 19, 0.08);
            display: flex;
            flex-direction: column;
            gap: 4px;
        }
        .hvm-rail.expanded .hvm-rail-pill {
            border-radius: 26px;
        }
        .hvm-rail-scroll {
            flex: 1 1 auto;
            overflow-y: auto;
            overflow-x: hidden;
            -webkit-overflow-scrolling: touch;
            overscroll-behavior: contain;
            scrollbar-width: thin;
            scrollbar-color: #d6ddd6 transparent;
            min-height: 0;
            padding: 10px 8px;
        }
        .hvm-rail-scroll::-webkit-scrollbar { width: 4px; }
        .hvm-rail-scroll::-webkit-scrollbar-track { background: transparent; }
        .hvm-rail-scroll::-webkit-scrollbar-thumb { background: #d6ddd6; border-radius: 999px; }

        .hvm-rail-item {
            position: relative;
            flex: 0 0 44px;
            width: 44px;
            height: 44px;
            margin: 0 auto;
            padding: 0;
            border-radius: 999px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 11px;
            color: #64748b;
            font-size: 13px;
            font-weight: 500;
            text-decoration: none;
            border: none;
            background: transparent;
            cursor: pointer;
            transition: background 0.18s ease, color 0.18s ease, transform 0.18s ease;
            white-space: nowrap;
        }
        .hvm-rail.expanded .hvm-rail-item {
            width: 100%;
            margin: 0;
            justify-content: flex-start;
            padding: 0 14px;
        }
        .hvm-rail-item:hover {
            background: #f1f5f1;
            color: #111813;
        }
        .hvm-rail-item.active {
            background: #111813;
            color: #a3f728;
            box-shadow: 0 8px 18px -6px rgba(17, 24, 19, 0.45);
        }
        .hvm-rail-item.active .hvm-rail-label {
            color: #ffffff;
            font-weight: 600;
        }
        .hvm-rail-item svg {
            width: 19px;
            height: 19px;
            flex-shrink: 0;
        }
        .hvm-rail-label {
            display: none;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .hvm-rail.expanded .hvm-rail-label {
            display: inline;
        }

        /* Tooltip when collapsed */
        .hvm-rail:not(.expanded) .hvm-rail-item::after {
            content: attr(data-tooltip);
            position: fixed;
            left: 94px;
            background: #111813;
            color: #fff;
            font-size: 12px;
            font-weight: 500;
            padding: 6px 11px;
            border-radius: 9px;
            opacity: 0;
            pointer-events: none;
            transform: translateX(-4px);
            transition: opacity 0.16s ease, transform 0.16s ease;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.18);
            z-index: 80;
            white-space: nowrap;
        }
        .hvm-rail:not(.expanded) .hvm-rail-item:hover::after {
            opacity: 1;
            transform: translateX(0);
        }

        /* Topbar (fixed so it never disappears when scrolling even with overflow-x: hidden) */
        .hvm-topbar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 50;
            height: calc(68px + env(safe-area-inset-top));
            padding: env(safe-area-inset-top) max(20px, env(safe-area-inset-right)) 0 max(20px, env(safe-area-inset-left));
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            background: rgba(244, 247, 243, 0.86);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border-bottom: 1px solid rgba(226, 234, 225, 0.65);
        }
        .hvm-brand-badge {
            width: 38px;
            height: 38px;
            border-radius: 12px;
            background: #a3f728;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 6px 16px -6px rgba(132, 204, 22, 0.6);
            overflow: hidden;
            flex-shrink: 0;
        }
        .hvm-toptabs {
            display: flex;
            align-items: center;
            gap: 4px;
            background: #ffffff;
            border: 1px solid #e7ece7;
            border-radius: 999px;
            padding: 4px;
            box-shadow: 0 6px 20px -10px rgba(17, 24, 19, 0.07);
        }
        .hvm-toptab {
            padding: 7px 16px;
            border-radius: 999px;
            font-size: 13px;
            font-weight: 500;
            color: #64748b;
            text-decoration: none;
            transition: all 0.18s ease;
            white-space: nowrap;
        }
        .hvm-toptab:hover {
            color: #111813;
        }
        .hvm-toptab.active {
            background: #f3f6f2;
            color: #111813;
            font-weight: 600;
        }
        .hvm-icon-btn {
            width: 38px;
            height: 38px;
            border-radius: 999px;
            background: #ffffff;
            border: 1px solid #e7ece7;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #334155;
            text-decoration: none;
            cursor: pointer;
            transition: all 0.18s ease;
            box-shadow: 0 4px 12px -6px rgba(17, 24, 19, 0.07);
            flex-shrink: 0;
        }
        .hvm-icon-btn:hover {
            background: #111813;
            color: #a3f728;
            border-color: #111813;
        }

        /* Main Area */
        .hvm-main {
            margin-left: 100px;
            padding: calc(82px + env(safe-area-inset-top)) max(24px, env(safe-area-inset-right)) max(32px, env(safe-area-inset-bottom)) 24px;
            min-height: 100vh;
            transition: margin-left 0.24s cubic-bezier(0.22, 1, 0.36, 1);
        }
        .hvm-main.rail-expanded {
            margin-left: 268px;
        }

        /* Reusable Clean Cards & Controls (used by dashboard & legacy CRUD views) */
        .stat-card, .panel {
            background: #ffffff;
            border-radius: 22px;
            padding: 20px 22px;
            box-shadow: 0 10px 30px -14px rgba(17, 24, 19, 0.07);
            border: 1px solid #e9ede9;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .stat-card:hover {
            transform: translateY(-1px);
            box-shadow: 0 14px 34px -14px rgba(17, 24, 19, 0.11);
        }

        .alert-success {
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            color: #15803d;
            padding: 12px 16px;
            border-radius: 14px;
            font-size: 13px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 18px;
        }
        .alert-error {
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #dc2626;
            padding: 12px 16px;
            border-radius: 14px;
            font-size: 13px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 18px;
        }

        .admin-table { width: 100%; border-collapse: collapse; font-size: 13px; }
        .admin-table th {
            text-align: left;
            padding: 11px 14px;
            font-weight: 600;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: #64748b;
            background: #f6f8f6;
            border-bottom: 1px solid #e9ede9;
        }
        .admin-table td {
            padding: 12px 14px;
            border-bottom: 1px solid #f1f4f1;
            color: #1e293b;
            vertical-align: middle;
        }
        .admin-table tr:last-child td { border-bottom: none; }
        .admin-table tr:hover td { background: #f8faf8; }

        .badge-green { background:#e7fad0; color:#2b6c04; padding:3px 10px; border-radius:999px; font-size:11px; font-weight:600; }
        .badge-gray  { background:#f1f5f9; color:#475569; padding:3px 10px; border-radius:999px; font-size:11px; font-weight:600; }
        .badge-blue  { background:#dbeafe; color:#1d4ed8; padding:3px 10px; border-radius:999px; font-size:11px; font-weight:600; }

        .btn-primary {
            background: #a3f728;
            color: #111813;
            padding: 8px 18px;
            border-radius: 999px;
            font-size: 13px;
            font-weight: 700;
            border: none;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            white-space: nowrap;
            flex-shrink: 0;
            transition: transform 0.15s ease, background 0.15s ease;
        }
        .btn-primary:hover { background: #93ea14; transform: translateY(-1px); }
        .btn-dark {
            background: #111813;
            color: #ffffff;
            padding: 8px 18px;
            border-radius: 999px;
            font-size: 13px;
            font-weight: 600;
            border: none;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            white-space: nowrap;
            flex-shrink: 0;
            transition: opacity 0.15s ease;
        }
        .btn-dark:hover { opacity: 0.9; }
        .btn-danger { background:#fee2e2; color:#dc2626; padding:6px 14px; border-radius:999px; font-size:12px; font-weight:600; border:none; cursor:pointer; white-space:nowrap; flex-shrink:0; transition:background 0.2s; }
        .btn-danger:hover { background:#fecaca; }
        .btn-secondary { background:#ffffff; color:#1e293b; padding:8px 16px; border-radius:999px; font-size:13px; font-weight:500; border:1px solid #e2e8e2; cursor:pointer; text-decoration:none; display:inline-flex; align-items:center; justify-content:center; gap:6px; white-space:nowrap; flex-shrink:0; transition:all 0.2s; }
        .btn-secondary:hover { background:#f3f6f2; }

        .form-label { display:block; font-size:13px; font-weight:600; color:#1e293b; margin-bottom:6px; }
        .form-input, .form-select, .form-textarea {
            width:100%;
            padding:10px 14px;
            border:1px solid #dbe2db;
            border-radius:12px;
            font-size:13px;
            background:#fff;
            color:#111813;
            outline:none;
            transition:border-color 0.2s, box-shadow 0.2s;
            box-sizing:border-box;
        }
        .form-textarea { resize:vertical; min-height:100px; }
        .form-input:focus, .form-select:focus, .form-textarea:focus {
            border-color:#5eb300;
            box-shadow:0 0 0 3px rgba(163, 247, 40, 0.22);
        }

        /* Hide mobile hamburger cleanly on desktop */
        @media (min-width: 1024px) {
            .hvm-mobile-only { display: none !important; }
        }
        @media (max-width: 1023px) {
            .hvm-desktop-only { display: none !important; }
        }

        /* Sidebar group dividers & labels */
        .hvm-rail-group-label {
            display: none;
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.09em;
            color: #94a3b8;
            padding: 10px 14px 4px;
            flex-shrink: 0;
        }
        .hvm-rail.expanded .hvm-rail-group-label {
            display: block;
        }
        .hvm-rail-divider {
            height: 1px;
            background: #ebf0eb;
            margin: 6px 10px;
            flex-shrink: 0;
        }
        @media (max-width: 1023px) {
            .hvm-rail .hvm-rail-group-label { display: block !important; }
        }

        /* Crisp Light-Mode Harmony for Legacy Dark Sub-Pages & CMS Forms (Artikel Create/Edit, Analytics, Portfolio, dll.) */
        main .bg-\[\#0d1f15\],
        main .cms-card,
        main [style*="background:#0d1f15"],
        main [style*="background: #0d1f15"] {
            background: #ffffff !important;
            background-color: #ffffff !important;
            border-color: #e8ede8 !important;
            box-shadow: 0 12px 32px -16px rgba(17, 24, 19, 0.08) !important;
            border-radius: 22px !important;
        }
        main .cms-card > div:first-child[style*="background"] {
            border-radius: 22px 22px 0 0 !important;
            box-shadow: none !important;
            border-bottom: 1px solid #e8ede8 !important;
        }
        main .cms-input {
            background: #f8faf8 !important;
            border: 1px solid #dbe2db !important;
            color: #111813 !important;
        }
        main .cms-input:focus {
            background: #ffffff !important;
            border-color: #5eb300 !important;
            box-shadow: 0 0 0 3px rgba(163, 247, 40, 0.22) !important;
        }
        main .cms-input option,
        main optgroup {
            background: #ffffff !important;
            color: #111813 !important;
        }
        main .cms-tab-active {
            color: #2f6f05 !important;
            border-bottom: 2px solid #75c805 !important;
            font-weight: 700 !important;
        }
        main .cms-tab-inactive {
            color: #64748b !important;
        }
        main .cms-tab-inactive:hover {
            color: #111813 !important;
        }
        main .cat-suggestion-item:hover {
            background: #f1f5f1 !important;
        }
        main .bg-\[\#0a1f12\] {
            background-color: #f5f7f5 !important;
            border-color: #dce3dc !important;
            color: #111813 !important;
        }
        main .bg-black\/30, main .bg-black\/35, main .bg-black\/40 {
            background-color: #f4f7f3 !important;
            border-color: #e4eae4 !important;
        }
        main .border-white\/5, main .border-white\/10, main .border-white\/15 {
            border-color: #e8ede8 !important;
        }
        main .divide-white\/5 > :not([hidden]) ~ :not([hidden]) {
            border-color: #eff3ef !important;
        }
        main .bg-white\/5 {
            background-color: #f2f5f2 !important;
        }
        main .bg-white\/10 {
            background-color: #e8ede8 !important;
        }
        main .text-white,
        main .text-white\/90,
        main .text-white\/85,
        main .text-white\/80 {
            color: #111813 !important;
        }
        main .text-white\/75,
        main .text-white\/70,
        main .text-white\/65,
        main .text-white\/60 {
            color: #334155 !important;
        }
        main .text-white\/55,
        main .text-white\/50,
        main .text-white\/45,
        main .text-white\/40,
        main .text-white\/35,
        main .text-white\/30,
        main .text-white\/25 {
            color: #64748b !important;
        }
        /* Uniform electric lime primary buttons across all admin sub-pages */
        main .hvm-keep-white,
        main .hvm-keep-white * {
            color: #ffffff !important;
        }
        main .bg-gradient-to-r,
        main .bg-gradient-to-r:hover {
            background: #a3f728 !important;
            background-image: none !important;
            color: #111813 !important;
            border-radius: 999px !important;
            font-weight: 700 !important;
            white-space: nowrap !important;
            box-shadow: 0 6px 16px -8px rgba(132, 204, 22, 0.7) !important;
        }
        main .bg-gradient-to-r * {
            color: #111813 !important;
        }
        main .bg-\[\#9acb03\] {
            background-color: #a3f728 !important;
            color: #111813 !important;
        }
        /* Lime accent text readability on light surfaces */
        main .text-\[\#9acb03\],
        main .text-\[\#9acb03\]\/70 {
            color: #3b7d04 !important;
        }
        main .bg-\[\#9acb03\]\/5,
        main .bg-\[\#9acb03\]\/10,
        main .bg-\[\#9acb03\]\/15 {
            background-color: #eef9db !important;
        }
        main .bg-green-500\/10,
        main .bg-green-500\/15 {
            background-color: #e7f8ea !important;
        }
        main .text-green-400 {
            color: #15803d !important;
        }
        main .bg-yellow-500\/10,
        main .bg-yellow-500\/15 {
            background-color: #fef3c7 !important;
        }
        main .text-yellow-400 {
            color: #b45309 !important;
        }
        main .bg-red-500\/5,
        main .bg-red-500\/10 {
            background-color: #fef2f2 !important;
        }
        main .text-red-400,
        main .text-red-400\/70 {
            color: #dc2626 !important;
        }
        main .hover\:bg-white\/5:hover,
        main .hover\:bg-white\/2:hover {
            background-color: #f7faf6 !important;
        }
        main .text-cyan-300 {
            color: #0e7490 !important;
        }
        main .bg-cyan-400\/15 {
            background-color: #e0f7fa !important;
        }

        /* Mobile Drawer + iOS Notch & Dynamic Island Safe Zones */
        html, body {
            overflow-x: clip;
            max-width: 100vw;
            touch-action: manipulation;
            -webkit-text-size-adjust: 100%;
        }
        @media (max-width: 1023px) {
            input:not([type="checkbox"]):not([type="radio"]):not([type="file"]),
            select,
            textarea {
                font-size: 16px !important;
            }
        }
        .hvm-backdrop {
            position: fixed;
            inset: 0;
            background: rgba(17, 24, 19, 0.35);
            backdrop-filter: blur(2px);
            z-index: 75;
        }
        @media (max-width: 1023px) {
            .hvm-toptabs { display: none !important; }
            .hvm-rail {
                top: 0;
                left: 0;
                bottom: 0;
                width: 280px !important;
                z-index: 80 !important;
                padding: max(16px, env(safe-area-inset-top)) 16px max(18px, env(safe-area-inset-bottom)) max(16px, env(safe-area-inset-left));
                background: #f4f7f3;
                transform: translateX(-105%);
                box-shadow: 0 20px 50px rgba(0, 0, 0, 0.22);
            }
            .hvm-rail.mobile-open {
                transform: translateX(0);
            }
            .hvm-rail .hvm-rail-pill {
                border-radius: 22px;
            }
            .hvm-rail .hvm-rail-item {
                width: 100% !important;
                margin: 0 !important;
                justify-content: flex-start !important;
                padding: 0 14px !important;
            }
            .hvm-rail .hvm-rail-label {
                display: inline !important;
            }
            .hvm-rail .hvm-rail-group-label {
                display: block !important;
            }
            .hvm-rail .hvm-rail-item::after {
                display: none !important;
            }
            .hvm-main, .hvm-main.rail-expanded {
                margin-left: 0 !important;
                padding: calc(74px + env(safe-area-inset-top)) max(14px, env(safe-area-inset-right)) calc(102px + env(safe-area-inset-bottom)) max(14px, env(safe-area-inset-left));
            }
            .hvm-topbar {
                padding-left: max(14px, env(safe-area-inset-left));
                padding-right: max(14px, env(safe-area-inset-right));
                height: calc(62px + env(safe-area-inset-top));
            }
            main table { display: block; overflow-x: auto; -webkit-overflow-scrolling: touch; }
            main .stat-card, main .panel { padding: 16px; border-radius: 20px; }
        }

        /* Mobile Floating Bottom Navbar (Light Theme Match) */
        .hvm-bottom-nav {
            display: none;
        }
        @media (max-width: 1023px) {
            .hvm-bottom-nav {
                position: fixed;
                left: 50%;
                transform: translateX(-50%);
                bottom: max(14px, env(safe-area-inset-bottom));
                z-index: 60;
                display: flex;
                align-items: center;
                gap: 8px;
                padding: 7px;
                border-radius: 999px;
                background: rgba(255, 255, 255, 0.94);
                backdrop-filter: blur(18px);
                -webkit-backdrop-filter: blur(18px);
                border: 1px solid #e4ebe4;
                box-shadow: 0 18px 40px -12px rgba(17, 24, 19, 0.18), 0 0 0 1px rgba(255, 255, 255, 0.6) inset;
                max-width: calc(100vw - 24px);
            }
            .hvm-bnav-icon {
                height: 46px;
                min-width: 46px;
                padding: 0 12px;
                border-radius: 999px;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                gap: 0;
                background: #f1f5f1;
                color: #475569;
                text-decoration: none;
                flex-shrink: 0;
                overflow: hidden;
                transition: all 0.28s cubic-bezier(0.22, 1, 0.36, 1);
                -webkit-tap-highlight-color: transparent;
            }
            .hvm-bnav-icon .bnav-lbl {
                max-width: 0;
                opacity: 0;
                font-size: 12px;
                font-weight: 700;
                white-space: nowrap;
                overflow: hidden;
                transition: max-width 0.28s cubic-bezier(0.22, 1, 0.36, 1), opacity 0.2s ease, margin 0.28s ease;
            }
            .hvm-bnav-icon:active { transform: scale(0.93); }
            .hvm-bnav-icon.active {
                background: #111813;
                color: #a3f728;
                padding: 0 15px;
                box-shadow: 0 8px 18px -6px rgba(17, 24, 19, 0.4);
            }
            .hvm-bnav-icon.active .bnav-lbl {
                max-width: 80px;
                opacity: 1;
                margin-left: 6px;
                color: #ffffff;
            }
            .hvm-bnav-menu {
                height: 46px;
                padding: 0 16px;
                border-radius: 999px;
                border: none;
                background: #b7fb2a;
                color: #111813;
                font-size: 13px;
                font-weight: 800;
                display: inline-flex;
                align-items: center;
                gap: 6px;
                cursor: pointer;
                flex-shrink: 0;
                box-shadow: 0 8px 24px -4px rgba(163, 247, 40, 0.55);
                -webkit-tap-highlight-color: transparent;
            }
            .hvm-bnav-menu:active { transform: scale(0.95); }
        }

        /* Mobile Bottom Sheet Menu */
        .hvm-sheet-backdrop {
            position: fixed;
            inset: 0;
            z-index: 70;
            background: rgba(17, 24, 19, 0.38);
            backdrop-filter: blur(4px);
            -webkit-backdrop-filter: blur(4px);
        }
        .hvm-sheet {
            position: fixed;
            left: 0;
            right: 0;
            bottom: 0;
            z-index: 71;
            max-height: 82vh;
            background: #ffffff;
            border-radius: 28px 28px 0 0;
            padding: 12px max(18px, env(safe-area-inset-right)) max(22px, env(safe-area-inset-bottom)) max(18px, env(safe-area-inset-left));
            box-shadow: 0 -20px 50px rgba(17, 24, 19, 0.16);
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }
        .hvm-sheet-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 10px;
            overflow-y: auto;
            -webkit-overflow-scrolling: touch;
            padding: 4px 0 12px;
        }
        .hvm-sheet-tile {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 11px 12px;
            border-radius: 16px;
            background: #f5f7f5;
            border: 1px solid #e9ede9;
            text-decoration: none;
            color: #111813;
            font-size: 13px;
            font-weight: 700;
            min-width: 0;
            cursor: pointer;
            transition: background 0.15s ease, transform 0.12s ease;
        }
        .hvm-sheet-tile:active { transform: scale(0.97); background: #ecf2ec; }
        .hvm-sheet-tile .tile-icon {
            width: 34px;
            height: 34px;
            border-radius: 999px;
            background: #b7fb2a;
            color: #111813;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .hvm-sheet-tile span.tile-label {
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        /* Splash Logo Screen */
        #hvm-pwa-splash {
            position: fixed;
            inset: 0;
            z-index: 99999;
            background: radial-gradient(520px 360px at 50% 35%, rgba(163, 247, 40, 0.22), transparent 72%), #f4f7f3;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 18px;
            padding: env(safe-area-inset-top) 24px env(safe-area-inset-bottom);
            transition: opacity 0.35s ease, visibility 0.35s ease;
        }
        #hvm-pwa-splash.hide { opacity: 0; visibility: hidden; pointer-events: none; }
        .hvm-splash-bar { width: 120px; height: 4px; border-radius: 999px; background: #e1e8e0; overflow: hidden; }
        .hvm-splash-bar > span { display: block; height: 100%; width: 45%; border-radius: 999px; background: #a3f728; animation: hvmSplashLoad 1s ease-in-out infinite; }
        @keyframes hvmSplashLoad { 0% { transform: translateX(-100%); } 100% { transform: translateX(260%); } }

        /* PIN Lock Screen (iOS Keypad Style) */
        #hvm-pin-overlay {
            position: fixed;
            inset: 0;
            z-index: 99990;
            background: radial-gradient(520px 360px at 50% 10%, rgba(163, 247, 40, 0.20), transparent 72%), rgba(244, 247, 243, 0.98);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
            display: none;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: max(24px, env(safe-area-inset-top)) 20px max(28px, env(safe-area-inset-bottom));
        }
        #hvm-pin-overlay.open { display: flex; }
        .hvm-pin-dots { display: flex; gap: 14px; margin: 22px 0 28px; }
        .hvm-pin-dot { width: 14px; height: 14px; border-radius: 999px; border: 2px solid #cbd5cb; background: transparent; transition: all 0.16s ease; }
        .hvm-pin-dot.filled { background: #111813; border-color: #111813; transform: scale(1.1); }
        .hvm-pin-dots.shake { animation: hvmShake 0.32s ease; }
        @keyframes hvmShake { 0%,100% { transform: translateX(0); } 25% { transform: translateX(-8px); } 75% { transform: translateX(8px); } }
        .hvm-pin-pad { display: grid; grid-template-columns: repeat(3, 72px); gap: 14px; }
        .hvm-pin-key {
            width: 72px; height: 72px; border-radius: 999px;
            background: #ffffff; border: 1px solid #e4eae4;
            font-size: 24px; font-weight: 700; color: #111813;
            cursor: pointer; display: flex; align-items: center; justify-content: center;
            box-shadow: 0 8px 20px -10px rgba(17, 24, 19, 0.10);
            transition: transform 0.1s ease, background 0.15s ease;
            user-select: none; -webkit-tap-highlight-color: transparent;
        }
        .hvm-pin-key:active { transform: scale(0.93); background: #a3f728; }
        .hvm-pin-key.muted { font-size: 12px; font-weight: 600; color: #64748b; background: transparent; border-color: transparent; box-shadow: none; }
    </style>
</head>
<body class="hvm-admin-body">

{{-- Mobile Backdrop --}}
<div x-show="sidebarOpen" x-cloak @click="sidebarOpen = false" class="hvm-backdrop lg:hidden"></div>

{{-- TOPBAR --}}
<header class="hvm-topbar">
    <div style="display:flex;align-items:center;gap:12px;min-width:0;">
        <button type="button" @click="sidebarOpen = !sidebarOpen" class="hvm-icon-btn hvm-mobile-only" aria-label="Buka menu">
            <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
        </button>

        <a href="{{ route('admin.dashboard') }}" style="display:flex;align-items:center;gap:10px;text-decoration:none;flex-shrink:0;">
            <img src="{{ $adminLogoUrl }}" alt="{{ setting('site_name', 'HVM Digital') }}" style="height:26px;width:auto;max-width:150px;object-fit:contain;display:block;filter:brightness(0);">
        </a>
    </div>

    {{-- Center Horizontal Pill Tabs (Desktop) --}}
    <nav class="hvm-toptabs hidden lg:flex" aria-label="Navigasi cepat">
        @foreach($topTabs as $tab)
            @php $tabActive = request()->routeIs($tab['route']) || request()->routeIs(str_replace('.index', '', $tab['route']) . '*'); @endphp
            <a href="{{ route($tab['route']) }}" class="hvm-toptab {{ $tabActive ? 'active' : '' }}">{{ $tab['label'] }}</a>
        @endforeach
    </nav>

    {{-- Right Controls --}}
    <div style="display:flex;align-items:center;gap:8px;flex-shrink:0;">
        <a href="{{ route('home') }}" target="_blank" rel="noopener noreferrer" class="hvm-icon-btn" title="Lihat Website">
            <svg width="17" height="17" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
        </a>
        @if(in_array('settings', $allowedPages, true))
        <a href="{{ route('admin.settings.index') }}" class="hvm-icon-btn" title="Pengaturan">
            <svg width="17" height="17" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065zM15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
        </a>
        @endif
        @php
            $topAvatarPath = '';
            $activeAdminId = session('admin_id') ?: session('admin_user_id') ?: auth()->id();
            if ($activeAdminId) {
                \App\Models\User::ensureAvatarSchema();
                $topAvatarPath = (string) (optional(\App\Models\User::find($activeAdminId))->avatar ?? '');
                session(['admin_avatar' => $topAvatarPath]);
            }
            $topAvatarUrl = $topAvatarPath !== '' ? get_image_url($topAvatarPath) : '';
        @endphp
        <a href="{{ route('admin.profile.edit') }}" style="width:38px;height:38px;border-radius:999px;background:#111813;color:#a3f728;font-weight:700;font-size:13px;display:flex;align-items:center;justify-content:center;text-decoration:none;overflow:hidden;border:2px solid #e7ece7;box-shadow:0 6px 16px -6px rgba(17,24,19,0.35);" title="Profil Saya ({{ session('admin_name','Admin') }})">
            @if($topAvatarUrl)
                <img src="{{ $topAvatarUrl }}" alt="{{ session('admin_name','Admin') }}" style="width:100%;height:100%;object-fit:cover;display:block;">
            @else
                {{ strtoupper(substr(session('admin_name','A'), 0, 1)) }}
            @endif
        </a>
    </div>
</header>

{{-- FLOATING SLIM SIDEBAR RAIL --}}
<aside class="hvm-rail" :class="{ 'expanded': railExpanded, 'mobile-open': sidebarOpen }" aria-label="Menu admin">
    {{-- Mobile drawer header --}}
    <div class="flex lg:hidden items-center justify-between px-1 pb-1">
        <div style="display:flex;align-items:center;gap:10px;">
            <img src="{{ $adminLogoUrl }}" alt="{{ setting('site_name', 'HVM Digital') }}" style="height:24px;width:auto;max-width:140px;object-fit:contain;filter:brightness(0);">
        </div>
        <button type="button" @click="sidebarOpen = false" class="hvm-icon-btn" aria-label="Tutup menu">
            <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
    </div>

    {{-- Grouped Sidebar Rail --}}
    <div class="hvm-rail-pill hvm-rail-scroll">
        <button type="button" @click="toggleRail()" class="hvm-rail-item hvm-desktop-only" data-tooltip="Perluas / Ciutkan">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" :d="railExpanded ? 'M15 19l-7-7 7-7' : 'M9 5l7 7-7 7'"/>
            </svg>
            <span class="hvm-rail-label" style="font-size:12px;color:#64748b;">Ciutkan Menu</span>
        </button>

        @foreach($navGroups as $gIndex => $group)
            @if($gIndex > 0)
                <div class="hvm-rail-divider"></div>
            @endif
            <div class="hvm-rail-group-label">{{ $group['label'] }}</div>
            @foreach($group['items'] as $item)
                @php
                    $active = $item['route'] === 'admin.articles.index'
                        ? (request()->routeIs('admin.articles.*') && !request()->routeIs('admin.articles.bulk-thumbnails*'))
                        : (request()->routeIs($item['route']) || request()->routeIs(str_replace('.index', '', $item['route']) . '*'));
                @endphp
                <a href="{{ route($item['route']) }}"
                   class="hvm-rail-item {{ $active ? 'active' : '' }}"
                   data-tooltip="{{ $item['label'] }}"
                   @click="sidebarOpen = false">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="{{ $item['icon'] }}"/>
                    </svg>
                    <span class="hvm-rail-label">{{ $item['label'] }}</span>
                </a>
            @endforeach
        @endforeach
    </div>

    {{-- Bottom Utility Pill (Profil, PIN Lock, Settings & Logout) --}}
    <div class="hvm-rail-pill">
        <a href="{{ route('admin.profile.edit') }}" class="hvm-rail-item {{ request()->routeIs('admin.profile*') ? 'active' : '' }}" data-tooltip="Profil Saya">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
            <span class="hvm-rail-label">Profil Saya</span>
        </a>
        <button type="button" onclick="window.hvmPinOpen && window.hvmPinOpen()" class="hvm-rail-item" data-tooltip="PIN &amp; Kunci Layar">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
            <span class="hvm-rail-label">Kunci PIN</span>
        </button>
        @if(in_array('settings', $allowedPages, true))
            @php $settingActive = request()->routeIs('admin.settings*'); @endphp
            <a href="{{ route('admin.settings.index') }}" class="hvm-rail-item {{ $settingActive ? 'active' : '' }}" data-tooltip="Pengaturan">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065zM15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                <span class="hvm-rail-label">Pengaturan</span>
            </a>
        @endif
        <form method="POST" action="{{ route('admin.logout') }}" style="margin:0;">
            @csrf
            <button type="submit" class="hvm-rail-item" style="width:100%;color:#dc2626;" data-tooltip="Logout">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                <span class="hvm-rail-label">Logout</span>
            </button>
        </form>
    </div>
</aside>

{{-- MAIN CONTENT --}}
<main class="hvm-main" :class="{ 'rail-expanded': railExpanded }">
    @if(session('success') && !str_starts_with(strtolower(trim((string) session('success'))), 'selamat datang'))
    <div class="alert-success">
        <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        {{ session('success') }}
    </div>
    @endif
    @if(session('error'))
    <div class="alert-error">
        <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        {{ session('error') }}
    </div>
    @endif
    @if($errors->any())
    <div class="alert-error" style="flex-direction:column;align-items:flex-start;">
        <div style="display:flex;align-items:center;gap:8px;font-weight:600;margin-bottom:6px;">
            <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
            Terdapat kesalahan:
        </div>
        <ul style="margin:0;padding-left:20px;">@foreach($errors->all() as $e)<li style="font-size:12px;">{{ $e }}</li>@endforeach</ul>
    </div>
    @endif

    @yield('content')
</main>

{{-- Mobile Floating Bottom Dock (Matches Reference in Light Theme) --}}
@php
    $bnavDash = request()->routeIs('admin.dashboard');
    $bnavAna  = request()->routeIs('admin.analytics*');
    $bnavArt  = request()->routeIs('admin.articles*');
    $bnavLead = request()->routeIs('admin.leads*');
    $sheetItems = [];
    foreach ($navGroups as $g) {
        foreach ($g['items'] as $it) {
            $sheetItems[] = $it;
        }
    }
@endphp
<nav class="hvm-bottom-nav" aria-label="Navigasi bawah mobile">
    <a href="{{ route('admin.dashboard') }}" class="hvm-bnav-icon {{ $bnavDash ? 'active' : '' }}" aria-label="Home">
        <svg width="20" height="20" fill="currentColor" viewBox="0 0 24 24"><path d="M12 3l9 8h-3v9h-5v-6h-2v6H6v-9H3l9-8z"/></svg>
        <span class="bnav-lbl">Home</span>
    </a>
    @if(in_array('analytics', $allowedPages, true))
    <a href="{{ route('admin.analytics.index') }}" class="hvm-bnav-icon {{ $bnavAna ? 'active' : '' }}" aria-label="Analytics">
        <svg width="20" height="20" fill="currentColor" viewBox="0 0 24 24"><path d="M11 2v20c-5.07-.5-9-4.79-9-10s3.93-9.5 9-10zm2 0v8.99h8.99c-.47-4.72-4.27-8.52-8.99-8.99zm0 11v9c4.72-.47 8.52-4.27 8.99-9H13z"/></svg>
        <span class="bnav-lbl">Analytics</span>
    </a>
    @endif
    @if(in_array('articles', $allowedPages, true))
    <a href="{{ route('admin.articles.index') }}" class="hvm-bnav-icon {{ $bnavArt ? 'active' : '' }}" aria-label="Artikel">
        <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2"/></svg>
        <span class="bnav-lbl">Artikel</span>
    </a>
    @endif
    @if(in_array('leads', $allowedPages, true))
    <a href="{{ route('admin.leads.index') }}" class="hvm-bnav-icon {{ $bnavLead ? 'active' : '' }}" aria-label="Leads">
        <svg width="20" height="20" fill="currentColor" viewBox="0 0 24 24"><path d="M16 11c1.66 0 2.99-1.34 2.99-3S17.66 5 16 5s-3 1.34-3 3 1.34 3 3 3zm-8 0c1.66 0 2.99-1.34 2.99-3S9.66 5 8 5 5 6.34 5 8s1.34 3 3 3zm0 2c-2.33 0-7 1.17-7 3.5V19h14v-2.5c0-2.33-4.67-3.5-7-3.5zm8 0c-.29 0-.62.02-.97.05 1.16.84 1.97 1.97 1.97 3.45V19h6v-2.5c0-2.33-4.67-3.5-7-3.5z"/></svg>
        <span class="bnav-lbl">Leads</span>
    </a>
    @endif
    <button type="button" class="hvm-bnav-menu" @click="mobileMenuSheet = true">
        <svg width="17" height="17" fill="currentColor" viewBox="0 0 24 24"><circle cx="5" cy="7" r="2"/><circle cx="12" cy="7" r="2"/><circle cx="19" cy="7" r="2"/><circle cx="5" cy="17" r="2"/><circle cx="12" cy="17" r="2"/><circle cx="19" cy="17" r="2"/></svg>
        Menu
    </button>
</nav>

{{-- Mobile Bottom Sheet Menu (Matches Reference Image 3 in Light Theme) --}}
<div x-show="mobileMenuSheet" x-cloak @click="mobileMenuSheet = false" class="hvm-sheet-backdrop lg:hidden" x-transition.opacity></div>
<div x-show="mobileMenuSheet" x-cloak class="hvm-sheet lg:hidden"
     x-transition:enter="transition ease-out duration-220"
     x-transition:enter-start="translate-y-full"
     x-transition:enter-end="translate-y-0"
     x-transition:leave="transition ease-in duration-180"
     x-transition:leave-start="translate-y-0"
     x-transition:leave-end="translate-y-full">
    <div style="width:42px;height:4px;border-radius:999px;background:#d6dfd6;margin:0 auto 12px;flex-shrink:0;"></div>
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:14px;flex-shrink:0;">
        <div>
            <div style="font-size:15px;font-weight:800;color:#111813;">{{ session('admin_name', 'Admin') }}</div>
            <div style="font-size:10px;font-weight:700;letter-spacing:0.08em;color:#64748b;text-transform:uppercase;">{{ $role === 'admin' ? 'SUPER ADMIN' : $role }}</div>
        </div>
        <button type="button" @click="mobileMenuSheet = false" class="hvm-icon-btn" aria-label="Tutup menu">
            <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
    </div>

    <div class="hvm-sheet-grid">
        @foreach($sheetItems as $item)
            <a href="{{ route($item['route']) }}" class="hvm-sheet-tile" @click="mobileMenuSheet = false">
                <span class="tile-icon">
                    <svg width="17" height="17" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $item['icon'] }}"/></svg>
                </span>
                <span class="tile-label">{{ $item['label'] }}</span>
            </a>
        @endforeach
        <a href="{{ route('admin.profile.edit') }}" class="hvm-sheet-tile" @click="mobileMenuSheet = false">
            <span class="tile-icon">
                <svg width="17" height="17" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
            </span>
            <span class="tile-label">Profil Saya</span>
        </a>
        <button type="button" class="hvm-sheet-tile" @click="mobileMenuSheet = false; window.hvmPinOpen && window.hvmPinOpen()">
            <span class="tile-icon">
                <svg width="17" height="17" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
            </span>
            <span class="tile-label">Kunci PIN</span>
        </button>
        @if(in_array('settings', $allowedPages, true))
        <a href="{{ route('admin.settings.index') }}" class="hvm-sheet-tile" @click="mobileMenuSheet = false">
            <span class="tile-icon">
                <svg width="17" height="17" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065zM15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            </span>
            <span class="tile-label">Settings</span>
        </a>
        @endif
    </div>

    <form method="POST" action="{{ route('admin.logout') }}" style="margin-top:6px;flex-shrink:0;">
        @csrf
        <button type="submit" style="width:100%;height:48px;border-radius:16px;background:#fef2f2;border:1px solid #fecaca;color:#dc2626;font-size:13px;font-weight:700;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:8px;">
            <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
            Keluar (Logout)
        </button>
    </form>
</div>

{{-- Splash Logo Screen --}}
<div id="hvm-pwa-splash" aria-hidden="true">
    <img src="{{ $adminLogoUrl }}" alt="{{ setting('site_name', 'HVM Digital') }}" style="height:38px;width:auto;object-fit:contain;filter:brightness(0);">
    <div class="hvm-splash-bar"><span></span></div>
</div>

{{-- 6-Digit PIN Lock Overlay --}}
<div id="hvm-pin-overlay" role="dialog" aria-modal="true" aria-label="Kunci PIN Admin">
    <img src="{{ $adminLogoUrl }}" alt="{{ setting('site_name', 'HVM Digital') }}" style="height:28px;width:auto;object-fit:contain;margin-bottom:14px;filter:brightness(0);">
    <div id="hvm-pin-title" style="font-size:18px;font-weight:800;color:#111813;">Masukkan PIN</div>
    <div id="hvm-pin-sub" style="font-size:12px;color:#64748b;margin-top:4px;text-align:center;max-width:260px;">Kunci layar cepat 6 digit untuk keamanan di perangkat ini.</div>
    <div id="hvm-pin-dots" class="hvm-pin-dots">
        <span class="hvm-pin-dot"></span><span class="hvm-pin-dot"></span><span class="hvm-pin-dot"></span>
        <span class="hvm-pin-dot"></span><span class="hvm-pin-dot"></span><span class="hvm-pin-dot"></span>
    </div>
    <div class="hvm-pin-pad">
        <button type="button" class="hvm-pin-key" data-digit="1">1</button>
        <button type="button" class="hvm-pin-key" data-digit="2">2</button>
        <button type="button" class="hvm-pin-key" data-digit="3">3</button>
        <button type="button" class="hvm-pin-key" data-digit="4">4</button>
        <button type="button" class="hvm-pin-key" data-digit="5">5</button>
        <button type="button" class="hvm-pin-key" data-digit="6">6</button>
        <button type="button" class="hvm-pin-key" data-digit="7">7</button>
        <button type="button" class="hvm-pin-key" data-digit="8">8</button>
        <button type="button" class="hvm-pin-key" data-digit="9">9</button>
        <button type="button" class="hvm-pin-key muted" id="hvm-pin-cancel">Batal</button>
        <button type="button" class="hvm-pin-key" data-digit="0">0</button>
        <button type="button" class="hvm-pin-key muted" id="hvm-pin-back">Hapus</button>
    </div>
    <form method="POST" action="{{ route('admin.logout') }}" onsubmit="try{localStorage.removeItem('hvm_admin_pin_sha256');sessionStorage.removeItem('hvm_pin_unlocked');}catch(e){}" style="margin-top:22px;">
        @csrf
        <button type="submit" style="background:none;border:none;color:#dc2626;font-size:12px;font-weight:600;cursor:pointer;text-decoration:underline;">
            Lupa PIN? Logout &amp; Login Ulang
        </button>
    </form>
</div>

@php
    $currentAdminHasPin = false;
    $activeAdminPinId = session('admin_id') ?: session('admin_user_id') ?: auth()->id();
    if ($activeAdminPinId) {
        \App\Models\User::ensurePinSchema();
        $currentAdminHasPin = (bool) optional(\App\Models\User::find($activeAdminPinId))->admin_pin_hash;
    }
@endphp
<script>
(function () {
    // 0. Lock accidental pinch-zoom in iOS/Android PWA
    ['gesturestart', 'gesturechange', 'gestureend'].forEach((evt) => {
        document.addEventListener(evt, (e) => e.preventDefault(), { passive: false });
    });

    // 1. Register lightweight Admin Service Worker
    if ('serviceWorker' in navigator) {
        navigator.serviceWorker.register('/admin-sw.js', { scope: '/admin' }).catch(() => {});
    }

    // 2. Splash Screen (once per session for smooth instant feel)
    const splash = document.getElementById('hvm-pwa-splash');
    if (splash) {
        if (sessionStorage.getItem('hvm_splash_shown') === '1') {
            splash.classList.add('hide');
        } else {
            sessionStorage.setItem('hvm_splash_shown', '1');
            setTimeout(() => splash.classList.add('hide'), 800);
        }
    }

    // 3. 6-Digit PIN Lock (Synced in Server Database so Browser & iOS/Android PWA match 100%)
    const CSRF     = document.querySelector('meta[name="csrf-token"]')?.content || '';
    const SAVE_URL = @js(route('admin.profile.pin.save'));
    const VER_URL  = @js(route('admin.profile.pin.verify'));
    const CLR_URL  = @js(route('admin.profile.pin.clear'));
    const BG_KEY   = 'hvm_admin_last_hidden';

    let hasPin = {{ $currentAdminHasPin ? 'true' : 'false' }};
    const overlay   = document.getElementById('hvm-pin-overlay');
    const titleEl   = document.getElementById('hvm-pin-title');
    const subEl     = document.getElementById('hvm-pin-sub');
    const dotsWrap  = document.getElementById('hvm-pin-dots');
    const dots      = Array.from(dotsWrap ? dotsWrap.querySelectorAll('.hvm-pin-dot') : []);
    const cancelBtn = document.getElementById('hvm-pin-cancel');
    let mode = 'unlock'; // 'unlock' | 'setup1' | 'setup2'
    let buffer = '';
    let tempFirst = '';
    let busy = false;

    function renderDots() {
        dots.forEach((d, i) => d.classList.toggle('filled', i < buffer.length));
    }
    function shake(msg) {
        if (subEl && msg) subEl.textContent = msg;
        dotsWrap?.classList.remove('shake');
        void dotsWrap?.offsetWidth;
        dotsWrap?.classList.add('shake');
        buffer = '';
        renderDots();
    }
    function showOverlay(nextMode) {
        mode = nextMode;
        buffer = '';
        tempFirst = '';
        renderDots();
        if (mode === 'unlock') {
            titleEl.textContent = 'Masukkan PIN';
            subEl.textContent = 'Buka kunci panel admin HVM Digital.';
            cancelBtn.style.visibility = 'hidden';
        } else {
            titleEl.textContent = 'Atur PIN 6 Digit';
            subEl.textContent = 'PIN tersinkron otomatis ke browser & aplikasi PWA.';
            cancelBtn.style.visibility = 'visible';
        }
        overlay.classList.add('open');
    }
    function closeOverlay() {
        overlay.classList.remove('open');
        buffer = '';
        renderDots();
    }

    async function handleComplete() {
        if (busy) return;
        if (mode === 'setup1') {
            tempFirst = buffer;
            buffer = '';
            renderDots();
            mode = 'setup2';
            titleEl.textContent = 'Ulangi PIN 6 Digit';
            subEl.textContent = 'Masukkan ulang PIN yang sama untuk konfirmasi.';
            return;
        }
        if (mode === 'setup2') {
            if (buffer !== tempFirst) {
                mode = 'setup1';
                tempFirst = '';
                titleEl.textContent = 'Atur PIN 6 Digit';
                shake('PIN tidak cocok, silakan ulangi dari awal.');
                return;
            }
            busy = true;
            try {
                const res = await fetch(SAVE_URL, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF },
                    body: JSON.stringify({ pin: buffer }),
                });
                if (!res.ok) throw new Error();
                hasPin = true;
                sessionStorage.setItem('hvm_pin_unlocked', '1');
                closeOverlay();
            } catch (e) {
                shake('Gagal menyimpan PIN, coba lagi.');
            } finally {
                busy = false;
            }
            return;
        }

        busy = true;
        try {
            const res = await fetch(VER_URL, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF },
                body: JSON.stringify({ pin: buffer }),
            });
            const data = await res.json();
            if (res.ok && data.success) {
                sessionStorage.setItem('hvm_pin_unlocked', '1');
                closeOverlay();
            } else {
                shake(data.message || 'PIN salah, coba lagi.');
            }
        } catch (e) {
            shake('Koneksi terganggu, coba lagi.');
        } finally {
            busy = false;
        }
    }

    overlay?.querySelectorAll('[data-digit]').forEach(btn => {
        btn.addEventListener('click', () => {
            if (busy || buffer.length >= 6) return;
            buffer += btn.dataset.digit;
            renderDots();
            if (buffer.length === 6) setTimeout(handleComplete, 80);
        });
    });
    document.getElementById('hvm-pin-back')?.addEventListener('click', () => {
        if (busy) return;
        buffer = buffer.slice(0, -1);
        renderDots();
    });
    cancelBtn?.addEventListener('click', () => {
        if (mode !== 'unlock') closeOverlay();
    });

    // Clear server PIN when user clicks "Lupa PIN? Logout & Login Ulang"
    overlay?.querySelector('form')?.addEventListener('submit', () => {
        try {
            navigator.sendBeacon?.(CLR_URL);
            sessionStorage.removeItem('hvm_pin_unlocked');
        } catch (e) {}
    });

    // Global trigger from sidebar / mobile bottom sheet
    window.hvmPinOpen = function () {
        if (!hasPin) {
            showOverlay('setup1');
        } else {
            sessionStorage.removeItem('hvm_pin_unlocked');
            showOverlay('unlock');
        }
    };

    // Keyboard support on desktop
    window.addEventListener('keydown', (e) => {
        if (!overlay?.classList.contains('open') || busy) return;
        if (/^[0-9]$/.test(e.key) && buffer.length < 6) {
            buffer += e.key;
            renderDots();
            if (buffer.length === 6) setTimeout(handleComplete, 80);
        } else if (e.key === 'Backspace') {
            buffer = buffer.slice(0, -1);
            renderDots();
        }
    });

    // Auto-lock on new session (browser OR PWA!) or after >2 min in background
    if (hasPin && sessionStorage.getItem('hvm_pin_unlocked') !== '1') {
        showOverlay('unlock');
    }
    document.addEventListener('visibilitychange', () => {
        if (document.hidden) {
            localStorage.setItem(BG_KEY, String(Date.now()));
        } else if (hasPin) {
            const last = Number(localStorage.getItem(BG_KEY) || 0);
            if (last && Date.now() - last > 2 * 60 * 1000) {
                sessionStorage.removeItem('hvm_pin_unlocked');
                showOverlay('unlock');
            }
        }
    });
})();
</script>

@stack('scripts')

{{-- First-Open PWA Permission Modal (Notifikasi Push + Lokasi) --}}
<div id="hvm-perm-modal" style="display:none;position:fixed;inset:0;z-index:120;background:rgba(17,24,19,0.52);backdrop-filter:blur(8px);-webkit-backdrop-filter:blur(8px);align-items:center;justify-content:center;padding:20px;">
    <div style="width:100%;max-width:380px;background:#ffffff;border:1px solid #e6ece6;border-radius:26px;padding:24px 22px;box-shadow:0 24px 60px -18px rgba(17,24,19,0.28);font-family:'Plus Jakarta Sans',sans-serif;">
        <div style="width:46px;height:46px;border-radius:16px;background:#eef9db;color:#2f6f05;display:flex;align-items:center;justify-content:center;margin-bottom:14px;">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
        </div>
        <h3 style="margin:0 0 6px;font-size:18px;font-weight:800;color:#111813;letter-spacing:-0.02em;">Aktifkan Notifikasi &amp; Lokasi</h3>
        <p style="margin:0 0 16px;font-size:13px;line-height:1.5;color:#64748b;">
            Dapatkan pemberitahuan real-time saat <strong>artikel terpublish dari draft</strong> atau ada <strong>lead baru masuk</strong> ke HVM Digital, serta akses lokasi perangkat untuk fitur admin mobile.
        </p>
        <div style="display:flex;flex-direction:column;gap:8px;margin-bottom:18px;font-size:12px;color:#334155;">
            <div style="display:flex;align-items:center;gap:10px;padding:10px 12px;border-radius:14px;background:#f7faf6;border:1px solid #e8efe6;">
                <span style="width:8px;height:8px;border-radius:99px;background:#65a30d;flex-shrink:0;"></span>
                <span><strong>Notifikasi Push:</strong> artikel publish &amp; prospek baru</span>
            </div>
            <div style="display:flex;align-items:center;gap:10px;padding:10px 12px;border-radius:14px;background:#f7faf6;border:1px solid #e8efe6;">
                <span style="width:8px;height:8px;border-radius:99px;background:#0ea5e9;flex-shrink:0;"></span>
                <span><strong>Akses Lokasi:</strong> deteksi lokasi aktif saat buka PWA</span>
            </div>
        </div>
        <div style="display:flex;flex-direction:column;gap:8px;">
            <button id="hvm-perm-allow" type="button" style="width:100%;border:0;border-radius:14px;padding:12px 16px;background:#a3f728;color:#111813;font-size:13.5px;font-weight:800;cursor:pointer;">
                Aktifkan Sekarang
            </button>
            <button id="hvm-perm-later" type="button" style="width:100%;border:1px solid #e2e8e2;border-radius:14px;padding:10px 16px;background:#ffffff;color:#64748b;font-size:12.5px;font-weight:600;cursor:pointer;">
                Nanti Saja
            </button>
        </div>
        <p id="hvm-perm-msg" style="margin:10px 0 0;font-size:11.5px;color:#475569;text-align:center;display:none;"></p>
    </div>
</div>

<script>
(() => {
    const CSRF = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const DISMISS_KEY = 'hvm_pwa_perm_prompt_v1';
    const LOC_KEY = 'hvm_pwa_location_status_v1';

    function urlBase64ToUint8Array(base64String) {
        const padding = '='.repeat((4 - (base64String.length % 4)) % 4);
        const base64 = (base64String + padding).replace(/-/g, '+').replace(/_/g, '/');
        const raw = atob(base64);
        const out = new Uint8Array(raw.length);
        for (let i = 0; i < raw.length; i++) out[i] = raw.charCodeAt(i);
        return out;
    }

    async function ensureSw() {
        if (!('serviceWorker' in navigator)) return null;
        let reg = await navigator.serviceWorker.getRegistration('/admin-sw.js');
        if (!reg) {
            reg = await navigator.serviceWorker.register('/admin-sw.js', { scope: '/' });
        }
        return navigator.serviceWorker.ready;
    }

    async function subscribePush() {
        if (!('Notification' in window) || !('PushManager' in window)) {
            return { ok: false, reason: 'Browser ini belum mendukung Web Push (di iOS, tambahkan ke Layar Utama dulu).' };
        }
        const perm = Notification.permission === 'granted'
            ? 'granted'
            : await Notification.requestPermission();
        if (perm !== 'granted') {
            return { ok: false, reason: perm === 'denied' ? 'Izin notifikasi diblokir di pengaturan browser/HP.' : 'Izin notifikasi belum disetujui.' };
        }

        const reg = await ensureSw();
        if (!reg) return { ok: false, reason: 'Service Worker tidak tersedia.' };

        const cfgRes = await fetch('/admin/push/config', { headers: { 'Accept': 'application/json' } });
        if (!cfgRes.ok) return { ok: false, reason: 'Gagal mengambil kunci VAPID server.' };
        const cfg = await cfgRes.json();

        let sub = await reg.pushManager.getSubscription();
        if (!sub) {
            sub = await reg.pushManager.subscribe({
                userVisibleOnly: true,
                applicationServerKey: urlBase64ToUint8Array(cfg.publicKey),
            });
        }

        const json = sub.toJSON();
        const saveRes = await fetch('/admin/push/subscribe', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': CSRF,
            },
            body: JSON.stringify({
                endpoint: json.endpoint,
                keys: json.keys,
                contentEncoding: 'aes128gcm',
            }),
        });
        if (!saveRes.ok) return { ok: false, reason: 'Gagal menyimpan langganan notifikasi.' };
        return { ok: true, subscription: sub };
    }

    function requestLocation() {
        return new Promise((resolve) => {
            if (!('geolocation' in navigator)) {
                localStorage.setItem(LOC_KEY, 'unsupported');
                return resolve({ ok: false, status: 'unsupported' });
            }
            navigator.geolocation.getCurrentPosition(
                (pos) => {
                    localStorage.setItem(LOC_KEY, 'granted');
                    localStorage.setItem('hvm_pwa_last_loc', JSON.stringify({
                        lat: pos.coords.latitude,
                        lng: pos.coords.longitude,
                        at: Date.now(),
                    }));
                    resolve({ ok: true, status: 'granted' });
                },
                (err) => {
                    const st = err.code === 1 ? 'denied' : 'unavailable';
                    localStorage.setItem(LOC_KEY, st);
                    resolve({ ok: false, status: st });
                },
                { enableHighAccuracy: false, timeout: 8000, maximumAge: 60000 }
            );
        });
    }

    async function sendTestPush() {
        const res = await fetch('/admin/push/test', {
            method: 'POST',
            headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF },
        });
        return res.json();
    }

    window.hvmPush = {
        subscribe: subscribePush,
        requestLocation,
        sendTest: sendTestPush,
        getState: () => ({
            supported: ('Notification' in window) && ('PushManager' in window),
            notif: ('Notification' in window) ? Notification.permission : 'unsupported',
            location: localStorage.getItem(LOC_KEY) || 'prompt',
        }),
    };

    // Silently keep push subscription synced if user already granted notification permission
    if (('Notification' in window) && Notification.permission === 'granted' && ('PushManager' in window)) {
        subscribePush().catch(() => {});
    }

    // Show onboarding modal on first open when notification permission hasn't been decided yet
    const modal = document.getElementById('hvm-perm-modal');
    const allowBtn = document.getElementById('hvm-perm-allow');
    const laterBtn = document.getElementById('hvm-perm-later');
    const msgEl = document.getElementById('hvm-perm-msg');

    const shouldPrompt = () => {
        if (!('Notification' in window) || !('PushManager' in window)) return false;
        if (Notification.permission !== 'default') return false;
        return localStorage.getItem(DISMISS_KEY) !== '1';
    };

    if (modal && shouldPrompt()) {
        setTimeout(() => { modal.style.display = 'flex'; }, 900);
    }

    laterBtn?.addEventListener('click', () => {
        localStorage.setItem(DISMISS_KEY, '1');
        modal.style.display = 'none';
    });

    allowBtn?.addEventListener('click', async () => {
        allowBtn.disabled = true;
        allowBtn.textContent = 'Mengaktifkan...';
        if (msgEl) { msgEl.style.display = 'block'; msgEl.textContent = 'Meminta izin notifikasi & lokasi...'; }
        const [pRes] = await Promise.all([subscribePush(), requestLocation()]);
        if (pRes.ok) {
            localStorage.setItem(DISMISS_KEY, '1');
            if (msgEl) msgEl.textContent = 'Notifikasi push aktif!';
            setTimeout(() => { modal.style.display = 'none'; }, 650);
        } else {
            allowBtn.disabled = false;
            allowBtn.textContent = 'Coba Lagi';
            if (msgEl) msgEl.textContent = pRes.reason || 'Izin belum diaktifkan.';
        }
    });
})();
</script>
</body>
</html>
