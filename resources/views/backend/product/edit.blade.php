@extends('backend.layouts.app')

@section('title', 'Chỉnh sửa Sản phẩm')

@section('content')
<div class="main-content">
    <div class="page-header">
        <div class="row align-items-center">
            <div class="col">
                <h1 class="page-title">Chỉnh sửa Sản phẩm</h1>
            </div>
            <div class="col-auto">
                <a href="{{ route('admin.product.index') }}" class="btn btn-secondary">Quay lại</a>
            </div>
        </div>
    </div>

    <form action="{{ route('admin.product.update', ['product' => $product->id]) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="row g-4">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label" for="name">Tên sản phẩm</label>
                            <input class="form-control" type="text" id="name" name="name" value="{{ old('name', $product->name) }}">
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="slug">Slug</label>
                            <input class="form-control" type="text" id="slug" name="slug" value="{{ old('slug', $product->slug) }}">
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="description">Mô tả ngắn</label>
                            <textarea class="form-control" id="description" name="description" rows="4">{{ old('description', $product->description) }}</textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="content">Nội dung chi tiết</label>
                            <textarea class="form-control" id="content" name="content" rows="6">{{ old('content', $product->content) }}</textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="thumbnail">Hình ảnh chính</label>
                            <input class="form-control" type="file" id="thumbnail" name="thumbnail">
                            @if($product->thumbnail)
                                <div class="mt-2">
                                    <img src="{{ asset('images/product/' . $product->thumbnail) }}" alt="Thumbnail" class="img-thumbnail" style="width: 160px; height: 160px; object-fit: cover;">
                                </div>
                            @endif
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Hình ảnh bổ sung</label>
                            <input class="form-control" type="file" id="additional_images" name="additional_images[]" multiple>
                            @if(isset($images) && $images->count())
                                <div class="row g-2 mt-2">
                                    @foreach($images as $img)
                                    <div class="col-4 col-md-3">
                                        <div class="position-relative">
                                            <img src="{{ asset('images/product/' . $img->image) }}" class="img-thumbnail" style="width: 100%; height: 96px; object-fit: cover;">
                                            <button type="button" class="btn btn-sm btn-danger delete-additional-image position-absolute top-0 end-0 m-1" data-url="{{ route('admin.product.image.delete', ['imageId' => $img->id]) }}" title="Xóa ảnh"><i class="bi bi-x"></i></button>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card">
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label" for="category_id">Danh mục</label>
                            <select class="form-select" id="category_id" name="category_id">
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ $product->category_id == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="brand_id">Thương hiệu</label>
                            <select class="form-select" id="brand_id" name="brand_id">
                                @foreach($brands as $brand)
                                    <option value="{{ $brand->id }}" {{ $product->brand_id == $brand->id ? 'selected' : '' }}>{{ $brand->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="price_buy">Giá nhập</label>
                            <input class="form-control" type="number" id="price_buy" name="price_buy" value="{{ old('price_buy', $product->price_buy) }}">
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="price_sale">Giá bán</label>
                            <input class="form-control" type="number" id="price_sale" name="price_sale" value="{{ old('price_sale', $product->price_sale) }}">
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="qty">Số lượng</label>
                            <input class="form-control" type="number" id="qty" name="qty" value="{{ old('qty', $product->qty) }}">
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="status">Trạng thái</label>
                            <select class="form-select" id="status" name="status">
                                <option value="1" {{ $product->status == 1 ? 'selected' : '' }}>Hoạt động</option>
                                <option value="2" {{ $product->status == 2 ? 'selected' : '' }}>Ẩn</option>
                            </select>
                        </div>
                        <div class="d-grid">
                            <button class="btn btn-primary" type="submit">Lưu thay đổi</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script src="https://cdn.ckeditor.com/4.25.1-lts/standard/ckeditor.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const csrfToken = '{{ csrf_token() }}';
    document.querySelectorAll('.delete-additional-image').forEach(function(btn){
        btn.addEventListener('click', async function(){
            if(!confirm('Xóa ảnh này?')) return;
            const url = this.dataset.url;
            try {
                const res = await fetch(url, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'X-Requested-With': 'XMLHttpRequest',
                        'Content-Type': 'application/x-www-form-urlencoded'
                    },
                    body: new URLSearchParams({ _method: 'DELETE' })
                });
                if(res.ok){
                    // remove image tile or reload
                    const tile = this.closest('.col-4, .col-md-3');
                    if (tile) tile.remove();
                } else {
                    alert('Xóa ảnh thất bại');
                }
            } catch (e) {
                alert('Có lỗi khi xóa ảnh');
            }
        });
    });
    if (window.CKEDITOR) {
        const uploadUrl = '{{ route('admin.upload.ckeditor') }}?&_token={{ csrf_token() }}';
        
        // CKEditor cho mô tả ngắn (description)
        CKEDITOR.replace('description', {
            height: 150,
            filebrowserUploadUrl: uploadUrl,
            filebrowserUploadMethod: 'form',
            toolbar: [
                { name: 'basicstyles', items: ['Bold', 'Italic', 'Underline', 'Strike'] },
                { name: 'paragraph', items: ['NumberedList', 'BulletedList', '-', 'Outdent', 'Indent'] },
                { name: 'links', items: ['Link', 'Unlink'] },
                { name: 'insert', items: ['Image'] },
                { name: 'tools', items: ['Maximize'] }
            ],
            removeButtons: 'Save,NewPage,Preview,Print,Templates,Cut,Copy,Paste,PasteText,PasteFromWord,Find,Replace,SelectAll,Scayt,Form,Checkbox,Radio,TextField,Textarea,Select,Button,ImageButton,HiddenField,About,ShowBlocks,Language,Flash,Smiley,PageBreak,Iframe,Styles,Format,Font,FontSize,TextColor,BGColor,JustifyLeft,JustifyCenter,JustifyRight,JustifyBlock,BidiLtr,BidiRtl,CreateDiv,Blockquote,Table,HorizontalRule,SpecialChar,RemoveFormat,Source'
        });
        
        // CKEditor cho nội dung chi tiết (content)
        CKEDITOR.replace('content', {
            height: 260,
            filebrowserUploadUrl: uploadUrl,
            filebrowserUploadMethod: 'form',
            toolbar: [
                { name: 'document', items: ['Source', '-', 'Save', 'NewPage', 'Preview', 'Print', '-', 'Templates'] },
                { name: 'clipboard', items: ['Cut', 'Copy', 'Paste', 'PasteText', 'PasteFromWord', '-', 'Undo', 'Redo'] },
                { name: 'editing', items: ['Find', 'Replace', '-', 'SelectAll', '-', 'SpellChecker', 'Scayt'] },
                '/',
                { name: 'basicstyles', items: ['Bold', 'Italic', 'Underline', 'Strike', 'Subscript', 'Superscript', '-', 'RemoveFormat'] },
                { name: 'paragraph', items: ['NumberedList', 'BulletedList', '-', 'Outdent', 'Indent', '-', 'Blockquote', 'CreateDiv', '-', 'JustifyLeft', 'JustifyCenter', 'JustifyRight', 'JustifyBlock', '-', 'BidiLtr', 'BidiRtl'] },
                { name: 'links', items: ['Link', 'Unlink', 'Anchor'] },
                { name: 'insert', items: ['Image', 'Flash', 'Table', 'HorizontalRule', 'Smiley', 'SpecialChar', 'PageBreak', 'Iframe'] },
                '/',
                { name: 'styles', items: ['Styles', 'Format', 'Font', 'FontSize'] },
                { name: 'colors', items: ['TextColor', 'BGColor'] },
                { name: 'tools', items: ['Maximize', 'ShowBlocks', '-', 'About'] }
            ]
        });
    }
});
</script>
@endpush
