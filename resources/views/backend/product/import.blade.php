@extends('backend.layouts.app')

@section('title', 'Import Sản Phẩm')

@section('content')
<div class="main-content">
    <div class="page-header d-flex justify-content-between align-items-center">
        <div>
            <h1 class="page-title">Import Sản Phẩm</h1>
            <p class="page-subtitle">Tải file CSV để thêm nhanh sản phẩm. Bạn có thể export mẫu trước để tham khảo cột.</p>
        </div>
        <div>
            <a href="{{ route('admin.product.export.sample') }}" class="btn btn-outline-secondary">
                <i class="bi bi-file-earmark-arrow-down me-2"></i>Tải mẫu CSV
            </a>
            <a href="{{ route('admin.product.index') }}" class="btn btn-light">Quay lại</a>
        </div>
    </div>

    <!-- Hướng dẫn Import -->
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="mb-0"><i class="bi bi-info-circle me-2"></i>Hướng dẫn Import</h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <h6 class="text-primary">📋 Các cột bắt buộc:</h6>
                    <ul class="list-unstyled">
                        <li><strong>name</strong> - Tên sản phẩm (bắt buộc)</li>
                        <li><strong>category</strong> - Danh mục (tự động tạo nếu chưa có)</li>
                        <li><strong>brand</strong> - Thương hiệu (tự động tạo nếu chưa có)</li>
                        <li><strong>price_buy</strong> - Giá nhập (số)</li>
                        <li><strong>price_sale</strong> - Giá bán (số)</li>
                        <li><strong>qty</strong> - Số lượng (số)</li>
                    </ul>
                </div>
                <div class="col-md-6">
                    <h6 class="text-success">📝 Các cột tùy chọn:</h6>
                    <ul class="list-unstyled">
                        <li><strong>slug</strong> - URL friendly (tự động tạo từ tên nếu để trống)</li>
                        <li><strong>status</strong> - Trạng thái (1=Hoạt động, 2=Ẩn hoặc "Hoạt động"/"Ẩn")</li>
                        <li><strong>description</strong> - Mô tả ngắn (có thể chứa HTML)</li>
                        <li><strong>content</strong> - Nội dung chi tiết (có thể chứa HTML)</li>
                        <li><strong>thumbnail</strong> - URL hình ảnh (tự động tải về)</li>
                    </ul>
                </div>
            </div>
            
            <div class="alert alert-info mt-3">
                <h6><i class="bi bi-lightbulb me-2"></i>Lưu ý quan trọng:</h6>
                <ul class="mb-0">
                    <li>File CSV phải có header (dòng đầu tiên chứa tên cột)</li>
                    <li>Hỗ trợ cả tên cột tiếng Anh và tiếng Việt</li>
                    <li>Danh mục và thương hiệu sẽ được tạo tự động nếu chưa tồn tại</li>
                    <li>Hình ảnh từ URL sẽ được tải về và lưu vào thư mục local</li>
                    <li>Trạng thái có thể là số (1/2) hoặc text ("Hoạt động"/"Ẩn")</li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Form Import -->
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0"><i class="bi bi-upload me-2"></i>Upload File CSV</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.product.import.csv') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row g-3">
                    <div class="col-md-8">
                        <label for="file" class="form-label">Chọn file CSV</label>
                        <input type="file" name="file" id="file" accept=".csv,text/csv" class="form-control" required>
                        <div class="form-text">
                            <i class="bi bi-file-earmark-text me-1"></i>
                            Chỉ hỗ trợ file CSV. Kích thước tối đa: 10MB
                        </div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">&nbsp;</label>
                        <div class="d-grid">
                            <button class="btn btn-primary" type="submit">
                                <i class="bi bi-upload me-2"></i>Import Sản Phẩm
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Ví dụ mẫu -->
    <div class="card mt-4">
        <div class="card-header">
            <h5 class="mb-0"><i class="bi bi-table me-2"></i>Ví dụ cấu trúc file CSV</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-sm table-bordered">
                    <thead class="table-light">
                        <tr>
                            <th>name</th>
                            <th>category</th>
                            <th>brand</th>
                            <th>price_buy</th>
                            <th>price_sale</th>
                            <th>qty</th>
                            <th>status</th>
                            <th>description</th>
                            <th>thumbnail</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Nước hoa Jomalone</td>
                            <td>Nước hoa</td>
                            <td>JomaLone</td>
                            <td>350000</td>
                            <td>270000</td>
                            <td>55</td>
                            <td>Hoạt động</td>
                            <td>Nước hoa cao cấp</td>
                            <td>https://example.com/image.jpg</td>
                        </tr>
                        <tr>
                            <td>Nước hoa Polo Ralph</td>
                            <td>Nước hoa</td>
                            <td>Polo Ralph</td>
                            <td>280000</td>
                            <td>200000</td>
                            <td>38</td>
                            <td>1</td>
                            <td>Nước hoa nam</td>
                            <td></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection



