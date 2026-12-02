<aside class="bg-dark text-white min-vh-100 shadow" style="width:260px;">
    <div class="p-3 border-bottom border-secondary">
        <div class="fw-bold fs-5">QUẢN TRỊ</div>
        <div class="small text-white-50">Hệ thống bán hàng</div>
    </div>

    <nav class="nav flex-column p-2">
        @php($menuClass = 'nav-link rounded px-3 py-2 d-flex align-items-center text-white mb-1')

        <a href="{{ route('admin.product.index') }}"
           class="{{ $menuClass }} {{ request()->routeIs('admin.product.*') ? 'active bg-primary bg-opacity-25 border-start border-3 border-primary' : 'hover-bg-secondary' }}">
            <i class="bi bi-box-seam me-2"></i>
            Tất cả sản phẩm
        </a>

        <a href="{{ route('admin.category.index') }}"
           class="{{ $menuClass }} {{ request()->routeIs('admin.category.*') ? 'active bg-primary bg-opacity-25 border-start border-3 border-primary' : 'hover-bg-secondary' }}">
            <i class="bi bi-tags me-2"></i>
            Danh mục
        </a>

        <a href="{{ route('admin.order.index') }}"
           class="{{ $menuClass }} {{ request()->routeIs('admin.order.*') ? 'active bg-primary bg-opacity-25 border-start border-3 border-primary' : 'hover-bg-secondary' }}">
            <i class="bi bi-cart-check me-2"></i>
            Đơn Hàng
        </a>

        <a href="{{ route('admin.banner.index') }}"
           class="{{ $menuClass }} {{ request()->routeIs('admin.banner.*') ? 'active bg-primary bg-opacity-25 border-start border-3 border-primary' : 'hover-bg-secondary' }}">
            <i class="bi bi-image me-2"></i>
            Banner
        </a>

        <a href="{{ route('admin.flash-sale.index') }}"
           class="{{ $menuClass }} {{ request()->routeIs('admin.flash-sale.*') ? 'active bg-danger bg-opacity-25 border-start border-3 border-danger' : 'hover-bg-secondary' }}">
            <i class="bi bi-lightning-charge me-2"></i>
            Flash Sale
        </a>

        <a href="{{ route('admin.user.index') }}"
           class="{{ $menuClass }} {{ request()->routeIs('admin.user.*') ? 'active bg-primary bg-opacity-25 border-start border-3 border-primary' : 'hover-bg-secondary' }}">
            <i class="bi bi-people me-2"></i>
            User
        </a>

        <a href="{{ route('admin.contact.index') }}"
           class="{{ $menuClass }} {{ request()->routeIs('admin.contact.*') ? 'active bg-primary bg-opacity-25 border-start border-3 border-primary' : 'hover-bg-secondary' }}">
            <i class="bi bi-envelope me-2"></i>
            Contact
        </a>

        <a href="{{ route('admin.post.index') }}"
           class="{{ $menuClass }} {{ request()->routeIs('admin.post.*') ? 'active bg-primary bg-opacity-25 border-start border-3 border-primary' : 'hover-bg-secondary' }}">
            <i class="bi bi-file-earmark-text me-2"></i>
            Post
        </a>

        <a href="{{ route('admin.menu.index') }}"
           class="{{ $menuClass }} {{ request()->routeIs('admin.menu.*') ? 'active bg-primary bg-opacity-25 border-start border-3 border-primary' : 'hover-bg-secondary' }}">
            <i class="bi bi-list me-2"></i>
            Menu
        </a>

        <a href="{{ route('admin.topic.index') }}"
           class="{{ $menuClass }} {{ request()->routeIs('admin.topic.*') ? 'active bg-primary bg-opacity-25 border-start border-3 border-primary' : 'hover-bg-secondary' }}">
            <i class="bi bi-journal-text me-2"></i>
            Topic
        </a>
    </nav>
</aside>
