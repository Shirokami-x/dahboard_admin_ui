<aside class="sidebar">
    <div class="sidebar-header">
        <div class="logo">
            <i class="fas fa-wind"></i>
            <span>ByeWind</span>
        </div>
    </div>

    <nav class="sidebar-nav">
        <div class="nav-section">
            <div class="nav-section-title">Favorites</div>
            <a href="#" class="nav-item">
                <i class="fas fa-star"></i>
                <span>Recently</span>
            </a>
        </div>

        <div class="nav-section">
            <a href="{{ route('dashboard') }}" class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="fas fa-chart-line"></i>
                <span>Overview</span>
            </a>
            <a href="{{ route('projects') }}" class="nav-item {{ request()->routeIs('projects') ? 'active' : '' }}">
                <i class="fas fa-folder"></i>
                <span>Projects</span>
            </a>
        </div>

        <div class="nav-section">
            <div class="nav-section-title">Dashboards</div>
            <a href="{{ route('dashboard') }}" class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="fas fa-home"></i>
                <span>Overview</span>
            </a>
            <a href="{{ route('ecommerce') }}" class="nav-item {{ request()->routeIs('ecommerce') ? 'active' : '' }}">
                <i class="fas fa-shopping-cart"></i>
                <span>eCommerce</span>
            </a>
            <a href="{{ route('projects') }}" class="nav-item {{ request()->routeIs('projects') ? 'active' : '' }}">
                <i class="fas fa-briefcase"></i>
                <span>Projects</span>
            </a>
        </div>

        <div class="nav-section">
            <div class="nav-section-title">Pages</div>
            <a href="{{ route('user.profile') }}" class="nav-item">
                <i class="fas fa-user"></i>
                <span>User Profile</span>
            </a>
            <div class="nav-item-group">
                <a href="{{ route('dashboard') }}" class="nav-item">
                    <i class="fas fa-chart-line"></i>
                    <span>Overview</span>
                </a>
                <a href="{{ route('projects') }}" class="nav-item sub-item">
                    <span>Projects</span>
                </a>
                <a href="#" class="nav-item sub-item">
                    <span>Campaigns</span>
                </a>
                <a href="#" class="nav-item sub-item">
                    <span>Documents</span>
                </a>
                <a href="#" class="nav-item sub-item">
                    <span>Followers</span>
                </a>
            </div>
            <a href="#" class="nav-item">
                <i class="fas fa-building"></i>
                <span>Account</span>
            </a>
            <a href="#" class="nav-item">
                <i class="fas fa-briefcase"></i>
                <span>Corporate</span>
            </a>
            <a href="#" class="nav-item">
                <i class="fas fa-blog"></i>
                <span>Blog</span>
            </a>
            <a href="#" class="nav-item">
                <i class="fas fa-share-alt"></i>
                <span>Social</span>
            </a>
        </div>
    </nav>

    <div class="sidebar-footer">
        <img src="https://ui-avatars.com/api/?name=Snow+UI&background=60a5fa&color=fff" alt="Snow UI" class="footer-logo">
    </div>
</aside>
