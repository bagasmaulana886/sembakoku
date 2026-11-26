<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SembakoKu | Manajemen Toko & Inventaris')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --bg-app: #d8efe2;
            --bg-card: rgba(255, 255, 255, 0.92);
            --bg-subtle: #f1f8f4;
            --sidebar-bg: #0c1f17;
            --sidebar-hover: rgba(255, 255, 255, 0.07);
            --sidebar-active: rgba(16, 185, 129, 0.16);
            --text-primary: #111c16;
            --text-secondary: #4e6056;
            --text-muted: #72857b;
            --border: rgba(183, 214, 197, 0.65);
            --border-strong: #b8d1c2;
            --brand: #059669;
            --brand-dark: #047857;
            --brand-soft: #ecfdf5;
            --danger: #dc2626;
            --danger-soft: #fef2f2;
            --warning: #d97706;
            --warning-soft: #fffbeb;
            --info: #2563eb;
            --info-soft: #eff6ff;
            --shadow-sm: 0 4px 14px rgba(12, 52, 34, 0.06);
            --shadow-md: 0 10px 26px rgba(12, 52, 34, 0.09);
            --shadow-lg: 0 18px 40px rgba(12, 31, 23, 0.14);
            --radius-md: 12px;
            --radius-lg: 16px;
        }

        * { box-sizing: border-box; }

        html, body {
            margin: 0;
            padding: 0;
            font-family: 'Plus Jakarta Sans', 'Segoe UI', system-ui, -apple-system, sans-serif;
            background: linear-gradient(125deg, #d7f2e3 0%, #ccebe8 35%, #e3f5d9 70%, #d4eee6 100%);
            background-size: 300% 300%;
            animation: bgGradientFlow 16s ease-in-out infinite;
            color: var(--text-primary);
            -webkit-font-smoothing: antialiased;
        }

        @keyframes bgGradientFlow {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .mono, .tabular {
            font-variant-numeric: tabular-nums;
        }
        .mono {
            font-family: 'JetBrains Mono', ui-monospace, SFMono-Regular, Menlo, monospace;
        }

        /* Layout */
        .app-shell {
            position: relative;
            display: flex;
            min-height: 100vh;
        }

        /* Ambient Animated Background */
        .bg-ambient {
            position: fixed;
            inset: 0;
            pointer-events: none;
            z-index: 0;
            overflow: hidden;
            background-image: radial-gradient(rgba(4, 120, 87, 0.085) 1px, transparent 1px);
            background-size: 26px 26px;
        }
        .bg-ambient::before,
        .bg-ambient::after {
            content: '';
            position: absolute;
            border-radius: 50%;
            filter: blur(65px);
            opacity: 0.72;
        }
        .bg-ambient::before {
            width: 560px;
            height: 560px;
            top: -150px;
            right: -100px;
            background: radial-gradient(circle, rgba(16, 185, 129, 0.34), rgba(20, 184, 166, 0.16) 55%, transparent 72%);
            animation: ambientFloatA 14s ease-in-out infinite;
        }
        .bg-ambient::after {
            width: 500px;
            height: 500px;
            bottom: -150px;
            left: 160px;
            background: radial-gradient(circle, rgba(56, 189, 248, 0.22), rgba(52, 211, 153, 0.24) 55%, transparent 72%);
            animation: ambientFloatB 18s ease-in-out infinite;
        }
        @keyframes ambientFloatA {
            0%, 100% { transform: translate(0, 0) scale(1); }
            50% { transform: translate(-45px, 35px) scale(1.08); }
        }
        @keyframes ambientFloatB {
            0%, 100% { transform: translate(0, 0) scale(1); }
            50% { transform: translate(40px, -35px) scale(1.1); }
        }

        .sidebar {
            position: fixed;
            inset: 0 auto 0 0;
            width: 256px;
            background: linear-gradient(180deg, #0b1e16 0%, #0e261c 100%);
            color: #e2ece7;
            display: flex;
            flex-direction: column;
            padding: 22px 16px;
            z-index: 40;
            overflow: hidden;
            transition: transform .25s ease;
        }
        .sidebar::after {
            content: '';
            position: absolute;
            width: 220px;
            height: 220px;
            bottom: -70px;
            left: -60px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(16, 185, 129, 0.16), transparent 70%);
            pointer-events: none;
            animation: ambientFloatB 14s ease-in-out infinite;
        }

        .sidebar-backdrop {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(12, 31, 23, 0.48);
            backdrop-filter: blur(2px);
            z-index: 35;
        }
        .sidebar-backdrop.open { display: block; }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 4px 10px 22px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            text-decoration: none;
            color: #ffffff;
        }

        .brand-mark {
            width: 40px;
            height: 40px;
            border-radius: 11px;
            background: linear-gradient(135deg, #10b981, #047857);
            display: grid;
            place-items: center;
            color: #ffffff;
            box-shadow: 0 8px 18px rgba(16, 185, 129, 0.28);
            flex-shrink: 0;
        }

        .brand-title {
            font-size: 17px;
            font-weight: 800;
            letter-spacing: -0.02em;
            line-height: 1.1;
        }

        .brand-sub {
            font-size: 11px;
            color: #8fb3a2;
            margin-top: 2px;
        }

        .nav-section {
            margin-top: 20px;
        }

        .nav-heading {
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.12em;
            color: #6c8c7c;
            padding: 0 12px 8px;
        }

        .nav-item {
            position: relative;
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 11px 12px;
            margin-bottom: 4px;
            border-radius: 10px;
            color: #b7cbc1;
            text-decoration: none;
            font-size: 13.5px;
            font-weight: 500;
            transition: background .2s ease, color .2s ease, transform .2s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .nav-item svg {
            width: 18px;
            height: 18px;
            flex-shrink: 0;
            opacity: 0.85;
            transition: transform .2s cubic-bezier(0.16, 1, 0.3, 1), opacity .2s ease;
        }

        .nav-item:hover {
            background: var(--sidebar-hover);
            color: #ffffff;
            transform: translateX(3px);
        }

        .nav-item:hover svg {
            transform: scale(1.08);
            opacity: 1;
        }

        .nav-item.active {
            background: var(--sidebar-active);
            color: #34d399;
            font-weight: 700;
        }

        .nav-item.active::before {
            content: '';
            position: absolute;
            left: 0;
            top: 8px;
            bottom: 8px;
            width: 3px;
            border-radius: 0 4px 4px 0;
            background: #34d399;
            animation: navBarIn .25s ease-out;
        }

        .nav-item.active svg {
            opacity: 1;
            color: #34d399;
        }

        .nav-badge {
            margin-left: auto;
            font-size: 10.5px;
            font-weight: 700;
            padding: 2px 7px;
            border-radius: 999px;
            background: rgba(239, 68, 68, 0.22);
            color: #fca5a5;
            animation: softPulse 2.2s infinite ease-in-out;
        }

        .sidebar-footer {
            margin-top: auto;
            padding-top: 16px;
            border-top: 1px solid rgba(255, 255, 255, 0.08);
        }

        .user-card {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px;
            border-radius: 11px;
            background: rgba(255, 255, 255, 0.04);
            text-decoration: none;
            color: inherit;
            margin-bottom: 10px;
            transition: background .15s;
        }
        .user-card:hover { background: rgba(255, 255, 255, 0.08); }

        .user-avatar {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            background: #10b981;
            color: #06281b;
            font-weight: 800;
            font-size: 14px;
            display: grid;
            place-items: center;
            flex-shrink: 0;
        }

        .user-name {
            font-size: 13px;
            font-weight: 700;
            color: #ffffff;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .user-role {
            font-size: 11px;
            color: #8fb3a2;
        }

        .btn-sidebar-logout {
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 9px 12px;
            border-radius: 9px;
            border: 1px solid rgba(255, 255, 255, 0.12);
            background: transparent;
            color: #fda4af;
            font-family: inherit;
            font-size: 12.5px;
            font-weight: 600;
            cursor: pointer;
            transition: background .15s, border-color .15s;
        }
        .btn-sidebar-logout:hover {
            background: rgba(220, 38, 38, 0.14);
            border-color: rgba(248, 113, 113, 0.35);
        }

        /* Main Area */
        .main-wrapper {
            position: relative;
            z-index: 1;
            flex: 1;
            margin-left: 256px;
            min-width: 0;
            display: flex;
            flex-direction: column;
        }

        .topbar {
            position: sticky;
            top: 0;
            z-index: 20;
            background: rgba(226, 246, 236, 0.72);
            backdrop-filter: blur(14px);
            border-bottom: 1px solid rgba(167, 211, 187, 0.65);
            padding: 16px 28px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }

        .topbar-left {
            display: flex;
            align-items: center;
            gap: 14px;
            min-width: 0;
        }

        .mobile-menu-btn {
            display: none;
            width: 38px;
            height: 38px;
            border-radius: 10px;
            border: 1px solid var(--border);
            background: var(--bg-card);
            color: var(--text-primary);
            cursor: pointer;
            place-items: center;
            flex-shrink: 0;
        }

        .page-eyebrow {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: var(--brand-dark);
        }

        .page-title {
            margin: 2px 0 0;
            font-size: 21px;
            font-weight: 800;
            letter-spacing: -0.02em;
            color: var(--text-primary);
        }

        .topbar-actions {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .content {
            padding: 24px 28px 40px;
            max-width: 1560px;
            width: 100%;
            margin: 0 auto;
        }

        /* Buttons */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 9px 15px;
            border-radius: 10px;
            border: 1px solid transparent;
            font-family: inherit;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            white-space: nowrap;
            transition: all .15s ease;
        }
        .btn svg { width: 16px; height: 16px; flex-shrink: 0; }

        .btn-primary {
            background: var(--brand);
            color: #ffffff;
            box-shadow: 0 2px 8px rgba(5, 150, 105, 0.25);
        }
        .btn-primary:hover { background: var(--brand-dark); transform: translateY(-1px); }

        .btn-secondary {
            background: var(--bg-card);
            border-color: var(--border-strong);
            color: var(--text-primary);
        }
        .btn-secondary:hover { background: var(--bg-subtle); border-color: #b4c2ba; }

        .btn-soft-primary { background: var(--brand-soft); color: var(--brand-dark); border-color: #a7f3d0; }
        .btn-soft-primary:hover { background: #d1fae5; }

        .btn-soft-info { background: var(--info-soft); color: #1d4ed8; border-color: #bfdbfe; }
        .btn-soft-info:hover { background: #dbeafe; }

        .btn-soft-warning { background: var(--warning-soft); color: #b45309; border-color: #fde68a; }
        .btn-soft-warning:hover { background: #fef3c7; }

        .btn-soft-danger { background: var(--danger-soft); color: var(--danger); border-color: #fecaca; }
        .btn-soft-danger:hover { background: #fee2e2; }

        .btn-sm { padding: 6px 11px; font-size: 12px; border-radius: 8px; }
        .btn-sm svg { width: 14px; height: 14px; }

        /* Cards & Panels */
        .card {
            background: var(--bg-card);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.75);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-sm);
            transition: box-shadow .22s ease, border-color .22s ease, transform .22s cubic-bezier(0.16, 1, 0.3, 1);
            animation: fadeSlideUp .42s cubic-bezier(0.16, 1, 0.3, 1) both;
        }
        .card:hover {
            box-shadow: var(--shadow-md);
            border-color: rgba(16, 185, 129, 0.35);
        }

        .btn:active {
            transform: scale(0.97) !important;
        }

        /* Animations & Motion System */
        @keyframes fadeSlideUp {
            from { opacity: 0; transform: translateY(14px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes fadeSlideDown {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes navBarIn {
            from { transform: scaleY(0); opacity: 0; }
            to { transform: scaleY(1); opacity: 1; }
        }
        @keyframes softPulse {
            0%, 100% { transform: scale(1); box-shadow: 0 0 0 0 rgba(239, 68, 68, 0.35); }
            50% { transform: scale(1.04); box-shadow: 0 0 0 5px rgba(239, 68, 68, 0); }
        }
        @keyframes statusDotPulse {
            0%, 100% { opacity: 1; transform: scale(1); }
            50% { opacity: 0.45; transform: scale(0.8); }
        }
        @keyframes alertSlideIn {
            from { opacity: 0; transform: translateY(-8px) scale(0.99); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }
        @keyframes shimmerSweep {
            from { transform: translateX(-100%); }
            to { transform: translateX(100%); }
        }

        .animate-stagger > * {
            opacity: 0;
            animation: fadeSlideUp .45s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }
        .animate-stagger > *:nth-child(1) { animation-delay: 0.03s; }
        .animate-stagger > *:nth-child(2) { animation-delay: 0.08s; }
        .animate-stagger > *:nth-child(3) { animation-delay: 0.13s; }
        .animate-stagger > *:nth-child(4) { animation-delay: 0.18s; }
        .animate-stagger > *:nth-child(5) { animation-delay: 0.23s; }
        .animate-stagger > *:nth-child(6) { animation-delay: 0.28s; }

        .topbar { animation: fadeSlideDown .35s cubic-bezier(0.16, 1, 0.3, 1) both; }

        .alert {
            position: relative;
            overflow: hidden;
            animation: alertSlideIn .35s cubic-bezier(0.16, 1, 0.3, 1) both;
        }

        .status-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            display: inline-block;
            background: currentColor;
            animation: statusDotPulse 1.8s infinite ease-in-out;
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: 0.01ms !important;
            }
        }

        .card-header {
            padding: 18px 22px;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            flex-wrap: wrap;
        }

        .card-title {
            margin: 0;
            font-size: 15.5px;
            font-weight: 700;
            color: var(--text-primary);
        }

        .card-subtitle {
            margin: 3px 0 0;
            font-size: 12.5px;
            color: var(--text-muted);
        }

        .card-body { padding: 20px 22px; }

        /* Badges */
        .badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 4px 9px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.01em;
        }
        .badge-success { background: #ecfdf5; color: #047857; border: 1px solid #a7f3d0; }
        .badge-warning { background: #fffbeb; color: #b45309; border: 1px solid #fde68a; }
        .badge-danger { background: #fef2f2; color: #b91c1c; border: 1px solid #fecaca; }
        .badge-neutral { background: #f1f5f3; color: #47554d; border: 1px solid #dce4df; }
        .badge-info { background: #eff6ff; color: #1d4ed8; border: 1px solid #bfdbfe; }

        /* Alerts */
        .alert {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            padding: 14px 16px;
            border-radius: var(--radius-md);
            margin-bottom: 18px;
            font-size: 13.5px;
            line-height: 1.5;
            border: 1px solid transparent;
        }
        .alert svg { width: 18px; height: 18px; flex-shrink: 0; margin-top: 2px; }
        .alert ul { margin: 5px 0 0; padding-left: 18px; }
        .alert-success { background: #ecfdf5; color: #065f46; border-color: #a7f3d0; }
        .alert-danger { background: #fef2f2; color: #991b1b; border-color: #fecaca; }
        .alert-warning { background: #fffbeb; color: #92400e; border-color: #fde68a; }

        /* Forms */
        .form-label {
            display: block;
            font-size: 12.5px;
            font-weight: 600;
            color: var(--text-secondary);
            margin-bottom: 6px;
        }

        .form-control {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid var(--border-strong);
            border-radius: 10px;
            background: #ffffff;
            color: var(--text-primary);
            font-family: inherit;
            font-size: 13.5px;
            outline: none;
            transition: border-color .15s, box-shadow .15s;
        }
        .form-control:focus {
            border-color: var(--brand);
            box-shadow: 0 0 0 3px rgba(5, 150, 105, 0.14);
        }
        .form-error {
            color: var(--danger);
            font-size: 12px;
            margin-top: 5px;
            font-weight: 500;
        }

        /* Tables */
        .table-wrap {
            overflow-x: auto;
            position: relative;
        }
        table.data-table {
            width: 100%;
            border-collapse: collapse;
        }
        table.data-table th {
            padding: 12px 16px;
            text-align: left;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: var(--text-muted);
            background: linear-gradient(180deg, #f8faf9 0%, #f1f6f3 100%);
            border-bottom: 1px solid var(--border);
            white-space: nowrap;
            transition: color .2s ease, background .2s ease;
        }
        table.data-table th:hover {
            color: var(--brand-dark);
        }
        table.data-table td {
            padding: 14px 16px;
            border-bottom: 1px solid var(--border);
            font-size: 13.5px;
            vertical-align: middle;
            transition: background .2s ease, padding-left .2s cubic-bezier(0.16, 1, 0.3, 1);
        }
        table.data-table tbody tr {
            transition: background .2s ease, box-shadow .2s ease, transform .2s cubic-bezier(0.16, 1, 0.3, 1);
        }
        table.data-table tbody tr:nth-child(even) {
            background: rgba(248, 250, 249, 0.55);
        }
        table.data-table tbody tr:last-child td { border-bottom: 0; }
        table.data-table tbody tr:hover {
            background: linear-gradient(90deg, #ecfdf5 0%, #f7fbf8 100%);
            box-shadow: inset 3.5px 0 0 var(--brand);
        }
        table.data-table tbody tr:hover td:first-child {
            padding-left: 20px;
        }

        @keyframes tableRowSlide {
            from { opacity: 0; transform: translateX(-8px); }
            to { opacity: 1; transform: translateX(0); }
        }
        .table-row-anim {
            animation: tableRowSlide .36s cubic-bezier(0.16, 1, 0.3, 1) both;
        }

        /* Pagination */
        .pagination-wrap {
            padding: 14px 20px;
            border-top: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
            font-size: 12.5px;
            color: var(--text-muted);
        }
        .pagination-links {
            display: flex;
            align-items: center;
            gap: 5px;
            flex-wrap: wrap;
        }
        .page-link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 32px;
            height: 32px;
            padding: 0 9px;
            border-radius: 8px;
            border: 1px solid var(--border);
            background: #ffffff;
            color: var(--text-primary);
            text-decoration: none;
            font-weight: 600;
            font-size: 12.5px;
        }
        .page-link:hover { background: var(--bg-subtle); border-color: var(--border-strong); }
        .page-link.active {
            background: var(--brand);
            border-color: var(--brand);
            color: #ffffff;
        }
        .page-link.disabled {
            opacity: 0.45;
            pointer-events: none;
        }

        /* Modal */
        .modal-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(12, 31, 23, 0.52);
            backdrop-filter: blur(3px);
            z-index: 60;
            padding: 20px;
            align-items: center;
            justify-content: center;
        }
        .modal-overlay.open { display: flex; }

        .modal-box {
            width: 100%;
            max-width: 460px;
            background: #ffffff;
            border-radius: 18px;
            border: 1px solid var(--border);
            box-shadow: var(--shadow-lg);
            overflow: hidden;
            animation: modalPop .18s ease-out;
        }
        @keyframes modalPop {
            from { opacity: 0; transform: translateY(8px) scale(0.98); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }
        .modal-head {
            padding: 18px 22px;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }
        .modal-head h3 { margin: 0; font-size: 16px; font-weight: 700; }
        .modal-close {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            border: 0;
            background: var(--bg-subtle);
            color: var(--text-secondary);
            cursor: pointer;
            font-size: 18px;
            line-height: 1;
        }
        .modal-body { padding: 20px 22px; }
        .modal-foot {
            padding: 14px 22px;
            background: var(--bg-subtle);
            border-top: 1px solid var(--border);
            display: flex;
            justify-content: flex-end;
            gap: 10px;
        }

        /* Responsive */
        @media (max-width: 960px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.open { transform: translateX(0); }
            .main-wrapper { margin-left: 0; }
            .mobile-menu-btn { display: grid; }
            .topbar { padding: 14px 18px; }
            .content { padding: 18px 16px 32px; }
        }

        @media print {
            .sidebar, .topbar, .no-print, .sidebar-backdrop, .bg-ambient { display: none !important; }
            .main-wrapper { margin-left: 0 !important; }
            body { background: #ffffff !important; }
            .content { padding: 0 !important; }
        }
    </style>

    @stack('styles')
</head>
<body>

@php
    $lowStockCount = \App\Models\Product::whereColumn('stok', '<=', 'stok_minimum')->count();
    $activeDebtCount = \App\Models\CustomerDebt::count();
@endphp

<div class="app-shell">
    <div class="bg-ambient" aria-hidden="true"></div>
    <div class="sidebar-backdrop" id="sidebarBackdrop" onclick="toggleSidebar(false)"></div>

    <aside class="sidebar" id="appSidebar">
        <a href="{{ route('dashboard') }}" class="brand">
            <div class="brand-mark">
                <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"/>
                    <path d="M3 6h18"/>
                    <path d="M16 10a4 4 0 0 1-8 0"/>
                </svg>
            </div>
            <div>
                <div class="brand-title">SembakoKu</div>
                <div class="brand-sub">Retail &amp; Inventory POS</div>
            </div>
        </a>

        <div class="nav-section">
            <div class="nav-heading">Operasional</div>

            <a href="{{ route('dashboard') }}" class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect width="7" height="9" x="3" y="3" rx="1"/>
                    <rect width="7" height="5" x="14" y="3" rx="1"/>
                    <rect width="7" height="9" x="14" y="12" rx="1"/>
                    <rect width="7" height="5" x="3" y="16" rx="1"/>
                </svg>
                <span>Dashboard</span>
            </a>

            <a href="{{ route('pos.index') }}" class="nav-item {{ request()->routeIs('pos.*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect width="20" height="14" x="2" y="5" rx="2"/>
                    <line x1="2" x2="22" y1="10" y2="10"/>
                </svg>
                <span>Kasir (POS)</span>
            </a>
        </div>

        <div class="nav-section">
            <div class="nav-heading">Manajemen</div>

            <a href="{{ route('products.index') }}" class="nav-item {{ request()->routeIs('products.*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="m7.5 4.27 9 5.15"/>
                    <path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"/>
                    <path d="m3.3 7 8.7 5 8.7-5"/>
                    <path d="M12 22V12"/>
                </svg>
                <span>Produk &amp; Stok</span>
                @if ($lowStockCount > 0)
                    <span class="nav-badge">{{ $lowStockCount }}</span>
                @endif
            </a>

            <a href="{{ route('sales.index') }}" class="nav-item {{ request()->routeIs('sales.*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                    <polyline points="14 2 14 8 20 8"/>
                    <line x1="16" x2="8" y1="13" y2="13"/>
                    <line x1="16" x2="8" y1="17" y2="17"/>
                </svg>
                <span>Riwayat Penjualan</span>
            </a>

            <a href="{{ route('debts.index') }}" class="nav-item {{ request()->routeIs('debts.*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1 0-5H20"/>
                    <path d="M8 7h6"/><path d="M8 11h8"/>
                </svg>
                <span>Catatan Utang</span>
                @if ($activeDebtCount > 0)
                    <span class="nav-badge" style="background:rgba(245,158,11,0.24);color:#fcd34d;">{{ $activeDebtCount }}</span>
                @endif
            </a>

            <a href="{{ route('profile.edit') }}" class="nav-item {{ request()->routeIs('profile.*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/>
                    <circle cx="12" cy="7" r="4"/>
                </svg>
                <span>Pengaturan Akun</span>
            </a>
        </div>

        <div class="sidebar-footer">
            <a href="{{ route('profile.edit') }}" class="user-card">
                <div class="user-avatar">
                    {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                </div>
                <div style="min-width: 0;">
                    <div class="user-name">{{ auth()->user()->name ?? 'Admin' }}</div>
                    <div class="user-role">Administrator Toko</div>
                </div>
            </a>

            <form action="{{ route('logout') }}" method="POST" id="logoutForm">
                @csrf
                <button type="button" class="btn-sidebar-logout"
                        onclick="openConfirmModal('Keluar dari SembakoKu?', 'Sesi kamu saat ini akan diakhiri dan kamu harus login ulang.', () => document.getElementById('logoutForm').submit())">
                    <svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                        <polyline points="16 17 21 12 16 7"/>
                        <line x1="21" x2="9" y1="12" y2="12"/>
                    </svg>
                    <span>Keluar</span>
                </button>
            </form>
        </div>
    </aside>

    <div class="main-wrapper">
        <header class="topbar">
            <div class="topbar-left">
                <button type="button" class="mobile-menu-btn" onclick="toggleSidebar(true)" aria-label="Buka menu">
                    <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="4" x2="20" y1="12" y2="12"/>
                        <line x1="4" x2="20" y1="6" y2="6"/>
                        <line x1="4" x2="20" y1="18" y2="18"/>
                    </svg>
                </button>
                <div style="min-width: 0;">
                    <div class="page-eyebrow">@yield('eyebrow', 'SembakoKu Workspace')</div>
                    <h1 class="page-title">@yield('heading', 'Dashboard')</h1>
                </div>
            </div>

            <div class="topbar-actions">
                @yield('topbar_actions')
            </div>
        </header>

        <main class="content">
            @if (session('success'))
                <div class="alert alert-success no-print">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                        <polyline points="22 4 12 14.01 9 11.01"/>
                    </svg>
                    <div>{{ session('success') }}</div>
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger no-print">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10"/>
                        <line x1="12" x2="12" y1="8" y2="12"/>
                        <line x1="12" x2="12.01" y1="16" y2="16"/>
                    </svg>
                    <div>
                        <strong>Terjadi kesalahan input:</strong>
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>

{{-- Global Confirm Modal --}}
<div class="modal-overlay" id="confirmModal">
    <div class="modal-box">
        <div class="modal-head">
            <h3 id="confirmModalTitle">Konfirmasi</h3>
            <button type="button" class="modal-close" onclick="closeConfirmModal()">&times;</button>
        </div>
        <div class="modal-body">
            <p id="confirmModalMessage" style="margin:0;color:var(--text-secondary);font-size:14px;line-height:1.6;"></p>
        </div>
        <div class="modal-foot">
            <button type="button" class="btn btn-secondary" onclick="closeConfirmModal()">Batal</button>
            <button type="button" class="btn btn-primary" id="confirmModalOk">Ya, Lanjutkan</button>
        </div>
    </div>
</div>

{{-- Global Restock Modal --}}
<div class="modal-overlay" id="restockModal">
    <div class="modal-box">
        <div class="modal-head">
            <h3 id="restockModalTitle">Kelola Stok Produk</h3>
            <button type="button" class="modal-close" onclick="closeRestockModal()">&times;</button>
        </div>
        <form id="restockForm" method="POST">
            @csrf
            <div class="modal-body">
                <div style="padding:12px 14px;border-radius:10px;background:var(--bg-subtle);border:1px solid var(--border);margin-bottom:16px;">
                    <div style="font-size:12px;color:var(--text-muted);">Produk dipilih</div>
                    <div id="restockProductName" style="font-weight:700;font-size:15px;margin-top:2px;">-</div>
                    <div style="font-size:12.5px;color:var(--text-secondary);margin-top:4px;">
                        Stok saat ini: <strong id="restockCurrentStock">0</strong>
                    </div>
                </div>

                <div style="margin-bottom:14px;">
                    <label class="form-label" for="restockTipe">Jenis Mutasi</label>
                    <select class="form-control" name="tipe" id="restockTipe" onchange="updateRestockHint()">
                        <option value="masuk">Barang Masuk (Tambah Stok / Restok)</option>
                        <option value="penyesuaian">Stok Opname (Atur Stok Akhir)</option>
                    </select>
                </div>

                <div style="margin-bottom:14px;">
                    <label class="form-label" for="restockJumlah" id="restockJumlahLabel">Jumlah Tambahan</label>
                    <input type="number" class="form-control" name="jumlah" id="restockJumlah" min="0" value="10" required>
                </div>

                <div>
                    <label class="form-label" for="restockNote">Keterangan (opsional)</label>
                    <input type="text" class="form-control" name="keterangan" id="restockNote" placeholder="Contoh: Kulakan agen / Opname mingguan">
                </div>
            </div>
            <div class="modal-foot">
                <button type="button" class="btn btn-secondary" onclick="closeRestockModal()">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan Stok</button>
            </div>
        </form>
    </div>
</div>

<script>
    function toggleSidebar(open) {
        document.getElementById('appSidebar').classList.toggle('open', open);
        document.getElementById('sidebarBackdrop').classList.toggle('open', open);
    }

    let confirmCallback = null;
    function openConfirmModal(title, message, onConfirm, isDanger = false) {
        document.getElementById('confirmModalTitle').textContent = title;
        document.getElementById('confirmModalMessage').textContent = message;
        const okBtn = document.getElementById('confirmModalOk');
        okBtn.className = isDanger ? 'btn btn-soft-danger' : 'btn btn-primary';
        okBtn.textContent = isDanger ? 'Ya, Hapus' : 'Ya, Lanjutkan';
        confirmCallback = onConfirm;
        document.getElementById('confirmModal').classList.add('open');
    }

    function closeConfirmModal() {
        document.getElementById('confirmModal').classList.remove('open');
        confirmCallback = null;
    }

    document.getElementById('confirmModalOk').addEventListener('click', function () {
        if (typeof confirmCallback === 'function') {
            confirmCallback();
        }
        closeConfirmModal();
    });

    function openRestockModal(actionUrl, productName, currentStock, satuan) {
        document.getElementById('restockForm').action = actionUrl;
        document.getElementById('restockProductName').textContent = productName;
        document.getElementById('restockCurrentStock').textContent = currentStock + ' ' + satuan;
        document.getElementById('restockTipe').value = 'masuk';
        document.getElementById('restockJumlah').value = 10;
        document.getElementById('restockNote').value = '';
        updateRestockHint();
        document.getElementById('restockModal').classList.add('open');
    }

    function closeRestockModal() {
        document.getElementById('restockModal').classList.remove('open');
    }

    function updateRestockHint() {
        const tipe = document.getElementById('restockTipe').value;
        const label = document.getElementById('restockJumlahLabel');
        const input = document.getElementById('restockJumlah');
        if (tipe === 'masuk') {
            label.textContent = 'Jumlah Barang Masuk';
            input.min = 1;
            if (parseInt(input.value || 0, 10) < 1) input.value = 1;
        } else {
            label.textContent = 'Stok Akhir Hasil Opname';
            input.min = 0;
        }
    }

    document.querySelectorAll('.modal-overlay').forEach(overlay => {
        overlay.addEventListener('click', (e) => {
            if (e.target === overlay) {
                overlay.classList.remove('open');
            }
        });
    });

    // Stagger table rows subtly per table for crisp entrance
    document.addEventListener('DOMContentLoaded', () => {
        document.querySelectorAll('table.data-table tbody').forEach((tbody) => {
            tbody.querySelectorAll('tr').forEach((row, index) => {
                if (index < 15) {
                    row.classList.add('table-row-anim');
                    row.style.animationDelay = `${Math.min(index * 0.04, 0.4)}s`;
                }
            });
        });

        // Auto-fade success alerts gently after 5 seconds
        document.querySelectorAll('.alert-success').forEach((alertEl) => {
            setTimeout(() => {
                alertEl.style.transition = 'opacity .4s ease, transform .4s ease, max-height .4s ease, margin .4s ease, padding .4s ease';
                alertEl.style.opacity = '0';
                alertEl.style.transform = 'translateY(-6px)';
                setTimeout(() => {
                    alertEl.style.display = 'none';
                }, 420);
            }, 5000);
        });
    });
</script>

@stack('scripts')
</body>
</html>
