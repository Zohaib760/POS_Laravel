<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Inventory & POS') — {{ config('app.name') }}</title>

    {{-- Bootstrap 5 CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    {{-- Bootstrap Icons --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    {{-- Google Font --}}
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary: #6366f1;
            --primary-hover: #4f46e5;
            --primary-light: #e0e7ff;
            --secondary: #0ea5e9;
            --success: #10b981;
            --warning: #f59e0b;
            --danger: #ef4444;
            --dark: #0f172a;
            --dark-2: #1e293b;
            --dark-3: #334155;
            --surface: #ffffff;
            --surface-2: #f8fafc;
            --border: #e2e8f0;
            --text: #0f172a;
            --text-muted: #64748b;
            --radius: 12px;
            --shadow: 0 1px 3px rgba(0,0,0,.06), 0 1px 2px rgba(0,0,0,.04);
            --shadow-md: 0 4px 6px -1px rgba(0,0,0,.07), 0 2px 4px -2px rgba(0,0,0,.05);
            --shadow-lg: 0 10px 15px -3px rgba(0,0,0,.08), 0 4px 6px -4px rgba(0,0,0,.05);
        }

        * { box-sizing: border-box; }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--surface-2);
            color: var(--text);
            min-height: 100vh;
        }

        /* ── Sidebar ─────────────────────────────── */
        .sidebar {
            position: fixed;
            top: 0; left: 0;
            width: 260px;
            height: 100vh;
            background: var(--dark);
            color: #fff;
            z-index: 1040;
            transition: transform .3s ease;
            display: flex;
            flex-direction: column;
        }

        .sidebar-brand {
            padding: 1.5rem 1.25rem;
            border-bottom: 1px solid var(--dark-3);
            display: flex;
            align-items: center;
            gap: .75rem;
        }

        .sidebar-brand .logo-icon {
            width: 38px; height: 38px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.1rem; font-weight: 700;
            transition: transform .3s ease;
        }
        .sidebar-brand:hover .logo-icon {
            transform: rotate(10deg) scale(1.1);
        }

        .sidebar-brand h5 {
            margin: 0; font-size: 1rem; font-weight: 600;
            letter-spacing: -.02em;
        }
        .sidebar-brand small {
            color: var(--text-muted); font-size: .7rem; text-transform: uppercase;
            letter-spacing: .05em;
        }

        .sidebar-nav { flex: 1; padding: 1rem 0; overflow-y: auto; }

        .nav-section-label {
            font-size: .65rem; text-transform: uppercase; letter-spacing: .08em;
            color: var(--text-muted); padding: .75rem 1.25rem .35rem; font-weight: 600;
        }

        .sidebar-nav .nav-link {
            display: flex; align-items: center; gap: .7rem;
            padding: .6rem 1.25rem; color: #cbd5e1; font-size: .875rem;
            font-weight: 400; border-radius: 0;
            transition: all .2s cubic-bezier(.4,0,.2,1);
            border-left: 3px solid transparent; text-decoration: none;
            position: relative;
            overflow: hidden;
        }
        .sidebar-nav .nav-link::after {
            content: '';
            position: absolute; left: 0; top: 0;
            width: 100%; height: 100%;
            background: linear-gradient(90deg, rgba(99,102,241,.1), transparent);
            transform: translateX(-100%);
            transition: transform .3s ease;
        }
        .sidebar-nav .nav-link:hover::after {
            transform: translateX(0);
        }
        .sidebar-nav .nav-link:hover {
            background: var(--dark-2); color: #fff;
            padding-left: 1.5rem;
        }
        .sidebar-nav .nav-link.active {
            background: var(--dark-2); color: #fff;
            border-left-color: var(--primary); font-weight: 500;
        }
        .sidebar-nav .nav-link i {
            font-size: 1.1rem; width: 22px; text-align: center;
            transition: transform .2s ease;
        }
        .sidebar-nav .nav-link:hover i {
            transform: scale(1.15);
        }

        .sidebar-footer {
            padding: 1rem 1.25rem;
            border-top: 1px solid var(--dark-3);
        }
        .sidebar-footer .user-info {
            display: flex; align-items: center; gap: .65rem; margin-bottom: .65rem;
        }
        .sidebar-footer .avatar {
            width: 36px; height: 36px; border-radius: 50%;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            display: flex; align-items: center; justify-content: center;
            font-weight: 600; font-size: .8rem; color: #fff; flex-shrink: 0;
            transition: transform .3s ease, box-shadow .3s ease;
        }
        .sidebar-footer .avatar:hover {
            transform: scale(1.1);
            box-shadow: 0 0 0 3px rgba(99,102,241,.3);
        }
        .sidebar-footer .user-name { font-size: .85rem; font-weight: 500; color: #fff; }
        .sidebar-footer .user-role {
            font-size: .7rem; color: var(--text-muted); text-transform: capitalize;
        }

        /* ── Main Content ────────────────────────── */
        .main-content {
            margin-left: 260px;
            min-height: 100vh;
            transition: margin-left .3s ease;
        }

        .topbar {
            background: var(--surface);
            border-bottom: 1px solid var(--border);
            padding: .85rem 1.75rem;
            display: flex; align-items: center; justify-content: space-between;
            position: sticky; top: 0; z-index: 1020;
            box-shadow: var(--shadow);
        }
        .topbar h4 { margin: 0; font-size: 1.15rem; font-weight: 600; }

        .content-wrapper { padding: 1.75rem; }

        /* Mobile toggle */
        .sidebar-toggle {
            display: none; background: none; border: none;
            font-size: 1.35rem; color: var(--text); cursor: pointer;
            transition: transform .2s;
        }
        .sidebar-toggle:hover { transform: rotate(90deg); }

        /* ── Stat Cards with hover animation ─────── */
        .stat-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 1.25rem;
            box-shadow: var(--shadow);
            transition: all .3s cubic-bezier(.4,0,.2,1);
            position: relative;
            overflow: hidden;
        }
        .stat-card::before {
            content: '';
            position: absolute;
            top: 0; left: -100%; width: 100%; height: 3px;
            background: linear-gradient(90deg, var(--primary), var(--secondary));
            transition: left .4s ease;
        }
        .stat-card:hover::before { left: 0; }
        .stat-card:hover {
            transform: translateY(-6px);
            box-shadow: var(--shadow-lg);
            border-color: rgba(99,102,241,.2);
        }
        .stat-card .stat-icon {
            width: 48px; height: 48px; border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.25rem;
            transition: transform .3s cubic-bezier(.4,0,.2,1);
        }
        .stat-card:hover .stat-icon {
            transform: scale(1.15) rotate(-5deg);
        }
        .stat-card .stat-value {
            font-size: 1.65rem; font-weight: 700; margin: 0;
            letter-spacing: -.02em;
            transition: color .3s ease;
        }
        .stat-card:hover .stat-value { color: var(--primary); }
        .stat-card .stat-label {
            font-size: .78rem; color: var(--text-muted); margin: 0;
            font-weight: 500;
        }

        /* ── Tables ──────────────────────────────── */
        .table-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            overflow: hidden;
            transition: box-shadow .3s ease;
        }
        .table-card:hover {
            box-shadow: var(--shadow-md);
        }
        .table-card .table { margin: 0; }
        .table-card .table th {
            background: var(--surface-2);
            font-size: .75rem; font-weight: 600;
            text-transform: uppercase; letter-spacing: .05em;
            color: var(--text-muted); border-bottom: 1px solid var(--border);
            padding: .75rem 1rem;
        }
        .table-card .table td {
            padding: .75rem 1rem; vertical-align: middle;
            font-size: .875rem; border-bottom: 1px solid var(--border);
            transition: background .15s ease;
        }
        .table-card .table tbody tr {
            transition: all .2s ease;
        }
        .table-card .table tbody tr:hover {
            background: rgba(99,102,241,.03);
            transform: scale(1.002);
        }

        /* Row animations for new/deleted items */
        @keyframes rowSlideIn {
            from { opacity: 0; transform: translateX(-20px); }
            to   { opacity: 1; transform: translateX(0); }
        }
        @keyframes rowFadeOut {
            from { opacity: 1; transform: translateX(0); background: #fee2e2; }
            to   { opacity: 0; transform: translateX(20px); height: 0; padding: 0; }
        }
        .table-card .table tbody tr {
            animation: rowSlideIn .4s ease backwards;
        }
        .table-card .table tbody tr:nth-child(1) { animation-delay: .05s; }
        .table-card .table tbody tr:nth-child(2) { animation-delay: .1s; }
        .table-card .table tbody tr:nth-child(3) { animation-delay: .15s; }
        .table-card .table tbody tr:nth-child(4) { animation-delay: .2s; }
        .table-card .table tbody tr:nth-child(5) { animation-delay: .25s; }
        .table-card .table tbody tr:nth-child(6) { animation-delay: .3s; }
        .table-card .table tbody tr:nth-child(7) { animation-delay: .35s; }
        .table-card .table tbody tr:nth-child(8) { animation-delay: .4s; }

        /* ── Buttons with animations ─────────────── */
        .btn {
            transition: all .2s cubic-bezier(.4,0,.2,1) !important;
            position: relative;
            overflow: hidden;
        }
        .btn::after {
            content: '';
            position: absolute;
            width: 100%;
            height: 100%;
            top: 0; left: 0;
            background: radial-gradient(circle, rgba(255,255,255,.3) 10%, transparent 10.01%);
            transform: scale(10);
            opacity: 0;
            transition: transform .4s, opacity .6s;
        }
        .btn:active::after {
            transform: scale(0);
            opacity: 1;
            transition: 0s;
        }
        .btn-primary {
            background: var(--primary) !important;
            border-color: var(--primary) !important;
            font-weight: 500; border-radius: 8px;
        }
        .btn-primary:hover {
            background: var(--primary-hover) !important;
            border-color: var(--primary-hover) !important;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(99,102,241,.3);
        }
        .btn-primary:active {
            transform: translateY(0) scale(.97);
        }
        .btn-outline-primary {
            color: var(--primary) !important;
            border-color: var(--primary) !important;
            border-radius: 8px; font-weight: 500;
        }
        .btn-outline-primary:hover {
            background: var(--primary) !important;
            color: #fff !important;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(99,102,241,.25);
        }
        .btn-outline-danger {
            transition: all .2s ease !important;
        }
        .btn-outline-danger:hover {
            transform: translateY(-2px) scale(1.05);
            box-shadow: 0 4px 12px rgba(239,68,68,.25);
        }
        .btn-outline-danger:active {
            transform: scale(.92);
        }

        /* ── Badges with pulse ──────────────────── */
        .badge-stock-ok {
            background: #d1fae5; color: #065f46;
            font-weight: 600; font-size: .72rem; padding: .35em .65em;
            border-radius: 6px;
            transition: transform .2s ease;
        }
        .badge-stock-low {
            background: #fef3c7; color: #92400e;
            font-weight: 600; font-size: .72rem; padding: .35em .65em;
            border-radius: 6px;
            animation: pulseBadge 2s ease-in-out infinite;
        }
        .badge-stock-out {
            background: #fee2e2; color: #991b1b;
            font-weight: 600; font-size: .72rem; padding: .35em .65em;
            border-radius: 6px;
            animation: pulseBadge 1.5s ease-in-out infinite;
        }
        @keyframes pulseBadge {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.08); }
        }

        /* ── Forms ───────────────────────────────── */
        .form-control, .form-select {
            border-radius: 8px; border-color: var(--border);
            font-size: .875rem; padding: .55rem .85rem;
            transition: all .25s ease;
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(99,102,241,.15);
            transform: translateY(-1px);
        }
        .form-label { font-weight: 500; font-size: .85rem; margin-bottom: .3rem; }

        /* ── Alert Card ──────────────────────────── */
        .alert-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 1rem 1.25rem;
            box-shadow: var(--shadow);
            transition: all .3s ease;
        }
        .alert-card:hover {
            box-shadow: var(--shadow-md);
        }
        .alert-card .alert-item {
            display: flex; align-items: center; gap: .65rem;
            padding: .55rem 0;
            border-bottom: 1px solid var(--border);
            transition: all .2s ease;
        }
        .alert-card .alert-item:hover {
            padding-left: .5rem;
            background: rgba(245,158,11,.03);
            border-radius: 6px;
        }
        .alert-card .alert-item:last-child { border-bottom: none; }

        /* ── Chart Container ─────────────────────── */
        .chart-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 1.25rem;
            box-shadow: var(--shadow);
            transition: all .3s ease;
        }
        .chart-card:hover {
            box-shadow: var(--shadow-md);
            border-color: rgba(99,102,241,.15);
        }

        /* ── Toast Notification ──────────────────── */
        .toast-container {
            position: fixed; top: 1rem; right: 1rem;
            z-index: 9999;
        }
        .toast-notification {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: .85rem 1.25rem;
            box-shadow: 0 10px 25px rgba(0,0,0,.12);
            display: flex; align-items: center; gap: .65rem;
            min-width: 280px;
            animation: toastIn .4s cubic-bezier(.4,0,.2,1);
            margin-bottom: .5rem;
        }
        .toast-notification.hiding {
            animation: toastOut .3s ease forwards;
        }
        .toast-notification .toast-icon {
            width: 32px; height: 32px; border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            font-size: .9rem; flex-shrink: 0;
        }
        .toast-notification .toast-msg {
            font-size: .83rem; font-weight: 500; flex: 1;
        }
        .toast-success .toast-icon { background: #d1fae5; color: #059669; }
        .toast-danger .toast-icon { background: #fee2e2; color: #dc2626; }
        .toast-warning .toast-icon { background: #fef3c7; color: #d97706; }
        @keyframes toastIn {
            from { opacity: 0; transform: translateX(40px) scale(.95); }
            to   { opacity: 1; transform: translateX(0) scale(1); }
        }
        @keyframes toastOut {
            from { opacity: 1; transform: translateX(0); }
            to   { opacity: 0; transform: translateX(40px); }
        }

        /* ── Responsive ──────────────────────────── */
        @media (max-width: 991.98px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.show { transform: translateX(0); }
            .main-content { margin-left: 0; }
            .sidebar-toggle { display: block; }
            .sidebar-overlay {
                position: fixed; inset: 0;
                background: rgba(0,0,0,.4);
                z-index: 1035; display: none;
                backdrop-filter: blur(2px);
            }
            .sidebar-overlay.show { display: block; }
        }

        /* ── Page Animations ─────────────────────── */
        .fade-in {
            animation: fadeIn .4s ease;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(8px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        /* Staggered animations for cards */
        .stagger-1 { animation: fadeSlideUp .5s ease .05s backwards; }
        .stagger-2 { animation: fadeSlideUp .5s ease .1s backwards; }
        .stagger-3 { animation: fadeSlideUp .5s ease .15s backwards; }
        .stagger-4 { animation: fadeSlideUp .5s ease .2s backwards; }
        .stagger-5 { animation: fadeSlideUp .5s ease .25s backwards; }
        .stagger-6 { animation: fadeSlideUp .5s ease .3s backwards; }
        @keyframes fadeSlideUp {
            from { opacity: 0; transform: translateY(15px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        /* Scale-in for modals / overlays */
        @keyframes scaleIn {
            from { opacity: 0; transform: scale(.85); }
            to   { opacity: 1; transform: scale(1); }
        }

        /* Shake animation for validation errors */
        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            20%, 60% { transform: translateX(-6px); }
            40%, 80% { transform: translateX(6px); }
        }
        .shake { animation: shake .4s ease; }

        /* Alert auto-dismiss animation */
        .alert {
            animation: fadeSlideUp .4s ease;
        }

        /* ── Delete Confirmation Modal ───────────── */
        .confirm-overlay {
            position: fixed; inset: 0;
            background: rgba(0,0,0,.45);
            backdrop-filter: blur(3px);
            z-index: 9998;
            display: none; align-items: center; justify-content: center;
        }
        .confirm-overlay.show { display: flex; }
        .confirm-modal {
            background: #fff; border-radius: 16px;
            padding: 2rem; text-align: center;
            max-width: 360px; width: 90%;
            animation: scaleIn .25s ease;
            box-shadow: 0 25px 50px rgba(0,0,0,.2);
        }
    </style>
    @stack('styles')
</head>
<body>
    {{-- Toast Container --}}
    <div class="toast-container" id="toastContainer"></div>

    {{-- Sidebar Overlay (mobile) --}}
    <div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>

    {{-- ── Sidebar ─────────────────────────────── --}}
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-brand">
            <div class="logo-icon"><i class="bi bi-box-seam"></i></div>
            <div>
                <h5>InvPOS</h5>
                <small>Inventory & POS</small>
            </div>
        </div>

        <nav class="sidebar-nav">
            <div class="nav-section-label">Main</div>
            <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid-1x2-fill"></i> Dashboard
            </a>

            @if(auth()->user()->isAdmin())
            <div class="nav-section-label">Inventory</div>
            <a href="{{ route('products.index') }}" class="nav-link {{ request()->routeIs('products.*') ? 'active' : '' }}">
                <i class="bi bi-box-seam-fill"></i> Products
            </a>
            @endif

            <div class="nav-section-label">Sales</div>
            <a href="{{ route('pos.index') }}" class="nav-link {{ request()->routeIs('pos.*') ? 'active' : '' }}">
                <i class="bi bi-cart3"></i> Point of Sale
            </a>

            @if(auth()->user()->isAdmin())
            <div class="nav-section-label">Analytics</div>
            <a href="{{ route('reports.index') }}" class="nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}">
                <i class="bi bi-bar-chart-line-fill"></i> Reports
            </a>
            @endif
        </nav>

        <div class="sidebar-footer">
            <div class="user-info">
                <div class="avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
                <div>
                    <div class="user-name">{{ auth()->user()->name }}</div>
                    <div class="user-role">{{ auth()->user()->role }}</div>
                </div>
            </div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="btn btn-sm btn-outline-light w-100" style="border-radius:8px; font-size:.8rem;">
                    <i class="bi bi-box-arrow-left"></i> Sign Out
                </button>
            </form>
        </div>
    </aside>

    {{-- ── Main Content ────────────────────────── --}}
    <div class="main-content">
        <div class="topbar">
            <div class="d-flex align-items-center gap-3">
                <button class="sidebar-toggle" onclick="toggleSidebar()">
                    <i class="bi bi-list"></i>
                </button>
                <h4>@yield('page-title', 'Dashboard')</h4>
            </div>
            <div class="text-muted" style="font-size:.8rem;">
                <i class="bi bi-calendar3 me-1"></i> {{ now()->format('l, M d, Y') }}
            </div>
        </div>

        <div class="content-wrapper fade-in">
            {{-- Flash Messages as Toasts --}}
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert" style="border-radius:10px; font-size:.875rem;">
                    <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert" style="border-radius:10px; font-size:.875rem;">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </div>
    </div>

    {{-- Delete Confirmation Modal --}}
    <div class="confirm-overlay" id="confirmOverlay">
        <div class="confirm-modal">
            <div style="font-size:2.5rem; color:var(--danger); margin-bottom:.5rem;">
                <i class="bi bi-exclamation-triangle-fill"></i>
            </div>
            <h5 class="fw-bold mb-1">Are you sure?</h5>
            <p class="text-muted mb-3" style="font-size:.88rem;" id="confirmMsg">This action cannot be undone.</p>
            <div class="d-flex gap-2 justify-content-center">
                <button class="btn btn-outline-secondary px-3" onclick="closeConfirm()" style="border-radius:8px;">Cancel</button>
                <button class="btn btn-danger px-3" id="confirmBtn" style="border-radius:8px;">
                    <i class="bi bi-trash me-1"></i> Delete
                </button>
            </div>
        </div>
    </div>

    {{-- Bootstrap JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    {{-- Chart.js --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>

    <script>
        // ── Sidebar Toggle ──────────────────────────
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('show');
            document.getElementById('sidebarOverlay').classList.toggle('show');
        }

        // ── Toast Notifications ─────────────────────
        function showToast(message, type = 'success') {
            const container = document.getElementById('toastContainer');
            const icons = { success: 'bi-check-circle-fill', danger: 'bi-x-circle-fill', warning: 'bi-exclamation-triangle-fill' };

            const toast = document.createElement('div');
            toast.className = `toast-notification toast-${type}`;
            toast.innerHTML = `
                <div class="toast-icon"><i class="bi ${icons[type]}"></i></div>
                <div class="toast-msg">${message}</div>
            `;
            container.appendChild(toast);

            setTimeout(() => {
                toast.classList.add('hiding');
                setTimeout(() => toast.remove(), 300);
            }, 3500);
        }

        // ── Delete Confirmation ─────────────────────
        let pendingDeleteForm = null;

        function confirmDelete(form, itemName) {
            pendingDeleteForm = form;
            document.getElementById('confirmMsg').textContent = `Delete "${itemName}"? This cannot be undone.`;
            document.getElementById('confirmOverlay').classList.add('show');
            return false; // prevent form submit
        }

        function closeConfirm() {
            document.getElementById('confirmOverlay').classList.remove('show');
            pendingDeleteForm = null;
        }

        document.getElementById('confirmBtn').addEventListener('click', function() {
            if (pendingDeleteForm) {
                // Animate the row out
                const row = pendingDeleteForm.closest('tr');
                if (row) {
                    row.style.animation = 'rowFadeOut .4s ease forwards';
                    setTimeout(() => pendingDeleteForm.submit(), 350);
                } else {
                    pendingDeleteForm.submit();
                }
            }
            closeConfirm();
        });

        // ── Auto-dismiss alerts after 5s ────────────
        document.querySelectorAll('.alert-dismissible').forEach(alert => {
            setTimeout(() => {
                alert.style.transition = 'all .4s ease';
                alert.style.opacity = '0';
                alert.style.transform = 'translateY(-10px)';
                setTimeout(() => alert.remove(), 400);
            }, 5000);
        });
    </script>
    @stack('scripts')
</body>
</html>
