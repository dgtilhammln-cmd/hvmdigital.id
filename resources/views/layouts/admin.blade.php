<!DOCTYPE html>
<html lang="id" x-data="{
    sidebarOpen: false,
    railExpanded: localStorage.getItem('hvm_admin_rail') === '1',
    toggleRail() {
        this.railExpanded = !this.railExpanded;
        try { localStorage.setItem('hvm_admin_rail', this.railExpanded ? '1' : '0'); } catch (e) {}
    }
}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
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

        /* Topbar */
        .hvm-topbar {
            position: sticky;
            top: 0;
            z-index: 40;
            height: 68px;
            padding: 0 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            background: rgba(244, 247, 243, 0.82);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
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
            padding: 12px 24px 32px;
            min-height: calc(100vh - 68px);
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
            padding: 9px 18px;
            border-radius: 999px;
            font-size: 13px;
            font-weight: 700;
            border: none;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: transform 0.15s ease, background 0.15s ease;
        }
        .btn-primary:hover { background: #93ea14; transform: translateY(-1px); }
        .btn-dark {
            background: #111813;
            color: #ffffff;
            padding: 9px 18px;
            border-radius: 999px;
            font-size: 13px;
            font-weight: 600;
            border: none;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: opacity 0.15s ease;
        }
        .btn-dark:hover { opacity: 0.9; }
        .btn-danger { background:#fee2e2; color:#dc2626; padding:6px 14px; border-radius:999px; font-size:12px; font-weight:600; border:none; cursor:pointer; transition:background 0.2s; }
        .btn-danger:hover { background:#fecaca; }
        .btn-secondary { background:#ffffff; color:#1e293b; padding:8px 16px; border-radius:999px; font-size:13px; font-weight:500; border:1px solid #e2e8e2; cursor:pointer; text-decoration:none; display:inline-flex; align-items:center; gap:6px; transition:all 0.2s; }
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
        /* Keep white text inside dark hero card / gradient buttons */
        main .hvm-keep-white,
        main .hvm-keep-white *,
        main .bg-gradient-to-r,
        main .bg-gradient-to-r * {
            color: #ffffff !important;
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

        /* Mobile Drawer */
        .hvm-backdrop {
            position: fixed;
            inset: 0;
            background: rgba(17, 24, 19, 0.35);
            backdrop-filter: blur(2px);
            z-index: 44;
        }
        @media (max-width: 1023px) {
            .hvm-rail {
                top: 0;
                left: 0;
                bottom: 0;
                width: 268px !important;
                padding: 16px;
                background: #f4f7f3;
                transform: translateX(-105%);
                box-shadow: 0 20px 50px rgba(0, 0, 0, 0.16);
            }
            .hvm-rail.mobile-open {
                transform: translateX(0);
            }
            .hvm-rail .hvm-rail-pill {
                border-radius: 22px;
            }
            .hvm-rail .hvm-rail-item {
                justify-content: flex-start !important;
                padding: 0 14px !important;
            }
            .hvm-rail .hvm-rail-label {
                display: inline !important;
            }
            .hvm-rail .hvm-rail-item::after {
                display: none !important;
            }
            .hvm-main, .hvm-main.rail-expanded {
                margin-left: 0 !important;
                padding: 10px 14px 28px;
            }
            .hvm-topbar {
                padding: 0 14px;
                height: 62px;
            }
        }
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
            <img src="{{ $adminLogoUrl }}" alt="{{ setting('site_name', 'HVM Digital') }}" style="height:28px;width:auto;max-width:150px;object-fit:contain;display:block;">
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
        <div style="width:38px;height:38px;border-radius:999px;background:#16a34a;color:#fff;font-weight:700;font-size:13px;display:flex;align-items:center;justify-content:center;box-shadow:0 6px 16px -6px rgba(22,163,74,0.6);" title="{{ session('admin_name','Admin') }}">
            {{ strtoupper(substr(session('admin_name','A'), 0, 1)) }}
        </div>
    </div>
</header>

{{-- FLOATING SLIM SIDEBAR RAIL --}}
<aside class="hvm-rail" :class="{ 'expanded': railExpanded, 'mobile-open': sidebarOpen }" aria-label="Menu admin">
    {{-- Mobile drawer header --}}
    <div class="flex lg:hidden items-center justify-between px-1 pb-1">
        <div style="display:flex;align-items:center;gap:10px;">
            <img src="{{ $adminLogoUrl }}" alt="{{ setting('site_name', 'HVM Digital') }}" style="height:26px;width:auto;max-width:140px;object-fit:contain;">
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

    {{-- Bottom Utility Pill (Settings & Logout) --}}
    <div class="hvm-rail-pill">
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
    @if(session('success'))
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

@stack('scripts')
</body>
</html>
