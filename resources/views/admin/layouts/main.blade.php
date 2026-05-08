<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'JenQ Restro')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Premium SaaS Design System - Plus Jakarta Sans */
        :root {
            /* Brand Colors */
            --primary: #FF6B35;
            --primary-hover: #E85A2A;
            --primary-light: rgba(255, 107, 53, 0.1);
            --accent: #10B981;
            --accent-light: rgba(16, 185, 129, 0.1);
            
            /* Semantic Colors */
            --success: #10B981;
            --success-light: rgba(16, 185, 129, 0.15);
            --warning: #F59E0B;
            --warning-light: rgba(245, 158, 11, 0.15);
            --danger: #EF4444;
            --danger-light: rgba(239, 68, 68, 0.15);
            --info: #3B82F6;
            --info-light: rgba(59, 130, 246, 0.15);
            
            /* Light Theme */
            --bg-body: #F8FAFC;
            --bg-surface: #FFFFFF;
            --bg-elevated: #FFFFFF;
            --sidebar-bg: #FFFFFF;
            
            /* Text - Light */
            --text-primary: #0F172A;
            --text-secondary: #475569;
            --text-tertiary: #94A3B8;
            
            /* Borders - Light */
            --border: #E2E8F0;
            --border-hover: #CBD5E1;
            
            /* Shadows */
            --shadow-xs: 0 1px 2px rgba(0, 0, 0, 0.04);
            --shadow-sm: 0 1px 3px rgba(0, 0, 0, 0.06), 0 1px 2px rgba(0, 0, 0, 0.04);
            --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.06), 0 2px 4px -1px rgba(0, 0, 0, 0.04);
            --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.08), 0 4px 6px -2px rgba(0, 0, 0, 0.04);
            --shadow-xl: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
            
            /* Spacing */
            --space-1: 4px;
            --space-2: 8px;
            --space-3: 12px;
            --space-4: 16px;
            --space-5: 20px;
            --space-6: 24px;
            --space-8: 32px;
            --space-10: 40px;
            --space-12: 48px;
            
            /* Radius */
            --radius-sm: 6px;
            --radius-md: 8px;
            --radius-lg: 12px;
            --radius-xl: 16px;
            --radius-2xl: 20px;
            --radius-full: 9999px;
            
            /* Typography */
            --font-sans: 'Plus Jakarta Sans', -apple-system, sans-serif;
            --font-mono: 'JetBrains Mono', monospace;
            
            /* Layout */
            --sidebar-width: 260px;
            --sidebar-collapsed: 72px;
            --header-height: 64px;
            
            /* KDS Theme */
            --kds-bg: #0F172A;
            --kds-surface: #1E293B;
            --kds-card: #334155;
        }

        [data-theme="dark"] {
            --bg-body: #0F172A;
            --bg-surface: #1E293B;
            --bg-elevated: #334155;
            --sidebar-bg: #1E293B;
            
            --text-primary: #F8FAFC;
            --text-secondary: #CBD5E1;
            --text-tertiary: #64748B;
            
            --border: #334155;
            --border-hover: #475569;
            
            --shadow-xs: 0 1px 2px rgba(0, 0, 0, 0.3);
            --shadow-sm: 0 1px 3px rgba(0, 0, 0, 0.4), 0 1px 2px rgba(0, 0, 0, 0.3);
            --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.4), 0 2px 4px -1px rgba(0, 0, 0, 0.3);
            --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.5), 0 4px 6px -2px rgba(0, 0, 0, 0.4);
            --shadow-xl: 0 20px 25px -5px rgba(0, 0, 0, 0.5), 0 10px 10px -5px rgba(0, 0, 0, 0.4);
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes slideIn {
            from { opacity: 0; transform: translateX(-10px); }
            to { opacity: 1; transform: translateX(0); }
        }

        @keyframes scaleIn {
            from { opacity: 0; transform: scale(0.95); }
            to { opacity: 1; transform: scale(1); }
        }

        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }

        @keyframes shimmer {
            0% { background-position: -200% 0; }
            100% { background-position: 200% 0; }
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }
        
        html, body {
            height: 100%;
            font-family: var(--font-sans);
            background: var(--bg-body);
            color: var(--text-primary);
            font-size: 14px;
            line-height: 1.5;
            -webkit-font-smoothing: antialiased;
            transition: background 0.3s, color 0.3s;
        }

        /* Layout Structure */
        .app-layout { display: flex; min-height: 100vh; }
        
        .sidebar {
            width: var(--sidebar-width);
            background: var(--sidebar-bg);
            border-right: 1px solid var(--border);
            display: flex;
            flex-direction: column;
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            z-index: 50;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .sidebar.collapsed { width: var(--sidebar-collapsed); }
        
        .sidebar.collapsed .nav-text,
        .sidebar.collapsed .nav-divider,
        .sidebar.collapsed .nav-label { display: none; }
        
        .sidebar.collapsed .nav-item { justify-content: center; padding: var(--space-3); }
        .sidebar.collapsed .sidebar-header { padding: var(--space-3); justify-content: center; }
        
        .main-content {
            flex: 1;
            margin-left: var(--sidebar-width);
            display: flex;
            flex-direction: column;
            transition: margin-left 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .sidebar.collapsed ~ .main-content { margin-left: var(--sidebar-collapsed); }

        /* Header */
        .header {
            height: var(--header-height);
            background: var(--bg-surface);
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 var(--space-6);
            position: sticky;
            top: 0;
            z-index: 40;
            transition: all 0.3s;
        }

        .header-left { display: flex; align-items: center; gap: var(--space-4); }
        .header-right { display: flex; align-items: center; gap: var(--space-4); }

        .page-title-text { font-size: 18px; font-weight: 700; letter-spacing: -0.3px; }
        .page-subtitle-text { font-size: 13px; color: var(--text-tertiary); margin-top: 2px; }

        /* Sidebar Components */
        .sidebar-header {
            padding: var(--space-5);
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            gap: var(--space-3);
        }

        .logo { display: flex; align-items: center; gap: var(--space-3); }

        .logo-icon {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, var(--primary), #FF8F65);
            border-radius: var(--radius-lg);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 18px;
            box-shadow: 0 4px 12px rgba(255, 107, 53, 0.3);
        }

        .logo-text { font-size: 20px; font-weight: 800; letter-spacing: -0.5px; }
        .logo-text span { font-size: 11px; font-weight: 500; color: var(--text-tertiary); display: block; margin-top: -2px; }

        .sidebar-nav { flex: 1; overflow-y: auto; padding: var(--space-3); }

        .nav-section { margin-bottom: var(--space-4); }
        .nav-label { font-size: 11px; font-weight: 600; color: var(--text-tertiary); text-transform: uppercase; letter-spacing: 0.5px; padding: var(--space-3) var(--space-3) var(--space-2); }

        .nav-divider { height: 1px; background: var(--border); margin: var(--space-3) 0; }

        .nav-item {
            display: flex;
            align-items: center;
            gap: var(--space-3);
            padding: var(--space-3) var(--space-3);
            border-radius: var(--radius-lg);
            color: var(--text-secondary);
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.2s;
            margin-bottom: 2px;
        }

        .nav-item:hover {
            background: var(--primary-light);
            color: var(--primary);
        }

        .nav-item.active {
            background: var(--primary-light);
            color: var(--primary);
        }

        .nav-item.active i { color: var(--primary); }
        .nav-item i { width: 20px; text-align: center; font-size: 16px; }

        /* Main Content */
        .page-content { flex: 1; padding: var(--space-6); }
        .page-header { margin-bottom: var(--space-6); }
        .page-title { font-size: 28px; font-weight: 800; letter-spacing: -0.5px; margin-bottom: var(--space-1); }
        .page-subtitle { font-size: 15px; color: var(--text-tertiary); }

        /* Cards */
        .card { background: var(--bg-surface); border: 1px solid var(--border); border-radius: var(--radius-xl); box-shadow: var(--shadow-sm); transition: all 0.3s; }
        .card:hover { box-shadow: var(--shadow-md); }
        .card-header { padding: var(--space-5); border-bottom: 1px solid var(--border); }
        .card-header h3 { font-size: 16px; font-weight: 600; }
        .card-body { padding: var(--space-5); }

        /* Buttons */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: var(--space-2);
            padding: 10px 20px;
            border-radius: var(--radius-lg);
            font-size: 14px;
            font-weight: 600;
            border: none;
            cursor: pointer;
            transition: all 0.2s;
        }

        .btn-primary { background: var(--primary); color: white; box-shadow: 0 2px 8px rgba(255, 107, 53, 0.25); }
        .btn-primary:hover { background: var(--primary-hover); transform: translateY(-1px); box-shadow: 0 4px 12px rgba(255, 107, 53, 0.35); }

        .btn-secondary { background: var(--bg-surface); border: 1px solid var(--border); color: var(--text-secondary); }
        .btn-secondary:hover { border-color: var(--primary); color: var(--primary); }

        .btn-ghost { background: transparent; color: var(--text-secondary); }
        .btn-ghost:hover { background: var(--primary-light); color: var(--primary); }

        .btn-success { background: var(--success); color: white; }
        .btn-danger { background: var(--danger); color: white; }

        /* Inputs */
        .input {
            padding: 10px 14px;
            border: 1px solid var(--border);
            border-radius: var(--radius-lg);
            font-size: 14px;
            background: var(--bg-surface);
            color: var(--text-primary);
            transition: all 0.2s;
            width: 100%;
        }

        .input:focus { outline: none; border-color: var(--primary); box-shadow: 0 0 0 3px var(--primary-light); }

        /* Badges */
        .badge { display: inline-flex; align-items: center; padding: 4px 10px; border-radius: var(--radius-full); font-size: 12px; font-weight: 600; }
        .badge-success { background: var(--success-light); color: var(--success); }
        .badge-warning { background: var(--warning-light); color: var(--warning); }
        .badge-danger { background: var(--danger-light); color: var(--danger); }
        .badge-info { background: var(--info-light); color: var(--info); }

        /* Table */
        .table-container { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: var(--space-4); text-align: left; border-bottom: 1px solid var(--border); }
        th { font-size: 12px; font-weight: 600; color: var(--text-tertiary); text-transform: uppercase; letter-spacing: 0.5px; background: var(--bg-surface); }
        tr:hover td { background: var(--primary-light); }

        /* Sidebar Toggle */
        .sidebar-toggle {
            width: 36px;
            height: 36px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: var(--radius-md);
            cursor: pointer;
            color: var(--text-secondary);
            background: var(--bg-surface);
            border: 1px solid var(--border);
        }
        .sidebar-toggle:hover { background: var(--primary-light); color: var(--primary); border-color: var(--primary); }

        /* Theme Toggle */
        .theme-toggle {
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: var(--radius-lg);
            cursor: pointer;
            color: var(--text-secondary);
            background: var(--bg-surface);
            border: 1px solid var(--border);
            transition: all 0.2s;
        }
        .theme-toggle:hover { background: var(--primary-light); color: var(--primary); border-color: var(--primary); }

        /* User Avatar */
        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: var(--radius-full);
            background: linear-gradient(135deg, var(--primary), var(--accent));
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 700;
            font-size: 14px;
        }

        /* Responsive */
        @media (max-width: 1024px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.mobile-open { transform: translateX(0); }
            .main-content { margin-left: 0; }
            .sidebar-overlay { display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.5); z-index: 45; }
            .sidebar-overlay.show { display: block; }
        }

        /* Animation Classes */
        .animate-fade-in { animation: fadeIn 0.4s ease forwards; }
        .animate-slide-in { animation: slideIn 0.3s ease forwards; }
        .animate-scale-in { animation: scaleIn 0.3s ease forwards; }
    </style>
    @yield('styles')
</head>
<body>
    <div class="app-layout">
        <div class="sidebar-overlay" onclick="toggleMobileSidebar()"></div>
        
        <!-- Sidebar -->
        <aside class="sidebar" id="main-sidebar">
            <div class="sidebar-header">
                <div class="logo">
                    <div class="logo-icon">
                        <i class="fas fa-utensils"></i>
                    </div>
                    <div class="logo-text">
                        JenQ
                        <span>Restro</span>
                    </div>
                </div>
            </div>

            <nav class="sidebar-nav">
                <div class="nav-section">
                    <a href="{{ route('admin.dashboard') }}" class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <i class="fas fa-th-large"></i>
                        <span class="nav-text">Dashboard</span>
                    </a>
                    <a href="{{ route('admin.pos.index') }}" class="nav-item {{ request()->routeIs('admin.pos.*') ? 'active' : '' }}">
                        <i class="fas fa-cash-register"></i>
                        <span class="nav-text">POS Billing</span>
                    </a>
                    <a href="{{ route('admin.kds.index') }}" class="nav-item {{ request()->routeIs('admin.kds.*') ? 'active' : '' }}">
                        <i class="fas fa-fire-burner"></i>
                        <span class="nav-text">Kitchen</span>
                    </a>
                    <a href="{{ route('admin.tables.index') }}" class="nav-item {{ request()->routeIs('admin.tables.*') ? 'active' : '' }}">
                        <i class="fas fa-chair"></i>
                        <span class="nav-text">Tables</span>
                    </a>
                </div>

                <div class="nav-divider"></div>

                <div class="nav-section">
                    <div class="nav-label">Menu</div>
                    <a href="{{ route('admin.menu.index') }}" class="nav-item {{ request()->routeIs('admin.menu.*') ? 'active' : '' }}">
                        <i class="fas fa-book-open"></i>
                        <span class="nav-text">Menu Items</span>
                    </a>
                    <a href="{{ route('admin.inventory.index') }}" class="nav-item {{ request()->routeIs('admin.inventory.*') ? 'active' : '' }}">
                        <i class="fas fa-boxes-stacked"></i>
                        <span class="nav-text">Inventory</span>
                    </a>
                </div>

                <div class="nav-divider"></div>

                <div class="nav-section">
                    <div class="nav-label">CRM</div>
                    <a href="{{ route('admin.customers.index') }}" class="nav-item {{ request()->routeIs('admin.customers.*') ? 'active' : '' }}">
                        <i class="fas fa-users"></i>
                        <span class="nav-text">Customers</span>
                    </a>
                    <a href="{{ route('admin.outlets.index') }}" class="nav-item {{ request()->routeIs('admin.outlets.*') ? 'active' : '' }}">
                        <i class="fas fa-store"></i>
                        <span class="nav-text">Outlets</span>
                    </a>
                </div>

                <div class="nav-divider"></div>

                <div class="nav-section">
                    <div class="nav-label">Reports</div>
                    <a href="{{ route('admin.reports.sales') }}" class="nav-item {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">
                        <i class="fas fa-chart-bar"></i>
                        <span class="nav-text">Reports</span>
                    </a>
                </div>

                <div class="nav-divider"></div>

                <div class="nav-section">
                    <div class="nav-label">System</div>
                    <a href="{{ route('admin.settings.index') }}" class="nav-item {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
                        <i class="fas fa-cog"></i>
                        <span class="nav-text">Settings</span>
                    </a>
                </div>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="main-content" id="main-content">
            <header class="header">
                <div class="header-left">
                    <button class="sidebar-toggle" onclick="toggleSidebar()">
                        <i class="fas fa-bars"></i>
                    </button>
                    <div>
                        <h1 class="page-title-text">@yield('page_title', 'Dashboard')</h1>
                        <p class="page-subtitle-text">@yield('page_subtitle', 'Overview')</p>
                    </div>
                </div>
                <div class="header-right">
                    <button class="theme-toggle" onclick="toggleTheme()" title="Toggle Theme">
                        <i class="fas fa-moon" id="theme-icon-dark"></i>
                        <i class="fas fa-sun" id="theme-icon-light" style="display:none;"></i>
                    </button>
                    <button class="btn btn-primary" onclick="window.location.href='{{ route('admin.pos.index') }}'">
                        <i class="fas fa-plus"></i> New Order
                    </button>
                    <div style="display: flex; align-items: center; gap: var(--space-3); padding-left: var(--space-4); border-left: 1px solid var(--border);">
                        <div style="text-align: right;">
                            <p style="font-size: 14px; font-weight: 600;">{{ Auth::user()->name }}</p>
                            <p style="font-size: 12px; color: var(--text-tertiary);">Owner</p>
                        </div>
                        <div class="user-avatar">
                            {{ substr(Auth::user()->name, 0, 1) }}
                        </div>
                    </div>
                </div>
            </header>

            <div class="page-content">
                @yield('content')
            </div>
        </main>
    </div>

    <script>
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        
        // Theme Management
        function toggleTheme() {
            const html = document.documentElement;
            const isDark = html.getAttribute('data-theme') === 'dark';
            const newTheme = isDark ? 'light' : 'dark';
            html.setAttribute('data-theme', newTheme);
            localStorage.setItem('theme', newTheme);
            updateThemeIcon(newTheme);
        }

        function updateThemeIcon(theme) {
            const darkIcon = document.getElementById('theme-icon-dark');
            const lightIcon = document.getElementById('theme-icon-light');
            if (theme === 'dark') {
                darkIcon.style.display = 'none';
                lightIcon.style.display = 'block';
            } else {
                darkIcon.style.display = 'block';
                lightIcon.style.display = 'none';
            }
        }

        function initTheme() {
            const savedTheme = localStorage.getItem('theme') || 'light';
            document.documentElement.setAttribute('data-theme', savedTheme);
            updateThemeIcon(savedTheme);
        }

        function toggleSidebar() {
            const sidebar = document.getElementById('main-sidebar');
            const isMobile = window.innerWidth <= 1024;
            
            if (isMobile) {
                sidebar.classList.toggle('mobile-open');
                document.querySelector('.sidebar-overlay').classList.toggle('show');
            } else {
                sidebar.classList.toggle('collapsed');
                localStorage.setItem('sidebar-collapsed', sidebar.classList.contains('collapsed'));
            }
        }

        function toggleMobileSidebar() {
            document.getElementById('main-sidebar').classList.remove('mobile-open');
            document.querySelector('.sidebar-overlay').classList.remove('show');
        }

        // Initialize
        initTheme();
        
        // Restore sidebar state
        if (localStorage.getItem('sidebar-collapsed') === 'true') {
            document.getElementById('main-sidebar').classList.add('collapsed');
        }
    </script>
    @yield('scripts')
</body>
</html>