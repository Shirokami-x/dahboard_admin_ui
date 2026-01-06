<aside class="sidebar-v2">
    <div class="logo-v2">
        <i class="fas fa-snowflake"></i>
    </div>

    <nav class="nav-v2">
        <a href="{{ route('dashboard.v2') }}" class="nav-item-v2 {{ request()->routeIs('dashboard.v2') ? 'active' : '' }}" title="Dashboards">
            <i class="fas fa-th-large"></i>
        </a>
        <a href="#" class="nav-item-v2" title="Overview">
            <i class="fas fa-star"></i>
        </a>
        <a href="{{ route('projects.v2') }}" class="nav-item-v2 {{ request()->routeIs('projects.v2') ? 'active' : '' }}" title="Projects">
            <i class="fas fa-folder"></i>
        </a>
        <a href="{{ route('ecommerce.v2') }}" class="nav-item-v2 {{ request()->routeIs('ecommerce.v2') ? 'active' : '' }}" title="eCommerce">
            <i class="fas fa-shopping-cart"></i>
        </a>
        <a href="#" class="nav-item-v2" title="User Profile">
            <i class="fas fa-user"></i>
        </a>
        <a href="#" class="nav-item-v2" title="Account">
            <i class="fas fa-building"></i>
        </a>
        <a href="#" class="nav-item-v2" title="Corporate">
            <i class="fas fa-briefcase"></i>
        </a>
        <a href="#" class="nav-item-v2" title="Blog">
            <i class="fas fa-blog"></i>
        </a>
        <a href="#" class="nav-item-v2" title="Social">
            <i class="fas fa-share-alt"></i>
        </a>
    </nav>

    <img src="https://ui-avatars.com/api/?name=ByeWind&background=3b82f6&color=fff" alt="User" class="user-avatar">
</aside>
