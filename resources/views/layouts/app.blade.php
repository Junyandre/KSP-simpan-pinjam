<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Koperasi Simpan Pinjam') &mdash; KSP Hub</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --sidebar-bg: #0e1726;
            --sidebar-hover: rgba(255,255,255,0.05);
            --sidebar-active-bg: rgba(16,185,129,0.12);
            --sidebar-active-color: #34d399;
            --sidebar-active-icon: #10b981;
            --sidebar-text: #64748b;
            --sidebar-label: #334155;
            --sidebar-border: rgba(255,255,255,0.06);
            --emerald: #10b981;
            --emerald-dark: #059669;
            --bg-page: #f8fafc;
            --border: #e2e8f0;
            --radius: 12px;
        }

        * { box-sizing: border-box; }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--bg-page);
            color: #0f172a;
            margin: 0;
            overflow-x: hidden;
        }

        /* ─── App Shell ─── */
        .app-shell {
            display: flex;
            width: 100%;
            min-height: 100vh;
        }

        /* ─── Sidebar ─── */
        .sidebar {
            width: 250px;
            flex-shrink: 0;
            background: var(--sidebar-bg);
            display: flex;
            flex-direction: column;
            position: sticky;
            top: 0;
            height: 100vh;
            overflow-y: auto;
            z-index: 100;
        }

        .sidebar::-webkit-scrollbar { width: 3px; }
        .sidebar::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.06); border-radius: 99px; }

        /* Logo */
        .sb-logo {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 20px 18px;
            border-bottom: 1px solid var(--sidebar-border);
            flex-shrink: 0;
        }

        .sb-logo-icon {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background: linear-gradient(135deg, var(--emerald) 0%, var(--emerald-dark) 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            box-shadow: 0 4px 12px rgba(16,185,129,0.25);
        }

        .sb-logo-icon i { color: #fff; font-size: 17px; }

        .sb-logo-text .name {
            display: block;
            color: #fff;
            font-weight: 800;
            font-size: 12.5px;
            letter-spacing: 0.3px;
            line-height: 1.2;
        }

        .sb-logo-text .tagline {
            display: block;
            color: #475569;
            font-size: 9.5px;
            font-weight: 600;
            letter-spacing: 1.2px;
            text-transform: uppercase;
            margin-top: 2px;
        }

        /* Nav Sections */
        .sb-nav { flex: 1; padding: 12px 10px; overflow-y: auto; }

        .sb-section { margin-bottom: 4px; }

        .sb-section-label {
            font-size: 9.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1.4px;
            color: var(--sidebar-label);
            padding: 10px 10px 5px;
        }

        .sb-nav .nav-link {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 9px 11px;
            border-radius: 8px;
            color: var(--sidebar-text);
            font-size: 12.5px;
            font-weight: 600;
            margin-bottom: 1px;
            transition: all 0.2s ease;
        }

        .sb-nav .nav-link i {
            font-size: 14px;
            width: 18px;
            text-align: center;
            flex-shrink: 0;
        }

        .sb-nav .nav-link:hover {
            background: var(--sidebar-hover);
            color: #94a3b8;
        }

        .sb-nav .nav-link.active {
            background: var(--sidebar-active-bg);
            color: var(--sidebar-active-color);
        }

        .sb-nav .nav-link.active i { color: var(--sidebar-active-icon); }

        .sb-nav .nav-link .nav-badge {
            margin-left: auto;
            background: rgba(16,185,129,0.15);
            color: var(--sidebar-active-color);
            font-size: 9px;
            font-weight: 800;
            padding: 2px 7px;
            border-radius: 99px;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }

        /* Sidebar Footer / User */
        .sb-footer {
            padding: 12px 14px;
            border-top: 1px solid var(--sidebar-border);
            flex-shrink: 0;
        }

        .sb-user {
            display: flex;
            align-items: center;
            gap: 9px;
        }

        .sb-avatar {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--emerald) 0%, var(--emerald-dark) 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 12px;
            font-weight: 700;
            flex-shrink: 0;
        }

        .sb-user-info { flex: 1; min-width: 0; }
        .sb-user-info .u-name {
            display: block;
            color: #e2e8f0;
            font-size: 12px;
            font-weight: 700;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .sb-user-info .u-role {
            display: block;
            color: #475569;
            font-size: 9.5px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.8px;
        }

        /* ─── Main Content ─── */
        .main {
            flex: 1;
            min-width: 0;
            display: flex;
            flex-direction: column;
        }

        /* Topbar */
        .topbar {
            background: rgba(255,255,255,0.96);
            border-bottom: 1px solid var(--border);
            padding: 0 32px;
            height: 58px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 99;
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            flex-shrink: 0;
        }

        .breadcrumb-wrap {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 12px;
            color: #94a3b8;
        }

        .breadcrumb-wrap .bc-sep { color: #cbd5e1; }

        .breadcrumb-wrap .bc-current {
            color: #0f172a;
            font-weight: 700;
            font-size: 13px;
        }

        .topbar-actions {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .topbar-icon-btn {
            width: 36px;
            height: 36px;
            border-radius: 9px;
            background: #fff;
            border: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            position: relative;
            transition: all 0.2s;
        }

        .topbar-icon-btn:hover { background: #f8fafc; border-color: #cbd5e1; }
        .topbar-icon-btn i { font-size: 14px; color: #64748b; }

        .notif-dot::after {
            content: '';
            position: absolute;
            top: 7px;
            right: 7px;
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: var(--emerald);
            border: 1.5px solid #fff;
        }

        .user-chip {
            display: flex;
            align-items: center;
            gap: 9px;
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 99px;
            padding: 4px 14px 4px 5px;
            cursor: pointer;
            transition: all 0.2s;
        }

        .user-chip:hover { border-color: #cbd5e1; background: #f8fafc; }

        .chip-ava {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--emerald) 0%, var(--emerald-dark) 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 11px;
            font-weight: 700;
        }

        .chip-name {
            font-size: 12.5px;
            font-weight: 700;
            color: #0f172a;
        }

        .btn-logout {
            display: flex;
            align-items: center;
            gap: 6px;
            padding: 8px 14px;
            border-radius: 9px;
            background: rgba(239,68,68,0.06);
            border: 1px solid rgba(239,68,68,0.18);
            color: #ef4444;
            font-size: 11.5px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.2s;
            font-family: inherit;
        }

        .btn-logout:hover {
            background: #ef4444;
            color: #fff;
            box-shadow: 0 4px 12px rgba(239,68,68,0.2);
        }

        /* Workspace */
        .workspace {
            flex: 1;
            padding: 32px;
        }

        /* Alert */
        .alert-success-custom {
            display: flex;
            align-items: center;
            gap: 10px;
            background: rgba(16,185,129,0.06);
            border: 1px solid rgba(16,185,129,0.2);
            border-radius: 10px;
            padding: 12px 16px;
            margin-bottom: 24px;
            animation: fadeSlideIn 0.3s ease;
        }

        .alert-success-custom i { color: var(--emerald); font-size: 16px; }
        .alert-success-custom span { font-size: 13px; font-weight: 600; color: #065f46; }

        @keyframes fadeSlideIn {
            from { opacity: 0; transform: translateY(-6px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        /* Footer */
        .app-footer {
            background: #fff;
            border-top: 1px solid var(--border);
            padding: 14px 32px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 11.5px;
            color: #94a3b8;
            flex-shrink: 0;
        }

        .footer-badge {
            display: flex;
            align-items: center;
            gap: 5px;
            color: #475569;
            font-weight: 700;
            font-size: 11px;
        }

        .footer-badge i { color: var(--emerald); }

        /* Card */
        .card-panel {
            background: #fff;
            border: 1px solid var(--border);
            border-radius: var(--radius);
            overflow: hidden;
        }

        /* Stat Card */
        .stat-card {
            background: #fff;
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 20px;
            transition: box-shadow 0.25s;
        }

        .stat-card:hover { box-shadow: 0 8px 24px -4px rgba(15,23,42,0.06); }
    </style>
    @stack('styles')
</head>
<body>

<div class="app-shell">

    {{-- ═══════════ SIDEBAR ═══════════ --}}
    <aside class="sidebar">
        <div class="sb-logo">
            <div class="sb-logo-icon">
                <i class="fa-solid fa-wallet"></i>
            </div>
            <div class="sb-logo-text">
                <span class="name">KSP Simpan Pinjam</span>
                <span class="tagline">Financial Hub</span>
            </div>
        </div>

        <nav class="sb-nav">

            <div class="sb-section">
                <div class="sb-section-label">Core Panel</div>
                <a href="{{ route('dashboard') }}" class="nav-link {{ Request::is('/') || Request::is('dashboard') ? 'active' : '' }}">
                    <i class="fa-solid fa-chart-pie"></i>
                    Dashboard Utama
                    <span class="nav-badge">Live</span>
                </a>
            </div>

            <div class="sb-section">
                <div class="sb-section-label">Manajemen Data</div>
                <a href="{{ route('anggota.index') }}" class="nav-link {{ Request::is('anggota*') ? 'active' : '' }}">
                    <i class="fa-solid fa-user-group"></i> Data Anggota
                </a>
                <a href="{{ route('simpanan.index') }}" class="nav-link {{ Request::is('simpanan*') ? 'active' : '' }}">
                    <i class="fa-solid fa-piggy-bank"></i> Data Simpanan
                </a>
                <a href="{{ route('pinjaman.index') }}" class="nav-link {{ Request::is('pinjaman*') ? 'active' : '' }}">
                    <i class="fa-solid fa-hand-holding-dollar"></i> Data Pinjaman
                </a>
                <a href="{{ route('angsuran.index') }}" class="nav-link {{ Request::is('angsuran*') ? 'active' : '' }}">
                    <i class="fa-solid fa-receipt"></i> Data Angsuran
                </a>
            </div>

            <div class="sb-section">
                <div class="sb-section-label">Laporan Eksekutif</div>
                <a href="{{ route('laporan.anggota') }}" class="nav-link {{ Request::is('laporan/anggota*') ? 'active' : '' }}">
                    <i class="fa-solid fa-file-invoice"></i> Lap. Anggota
                </a>
                <a href="{{ route('laporan.simpanan') }}" class="nav-link {{ Request::is('laporan/simpanan*') ? 'active' : '' }}">
                    <i class="fa-solid fa-file-shield"></i> Lap. Simpanan
                </a>
                <a href="{{ route('laporan.pinjaman') }}" class="nav-link {{ Request::is('laporan/pinjaman*') ? 'active' : '' }}">
                    <i class="fa-solid fa-file-invoice-dollar"></i> Lap. Pinjaman
                </a>
                <a href="{{ route('laporan.angsuran') }}" class="nav-link {{ Request::is('laporan/angsuran*') ? 'active' : '' }}">
                    <i class="fa-solid fa-file-signature"></i> Lap. Angsuran
                </a>
            </div>

        </nav>

        <div class="sb-footer">
            <div class="sb-user">
                <div class="sb-avatar">
                    {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                </div>
                <div class="sb-user-info">
                    <span class="u-name">{{ auth()->user()->name ?? 'Petugas KSP' }}</span>
                    <span class="u-role">Administrator</span>
                </div>
            </div>
        </div>
    </aside>

    {{-- ═══════════ MAIN ═══════════ --}}
    <div class="main">

        {{-- Topbar --}}
        <header class="topbar">
            <div class="breadcrumb-wrap">
                <span>KSP Hub</span>
                <span class="bc-sep">›</span>
                <span class="bc-current">@yield('page-title', 'Dashboard')</span>
            </div>

            <div class="topbar-actions">
                <div class="topbar-icon-btn notif-dot" title="Notifikasi">
                    <i class="fa-regular fa-bell"></i>
                </div>

                <div class="user-chip">
                    <div class="chip-ava">
                        {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                    </div>
                    <span class="chip-name">{{ auth()->user()->name ?? 'Admin KSP' }}</span>
                </div>

                <form action="{{ route('logout') }}" method="POST" style="margin:0;">
                    @csrf
                    <button type="submit" class="btn-logout">
                        <i class="fa-solid fa-power-off"></i> Logout
                    </button>
                </form>
            </div>
        </header>

        {{-- Workspace --}}
        <main class="workspace">

            @if(session('success'))
                <div class="alert-success-custom" id="flash-alert">
                    <i class="fa-solid fa-circle-check"></i>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @yield('content')

        </main>

        {{-- Footer --}}
        <footer class="app-footer">
            <span>&copy; {{ date('Y') }} &mdash; Tugas Project Framework Koperasi</span>
            <div class="footer-badge">
                <i class="fa-solid fa-shield-halved"></i>
                Bank Grade Data Protection
            </div>
        </footer>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Auto-dismiss flash alert
    const flashEl = document.getElementById('flash-alert');
    if (flashEl) {
        setTimeout(() => {
            flashEl.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
            flashEl.style.opacity = '0';
            flashEl.style.transform = 'translateY(-6px)';
            setTimeout(() => flashEl.remove(), 500);
        }, 4000);
    }
</script>
@stack('scripts')
</body>
</html>