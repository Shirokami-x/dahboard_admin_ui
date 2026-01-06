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
            --bg-primary: #f8f9fa;
            --bg-card: #ffffff;
            --bg-sidebar: #ffffff;
            --text-primary: #2d3748;
            --text-secondary: #718096;
            --text-muted: #a0aec0;
            --border-color: #e2e8f0;
            --shadow: 0 1px 3px rgba(0,0,0,0.1);
            --shadow-lg: 0 10px 25px rgba(0,0,0,0.1);
            --blue: #3b82f6;
            --purple: #a855f7;
            --pink: #ec4899;
            --green: #10b981;
            --red: #ef4444;
            --yellow: #f59e0b;
            --dark: #1f2937;
        }

        .dark-theme {
            --bg-primary: #0f172a;
            --bg-card: #1e293b;
            --bg-sidebar: #1e293b;
            --text-primary: #f1f5f9;
            --text-secondary: #94a3b8;
            --text-muted: #64748b;
            --border-color: #334155;
            --shadow: 0 1px 3px rgba(0,0,0,0.3);
            --shadow-lg: 0 10px 25px rgba(0,0,0,0.3);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }
        
        body {
            font-family: 'Inter', sans-serif;
            background: var(--bg-primary);
            color: var(--text-primary);
            transition: all 0.3s ease;
        }

        .app-container { display: flex; height: 100vh; }
        
        /* Sidebar */
        .sidebar-v2 {
            width: 80px;
            background: var(--bg-sidebar);
            border-right: 1px solid var(--border-color);
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 1.5rem 0;
        }
        
        .logo-v2 {
            width: 48px;
            height: 48px;
            background: linear-gradient(135deg, var(--blue), var(--purple));
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.25rem;
            margin-bottom: 2rem;
        }
        
        .nav-v2 {
            flex: 1;
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
            width: 100%;
            padding: 0 1rem;
        }
        
        .nav-item-v2 {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--text-secondary);
            text-decoration: none;
            transition: all 0.2s;
            position: relative;
        }
        
        .nav-item-v2:hover, .nav-item-v2.active {
            background: var(--blue);
            color: white;
        }
        
        .nav-item-v2 i { font-size: 1.25rem; }
        
        .user-avatar {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            margin-top: auto;
        }
        
        /* Main Content */
        .main-v2 {
            flex: 1;
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }
        
        /* Header */
        .header-v2 {
            height: 80px;
            background: var(--bg-card);
            border-bottom: 1px solid var(--border-color);
            padding: 0 2rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        
        .header-left-v2 {
            display: flex;
            align-items: center;
            gap: 1.5rem;
        }
        
        .header-left-v2 h1 {
            font-size: 1.5rem;
            font-weight: 600;
        }
        
        .view-tabs {
            display: flex;
            gap: 0.5rem;
        }
        
        .view-tab {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.5rem 1rem;
            border-radius: 8px;
            border: none;
            background: transparent;
            color: var(--text-secondary);
            cursor: pointer;
            transition: all 0.2s;
            text-decoration: none;
            font-size: 0.875rem;
        }
        
        .view-tab:hover {
            background: var(--bg-primary);
        }
        
        .view-tab.active {
            background: var(--blue);
            color: white;
        }
        
        .header-right-v2 {
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        
        .search-v2 {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            background: var(--bg-primary);
            border: 1px solid var(--border-color);
            border-radius: 10px;
            padding: 0.625rem 1rem;
            min-width: 300px;
        }
        
        .search-v2 input {
            border: none;
            background: transparent;
            outline: none;
            width: 100%;
            color: var(--text-primary);
            font-size: 0.875rem;
        }
        
        .icon-btn-v2 {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            border: none;
            background: transparent;
            color: var(--text-secondary);
            cursor: pointer;
            transition: all 0.2s;
        }
        
        .icon-btn-v2:hover {
            background: var(--bg-primary);
        }
        
        /* Content */
        .content-v2 {
            flex: 1;
            overflow-y: auto;
            padding: 2rem;
        }
        
        /* Stats Cards */
        .stats-row {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 1.5rem;
            margin-bottom: 2rem;
        }
        
        .stat-card-v2 {
            background: var(--bg-card);
            border-radius: 16px;
            padding: 1.5rem;
            box-shadow: var(--shadow);
            position: relative;
            overflow: hidden;
        }
        
        .stat-card-v2.colored {
            color: white;
        }
        
        .stat-card-v2.blue { background: linear-gradient(135deg, #3b82f6, #2563eb); }
        .stat-card-v2.dark { background: linear-gradient(135deg, #1f2937, #111827); }
        
        .stat-label {
            font-size: 0.875rem;
            font-weight: 500;
            opacity: 0.9;
            margin-bottom: 0.75rem;
        }
        
        .stat-value-large {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }
        
        .stat-change-v2 {
            font-size: 0.875rem;
            display: flex;
            align-items: center;
            gap: 0.25rem;
        }
        
        .stat-change-v2.positive { color: var(--green); }
        .stat-change-v2.negative { color: var(--red); }
        .stat-card-v2.colored .stat-change-v2 { opacity: 0.9; }
        
        /* Chart Sections */
        .chart-section {
            background: var(--bg-card);
            border-radius: 16px;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
            box-shadow: var(--shadow);
        }
        
        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
        }
        
        .section-title {
            font-size: 1.125rem;
            font-weight: 600;
            color: var(--text-primary);
        }
        
        .section-title.blue { color: var(--blue); }
        .section-title.red { color: var(--red); }
        .section-title.green { color: var(--green); }
        
        .chart-tabs-v2 {
            display: flex;
            gap: 1rem;
        }
        
        .chart-tab-v2 {
            padding: 0.5rem 0;
            border: none;
            background: transparent;
            color: var(--text-secondary);
            font-size: 0.875rem;
            cursor: pointer;
            border-bottom: 2px solid transparent;
            transition: all 0.2s;
        }
        
        .chart-tab-v2.active {
            color: var(--text-primary);
            border-bottom-color: var(--blue);
        }
        
        .filter-select {
            padding: 0.5rem 1rem;
            border: 1px solid var(--border-color);
            border-radius: 8px;
            background: var(--bg-card);
            color: var(--text-primary);
            font-size: 0.875rem;
            cursor: pointer;
        }
        
        .chart-container-v2 {
            height: 300px;
            position: relative;
        }
        
        .grid-layout {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 1.5rem;
            margin-bottom: 1.5rem;
        }
        
        /* Device/Location Bars */
        .bar-list {
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
        }
        
        .bar-item {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }
        
        .bar-header {
            display: flex;
            justify-content: space-between;
            font-size: 0.875rem;
        }
        
        .bar-name { color: var(--text-secondary); }
        .bar-percentage {
            font-weight: 600;
            color: var(--text-primary);
        }
        
        .bar-track {
            height: 8px;
            background: var(--bg-primary);
            border-radius: 4px;
            overflow: hidden;
        }
        
        .bar-fill {
            height: 100%;
            border-radius: 4px;
            transition: width 0.3s ease;
        }
        
        /* Projects Table */
        .projects-table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .projects-table thead th {
            text-align: left;
            padding: 1rem;
            font-size: 0.875rem;
            font-weight: 600;
            color: var(--text-secondary);
            border-bottom: 1px solid var(--border-color);
        }
        
        .projects-table tbody td {
            padding: 1rem;
            border-bottom: 1px solid var(--border-color);
        }
        
        .project-user {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }
        
        .project-avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
        }
        
        .status-badge {
            padding: 0.375rem 0.875rem;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 500;
            display: inline-block;
        }
        
        .status-badge.progress { background: #ddd6fe; color: #7c3aed; }
        .status-badge.complete { background: #d1fae5; color: #059669; }
        .status-badge.pending { background: #dbeafe; color: #2563eb; }
        .status-badge.approved { background: #fef3c7; color: #d97706; }
        .status-badge.rejected { background: #fee2e2; color: #dc2626; }
        
        .dark-theme .status-badge.progress { background: #4c1d95; color: #c4b5fd; }
        .dark-theme .status-badge.complete { background: #064e3b; color: #6ee7b7; }
        .dark-theme .status-badge.pending { background: #1e3a8a; color: #93c5fd; }
        .dark-theme .status-badge.approved { background: #78350f; color: #fde68a; }
        .dark-theme .status-badge.rejected { background: #7f1d1d; color: #fca5a5; }
        
        .more-btn {
            background: none;
            border: none;
            color: var(--text-secondary);
            cursor: pointer;
            padding: 0.5rem;
        }
        
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: var(--bg-primary); }
        ::-webkit-scrollbar-thumb { background: var(--border-color); border-radius: 4px; }
        
        /* Mobile Responsive */
        .mobile-menu-btn-v2 {
            display: none;
            width: 40px;
            height: 40px;
            border: none;
            background: transparent;
            color: var(--text-primary);
            font-size: 1.25rem;
            cursor: pointer;
        }
        
        .mobile-overlay-v2 {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.5);
            z-index: 999;
        }
        
        .mobile-overlay-v2.active {
            display: block;
        }
        
        @media (max-width: 1024px) {
            .stats-row { grid-template-columns: repeat(2, 1fr); }
            .grid-layout { grid-template-columns: 1fr; }
        }
        
        @media (max-width: 768px) {
            .sidebar-v2 {
                position: fixed;
                left: -80px;
                height: 100vh;
                z-index: 1000;
                transition: left 0.3s ease;
            }
            
            .sidebar-v2.open {
                left: 0;
            }
            
            .mobile-menu-btn-v2 { display: flex; align-items: center; justify-content: center; }
            
            .header-v2 { 
                padding: 0 1rem;
                height: 64px;
            }
            
            .header-left-v2 h1 { font-size: 1.25rem; }
            .search-v2 { display: none; }
            .view-tabs { flex-wrap: wrap; }
            
            .content-v2 { padding: 1rem; }
            
            .stats-row { 
                grid-template-columns: 1fr;
                gap: 1rem;
            }
            
            .stat-card-v2 { padding: 1rem; }
            .stat-value-large { font-size: 1.5rem; }
            
            .chart-section { 
                padding: 1rem;
                margin-bottom: 1rem;
            }
            
            .chart-container-v2 { height: 250px; }
            
            .section-header { 
                flex-direction: column;
                align-items: flex-start;
                gap: 1rem;
            }
            
            .chart-tabs-v2 {
                width: 100%;
                overflow-x: auto;
                white-space: nowrap;
            }
            
            .projects-table {
                font-size: 0.875rem;
            }
            
            .projects-table thead th,
            .projects-table tbody td {
                padding: 0.75rem 0.5rem;
            }
        }
        
        @media (max-width: 480px) {
            .stats-row { gap: 0.75rem; }
            
            .header-left-v2 h1 { font-size: 1.125rem; }
            .view-tab { 
                padding: 0.375rem 0.75rem;
                font-size: 0.75rem;
            }
            
            .icon-btn-v2 { 
                width: 36px;
                height: 36px;
            }
            
            .bar-list { gap: 1rem; }
            
            .projects-table {
                display: block;
                overflow-x: auto;
            }
        }
        
        @media (max-width: 640px) {
            .header-left-v2 .view-tabs {
                display: none;
            }
        }
        
        @media (max-width: 1024px) {
            .stats-row { grid-template-columns: repeat(2, 1fr); }
            .grid-layout { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body class="light-theme">
    <div class="app-container">
        <div class="mobile-overlay-v2" id="mobileOverlayV2"></div>
        @include('layouts.partials.sidebar-v2')
        <div class="main-v2">
            @include('layouts.partials.header-v2')
            <div class="content-v2">
                @yield('content')
            </div>
        </div>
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

        // Mobile Menu Toggle for V2
        const mobileMenuBtnV2 = document.getElementById('mobileMenuBtnV2');
        const sidebarV2 = document.querySelector('.sidebar-v2');
        const mobileOverlayV2 = document.getElementById('mobileOverlayV2');
        
        mobileMenuBtnV2?.addEventListener('click', () => {
            sidebarV2?.classList.toggle('open');
            mobileOverlayV2?.classList.toggle('active');
        });
        
        mobileOverlayV2?.addEventListener('click', () => {
            sidebarV2?.classList.remove('open');
            mobileOverlayV2?.classList.remove('active');
        });
    </script>
</body>
</html>
