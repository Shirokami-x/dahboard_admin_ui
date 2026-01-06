<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0, user-scalable=yes">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <title>@yield('title', 'Dashboard')</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
        
        :root {
            --bg-primary: #ffffff;
            --bg-secondary: #f9fafb;
            --bg-card: #ffffff;
            --bg-hover: #f3f4f6;
            --text-primary: #111827;
            --text-secondary: #6b7280;
            --text-tertiary: #9ca3af;
            --border-color: #e5e7eb;
            --shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1);
            --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
            --accent-primary: #3b82f6;
            --accent-hover: #2563eb;
            --success: #10b981;
            --warning: #f59e0b;
            --danger: #ef4444;
        }

        .dark-theme {
            --bg-primary: #0f1419;
            --bg-secondary: #1a1f2e;
            --bg-card: #1e293b;
            --bg-hover: #293548;
            --text-primary: #f9fafb;
            --text-secondary: #cbd5e1;
            --text-tertiary: #94a3b8;
            --border-color: #334155;
            --shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.3);
            --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.5);
            --accent-primary: #60a5fa;
            --accent-hover: #3b82f6;
            --success: #34d399;
            --warning: #fbbf24;
            --danger: #f87171;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }
        
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: var(--bg-secondary);
            color: var(--text-primary);
            transition: background-color 0.3s ease, color 0.3s ease;
        }

        .app-container { display: flex; height: 100vh; overflow: hidden; }
        .sidebar { width: 260px; background: var(--bg-card); border-right: 1px solid var(--border-color); display: flex; flex-direction: column; overflow-y: auto; }
        .sidebar-header { padding: 1.5rem 1.25rem; border-bottom: 1px solid var(--border-color); }
        .logo { display: flex; align-items: center; gap: 0.75rem; font-size: 1.125rem; font-weight: 600; }
        .logo i { color: var(--accent-primary); font-size: 1.5rem; }
        .sidebar-nav { flex: 1; padding: 1rem 0; }
        .nav-section { margin-bottom: 1.5rem; }
        .nav-section-title { padding: 0.5rem 1.25rem; font-size: 0.75rem; font-weight: 600; text-transform: uppercase; color: var(--text-tertiary); }
        .nav-item { display: flex; align-items: center; gap: 0.75rem; padding: 0.625rem 1.25rem; color: var(--text-secondary); text-decoration: none; transition: all 0.2s; }
        .nav-item:hover { background: var(--bg-hover); color: var(--text-primary); }
        .nav-item.active { background: var(--bg-hover); color: var(--accent-primary); font-weight: 500; }
        .nav-item i { width: 20px; }
        .nav-item.sub-item { padding-left: 3.5rem; font-size: 0.875rem; }
        .sidebar-footer { padding: 1rem 1.25rem; border-top: 1px solid var(--border-color); }
        .footer-logo { width: 40px; height: 40px; border-radius: 8px; }
        
        .main-content { flex: 1; display: flex; flex-direction: column; overflow: hidden; }
        .header { height: 64px; background: var(--bg-card); border-bottom: 1px solid var(--border-color); display: flex; align-items: center; justify-content: space-between; padding: 0 1.5rem; }
        .header-left, .header-right { display: flex; align-items: center; gap: 1rem; }
        .breadcrumb { display: flex; align-items: center; gap: 0.5rem; }
        .breadcrumb-item { color: var(--text-secondary); text-decoration: none; font-size: 0.875rem; }
        .breadcrumb-item.active { color: var(--text-primary); font-weight: 500; }
        .breadcrumb-item:not(:last-child)::after { content: '/'; margin-left: 0.5rem; color: var(--text-tertiary); }
        .search-box { display: flex; align-items: center; gap: 0.5rem; background: var(--bg-secondary); border: 1px solid var(--border-color); border-radius: 8px; padding: 0.5rem 1rem; min-width: 300px; }
        .search-box input { border: none; background: transparent; outline: none; width: 100%; color: var(--text-primary); font-size: 0.875rem; }
        .icon-btn { width: 36px; height: 36px; border-radius: 8px; border: none; background: transparent; color: var(--text-secondary); cursor: pointer; display: flex; align-items: center; justify-content: center; transition: all 0.2s; }
        .icon-btn:hover { background: var(--bg-hover); color: var(--text-primary); }
        
        .page-content { flex: 1; overflow-y: auto; padding: 1.5rem; }
        .dashboard-container { max-width: 1400px; }
        .page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; }
        .page-header h1 { font-size: 1.875rem; font-weight: 600; }
        .time-filter { padding: 0.5rem 1rem; border: 1px solid var(--border-color); border-radius: 8px; background: var(--bg-card); color: var(--text-primary); font-size: 0.875rem; cursor: pointer; }
        
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1.5rem; margin-bottom: 2rem; }
        .stat-card { background: var(--bg-card); border: 1px solid var(--border-color); border-radius: 12px; padding: 1.5rem; box-shadow: var(--shadow); }
        .stat-header h3 { font-size: 0.875rem; font-weight: 500; color: var(--text-secondary); margin-bottom: 0.75rem; }
        .stat-value { font-size: 2rem; font-weight: 700; margin-bottom: 0.5rem; }
        .stat-change { display: flex; align-items: center; gap: 0.375rem; font-size: 0.875rem; font-weight: 500; }
        .stat-change.positive { color: var(--success); }
        .stat-change.negative { color: var(--danger); }
        
        .chart-card { background: var(--bg-card); border: 1px solid var(--border-color); border-radius: 12px; padding: 1.5rem; margin-bottom: 1.5rem; box-shadow: var(--shadow); }
        .chart-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; }
        .chart-header h3 { font-size: 1.125rem; font-weight: 600; }
        .chart-tabs { display: flex; gap: 0.5rem; }
        .chart-tab { padding: 0.5rem 1rem; border: none; background: transparent; color: var(--text-secondary); font-size: 0.875rem; cursor: pointer; border-radius: 6px; transition: all 0.2s; }
        .chart-tab.active { background: var(--bg-hover); color: var(--text-primary); font-weight: 500; }
        .chart-legend { display: flex; gap: 1.5rem; }
        .legend-item { display: flex; align-items: center; gap: 0.5rem; font-size: 0.875rem; color: var(--text-secondary); }
        .legend-dot { width: 12px; height: 12px; border-radius: 50%; }
        .chart-container { height: 300px; position: relative; }
        
        .two-column-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(400px, 1fr)); gap: 1.5rem; margin-bottom: 1.5rem; }
        .location-stats { margin-top: 1.5rem; }
        .location-item { display: flex; align-items: center; gap: 0.75rem; padding: 0.75rem 0; border-bottom: 1px solid var(--border-color); }
        .location-dot { width: 12px; height: 12px; border-radius: 50%; }
        .location-name { flex: 1; font-size: 0.875rem; color: var(--text-secondary); }
        .location-value { font-weight: 600; }
        
        .traffic-list { display: flex; flex-direction: column; gap: 1rem; }
        .traffic-item { display: flex; align-items: center; gap: 1rem; }
        .traffic-name { width: 100px; font-size: 0.875rem; color: var(--text-secondary); }
        .traffic-bar-container { flex: 1; height: 8px; background: var(--bg-secondary); border-radius: 4px; overflow: hidden; }
        .traffic-bar { height: 100%; background: var(--accent-primary); border-radius: 4px; }
        
        .right-panel { width: 300px; background: var(--bg-card); border-left: 1px solid var(--border-color); overflow-y: auto; }
        .panel-section { padding: 1.5rem; border-bottom: 1px solid var(--border-color); }
        .panel-header h3 { font-size: 1rem; font-weight: 600; margin-bottom: 1rem; }
        
        .notifications, .activities, .contacts { display: flex; flex-direction: column; gap: 1rem; }
        .notification-item, .activity-item { display: flex; gap: 0.75rem; }
        .notification-icon { width: 36px; height: 36px; border-radius: 8px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
        .notification-icon.bug { background: #fee2e2; color: #ef4444; }
        .dark-theme .notification-icon.bug { background: #7f1d1d; color: #f87171; }
        .notification-icon.user { background: #dbeafe; color: #3b82f6; }
        .dark-theme .notification-icon.user { background: #1e3a8a; color: #60a5fa; }
        .notification-icon.subscription { background: #fef3c7; color: #f59e0b; }
        .dark-theme .notification-icon.subscription { background: #78350f; color: #fbbf24; }
        .notification-content, .activity-content { flex: 1; }
        .notification-title, .activity-title { font-size: 0.875rem; margin-bottom: 0.25rem; }
        .notification-time, .activity-time { font-size: 0.75rem; color: var(--text-tertiary); }
        .activity-avatar, .contact-avatar { border-radius: 50%; flex-shrink: 0; }
        .activity-avatar { width: 36px; height: 36px; }
        .contact-avatar { width: 32px; height: 32px; }
        .contact-item { display: flex; align-items: center; gap: 0.75rem; padding: 0.5rem; border-radius: 8px; cursor: pointer; }
        .contact-item:hover { background: var(--bg-hover); }
        
        .projects-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 1.5rem; }
        .project-card { background: var(--bg-card); border: 1px solid var(--border-color); border-radius: 12px; padding: 1.5rem; box-shadow: var(--shadow); transition: all 0.3s; }
        .project-card:hover { box-shadow: var(--shadow-lg); transform: translateY(-2px); }
        .project-header { display: flex; justify-content: space-between; align-items: start; margin-bottom: 1rem; }
        .project-header h3 { font-size: 1.125rem; font-weight: 600; }
        .project-status { padding: 0.25rem 0.75rem; border-radius: 12px; font-size: 0.75rem; font-weight: 500; }
        .project-status.active { background: #d1fae5; color: #065f46; }
        .dark-theme .project-status.active { background: #064e3b; color: #6ee7b7; }
        .project-status.progress { background: #dbeafe; color: #1e40af; }
        .dark-theme .project-status.progress { background: #1e3a8a; color: #93c5fd; }
        .project-status.completed { background: #f3f4f6; color: #374151; }
        .project-description { color: var(--text-secondary); font-size: 0.875rem; margin-bottom: 1rem; }
        .project-meta { display: flex; gap: 1.5rem; margin-bottom: 1rem; padding-bottom: 1rem; border-bottom: 1px solid var(--border-color); }
        .project-meta span { display: flex; align-items: center; gap: 0.5rem; font-size: 0.875rem; color: var(--text-secondary); }
        .project-team { display: flex; align-items: center; }
        .project-team img { width: 32px; height: 32px; border-radius: 50%; border: 2px solid var(--bg-card); margin-left: -8px; }
        .project-team img:first-child { margin-left: 0; }
        .team-more { width: 32px; height: 32px; border-radius: 50%; background: var(--bg-secondary); border: 2px solid var(--bg-card); margin-left: -8px; display: flex; align-items: center; justify-content: center; font-size: 0.75rem; color: var(--text-secondary); }
        
        .btn { padding: 0.625rem 1.25rem; border-radius: 8px; font-size: 0.875rem; font-weight: 500; border: none; cursor: pointer; display: inline-flex; align-items: center; gap: 0.5rem; transition: all 0.2s; }
        .btn-primary { background: var(--accent-primary); color: white; }
        .btn-primary:hover { background: var(--accent-hover); }
        
        .profile-container { max-width: 600px; margin: 0 auto; }
        .profile-card { background: var(--bg-card); border: 1px solid var(--border-color); border-radius: 12px; padding: 2rem; box-shadow: var(--shadow); }
        .profile-header { text-align: center; padding-bottom: 2rem; border-bottom: 1px solid var(--border-color); margin-bottom: 2rem; }
        .profile-avatar-large { width: 120px; height: 120px; border-radius: 50%; margin-bottom: 1rem; }
        .profile-header h2 { font-size: 1.5rem; font-weight: 600; margin-bottom: 0.5rem; }
        .profile-info { display: flex; flex-direction: column; gap: 1.5rem; }
        .info-item { display: flex; flex-direction: column; gap: 0.5rem; }
        .info-item label { font-size: 0.875rem; font-weight: 500; color: var(--text-secondary); }
        
        ::-webkit-scrollbar { width: 8px; height: 8px; }
        ::-webkit-scrollbar-track { background: var(--bg-secondary); }
        ::-webkit-scrollbar-thumb { background: var(--border-color); border-radius: 4px; }
        
        /* Mobile Menu */
        .mobile-menu-btn {
            display: none;
            width: 40px;
            height: 40px;
            border: none;
            background: transparent;
            color: var(--text-primary);
            font-size: 1.25rem;
            cursor: pointer;
        }
        
        .mobile-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.5);
            z-index: 999;
        }
        
        .mobile-overlay.active {
            display: block;
        }
        
        @media (max-width: 1024px) { 
            .right-panel { display: none; } 
            .two-column-grid { grid-template-columns: 1fr; }
            .stats-grid { grid-template-columns: repeat(2, 1fr); }
        }
        
        @media (max-width: 768px) { 
            .sidebar { 
                position: fixed; 
                left: -260px; 
                height: 100vh;
                z-index: 1000;
                transition: left 0.3s ease;
            }
            
            .sidebar.open {
                left: 0;
            }
            
            .mobile-menu-btn { display: flex; align-items: center; justify-content: center; }
            
            .header { padding: 0 1rem; }
            .search-box { display: none; }
            .page-content { padding: 1rem; }
            
            .stats-grid { 
                grid-template-columns: 1fr; 
                gap: 1rem;
            }
            
            .stat-card { padding: 1rem; }
            .stat-value { font-size: 1.5rem; }
            
            .chart-card { padding: 1rem; }
            .chart-container { height: 250px; }
            
            .projects-grid { 
                grid-template-columns: 1fr;
                gap: 1rem;
            }
            
            .breadcrumb { display: none; }
            .view-tabs { display: none; }
            
            .header-right { gap: 0.5rem; }
            .icon-btn { width: 36px; height: 36px; }
        }
        
        @media (max-width: 480px) {
            .page-header h1 { font-size: 1.5rem; }
            .chart-header { flex-direction: column; align-items: flex-start; gap: 1rem; }
            .chart-tabs { width: 100%; overflow-x: auto; }
        }
    </style>
</head>
<body class="light-theme">
    <div class="app-container">
        <div class="mobile-overlay" id="mobileOverlay"></div>
        @include('layouts.partials.sidebar')
        <div class="main-content">
            @include('layouts.partials.header')
            <div class="page-content">
                @yield('content')
            </div>
        </div>
        @include('layouts.partials.right-panel')
    </div>

    <script>
        const themeToggle = document.getElementById('theme-toggle');
        const body = document.body;
        const savedTheme = localStorage.getItem('theme') || 'light';
        body.className = savedTheme + '-theme';
        
        themeToggle?.addEventListener('click', () => {
            const currentTheme = body.classList.contains('light-theme') ? 'light' : 'dark';
            const newTheme = currentTheme === 'light' ? 'dark' : 'light';
            body.className = newTheme + '-theme';
            localStorage.setItem('theme', newTheme);
            
            const icon = themeToggle.querySelector('i');
            icon.className = newTheme === 'dark' ? 'fas fa-sun' : 'fas fa-moon';
        });
        
        if (savedTheme === 'dark') {
            const icon = themeToggle?.querySelector('i');
            if (icon) icon.className = 'fas fa-sun';
        }

        // Mobile Menu Toggle
        const mobileMenuBtn = document.getElementById('mobileMenuBtn');
        const sidebar = document.querySelector('.sidebar');
        const mobileOverlay = document.getElementById('mobileOverlay');
        
        mobileMenuBtn?.addEventListener('click', () => {
            sidebar?.classList.toggle('open');
            mobileOverlay?.classList.toggle('active');
        });
        
        mobileOverlay?.addEventListener('click', () => {
            sidebar?.classList.remove('open');
            mobileOverlay?.classList.remove('active');
        });
    </script>
</body>
</html>
