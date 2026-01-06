<header class="header">
    <div class="header-left">
        <button class="mobile-menu-btn" id="mobileMenuBtn">
            <i class="fas fa-bars"></i>
        </button>
        
        <div class="breadcrumb">
            <a href="#" class="breadcrumb-item">
                <i class="fas fa-home"></i>
            </a>
            <a href="#" class="breadcrumb-item">
                <i class="fas fa-star"></i>
            </a>
            <span class="breadcrumb-item">Dashboards</span>
            <span class="breadcrumb-item active">Default</span>
        </div>
        <div class="view-tabs" style="margin-left: 2rem;">
            <a href="{{ route('dashboard') }}" class="view-tab active" style="display: flex; align-items: center; gap: 0.5rem; padding: 0.5rem 1rem; border-radius: 8px; text-decoration: none; font-size: 0.875rem; color: white; background: var(--accent-primary);">
                <i class="fas fa-th"></i>
                <span>Classic View</span>
            </a>
            <a href="{{ route('dashboard.v2') }}" class="view-tab" style="display: flex; align-items: center; gap: 0.5rem; padding: 0.5rem 1rem; border-radius: 8px; text-decoration: none; font-size: 0.875rem; color: var(--text-secondary); background: transparent;">
                <i class="fas fa-grip-horizontal"></i>
                <span>Compact View</span>
            </a>
        </div>
    </div>

    <div class="header-right">
        <div class="search-box">
            <i class="fas fa-search"></i>
            <input type="text" placeholder="Search">
        </div>

        <button class="icon-btn" id="theme-toggle" title="Toggle Theme">
            <i class="fas fa-moon"></i>
        </button>

        <button class="icon-btn">
            <i class="fas fa-history"></i>
        </button>

        <button class="icon-btn">
            <i class="fas fa-bell"></i>
        </button>

        <button class="icon-btn">
            <i class="fas fa-th"></i>
        </button>
    </div>
</header>

<style>
.view-tabs {
    display: flex;
    gap: 0.5rem;
}

.view-tab:hover {
    background: var(--bg-hover) !important;
    color: var(--text-primary) !important;
}
</style>
