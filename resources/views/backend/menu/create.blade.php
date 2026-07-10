@extends('backend.layouts.app')

@section('title', 'Thêm Menu')

@section('content')
<div class="main-content">
    <div class="page-header">
        <div class="row align-items-center">
            <div class="col">
                <h1 class="page-title">Thêm Menu</h1>
                <p class="page-subtitle">Tạo menu điều hướng từ nhiều nguồn khác nhau</p>
            </div>
            <div class="col-auto">
                <a href="{{ route('admin.menu.index') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left me-2"></i>Quay lại
                </a>
            </div>
        </div>
    </div>

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="bi bi-exclamation-triangle me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <form action="{{ route('admin.menu.store') }}" method="POST">
        @csrf
        <div class="row">
            <div class="col-md-3">
                <div class="accordion" id="accordionMenu">
                    {{-- Position Selection --}}
                    <div class="card mb-3">
                        <div class="card-body">
                            <label class="form-label fw-bold">Vị trí Menu</label>
                            <select name="position" class="form-select mb-3">
                                <option value="mainmenu">Main Menu</option>
                                <option value="footermenu">Footer Menu</option>
                            </select>
                        </div>
                    </div>

                    {{-- Category Accordion --}}
                    <div class="accordion-item card mb-2">
                        <h2 class="accordion-header" id="headingCategory">
                            <button class="accordion-button collapsed py-2" type="button" data-bs-toggle="collapse" data-bs-target="#collapseCategory">
                                <i class="bi bi-folder2 me-2"></i>Danh mục
                            </button>
                        </h2>
                        <div id="collapseCategory" class="accordion-collapse collapse" data-bs-parent="#accordionMenu">
                            <div class="accordion-body p-2" style="max-height: 250px; overflow-y: auto;">
                                @foreach($categories as $category)
                                <div class="form-check mb-1">
                                    <input class="form-check-input" type="checkbox" name="category_id[]" value="{{ $category->id }}" id="cat{{ $category->id }}">
                                    <label class="form-check-label small" for="cat{{ $category->id }}">
                                        {{ $category->name }}
                                    </label>
                                </div>
                                @endforeach
                                <div class="d-grid mt-2">
                                    <button type="submit" name="createCategory" class="btn btn-sm btn-outline-primary">Thêm menu</button>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Brand Accordion --}}
                    <div class="accordion-item card mb-2">
                        <h2 class="accordion-header" id="headingBrand">
                            <button class="accordion-button collapsed py-2" type="button" data-bs-toggle="collapse" data-bs-target="#collapseBrand">
                                <i class="bi bi-tag me-2"></i>Thương hiệu
                            </button>
                        </h2>
                        <div id="collapseBrand" class="accordion-collapse collapse" data-bs-parent="#accordionMenu">
                            <div class="accordion-body p-2" style="max-height: 250px; overflow-y: auto;">
                                @foreach($brands as $brand)
                                <div class="form-check mb-1">
                                    <input class="form-check-input" type="checkbox" name="brand_id[]" value="{{ $brand->id }}" id="brand{{ $brand->id }}">
                                    <label class="form-check-label small" for="brand{{ $brand->id }}">
                                        {{ $brand->name }}
                                    </label>
                                </div>
                                @endforeach
                                <div class="d-grid mt-2">
                                    <button type="submit" name="createBrand" class="btn btn-sm btn-outline-primary">Thêm menu</button>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Topic Accordion --}}
                    <div class="accordion-item card mb-2">
                        <h2 class="accordion-header" id="headingTopic">
                            <button class="accordion-button collapsed py-2" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTopic">
                                <i class="bi bi-chat-left-text me-2"></i>Chủ đề
                            </button>
                        </h2>
                        <div id="collapseTopic" class="accordion-collapse collapse" data-bs-parent="#accordionMenu">
                            <div class="accordion-body p-2" style="max-height: 250px; overflow-y: auto;">
                                @foreach($topics as $topic)
                                <div class="form-check mb-1">
                                    <input class="form-check-input" type="checkbox" name="topic_id[]" value="{{ $topic->id }}" id="topic{{ $topic->id }}">
                                    <label class="form-check-label small" for="topic{{ $topic->id }}">
                                        {{ $topic->name }}
                                    </label>
                                </div>
                                @endforeach
                                <div class="d-grid mt-2">
                                    <button type="submit" name="createTopic" class="btn btn-sm btn-outline-primary">Thêm menu</button>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Page Accordion --}}
                    <div class="accordion-item card mb-2">
                        <h2 class="accordion-header" id="headingPage">
                            <button class="accordion-button collapsed py-2" type="button" data-bs-toggle="collapse" data-bs-target="#collapsePage">
                                <i class="bi bi-file-earmark-text me-2"></i>Trang đơn
                            </button>
                        </h2>
                        <div id="collapsePage" class="accordion-collapse collapse" data-bs-parent="#accordionMenu">
                            <div class="accordion-body p-2" style="max-height: 250px; overflow-y: auto;">
                                @foreach($pages as $page)
                                <div class="form-check mb-1">
                                    <input class="form-check-input" type="checkbox" name="page_id[]" value="{{ $page->id }}" id="page{{ $page->id }}">
                                    <label class="form-check-label small" for="page{{ $page->id }}">
                                        {{ $page->title }}
                                    </label>
                                </div>
                                @endforeach
                                <div class="d-grid mt-2">
                                    <button type="submit" name="createPage" class="btn btn-sm btn-outline-primary">Thêm menu</button>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Custom Link Accordion --}}
                    <div class="accordion-item card mb-2">
                        <h2 class="accordion-header" id="headingCustom">
                            <button class="accordion-button collapsed py-2" type="button" data-bs-toggle="collapse" data-bs-target="#collapseCustom">
                                <i class="bi bi-link-45deg me-2"></i>Tùy liên kết
                            </button>
                        </h2>
                        <div id="collapseCustom" class="accordion-collapse collapse" data-bs-parent="#accordionMenu">
                            <div class="accordion-body p-3">
                                <div class="mb-2">
                                    <label class="form-label small fw-bold">Tên menu</label>
                                    <input type="text" name="name" class="form-control form-control-sm" placeholder="Nhập tên">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label small fw-bold">Liên kết</label>
                                    <input type="text" name="link" class="form-control form-control-sm" placeholder="Nhập link">
                                </div>
                                <div class="d-grid">
                                    <button type="submit" name="createCustom" class="btn btn-sm btn-outline-primary">Thêm menu</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-9">
                <div class="card h-100">
                    <div class="card-header">
                        <h6 class="mb-0">Hướng dẫn sử dụng</h6>
                    </div>
                    <div class="card-body">
                        <div class="alert alert-info">
                            <h5><i class="bi bi-info-circle me-2"></i>Lưu ý khi tạo menu:</h5>
                            <ul class="mb-0">
                                <li>Chọn <strong>Vị trí Menu</strong> trước khi nhấn "Thêm menu".</li>
                                <li>Các menu mới tạo sẽ ở trạng thái <strong>Ẩn (Draft)</strong> mặc định. Bạn cần vào danh sách để bật hiển thị.</li>
                                <li>Có thể thêm nhiều mục cùng lúc từ Danh mục, Thương hiệu, Chủ đề hoặc Trang đơn.</li>
                                <li>Sau khi thêm, bạn có thể chỉnh sửa thứ tự và cấp cha/con trong trang cập nhật.</li>
                            </ul>
                        </div>
                        <div class="text-center py-5">
                            <i class="bi bi-list-ul display-1 text-muted opacity-25"></i>
                            <p class="text-muted mt-3">Sử dụng bảng điều khiển bên trái để bắt đầu thêm các mục menu.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection
