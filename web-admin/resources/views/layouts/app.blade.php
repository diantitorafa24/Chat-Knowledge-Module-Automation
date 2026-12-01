<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard') — CIKA Admin</title>
    <link rel="icon" type="image/png" href="{{ asset('images/cika-icon.png') }}">
    {{-- DNS preconnect untuk mempercepat load CDN & Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preconnect" href="https://cdn.jsdelivr.net">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        :root {
            --sidebar-bg: #090e1a;
            --sidebar-hover: #172136;
            --sidebar-active: #2563eb;
            --sidebar-text: #94a3b8;
            --sidebar-text-active: #ffffff;
            --sidebar-section: #475569;
            --topbar-height: 64px;
            --sidebar-width: 260px;
            --sidebar-collapsed-width: 78px;
        }

        * { box-sizing: border-box; }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: #eaedf2;
            background-color: #eaedf2;
            margin: 0;
            overflow: hidden;
            color: #1e293b;
        }

        /* ─── WRAPPER ─── */
        .app-wrapper { 
            display: flex; 
            height: 100vh; 
            width: 100vw; 
            overflow: hidden;
        }

        /* ─── SIDEBAR ─── */
        .sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            background: var(--sidebar-bg);
            background-image: 
                radial-gradient(circle at 10% 0%, rgba(37, 99, 235, 0.12) 0%, transparent 40%),
                radial-gradient(circle at 90% 100%, rgba(79, 70, 229, 0.08) 0%, transparent 40%);
            display: flex;
            flex-direction: column;
            flex-shrink: 0;
            overflow-y: auto;
            overflow-x: hidden;
            transition: width 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            scrollbar-width: thin;
            scrollbar-color: #1e293b #090e1a;
            border-right: 1px solid rgba(255, 255, 255, 0.06);
            z-index: 30;
        }

        /* SIDEBAR BRAND SESUAI LOGO ASLI PENGGUNA */
        .sidebar-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 16px 18px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.07);
            min-height: 72px;
            text-decoration: none;
            transition: all 0.25s ease;
        }

        .brand-logo-badge {
            width: 42px;
            height: 42px;
            background: #ffffff;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 5px;
            flex-shrink: 0;
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.4), 0 0 16px rgba(59, 130, 246, 0.35);
            border: 1px solid rgba(255, 255, 255, 0.85);
            transition: transform 0.25s ease;
        }

        .brand-logo-badge:hover {
            transform: scale(1.08);
        }

        .brand-bubble-img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .brand-details {
            display: flex;
            flex-direction: column;
            overflow: hidden;
            white-space: nowrap;
            transition: opacity 0.2s ease, max-width 0.25s ease;
        }

        .brand-title-wrap {
            display: flex;
            align-items: baseline;
            gap: 4px;
        }

        .brand-title-cika {
            font-weight: 900;
            font-size: 1.25rem;
            color: #3b82f6;
            letter-spacing: -0.02em;
            text-shadow: 0 2px 8px rgba(59, 130, 246, 0.3);
        }

        .brand-title-admin {
            font-size: 0.95rem;
            font-weight: 700;
            color: #f8fafc;
        }

        .brand-subtitle {
            font-size: 0.62rem;
            font-weight: 700;
            color: #64748b;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            line-height: 1.2;
            margin-top: 1px;
        }

        /* SECTION HEADERS */
        .sidebar-section {
            padding: 16px 20px 6px;
            font-size: .65rem;
            text-transform: uppercase;
            letter-spacing: .12em;
            color: var(--sidebar-section);
            font-weight: 700;
            transition: all 0.25s ease;
            white-space: nowrap;
        }

        /* MENU LINKS DENGAN EFEK MODERN & HOVER HALUS */
        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 16px;
            color: var(--sidebar-text);
            text-decoration: none;
            font-size: .86rem;
            font-weight: 500;
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            margin: 2px 12px;
            border-radius: 10px;
            white-space: nowrap;
        }

        .sidebar-link i { 
            font-size: 1.15rem; 
            width: 22px; 
            text-align: center; 
            flex-shrink: 0;
            transition: transform 0.2s ease, color 0.2s ease;
        }

        .sidebar-link:hover {
            background: var(--sidebar-hover);
            color: #f1f5f9;
            transform: translateX(3px);
        }

        .sidebar-link:hover i {
            transform: scale(1.12);
            color: #60a5fa;
        }

        .sidebar-link.active {
            background: linear-gradient(135deg, #2563eb, #4f46e5);
            color: var(--sidebar-text-active);
            font-weight: 600;
            box-shadow: 0 4px 16px rgba(37, 99, 235, 0.4);
        }

        .sidebar-link.active i { 
            color: #ffffff; 
        }

        /* FOOTER USER AREA */
        .sidebar-footer {
            margin-top: auto;
            padding: 14px;
            border-top: 1px solid rgba(255, 255, 255, 0.07);
            background: rgba(0, 0, 0, 0.15);
        }

        .sidebar-user {
            display: flex; 
            align-items: center; 
            gap: 10px;
            padding: 8px 10px; 
            border-radius: 10px;
            background: rgba(255, 255, 255, 0.04); 
            border: 1px solid rgba(255, 255, 255, 0.06);
            margin-bottom: 8px;
            overflow: hidden;
            transition: all 0.25s ease;
        }

        .sidebar-user .avatar {
            width: 34px; 
            height: 34px;
            background: linear-gradient(135deg, #3b82f6, #8b5cf6);
            border-radius: 50%;
            display: flex; 
            align-items: center; 
            justify-content: center;
            color: white; 
            font-weight: 700; 
            font-size: .85rem; 
            flex-shrink: 0;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.3);
        }

        .sidebar-user .user-details {
            display: flex;
            flex-direction: column;
            overflow: hidden;
            white-space: nowrap;
        }

        .sidebar-user .user-name { 
            color: #e2e8f0; 
            font-size: .82rem; 
            font-weight: 600; 
            text-overflow: ellipsis;
            overflow: hidden;
        }

        .sidebar-user .user-role { 
            color: #64748b; 
            font-size: .7rem; 
            font-weight: 500;
        }

        .btn-logout {
            background: rgba(255, 255, 255, 0.04);
            color: #94a3b8;
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 8px;
            font-weight: 500;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
        }

        .btn-logout:hover {
            background: rgba(239, 68, 68, 0.15);
            color: #f87171;
            border-color: rgba(239, 68, 68, 0.3);
        }

        /* ─── SIDEBAR MINIMIZE / COLLAPSED STATE ─── */
        .sidebar.collapsed {
            width: var(--sidebar-collapsed-width);
        }

        .sidebar.collapsed .brand-details,
        .sidebar.collapsed .link-text,
        .sidebar.collapsed .user-details,
        .sidebar.collapsed .logout-text {
            display: none !important;
        }

        .sidebar.collapsed .sidebar-brand {
            justify-content: center;
            padding: 14px 0;
        }

        .sidebar.collapsed .sidebar-section {
            height: 1px;
            padding: 0;
            margin: 12px 14px;
            background: rgba(255, 255, 255, 0.08);
            text-indent: -9999px;
            overflow: hidden;
        }

        .sidebar.collapsed .sidebar-link {
            justify-content: center;
            padding: 10px 0;
            margin: 3px 10px;
        }

        .sidebar.collapsed .sidebar-link i {
            margin: 0;
            font-size: 1.25rem;
        }

        .sidebar.collapsed .sidebar-user {
            justify-content: center;
            padding: 6px 0;
            background: transparent;
            border: none;
        }

        .sidebar.collapsed .btn-logout {
            padding: 8px 0;
        }

        /* ─── MAIN AREA ─── */
        .main-area { 
            flex: 1; 
            display: flex; 
            flex-direction: column; 
            overflow: hidden; 
            position: relative;
            background-color: #eaedf2;
        }

        /* ─── TOPBAR (NAVBAR) TRANSPARAN DENGAN BLUR KACA ─── */
        .topbar {
            height: var(--topbar-height);
            background: rgba(234, 237, 242, 0.92);
            backdrop-filter: blur(6px);
            -webkit-backdrop-filter: blur(6px);
            border-bottom: 1px solid rgba(203, 213, 225, 0.7);
            display: flex; 
            align-items: center;
            padding: 0 24px;
            gap: 16px;
            flex-shrink: 0;
            position: sticky;
            top: 0;
            z-index: 20;
            box-shadow: 0 4px 20px -2px rgba(0, 0, 0, 0.03);
            transition: all 0.25s ease;
        }

        /* PROGRESS LINE DI ATAS NAVBAR SAAT RENDER HALAMAN */
        .top-loader {
            position: absolute;
            top: 0;
            left: 0;
            height: 3px;
            width: 0%;
            background: linear-gradient(90deg, #3b82f6, #6366f1, #a855f7);
            box-shadow: 0 0 10px rgba(59, 130, 246, 0.8), 0 0 5px rgba(99, 102, 241, 0.6);
            z-index: 100;
            transition: width 0.3s ease, opacity 0.4s ease;
            pointer-events: none;
            animation: initialLoad 0.55s cubic-bezier(0.2, 0.8, 0.2, 1) forwards;
        }

        @keyframes initialLoad {
            0% { width: 0%; opacity: 1; }
            65% { width: 85%; opacity: 1; }
            100% { width: 100%; opacity: 0; }
        }

        /* TOMBOL TOGGLE MINIMIZE SIDEBAR */
        .btn-sidebar-toggle {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            border: 1.5px solid rgba(203, 213, 225, 0.8);
            background: rgba(255, 255, 255, 0.85);
            color: #334155;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            cursor: pointer;
            transition: all 0.2s ease;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
            flex-shrink: 0;
        }

        .btn-sidebar-toggle:hover {
            background: #ffffff;
            color: #2563eb;
            border-color: #93c5fd;
            transform: translateY(-1px);
            box-shadow: 0 4px 10px rgba(37, 99, 235, 0.15);
        }

        .btn-sidebar-toggle:active {
            transform: translateY(0);
        }

        .topbar-title {
            font-size: 1.12rem; 
            font-weight: 700; 
            color: #0f172a; 
            flex: 1;
            letter-spacing: -0.01em;
        }

        .topbar-badge {
            font-size: .75rem; 
            padding: 5px 12px;
            border-radius: 20px; 
            background: rgba(239, 246, 255, 0.9); 
            color: #2563eb;
            font-weight: 600; 
            border: 1px solid #bfdbfe;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.04);
        }

        /* ─── EFEK ANIMASI PERPINDAHAN HALAMAN / RENDER KONTEN (FLUID REVEAL) ─── */
        @keyframes pageReveal {
            0% {
                opacity: 0;
                transform: translateY(12px);
            }
            100% {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .main-content { 
            flex: 1; 
            overflow-y: auto; 
            padding: 24px; 
            animation: pageReveal 0.35s cubic-bezier(0.16, 1, 0.3, 1) both;
            will-change: opacity, transform;
        }

        /* Staggered cascade reveal untuk elemen berurutan di dalam main content */
        .main-content > .row:nth-child(1),
        .main-content > .card:nth-child(1),
        .main-content > .alert:nth-child(1) {
            animation: pageReveal 0.32s cubic-bezier(0.16, 1, 0.3, 1) 0.03s both;
        }

        .main-content > .row:nth-child(2),
        .main-content > .card:nth-child(2) {
            animation: pageReveal 0.35s cubic-bezier(0.16, 1, 0.3, 1) 0.07s both;
        }

        .main-content > .row:nth-child(3),
        .main-content > .card:nth-child(3) {
            animation: pageReveal 0.37s cubic-bezier(0.16, 1, 0.3, 1) 0.11s both;
        }

        .main-content > .row:nth-child(4),
        .main-content > .card:nth-child(4) {
            animation: pageReveal 0.38s cubic-bezier(0.16, 1, 0.3, 1) 0.15s both;
        }

        /* ─── ALERTS ─── */
        .alert { border: none; border-radius: 12px; font-size: .875rem; }
        .alert-success { background: #f0fdf4; color: #166534; border-left: 4px solid #22c55e; }
        .alert-danger  { background: #fef2f2; color: #991b1b; border-left: 4px solid #ef4444; }

        /* ─── KARTU PUTIH MEWAH & ELEGAN DI SETIAP HALAMAN ─── */
        .card {
            border: 1px solid rgba(226, 232, 240, 0.9) !important;
            border-radius: 20px !important;
            box-shadow: 
                0 4px 6px -1px rgba(15, 23, 42, 0.04), 
                0 12px 28px -4px rgba(15, 23, 42, 0.06), 
                inset 0 1px 0 rgba(255, 255, 255, 0.95) !important;
            transition: all 0.28s cubic-bezier(0.16, 1, 0.3, 1);
            background: #ffffff;
            position: relative;
            overflow: hidden;
        }

        .card:hover { 
            transform: translateY(-3px);
            border-color: rgba(148, 163, 184, 0.6) !important;
            box-shadow: 
                0 8px 16px -2px rgba(15, 23, 42, 0.06), 
                0 20px 40px -6px rgba(15, 23, 42, 0.1),
                inset 0 1px 0 #ffffff !important; 
        }

        .card-header {
            background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%) !important;
            border-bottom: 1px solid #eef2f6 !important;
            border-radius: 20px 20px 0 0 !important;
            padding: 18px 24px !important;
            font-weight: 700;
            font-size: 1rem;
            color: #0f172a;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        /* Wadah Ikon Estetik di Header Kartu Putih */
        .card-header i:first-child {
            width: 34px;
            height: 34px;
            border-radius: 10px;
            background: rgba(37, 99, 235, 0.08);
            color: #2563eb;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1rem;
            border: 1px solid rgba(37, 99, 235, 0.15);
            flex-shrink: 0;
            transition: all 0.25s ease;
        }

        .card:hover .card-header i:first-child {
            transform: scale(1.1) rotate(4deg);
            background: rgba(37, 99, 235, 0.14);
        }

        .card-body {
            padding: 24px !important;
            color: #334155;
        }

        /* ─── TABEL MEWAH DI DALAM KARTU PUTIH ─── */
        .table { 
            font-size: .88rem; 
            margin-bottom: 0;
        }

        .table > :not(caption) > * > * { 
            padding: 1rem 1.25rem; 
            vertical-align: middle;
        }

        .table-hover > tbody > tr {
            transition: background 0.15s ease;
        }

        .table-hover > tbody > tr:hover > * { 
            background: rgba(241, 245, 249, 0.75) !important; 
        }

        .table thead { 
            background: #f8fafc; 
        }

        .table th { 
            font-weight: 700; 
            color: #64748b; 
            text-transform: uppercase; 
            font-size: .72rem; 
            letter-spacing: .06em; 
            border-bottom: 1.5px solid #e2e8f0;
            padding: 14px 20px;
        }

        .table td {
            border-bottom: 1px solid #f1f5f9;
            padding: 14px 20px;
        }

        /* ─── BADGE MEWAH DI DALAM KARTU ─── */
        .badge { 
            border-radius: 8px; 
            font-weight: 700; 
            font-size: .74rem; 
            padding: 5px 10px; 
            letter-spacing: 0.02em;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }

        .badge.bg-primary, .badge.text-bg-primary { 
            background: rgba(37, 99, 235, 0.12) !important; 
            color: #1d4ed8 !important; 
            border: 1px solid rgba(37, 99, 235, 0.25) !important; 
        }

        .badge.bg-success, .badge.text-bg-success { 
            background: rgba(16, 185, 129, 0.12) !important; 
            color: #047857 !important; 
            border: 1px solid rgba(16, 185, 129, 0.25) !important; 
        }

        .badge.bg-warning, .badge.text-bg-warning { 
            background: rgba(245, 158, 11, 0.12) !important; 
            color: #b45309 !important; 
            border: 1px solid rgba(245, 158, 11, 0.25) !important; 
        }

        .badge.bg-danger, .badge.text-bg-danger { 
            background: rgba(239, 68, 68, 0.12) !important; 
            color: #b91c1c !important; 
            border: 1px solid rgba(239, 68, 68, 0.25) !important; 
        }

        .badge.bg-info, .badge.text-bg-info { 
            background: rgba(6, 182, 212, 0.12) !important; 
            color: #0e7490 !important; 
            border: 1px solid rgba(6, 182, 212, 0.25) !important; 
        }

        .badge.bg-secondary, .badge.text-bg-secondary { 
            background: #f1f5f9 !important; 
            color: #475569 !important; 
            border: 1px solid #e2e8f0 !important; 
        }

        /* ─── BUTTONS MEWAH DENGAN ELEVASI ─── */
        .btn { 
            border-radius: 10px; 
            font-weight: 600; 
            font-size: .875rem; 
            padding: 8px 16px;
            transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1); 
        }

        .btn:hover { 
            transform: translateY(-1.5px); 
        }

        .btn-primary { 
            background: linear-gradient(135deg, #2563eb, #4f46e5); 
            border: none; 
            box-shadow: 0 4px 14px rgba(37, 99, 235, 0.25);
        }

        .btn-primary:hover { 
            background: linear-gradient(135deg, #1d4ed8, #4338ca); 
            box-shadow: 0 8px 20px rgba(37, 99, 235, 0.4); 
            transform: translateY(-2px);
        }

        .btn-sm { 
            font-size: .8rem; 
            padding: 5px 12px; 
            border-radius: 8px; 
        }

        .btn-outline-primary { 
            border-color: #93c5fd; 
            color: #2563eb; 
        }
        .btn-outline-primary:hover { 
            background: #eff6ff; 
            border-color: #2563eb; 
            color: #1d4ed8; 
        }

        .btn-outline-secondary { 
            border-color: #94a3b8; 
            color: #1e293b; 
            background: #ffffff;
            font-weight: 600;
        }
        .btn-outline-secondary:hover { 
            background: #f1f5f9; 
            color: #0f172a; 
            border-color: #64748b; 
        }

        .btn-outline-danger { 
            border-color: #ef4444; 
            color: #dc2626; 
            background: #ffffff;
            font-weight: 600;
        }
        .btn-outline-danger:hover { 
            background: #fef2f2; 
            color: #991b1b; 
            border-color: #b91c1c; 
        }

        .btn-outline-warning { 
            border-color: #d97706; 
            color: #b45309; 
            background: #ffffff;
            font-weight: 600;
        }
        .btn-outline-warning:hover { 
            background: #fffbeb; 
            color: #78350f; 
            border-color: #b45309; 
        }

        /* ─── FORM CONTROLS DI DALAM KARTU ─── */
        .form-control, .form-select {
            border-radius: 12px;
            border: 1.5px solid #cbd5e1;
            font-size: .88rem;
            padding: 9px 14px;
            transition: all .15s ease;
            background: #ffffff;
            color: #0f172a;
            font-weight: 500;
        }

        .form-control::placeholder,
        textarea::placeholder,
        input::placeholder {
            color: #64748b;
            opacity: 0.9;
        }

        .text-muted, small, .small {
            color: #475569 !important;
        }

        .form-control:focus, .form-select:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.12);
            background: #ffffff;
        }

        .form-label { 
            font-weight: 700; 
            font-size: .85rem; 
            color: #334155; 
            margin-bottom: 6px;
        }

        /* ─── SCROLLBAR ─── */
        .main-content::-webkit-scrollbar { width: 5px; }
        .main-content::-webkit-scrollbar-track { background: transparent; }
        .main-content::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }

        /* Header kartu & baris aksi boleh turun baris kalau sempit */
        .card-header { flex-wrap: wrap; }
        .sidebar-backdrop { display: none; }

        /* ═══════════════════════════════════════════════════════
           RESPONSIF — TABLET & HP (< 992px)
           Sidebar jadi menu geser (off-canvas) dari kiri.
           ═══════════════════════════════════════════════════════ */
        @media (max-width: 991.98px) {
            .app-wrapper { height: 100dvh; }

            .sidebar {
                position: fixed;
                top: 0;
                left: 0;
                height: 100dvh;
                width: 280px !important;
                max-width: 85vw;
                transform: translateX(-100%);
                transition: transform 0.28s cubic-bezier(0.4, 0, 0.2, 1);
                z-index: 1040;
                box-shadow: 0 0 40px rgba(0, 0, 0, 0.35);
            }
            body.sidebar-open .sidebar { transform: translateX(0); }

            /* Mode "collapsed" desktop tidak berlaku di HP */
            .sidebar.collapsed .brand-details,
            .sidebar.collapsed .link-text,
            .sidebar.collapsed .user-details,
            .sidebar.collapsed .logout-text { display: flex !important; }
            .sidebar.collapsed .link-text, .sidebar.collapsed .logout-text { display: inline !important; }
            .sidebar.collapsed .sidebar-brand { justify-content: flex-start; padding: 16px 18px; }
            .sidebar.collapsed .sidebar-section {
                height: auto; padding: 16px 20px 6px; margin: 0;
                background: none; text-indent: 0;
            }
            .sidebar.collapsed .sidebar-link { justify-content: flex-start; padding: 10px 16px; margin: 2px 12px; }
            .sidebar.collapsed .sidebar-user {
                justify-content: flex-start; padding: 8px 10px;
                background: rgba(255, 255, 255, 0.04); border: 1px solid rgba(255, 255, 255, 0.06);
            }

            .sidebar-link { padding: 12px 16px; }      /* target sentuh lebih besar */
            .sidebar-link:hover { transform: none; }

            .sidebar-backdrop {
                display: block;
                position: fixed;
                inset: 0;
                background: rgba(9, 14, 26, 0.55);
                backdrop-filter: blur(2px);
                opacity: 0;
                pointer-events: none;
                transition: opacity 0.25s ease;
                z-index: 1035;
            }
            body.sidebar-open .sidebar-backdrop { opacity: 1; pointer-events: auto; }

            .topbar { padding: 0 16px; gap: 12px; }
            .topbar-title {
                white-space: nowrap;
                overflow: hidden;
                text-overflow: ellipsis;
                min-width: 0;
            }
            .main-content { padding: 18px 16px 28px; }
        }

        /* ═══════════════════════════════════════════════════════
           RESPONSIF — HP (< 768px)
           ═══════════════════════════════════════════════════════ */
        @media (max-width: 767.98px) {
            :root { --topbar-height: 58px; }

            .topbar-title { font-size: 1rem; }
            .topbar-badge { padding: 5px 8px; }
            .topbar-badge .badge-text { display: none; }

            .main-content { padding: 14px 12px 24px; }

            .card { border-radius: 16px !important; }
            .card-header {
                padding: 14px 16px !important;
                font-size: .95rem;
                border-radius: 16px 16px 0 0 !important;
            }
            .card-header h5 { font-size: 1rem; }
            .card-body { padding: 16px !important; }
            .card-body.p-0 { padding: 0 !important; }

            /* Efek hover melayang tidak berguna di layar sentuh */
            .card:hover, .btn:hover, .btn-primary:hover { transform: none; }

            /* Form: 16px mencegah iOS auto-zoom saat input difokuskan */
            .form-control, .form-select { font-size: 16px; }

            /* Baris filter/aksi di atas tabel: susun ke bawah */
            .page-actions { flex-direction: column; align-items: stretch !important; gap: 10px; }
            .page-actions > * { width: 100%; }

            /* ── Tabel → kartu bertumpuk ──
               Label kolom diambil otomatis dari <th> lewat JS (data-label).
               Tambahkan class "no-stack" di <table> kalau ingin tetap geser horizontal. */
            .main-content table.table:not(.no-stack) thead { display: none; }
            .main-content table.table:not(.no-stack),
            .main-content table.table:not(.no-stack) tbody,
            .main-content table.table:not(.no-stack) tr,
            .main-content table.table:not(.no-stack) td { display: block; width: 100%; }
            .main-content table.table:not(.no-stack) tr {
                padding: 12px 16px;
                border-bottom: 1px solid #eef2f6;
            }
            .main-content table.table:not(.no-stack) tbody tr:last-child { border-bottom: none; }
            .main-content table.table:not(.no-stack) > :not(caption) > * > td {
                display: flex;
                justify-content: space-between;
                align-items: flex-start;
                gap: 12px;
                padding: 6px 0 !important;
                border: none;
                text-align: right !important;
                max-width: none !important;
                min-width: 0 !important;
                word-break: break-word;
            }
            .main-content table.table:not(.no-stack) td::before {
                content: attr(data-label);
                flex: 0 0 38%;
                text-align: left;
                font-size: .7rem;
                font-weight: 700;
                text-transform: uppercase;
                letter-spacing: .05em;
                color: #64748b;
                padding-top: 2px;
            }
            .main-content table.table:not(.no-stack) td:not([data-label])::before,
            .main-content table.table:not(.no-stack) td[data-label=""]::before { display: none; }
            /* Kolom isi panjang (details/pre) dan sel kosong: lebar penuh, rata kiri */
            .main-content table.table:not(.no-stack) td.td-block,
            .main-content table.table:not(.no-stack) td[colspan] {
                display: block;
                text-align: left !important;
            }
            .main-content table.table:not(.no-stack) td.td-block::before {
                display: block;
                margin-bottom: 4px;
            }
            .main-content table.table:not(.no-stack) td[colspan]::before { display: none; }
            /* Tombol aksi: rata kanan, boleh turun baris */
            .main-content table.table:not(.no-stack) td.td-actions {
                flex-wrap: wrap;
                justify-content: flex-end;
                gap: 6px;
                padding-top: 10px !important;
            }
            .main-content table.table:not(.no-stack) td.td-actions::before { display: none; }
            .main-content table.table:not(.no-stack) td > .td-val { flex: 1; min-width: 0; }
            .main-content table.table:not(.no-stack) td.td-block > .td-val { text-align: left; }
            .main-content table.table:not(.no-stack) td .progress { width: 100%; }
            .table-hover > tbody > tr:hover > * { background: transparent !important; }

            /* Pagination Laravel: muat di layar sempit */
            .pagination { flex-wrap: wrap; gap: 4px; }
            nav[role="navigation"] p.small { font-size: .78rem; }

            /* Modal hampir layar penuh */
            .modal-dialog { margin: 12px; }
        }
    </style>
    @stack('styles')
<script>
    (function() {
        try {
            var theme = localStorage.getItem('cika_theme') || 'light';
            if (theme === 'dark') {
                document.documentElement.classList.add('dark-mode');
            }
        } catch(e) {}
    })();
</script>
<style>
    /* ══════════════════════════════════════════════════════════
       CIKA LUXURY DARK THEME (NON-DESTRUCTIVE OVERRIDES)
       ══════════════════════════════════════════════════════════ */
    html.dark-mode body,
    html.dark-mode .main-area,
    html.dark-mode .main-content {
        background: #090e1a !important;
        color: #f1f5f9 !important;
    }
    html.dark-mode .topbar {
        background: rgba(9, 14, 26, 0.85) !important;
        border-bottom-color: rgba(255, 255, 255, 0.08) !important;
    }
    html.dark-mode .topbar-title {
        color: #f8fafc !important;
    }
    html.dark-mode .btn-sidebar-toggle,
    html.dark-mode .btn-theme-toggle {
        background: rgba(255, 255, 255, 0.06) !important;
        border-color: rgba(255, 255, 255, 0.12) !important;
        color: #f1f5f9 !important;
    }
    html.dark-mode .btn-theme-toggle:hover {
        background: rgba(255, 255, 255, 0.12) !important;
        border-color: #3b82f6 !important;
        color: #60a5fa !important;
    }
    /* Kartu putih standar menjadi Midnight Luxury di mode gelap (STAT-CARD TIDAK DISENTUH!) */
    html.dark-mode .card:not(.stat-card) {
        background: #111827 !important;
        border-color: rgba(255, 255, 255, 0.08) !important;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.4) !important;
        color: #f1f5f9 !important;
    }
    html.dark-mode .card:not(.stat-card) .card-header {
        background: rgba(255, 255, 255, 0.03) !important;
        border-bottom-color: rgba(255, 255, 255, 0.08) !important;
        color: #f8fafc !important;
    }
    html.dark-mode .card:not(.stat-card) .card-body {
        color: #e2e8f0 !important;
        background: #111827 !important;
    }
    html.dark-mode .card:not(.stat-card) .card-footer {
        background: #111827 !important;
        border-top-color: rgba(255, 255, 255, 0.08) !important;
    }

    /* Tabel di mode gelap - FIX SELURUH BARIS & KOLOM TRANSPARAN KE CONTAINER GELAP */
    html.dark-mode .table {
        color: #f1f5f9 !important;
        --bs-table-bg: transparent !important;
        --bs-table-color: #f1f5f9 !important;
        --bs-table-hover-bg: rgba(255, 255, 255, 0.04) !important;
    }
    html.dark-mode .table thead,
    html.dark-mode .table-light,
    html.dark-mode .table-light th,
    html.dark-mode .table thead th {
        background: #162238 !important;
        background-color: #162238 !important;
        color: #e2e8f0 !important;
        border-bottom-color: rgba(255, 255, 255, 0.12) !important;
        font-weight: 700;
        letter-spacing: .06em;
    }
    html.dark-mode .table tbody tr,
    html.dark-mode .table tbody tr td,
    html.dark-mode .table tbody tr th {
        background: transparent !important;
        background-color: transparent !important;
        border-bottom-color: rgba(255, 255, 255, 0.08) !important;
        color: #f8fafc !important;
    }
    html.dark-mode .table tbody tr td a {
        color: #60a5fa !important;
    }
    html.dark-mode .table tbody tr td a:hover {
        color: #93c5fd !important;
    }
    html.dark-mode .table-hover > tbody > tr:hover,
    html.dark-mode .table-hover > tbody > tr:hover > * {
        background: rgba(255, 255, 255, 0.06) !important;
        background-color: rgba(255, 255, 255, 0.06) !important;
        color: #ffffff !important;
    }
    html.dark-mode .badge.bg-secondary,
    html.dark-mode .badge.text-bg-secondary {
        background: rgba(255, 255, 255, 0.15) !important;
        color: #f8fafc !important;
        border: 1px solid rgba(255, 255, 255, 0.22) !important;
    }

    /* Health pill di dashboard saat mode gelap */
    html.dark-mode .health-ok {
        background: rgba(16, 185, 129, 0.15) !important;
        color: #34d399 !important;
        border-color: rgba(16, 185, 129, 0.3) !important;
    }
    html.dark-mode .health-fail {
        background: rgba(239, 68, 68, 0.15) !important;
        color: #f87171 !important;
        border-color: rgba(239, 68, 68, 0.3) !important;
    }

    /* Form controls & Placeholder di mode gelap */
    html.dark-mode .form-control,
    html.dark-mode .form-select {
        background-color: #0b1120 !important;
        border-color: rgba(255, 255, 255, 0.22) !important;
        color: #f8fafc !important;
        font-weight: 500;
    }
    html.dark-mode .form-control:focus,
    html.dark-mode .form-select:focus {
        border-color: #3b82f6 !important;
        background-color: #0b1120 !important;
        color: #ffffff !important;
        box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.25) !important;
    }
    html.dark-mode .form-control::placeholder,
    html.dark-mode textarea::placeholder,
    html.dark-mode input::placeholder {
        color: #94a3b8 !important;
        opacity: 0.95 !important;
    }
    html.dark-mode .form-label,
    html.dark-mode dt {
        color: #f8fafc !important;
        font-weight: 600;
    }
    html.dark-mode dd,
    html.dark-mode .text-muted,
    html.dark-mode small,
    html.dark-mode .small,
    html.dark-mode p.text-muted {
        color: #cbd5e1 !important;
    }
    html.dark-mode .bg-white {
        background-color: #111827 !important;
    }

    /* Outline buttons di mode gelap — Kontras Tinggi */
    html.dark-mode .btn-outline-secondary {
        border-color: rgba(255, 255, 255, 0.3) !important;
        color: #f8fafc !important;
        background-color: rgba(255, 255, 255, 0.08) !important;
        font-weight: 600;
    }
    html.dark-mode .btn-outline-secondary:hover {
        background-color: rgba(255, 255, 255, 0.18) !important;
        color: #ffffff !important;
        border-color: rgba(255, 255, 255, 0.5) !important;
    }
    html.dark-mode .btn-outline-primary {
        border-color: #60a5fa !important;
        color: #93c5fd !important;
        background-color: rgba(59, 130, 246, 0.14) !important;
        font-weight: 600;
    }
    html.dark-mode .btn-outline-primary:hover {
        background-color: #2563eb !important;
        color: #ffffff !important;
        border-color: #2563eb !important;
    }
    html.dark-mode .btn-outline-warning {
        border-color: #fbbf24 !important;
        color: #fde047 !important;
        background-color: rgba(245, 158, 11, 0.14) !important;
        font-weight: 600;
    }
    html.dark-mode .btn-outline-warning:hover {
        background-color: #d97706 !important;
        color: #ffffff !important;
        border-color: #d97706 !important;
    }
    html.dark-mode .btn-outline-danger {
        border-color: #f87171 !important;
        color: #fca5a5 !important;
        background-color: rgba(239, 68, 68, 0.14) !important;
        font-weight: 600;
    }
    html.dark-mode .btn-outline-danger:hover {
        background-color: #dc2626 !important;
        color: #ffffff !important;
        border-color: #dc2626 !important;
    }

    /* ─── MODAL DIALOG & STACKING FIX ─── */
    .modal {
        z-index: 1065 !important;
    }
    .modal-backdrop {
        z-index: 1055 !important;
    }
    .modal-content {
        border-radius: 18px !important;
        overflow: hidden;
    }

    /* Modal di mode gelap */
    html.dark-mode .modal-content {
        background-color: #111827 !important;
        border: 1px solid rgba(255, 255, 255, 0.14) !important;
        color: #f8fafc !important;
        box-shadow: 0 20px 50px rgba(0, 0, 0, 0.7) !important;
    }
    html.dark-mode .modal-header {
        background-color: #0d1527 !important;
        border-bottom: 1px solid rgba(255, 255, 255, 0.08) !important;
        color: #f8fafc !important;
    }
    html.dark-mode .modal-footer {
        background-color: #0d1527 !important;
        border-top: 1px solid rgba(255, 255, 255, 0.08) !important;
    }
    html.dark-mode .modal-body {
        background-color: #111827 !important;
        color: #e2e8f0 !important;
    }
    html.dark-mode .modal .btn-close {
        filter: invert(1) grayscale(100%) brightness(200%);
    }

    /* Tombol Tema di Topbar */
    .btn-theme-toggle {
        width: 38px;
        height: 38px;
        border-radius: 10px;
        border: 1.5px solid rgba(203, 213, 225, 0.8);
        background: rgba(255, 255, 255, 0.85);
        color: #334155;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.15rem;
        cursor: pointer;
        transition: all 0.2s ease;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
        flex-shrink: 0;
    }
    .btn-theme-toggle:hover {
        background: #ffffff;
        color: #2563eb;
        border-color: #93c5fd;
        transform: translateY(-1px);
        box-shadow: 0 4px 10px rgba(37, 99, 235, 0.15);
    }
</style>
</head>
<body>
<div class="app-wrapper">

    {{-- ─── SIDEBAR MODERN DENGAN FITUR MINIMIZE ─── --}}
    <nav class="sidebar" id="mainSidebar">
        {{-- BRAND HEADER SESUAI LOGO ASLI CIKA --}}
        <a href="{{ route('dashboard') }}" class="sidebar-brand" title="CIKA Admin">
            <div class="brand-logo-badge">
                <img src="{{ asset('images/cika-icon.png') }}" alt="Logo CIKA" class="brand-bubble-img">
            </div>
            <div class="brand-details">
                <div class="brand-title-wrap">
                    <span class="brand-title-cika">CIKA</span>
                    <span class="brand-title-admin">Admin</span>
                </div>
                <div class="brand-subtitle">
                    Module Automation
                </div>
            </div>
        </a>

        <a href="{{ route('dashboard') }}" class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" title="Dashboard">
            <i class="bi bi-grid-1x2-fill"></i>
            <span class="link-text">Dashboard</span>
        </a>

        <a href="{{ route('playground.index') }}" class="sidebar-link {{ request()->routeIs('playground.*') ? 'active' : '' }}" title="AI Playground & Simulator">
            <i class="bi bi-robot"></i>
            <span class="link-text">AI Playground</span>
            <span class="badge ms-auto" style="font-size:0.58rem;padding:2px 6px;background:rgba(59,130,246,0.25);color:#60a5fa;border:1px solid rgba(59,130,246,0.35);">Live</span>
        </a>

        <div class="sidebar-section">Modules</div>
        <a href="{{ route('modules.index') }}" class="sidebar-link {{ request()->routeIs('modules.index','modules.show','modules.edit') ? 'active' : '' }}" title="All Modules">
            <i class="bi bi-folder2-open"></i>
            <span class="link-text">All Modules</span>
        </a>
        <a href="{{ route('modules.create') }}" class="sidebar-link {{ request()->routeIs('modules.create') ? 'active' : '' }}" title="Upload Module">
            <i class="bi bi-cloud-upload"></i>
            <span class="link-text">Upload Module</span>
        </a>
        <a href="{{ route('categories.index') }}" class="sidebar-link {{ request()->routeIs('categories.*') ? 'active' : '' }}" title="Categories">
            <i class="bi bi-tags"></i>
            <span class="link-text">Categories</span>
        </a>
        <a href="{{ route('versions.index') }}" class="sidebar-link {{ request()->routeIs('versions.*') ? 'active' : '' }}" title="Versions">
            <i class="bi bi-layers"></i>
            <span class="link-text">Versions</span>
        </a>

        <div class="sidebar-section">Knowledge</div>
        <a href="{{ route('documents.index') }}" class="sidebar-link {{ request()->routeIs('documents.*') ? 'active' : '' }}" title="Documents">
            <i class="bi bi-file-earmark-text"></i>
            <span class="link-text">Documents</span>
        </a>
        <a href="{{ route('processing.index') }}" class="sidebar-link {{ request()->routeIs('processing.*') ? 'active' : '' }}" title="Processing">
            <i class="bi bi-cpu"></i>
            <span class="link-text">Processing</span>
        </a>
        <a href="{{ route('chunks.index') }}" class="sidebar-link {{ request()->routeIs('chunks.*') ? 'active' : '' }}" title="Chunks">
            <i class="bi bi-puzzle"></i>
            <span class="link-text">Chunks</span>
        </a>

        <div class="sidebar-section">Monitoring</div>
        <a href="{{ route('chat-logs.index') }}" class="sidebar-link {{ request()->routeIs('chat-logs.index') ? 'active' : '' }}" title="Chat Logs">
            <i class="bi bi-chat-left-text"></i>
            <span class="link-text">Chat Logs</span>
        </a>
        <a href="{{ route('chat-logs.unanswered') }}" class="sidebar-link {{ request()->routeIs('chat-logs.unanswered') ? 'active' : '' }}" title="Unanswered">
            <i class="bi bi-question-circle"></i>
            <span class="link-text">Unanswered</span>
        </a>
        <a href="{{ route('feedback.index') }}" class="sidebar-link {{ request()->routeIs('feedback.index') ? 'active' : '' }}" title="Feedback">
            <i class="bi bi-hand-thumbs-up"></i>
            <span class="link-text">Feedback</span>
        </a>

        @if(auth()->check() && auth()->user()->role === 'superadmin')
        <div class="sidebar-section">System</div>
        <a href="{{ route('users.index') }}" class="sidebar-link {{ request()->routeIs('users.*') ? 'active' : '' }}" title="Users">
            <i class="bi bi-people"></i>
            <span class="link-text">Users</span>
        </a>
        <a href="{{ route('settings.index') }}" class="sidebar-link {{ request()->routeIs('settings.*') ? 'active' : '' }}" title="Settings">
            <i class="bi bi-sliders"></i>
            <span class="link-text">Settings</span>
        </a>
        @endif

        {{-- USER PROFILE DI BAWAH SIDEBAR --}}
        <div class="sidebar-footer">
            <div class="sidebar-user" title="{{ auth()->user()->name }} ({{ ucfirst(auth()->user()->role ?? 'admin') }})">
                <div class="avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
                <div class="user-details">
                    <div class="user-name">{{ auth()->user()->name }}</div>
                    <div class="user-role">{{ ucfirst(auth()->user()->role ?? 'admin') }}</div>
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-sm btn-logout w-100" title="Logout">
                    <i class="bi bi-box-arrow-right"></i>
                    <span class="logout-text">Logout</span>
                </button>
            </form>
        </div>
    </nav>

    {{-- Latar gelap di belakang menu saat terbuka di HP (tap untuk menutup) --}}
    <div class="sidebar-backdrop" id="sidebarBackdrop"></div>

    {{-- ─── MAIN AREA ─── --}}
    <div class="main-area">
        {{-- NAVBAR TRANSPARAN DENGAN BLUR KACA --}}
        <div class="topbar">
            {{-- GLOWING TOP PAGE LOADER BAR --}}
            <div class="top-loader" id="topPageLoader"></div>

            <button type="button" class="btn-sidebar-toggle" id="toggleSidebarBtn" title="Minimize / Expand Sidebar">
                <i class="bi bi-text-indent-left" id="toggleSidebarIcon"></i>
            </button>
            <div class="topbar-title">@yield('title', 'Dashboard')</div>

            {{-- TOMBOL SWITCH THEME (DARK / LIGHT) --}}
            <button type="button" class="btn-theme-toggle" id="cikaThemeBtn" title="Ganti Mode Terang / Gelap">
                <i class="bi bi-moon-stars-fill text-primary" id="cikaThemeIcon"></i>
            </button>

            <span class="topbar-badge">
                <i class="bi bi-circle-fill text-success" style="font-size:.5rem;"></i> <span class="badge-text">Online</span>
            </span>
        </div>

        {{-- MAIN CONTENT DENGAN FLUID REVEAL ANIMATION --}}
        <div class="main-content" id="mainContentArea">
            @if (session('success'))
                <div class="alert alert-success d-flex align-items-center gap-2 mb-4">
                    <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
                </div>
            @endif
            @if (session('error'))
                <div class="alert alert-danger d-flex align-items-center gap-2 mb-4">
                    <i class="bi bi-exclamation-circle-fill"></i> {{ session('error') }}
                </div>
            @endif
            @yield('content')
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Logic Dark Mode / Light Mode
    const cikaThemeBtn = document.getElementById('cikaThemeBtn');
    const cikaThemeIcon = document.getElementById('cikaThemeIcon');

    function updateCikaThemeUI(isDark) {
        if (!cikaThemeIcon) return;
        if (isDark) {
            document.documentElement.classList.add('dark-mode');
            cikaThemeIcon.className = 'bi bi-sun-fill text-warning';
        } else {
            document.documentElement.classList.remove('dark-mode');
            cikaThemeIcon.className = 'bi bi-moon-stars-fill text-primary';
        }
        window.dispatchEvent(new CustomEvent('cika-theme-changed', { detail: { isDark: isDark } }));
    }

    // Init state
    const savedTheme = localStorage.getItem('cika_theme') || 'light';
    updateCikaThemeUI(savedTheme === 'dark');

    if (cikaThemeBtn) {
        cikaThemeBtn.addEventListener('click', function() {
            const isCurrentlyDark = document.documentElement.classList.contains('dark-mode');
            const targetDark = !isCurrentlyDark;
            localStorage.setItem('cika_theme', targetDark ? 'dark' : 'light');
            updateCikaThemeUI(targetDark);
        });
    }

    // Sidebar: di desktop = minimize/expand (disimpan), di HP/tablet = menu geser buka/tutup
    const sidebar = document.getElementById('mainSidebar');
    const toggleBtn = document.getElementById('toggleSidebarBtn');
    const toggleIcon = document.getElementById('toggleSidebarIcon');
    const backdrop = document.getElementById('sidebarBackdrop');
    const mobileQuery = window.matchMedia('(max-width: 991.98px)');

    const store = {
        get(k) { try { return localStorage.getItem(k); } catch (e) { return null; } },
        set(k, v) { try { localStorage.setItem(k, v); } catch (e) {} },
    };

    function setIcon(name) {
        if (!toggleIcon) return;
        toggleIcon.className = 'bi ' + name;
    }

    function syncIcon() {
        if (mobileQuery.matches) {
            setIcon(document.body.classList.contains('sidebar-open') ? 'bi-x-lg' : 'bi-list');
        } else {
            setIcon(sidebar.classList.contains('collapsed') ? 'bi-text-indent-right' : 'bi-text-indent-left');
        }
    }

    function openMobileMenu() {
        document.body.classList.add('sidebar-open');
        syncIcon();
    }

    function closeMobileMenu() {
        document.body.classList.remove('sidebar-open');
        syncIcon();
    }

    if (sidebar && store.get('cika_sidebar_collapsed') === 'true') {
        sidebar.classList.add('collapsed');
    }

    if (toggleBtn && sidebar) {
        toggleBtn.addEventListener('click', function () {
            if (mobileQuery.matches) {
                document.body.classList.contains('sidebar-open') ? closeMobileMenu() : openMobileMenu();
                return;
            }
            sidebar.classList.toggle('collapsed');
            store.set('cika_sidebar_collapsed', sidebar.classList.contains('collapsed'));
            syncIcon();
        });
    }

    if (backdrop) backdrop.addEventListener('click', closeMobileMenu);
    document.addEventListener('keydown', e => { if (e.key === 'Escape') closeMobileMenu(); });
    mobileQuery.addEventListener('change', () => { closeMobileMenu(); syncIcon(); });
    syncIcon();

    // Tabel → kartu di HP: isi label tiap sel dari judul kolom (<th>)
    document.querySelectorAll('.main-content table.table').forEach(table => {
        const headers = Array.from(table.querySelectorAll('thead th')).map(th => th.textContent.trim());
        if (!headers.length) return;
        table.querySelectorAll('tbody tr').forEach(tr => {
            Array.from(tr.children).forEach((td, i) => {
                if (td.hasAttribute('colspan')) return;
                if (!td.hasAttribute('data-label')) td.setAttribute('data-label', headers[i] || '');
                const label = (headers[i] || '').toLowerCase();
                if (label === 'aksi' || td.classList.contains('text-end') && td.querySelector('.btn, form')) {
                    td.classList.add('td-actions');
                }
                if (td.querySelector('details, pre')) td.classList.add('td-block');
                // Bungkus isi sel supaya teks + <br> tetap bertumpuk rapi di sisi kanan
                if (!td.classList.contains('td-actions') && !td.querySelector(':scope > .td-val')) {
                    const wrap = document.createElement('div');
                    wrap.className = 'td-val';
                    while (td.firstChild) wrap.appendChild(td.firstChild);
                    td.appendChild(wrap);
                }
            });
        });
    });

    // Feedback visual transisi loading saat mengklik menu sidebar
    document.querySelectorAll('.sidebar-link').forEach(link => {
        link.addEventListener('click', function(e) {
            const href = this.getAttribute('href');
            if (mobileQuery.matches) closeMobileMenu();
            if (href && !href.startsWith('#') && !this.classList.contains('active')) {
                const loader = document.getElementById('topPageLoader');
                if (loader) {
                    loader.style.animation = 'none';
                    loader.style.opacity = '1';
                    loader.style.width = '75%';
                }
            }
        });
    });
</script>
@stack('scripts')
@stack('modals')
</body>
</html>
