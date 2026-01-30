<!-- Menu -->
<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
    <div class="app-brand demo">
        <a href="{{ url('/admin') }}" class="app-brand-link">
            <span class="app-brand-logo demo"></span>
            <span class="app-brand-text demo menu-text fw-bolder ms-2">Corbittech</span>
        </a>

        <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto d-block d-xl-none">
            <i class="bx bx-chevron-left bx-sm align-middle"></i>
        </a>
    </div>

    <div class="menu-inner-shadow"></div>

    <ul class="menu-inner py-1">
        <!-- Dashboard -->
        <li
            class="menu-item {{ request()->is('admin') || request()->is('admin/dashboard') || request()->is('admin/index*') ? 'active' : '' }}">
            <a href="{{ url('/admin') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-home-circle"></i>
                <div data-i18n="Analytics">Dashboard</div>
            </a>
        </li>

        <!-- Products -->
        <li
            class="menu-item {{ request()->is('admin/products*') || request()->is('admin/category*') || request()->is('admin/brands*') ? 'active open' : '' }}">
            <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons bx bx-dock-top"></i>
                <div data-i18n="Account Settings">Products</div>
            </a>
            <ul class="menu-sub">
                <li
                    class="menu-item {{ request()->is('admin/products*') && !request()->is('admin/category*') && !request()->is('admin/brands*') ? 'active' : '' }}">
                    <a href="{{ url('admin/products') }}" class="menu-link">
                        <div data-i18n="Account">Product</div>
                    </a>
                </li>
                <li class="menu-item {{ request()->is('admin/category*') ? 'active' : '' }}">
                    <a href="{{ url('admin/category') }}" class="menu-link">
                        <div data-i18n="Notifications">Category</div>
                    </a>
                </li>
                <li class="menu-item {{ request()->is('admin/brands*') ? 'active' : '' }}">
                    <a href="{{ url('admin/brands') }}" class="menu-link">
                        <div data-i18n="Connections">Brands</div>
                    </a>
                </li>
            </ul>
        </li>
        <li
            class="menu-item {{ request()->is('admin/banners*') || request()->is('admin/dealsoftheday*') ? 'active open' : '' }}">
            <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons bx bx-dock-top"></i>
                <div data-i18n="Account Settings">Deals & Poster & Banner</div>
            </a>
            <ul class="menu-sub">

                <li class="menu-item {{ request()->is('admin/banners*') ? 'active' : '' }}">
                    <a href="{{ url('admin/banners') }}" class="menu-link">
                        <div data-i18n="Notifications">Banner</div>
                    </a>
                </li>
                <li class="menu-item {{ request()->is('admin/deals*') ? 'active' : '' }}">
                    <a href="{{ url('admin/deals') }}" class="menu-link">
                        <div data-i18n="Connections">Deals Of the Day</div>
                    </a>
                </li>
                <li class="menu-item {{ request()->is('admin/posters*') ? 'active' : '' }}">
                    <a href="{{ url('admin/posters') }}" class="menu-link">
                        <div data-i18n="Connections">Posters</div>
                    </a>
                </li>
            </ul>
        </li>
        <li class="menu-item {{ request()->is('admin/client-reviews*') ? 'active open' : '' }}">
            <a href="{{ url('admin/client-reviews') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-collection"></i>
                <div class="text-truncate" data-i18n="Basic">client-reviews</div>
            </a>
        </li>
    </ul>   
</aside>
<!-- / Menu -->
