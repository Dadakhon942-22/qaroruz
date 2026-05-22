<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Qaror Tizimi') }} – @yield('title')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <style>
        /* ═══════════════════════════════════════════════
           DESIGN TOKENS  (light default, dark override)
        ═══════════════════════════════════════════════ */
        :root {
            --sidebar-w:   260px;
            --topbar-h:    56px;
            --primary:     #1a56db;
            --primary-dim: rgba(26,86,219,.12);

            /* Surfaces */
            --bg-page:     #f1f5f9;
            --bg-card:     #ffffff;
            --bg-th:       #f8fafc;
            --bg-hover:    #f8fafc;
            --bg-input:    #ffffff;

            /* Borders */
            --bd:          #e2e8f0;
            --bd-row:      #f1f5f9;

            /* Text */
            --tx:          #0f172a;
            --tx-2:        #64748b;
            --tx-3:        #94a3b8;

            /* Sidebar (always dark) */
            --sb-bg:       #0f172a;
            --sb-tx:       #94a3b8;
            --sb-sec:      rgba(148,163,184,.45);
            --sb-hover:    rgba(255,255,255,.07);
            --sb-active:   #1a56db;

            /* Topbar */
            --top-bg:      #ffffff;
        }

        [data-theme="dark"] {
            --bg-page:     #111318;
            --bg-card:     #1c1f26;
            --bg-th:       #14161c;
            --bg-hover:    #22252e;
            --bg-input:    #14161c;
            --bd:          #2e3140;
            --bd-row:      #1e2130;
            --tx:          #e8eaf0;
            --tx-2:        #a8adc4;
            --tx-3:        #5c6180;
            --sb-bg:       #0d0f14;
            --sb-tx:       #9aa0bb;
            --sb-sec:      rgba(154,160,187,.5);
            --sb-hover:    rgba(255,255,255,.07);
            --top-bg:      #1c1f26;
        }

        /* ═══════════════════════════════════════════════
           RESET & BASE
        ═══════════════════════════════════════════════ */
        *, *::before, *::after { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: 'Segoe UI', system-ui, sans-serif;
            font-size: 14px;
            background: var(--bg-page);
            color: var(--tx);
            transition: background .2s, color .2s;
        }

        /* ═══════════════════════════════════════════════
           SIDEBAR
        ═══════════════════════════════════════════════ */
        #sidebar {
            position: fixed; left: 0; top: 0;
            width: var(--sidebar-w); height: 100vh;
            background: var(--sb-bg);
            display: flex; flex-direction: column;
            z-index: 1040;
            transition: transform .28s cubic-bezier(.4,0,.2,1);
            overflow-y: auto;
        }
        .sb-brand {
            padding: 18px 20px 14px;
            border-bottom: 1px solid rgba(255,255,255,.06);
            flex-shrink: 0;
        }
        .sb-brand h5 { color:#fff; font-size:13px; font-weight:600; margin:0; line-height:1.4; }
        .sb-brand .sub { font-size:11px; color: var(--sb-tx); }

        .sb-section {
            font-size: 10.5px; font-weight: 700;
            text-transform: uppercase; letter-spacing: 1px;
            color: var(--sb-sec);
            padding: 18px 20px 6px;
        }
        .sb-link {
            display: flex; align-items: center; gap: 10px;
            padding: 9px 20px;
            font-size: 13.5px;
            color: var(--sb-tx);
            text-decoration: none;
            transition: background .15s, color .15s;
            border-left: 3px solid transparent;
        }
        .sb-link:hover   { background: var(--sb-hover); color: #fff; }
        .sb-link.active  { background: var(--sb-hover); color: #fff; border-left-color: var(--sb-active); }
        .sb-link i       { font-size: 15px; flex-shrink: 0; }

        .sb-user {
            margin-top: auto; flex-shrink: 0;
            padding: 14px 20px;
            border-top: 1px solid rgba(255,255,255,.06);
        }
        .sb-user .name { font-size: 13px; color: #e2e8f0; font-weight: 500; }
        .sb-user .role { font-size: 11px; color: var(--sb-tx); }

        #sb-overlay {
            display: none; position: fixed; inset: 0;
            background: rgba(0,0,0,.5); z-index: 1039;
        }
        #sb-overlay.on { display: block; }

        /* ═══════════════════════════════════════════════
           MAIN LAYOUT
        ═══════════════════════════════════════════════ */
        #main {
            margin-left: var(--sidebar-w);
            min-height: 100vh;
            transition: margin-left .28s cubic-bezier(.4,0,.2,1);
        }
        .topbar {
            position: sticky; top: 0; z-index: 100;
            height: var(--topbar-h);
            background: var(--top-bg);
            border-bottom: 1px solid var(--bd);
            padding: 0 20px;
            display: flex; align-items: center; justify-content: space-between; gap: 12px;
            transition: background .2s, border-color .2s;
        }
        .topbar-l { display: flex; align-items: center; gap: 10px; min-width: 0; }
        .topbar-r { display: flex; align-items: center; gap: 8px; flex-shrink: 0; }
        .page-body { padding: 22px; background: var(--bg-page); transition: background .2s; }

        /* ═══════════════════════════════════════════════
           CARDS & TABLES
        ═══════════════════════════════════════════════ */
        .card-base {
            background: var(--bg-card);
            border: 1px solid var(--bd);
            border-radius: 12px; overflow: hidden;
            transition: background .2s, border-color .2s;
        }
        .card-header-bar {
            padding: 12px 18px;
            border-bottom: 1px solid var(--bd);
            display: flex; align-items: center; justify-content: space-between;
            background: var(--bg-card);
        }
        .card-header-bar h6 { margin:0; font-size:14px; font-weight:600; color: var(--tx); }

        .stat-card {
            background: var(--bg-card);
            border: 1px solid var(--bd);
            border-radius: 12px; padding: 18px;
            transition: background .2s;
        }
        .stat-card .stat-value { font-size:26px; font-weight:700; color: var(--tx); }
        .stat-card .stat-label { font-size:12.5px; color: var(--tx-2); }
        .stat-card .stat-icon  { width:42px; height:42px; border-radius:10px; display:flex; align-items:center; justify-content:center; font-size:19px; flex-shrink:0; }

        .chart-card { background: var(--bg-card); border:1px solid var(--bd); border-radius:12px; padding:20px; }

        .tbl thead th {
            background: var(--bg-th);
            font-size: 11px; font-weight: 700;
            text-transform: uppercase; letter-spacing: .5px;
            color: var(--tx-2);
            padding: 10px 14px;
            border-bottom: 1px solid var(--bd);
            white-space: nowrap;
        }
        .tbl tbody td {
            padding: 11px 14px; font-size: 13.5px;
            color: var(--tx);
            vertical-align: middle;
            border-top: 1px solid var(--bd-row);
        }
        .tbl, .tbl * { color: inherit; }
        .tbl tbody tr:hover td { background: var(--bg-hover); }

        /* ═══════════════════════════════════════════════
           DARK MODE — Bootstrap overrides
        ═══════════════════════════════════════════════ */
        [data-theme="dark"] .form-control,
        [data-theme="dark"] .form-select {
            background: var(--bg-input); border-color: var(--bd);
            color: var(--tx);
        }
        [data-theme="dark"] .form-control:focus,
        [data-theme="dark"] .form-select:focus {
            background: var(--bg-input); border-color: var(--primary);
            color: var(--tx); box-shadow: 0 0 0 3px var(--primary-dim);
        }
        [data-theme="dark"] .form-control::placeholder { color: var(--tx-3); }
        [data-theme="dark"] .form-control:disabled,
        [data-theme="dark"] .form-select:disabled { background: #161b22; color: var(--tx-2); }
        [data-theme="dark"] .input-group-text { background: var(--bg-input); border-color: var(--bd); color: var(--tx-2); }

        [data-theme="dark"] .btn-outline-secondary { color: var(--tx-2); border-color: var(--bd); }
        [data-theme="dark"] .btn-outline-secondary:hover { background: var(--bd-row); color: var(--tx); border-color: var(--bd); }
        [data-theme="dark"] .btn-light   { background: #21262d; border-color: var(--bd); color: var(--tx); }
        [data-theme="dark"] .btn-outline-primary  { color: #58a6ff; border-color: #388bfd; }
        [data-theme="dark"] .btn-outline-danger   { color: #ff7b72; border-color: #ff7b72; }
        [data-theme="dark"] .btn-outline-warning  { color: #e3b341; border-color: #e3b341; }
        [data-theme="dark"] .btn-outline-success  { color: #3fb950; border-color: #3fb950; }

        [data-theme="dark"] .modal-content { background: var(--bg-card); border-color: var(--bd); color: var(--tx); }
        [data-theme="dark"] .modal-header,
        [data-theme="dark"] .modal-footer { border-color: var(--bd); }

        [data-theme="dark"] .alert-success { background:#0d2818; border-color:#1a5c33; color:#aff5b4; }
        [data-theme="dark"] .alert-danger  { background:#2d0a0a; border-color:#6e1616; color:#ffa198; }
        [data-theme="dark"] .alert-warning { background:#2d1b00; border-color:#6e4c00; color:#e3b341; }
        [data-theme="dark"] .alert-info    { background:#031526; border-color:#1158c7; color:#79c0ff; }
        [data-theme="dark"] .alert-dismissible .btn-close { filter: invert(1); }

        [data-theme="dark"] .badge.text-bg-light { background:#21262d !important; color:#8b949e !important; }
        [data-theme="dark"] .text-muted      { color: var(--tx-2) !important; }
        [data-theme="dark"] .text-dark       { color: var(--tx)   !important; }
        [data-theme="dark"] a.text-dark      { color: #58a6ff !important; }
        [data-theme="dark"] .fw-semibold,
        [data-theme="dark"] .fw-medium,
        [data-theme="dark"] .fw-bold         { color: var(--tx); }
        [data-theme="dark"] small, [data-theme="dark"] .small { color: var(--tx-2); }
        [data-theme="dark"] code             { background:#21262d; color:#e6edf3; padding:2px 6px; border-radius:4px; }
        [data-theme="dark"] hr              { border-color: var(--bd) !important; }
        [data-theme="dark"] .border-top,
        [data-theme="dark"] .border-bottom  { border-color: var(--bd) !important; }
        [data-theme="dark"] .breadcrumb-item a                    { color: #58a6ff; }
        [data-theme="dark"] .breadcrumb-item.active,
        [data-theme="dark"] .breadcrumb-item+.breadcrumb-item::before { color: var(--tx-2); }
        [data-theme="dark"] .pagination .page-link         { background: var(--bg-card); border-color: var(--bd); color: var(--tx-2); }
        [data-theme="dark"] .pagination .active .page-link { background: var(--primary); border-color: var(--primary); color:#fff; }
        [data-theme="dark"] .table-light    { background: var(--bg-th) !important; color: var(--tx-2); }
        [data-theme="dark"] .table-bordered td,
        [data-theme="dark"] .table-bordered th { border-color: var(--bd); }

        /* Bootstrap .table oq fonini override */
        [data-theme="dark"] .table          { --bs-table-bg: var(--bg-card); --bs-table-color: var(--tx); --bs-table-border-color: var(--bd-row); }
        [data-theme="dark"] .table > :not(caption) > * > * { background-color: var(--bg-card); color: var(--tx); }
        [data-theme="dark"] .table thead th { background: var(--bg-th) !important; color: var(--tx-2) !important; }
        [data-theme="dark"] .table tbody tr { background: var(--bg-card); }
        [data-theme="dark"] .table tbody td { color: var(--tx); border-color: var(--bd-row); }
        [data-theme="dark"] .table tbody tr:hover > td { background: var(--bg-hover) !important; }
        [data-theme="dark"] .table-sm td,
        [data-theme="dark"] .table-sm th   { background: var(--bg-card); color: var(--tx); }
        [data-theme="dark"] .table-bordered { border-color: var(--bd); }
        [data-theme="dark"] .score-bar      { background: #21262d; }

        /* Dark toggle */
        .dark-toggle { cursor:pointer; border-radius:8px; border:1px solid var(--bd); padding:4px 9px; background:transparent; color:var(--tx-2); transition: all .2s; }
        .dark-toggle:hover { background: var(--bd-row); color: var(--tx); }

        /* Legacy data-table → same as card-base+tbl */
        .data-table { background: var(--bg-card); border-radius:12px; overflow:hidden; border:1px solid var(--bd); }
        .data-table thead th { background:var(--bg-th); font-size:11px; font-weight:700; text-transform:uppercase; letter-spacing:.5px; color:var(--tx-2); padding:10px 14px; border-bottom:1px solid var(--bd); }
        .data-table tbody td { padding:10px 14px; font-size:13.5px; color:var(--tx); border-top:1px solid var(--bd-row); vertical-align:middle; }
        .data-table tbody tr:hover td { background:var(--bg-hover); }

        /* ═══════════════════════════════════════════════
           MISC
        ═══════════════════════════════════════════════ */
        .score-bar  { height:6px; border-radius:3px; background:#e2e8f0; }
        .score-fill { height:100%; border-radius:3px; background:var(--primary); }
        .rank-medal-1 { background:#f59e0b; color:#fff; }
        .rank-medal-2 { background:#94a3b8; color:#fff; }
        .rank-medal-3 { background:#b45309; color:#fff; }
        .lang-switcher .btn { font-size:12px; padding:3px 9px; }
        .breadcrumb { flex-wrap:nowrap; overflow:hidden; }
        .breadcrumb-item { white-space:nowrap; overflow:hidden; text-overflow:ellipsis; max-width:180px; }

        /* Badge holatlar */
        .badge-draft         { background:#e2e8f0;  color:#475569; }
        .badge-in_progress   { background:#dbeafe;  color:#1d4ed8; }
        .badge-expert_review { background:#fef9c3;  color:#854d0e; }
        .badge-approved      { background:#dcfce7;  color:#166534; }
        .badge-rejected      { background:#fee2e2;  color:#991b1b; }

        /* Skeleton */
        @keyframes shimmer { 0%{background-position:-600px 0} 100%{background-position:600px 0} }
        .skeleton {
            background: linear-gradient(90deg, var(--bg-th) 25%, var(--bd) 50%, var(--bg-th) 75%);
            background-size: 1200px 100%; animation: shimmer 1.6s infinite; border-radius:6px;
        }

        /* ═══════════════════════════════════════════════
           RESPONSIVE
        ═══════════════════════════════════════════════ */
        @media (max-width: 992px) {
            #sidebar { transform: translateX(-100%); box-shadow: 6px 0 30px rgba(0,0,0,.25); }
            #sidebar.open { transform: translateX(0); }
            #main { margin-left: 0; }
            .page-body { padding: 14px; }
        }
        @media (max-width: 576px) {
            .page-body { padding: 10px; }
            .topbar { padding: 0 12px; }
            .stat-card { padding: 14px; }
            .stat-card .stat-value { font-size: 22px; }
            .lang-switcher .btn { font-size: 11px; padding: 2px 7px; }
            .modal-dialog { margin: .5rem; }
            .card-header-bar { flex-wrap: wrap; gap: 8px; }
        }
        @media (max-width: 400px) {
            .lang-switcher .btn { font-size: 10px; padding: 2px 5px; }
        }
    </style>
    @stack('styles')
</head>
<body>

<div id="sb-overlay" onclick="closeSidebar()"></div>

<nav id="sidebar">
    <div class="sb-brand">
        <div class="d-flex align-items-center gap-2">
            <div style="background:#1a56db;border-radius:8px;width:32px;height:32px;flex-shrink:0;display:flex;align-items:center;justify-content:center">
                <i class="bi bi-diagram-3-fill text-white" style="font-size:16px"></i>
            </div>
            <div style="min-width:0">
                <h5>{{ __("messages.app_name") }}</h5>
                <div class="sub">{{ __("messages.app_subtitle") }}</div>
            </div>
        </div>
    </div>

    <div class="mt-1 flex-grow-1">
        <span class="sb-section">{{ __('messages.dashboard') }}</span>
        <a href="{{ route('dashboard') }}" class="sb-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" onclick="closeSidebar()">
            <i class="bi bi-speedometer2"></i> {{ __('messages.dashboard') }}
        </a>

        <span class="sb-section">{{ __('messages.decisions') }}</span>
        <a href="{{ route('decisions.index') }}" class="sb-link {{ request()->routeIs('decisions.*') ? 'active' : '' }}" onclick="closeSidebar()">
            <i class="bi bi-check2-circle"></i> {{ __('messages.decisions') }}
        </a>
        <a href="{{ route('reports.index') }}" class="sb-link {{ request()->routeIs('reports.index') ? 'active' : '' }}" onclick="closeSidebar()">
            <i class="bi bi-bar-chart-line"></i> {{ __('messages.reports') }}
        </a>
        <a href="{{ route('reports.compare') }}" class="sb-link {{ request()->routeIs('reports.compare') ? 'active' : '' }}" onclick="closeSidebar()">
            <i class="bi bi-arrow-left-right"></i> {{ __('messages.compare_sessions') }}
        </a>
        @if(auth()->user()->canEdit())
        <a href="{{ route('alternatives.index') }}" class="sb-link {{ request()->routeIs('alternatives.*') ? 'active' : '' }}" onclick="closeSidebar()">
            <i class="bi bi-list-ul"></i> {{ __('messages.alternatives') }}
        </a>
        <a href="{{ route('criteria.index') }}" class="sb-link {{ request()->routeIs('criteria.*') ? 'active' : '' }}" onclick="closeSidebar()">
            <i class="bi bi-sliders"></i> {{ __('messages.criteria') }}
        </a>
        @endif

        @if(auth()->user()->isAdmin())
        <span class="sb-section">{{ __("messages.administration") }}</span>
        <a href="{{ route('activity.index') }}" class="sb-link {{ request()->routeIs('activity.*') ? 'active' : '' }}" onclick="closeSidebar()">
            <i class="bi bi-clock-history"></i> {{ __('messages.activity_log') }}
        </a>
        <a href="{{ route('users.index') }}" class="sb-link {{ request()->routeIs('users.*') ? 'active' : '' }}" onclick="closeSidebar()">
            <i class="bi bi-people"></i> {{ __('messages.users') }}
        </a>
        @endif

        <span class="sb-section">{{ __('messages.account') }}</span>
        <a href="{{ route('profile.edit') }}" class="sb-link {{ request()->routeIs('profile.*') ? 'active' : '' }}" onclick="closeSidebar()">
            <i class="bi bi-person-circle"></i> {{ __('messages.my_profile') }}
        </a>
        <a href="{{ route('help.index') }}" class="sb-link {{ request()->routeIs('help.*') ? 'active' : '' }}" onclick="closeSidebar()">
            <i class="bi bi-question-circle"></i> {{ __('messages.help') }}
        </a>
    </div>

    <div class="sb-user">
        <div class="d-flex align-items-center gap-2">
            <div style="width:32px;height:32px;border-radius:50%;background:#1e293b;flex-shrink:0;display:flex;align-items:center;justify-content:center">
                <i class="bi bi-person text-white" style="font-size:14px"></i>
            </div>
            <div style="min-width:0">
                <div class="name text-truncate">{{ auth()->user()->name }}</div>
                <div class="role">{{ __('messages.role_' . auth()->user()->role) }}</div>
            </div>
        </div>
    </div>
</nav>

<div id="main">
    <div class="topbar">
        <div class="topbar-l">
            <button class="btn btn-sm btn-light d-lg-none" onclick="toggleSidebar()" style="padding:5px 8px">
                <i class="bi bi-list" style="font-size:18px"></i>
            </button>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0" style="font-size:13px">
                    @yield('breadcrumb')
                </ol>
            </nav>
        </div>
        <div class="topbar-r">
            <button class="dark-toggle" id="darkToggle" title="Dark/Light mode">
                <i class="bi bi-moon-fill" id="darkIcon" style="font-size:13px"></i>
            </button>
            <div class="lang-switcher btn-group">
                @foreach(['uz' => "O'z", 'ru' => 'Ру', 'en' => 'En'] as $lang => $label)
                <a href="{{ route('lang.switch', $lang) }}"
                   class="btn btn-sm {{ app()->getLocale() === $lang ? 'btn-primary' : 'btn-outline-secondary' }}">
                    {{ $label }}
                </a>
                @endforeach
            </div>
        </div>
    </div>

    <div class="page-body">
        @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show mb-3" style="font-size:13.5px">
            <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif
        @if(session('error') || $errors->any())
        <div class="alert alert-danger alert-dismissible fade show mb-3" style="font-size:13.5px">
            <i class="bi bi-exclamation-circle me-2"></i>{{ session('error') ?? $errors->first() }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif
        @yield('content')
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
(function() {
    const t = localStorage.getItem('theme') || 'light';
    document.documentElement.setAttribute('data-theme', t);
    const ic = document.getElementById('darkIcon');
    if (ic) ic.className = t === 'dark' ? 'bi bi-sun-fill' : 'bi bi-moon-fill';
})();

// Chart.js dark mode adaptation
function applyChartTheme(dark) {
    if (typeof Chart === 'undefined') return;
    const color = dark ? '#a8adc4' : '#64748b';
    const grid  = dark ? '#2e3140' : '#e2e8f0';
    Chart.defaults.color = color;
    Chart.defaults.scale = Chart.defaults.scale || {};
    Chart.defaults.plugins = Chart.defaults.plugins || {};
}
applyChartTheme(document.documentElement.getAttribute('data-theme') === 'dark');

document.getElementById('darkToggle').addEventListener('click', function() {
    const next = document.documentElement.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
    document.documentElement.setAttribute('data-theme', next);
    localStorage.setItem('theme', next);
    document.getElementById('darkIcon').className = next === 'dark' ? 'bi bi-sun-fill' : 'bi bi-moon-fill';
    applyChartTheme(next === 'dark');
});

function toggleSidebar() {
    document.getElementById('sidebar').classList.toggle('open');
    document.getElementById('sb-overlay').classList.toggle('on');
    document.body.style.overflow = document.getElementById('sidebar').classList.contains('open') ? 'hidden' : '';
}
function closeSidebar() {
    if (window.innerWidth <= 992) {
        document.getElementById('sidebar').classList.remove('open');
        document.getElementById('sb-overlay').classList.remove('on');
        document.body.style.overflow = '';
    }
}
document.addEventListener('keydown', e => { if (e.key === 'Escape') closeSidebar(); });
</script>
@stack('scripts')
</body>
</html>