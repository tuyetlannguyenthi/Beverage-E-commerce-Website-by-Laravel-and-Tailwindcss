<aside class="bg-dark text-white min-vh-100" style="width:250px;">
    <div class="p-3 border-bottom border-secondary fw-bold">
        QUẢN TRỊ
    </div>

    <nav class="nav flex-column">

        {{-- Sản phẩm --}}
        <a href="{{ route('admin.product.index') }}"
           class="nav-link text-white px-3 py-2 d-flex align-items-center 
                  {{ request()->routeIs('admin.product.*') ? 'active bg-secondary bg-opacity-25' : '' }}">
            <i class="bi bi-box-seam me-2"></i>
            Tất cả sản phẩm
        </a>

        {{-- Danh mục --}}
        <a href="{{ route('admin.category.index') }}"
           class="nav-link text-white px-3 py-2 d-flex align-items-center 
                  {{ request()->routeIs('admin.category.*') ? 'active bg-secondary bg-opacity-25' : '' }}">
            <i class="bi bi-tags me-2"></i>
            Danh mục
        </a>

        {{-- Đơn hàng --}}
        <a href="{{ route('admin.order.index') }}"
           class="nav-link text-white px-3 py-2 d-flex align-items-center 
                  {{ request()->routeIs('admin.order.*') ? 'active bg-secondary bg-opacity-25' : '' }}">
            <i class="bi bi-cart-check me-2"></i>
            Đơn Hàng
        </a>

        {{-- Banner --}}
        <a href="{{ route('admin.banner.index') }}"
           class="nav-link text-white px-3 py-2 d-flex align-items-center 
                  {{ request()->routeIs('admin.banner.*') ? 'active bg-secondary bg-opacity-25' : '' }}">
            <i class="bi bi-image me-2"></i>
            Banner
        </a>

        {{-- User --}}
        <a href="{{ route('admin.user.index') }}"
           class="nav-link text-white px-3 py-2 d-flex align-items-center 
                  {{ request()->routeIs('admin.user.*') ? 'active bg-secondary bg-opacity-25' : '' }}">
            <i class="bi bi-people me-2"></i>
            User
        </a>

        {{-- Contact --}}
        <a href="{{ route('admin.contact.index') }}"
           class="nav-link text-white px-3 py-2 d-flex align-items-center 
                  {{ request()->routeIs('admin.contact.*') ? 'active bg-secondary bg-opacity-25' : '' }}">
            <i class="bi bi-envelope me-2"></i>
            Contact
        </a>

        {{-- Post --}}
        <a href="{{ route('admin.post.index') }}"
           class="nav-link text-white px-3 py-2 d-flex align-items-center 
                  {{ request()->routeIs('admin.post.*') ? 'active bg-secondary bg-opacity-25' : '' }}">
            <i class="bi bi-file-earmark-text me-2"></i>
            Post
        </a>

        {{-- Menu --}}
        <a href="{{ route('admin.menu.index') }}"
           class="nav-link text-white px-3 py-2 d-flex align-items-center 
                  {{ request()->routeIs('admin.menu.*') ? 'active bg-secondary bg-opacity-25' : '' }}">
            <i class="bi bi-list me-2"></i>
            Menu
        </a>

        {{-- Topic --}}
        <a href="{{ route('admin.topic.index') }}"
           class="nav-link text-white px-3 py-2 d-flex align-items-center 
                  {{ request()->routeIs('admin.topic.*') ? 'active bg-secondary bg-opacity-25' : '' }}">
            <i class="bi bi-journal-text me-2"></i>
            Topic
        </a>
    </nav>
</aside>
