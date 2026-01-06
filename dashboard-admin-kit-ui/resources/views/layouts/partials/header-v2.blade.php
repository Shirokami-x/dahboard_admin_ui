<header class="header-v2">
    <div class="header-left-v2">
        <button class="mobile-menu-btn-v2" id="mobileMenuBtnV2">
            <i class="fas fa-bars"></i>
        </button>
        
        <h1>Overview</h1>
        <div class="view-tabs">
            <a href="{{ route('dashboard') }}" class="view-tab">
                <i class="fas fa-th"></i>
                <span>Classic View</span>
            </a>
            <a href="{{ route('dashboard.v2') }}" class="view-tab active">
                <i class="fas fa-grip-horizontal"></i>
                <span>Compact View</span>
            </a>
        </div>
    </div>

    <div class="header-right-v2">
        <div class="search-v2">
            <i class="fas fa-search"></i>
            <input type="text" placeholder="Search...">
        </div>

        <button class="icon-btn-v2" id="theme-toggle">
            <i class="fas fa-moon"></i>
        </button>

        <button class="icon-btn-v2">
            <i class="fas fa-history"></i>
        </button>

        <button class="icon-btn-v2">
            <i class="fas fa-bell"></i>
        </button>

        <button class="icon-btn-v2">
            <i class="fas fa-cog"></i>
        </button>
    </div>
</header>
