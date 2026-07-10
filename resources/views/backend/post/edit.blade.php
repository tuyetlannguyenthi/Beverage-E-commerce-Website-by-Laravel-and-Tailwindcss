@extends('backend.layouts.app')

@section('title', 'Chỉnh Sửa Bài Viết')

@section('content')
<div class="main-content">
    <div class="page-header">
        <div class="row align-items-center">
            <div class="col">
                <h1 class="page-title">Chỉnh Sửa Bài Viết</h1>
                <p class="page-subtitle">{{ $post->title }}</p>
            </div>
            <div class="col-auto">
                <a href="{{ route('admin.post.index') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left me-2"></i>Quay lại
                </a>
            </div>
        </div>
    </div>

    <form action="{{ route('admin.post.update', $post->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="row">
            <div class="col-md-8">
                <div class="card mb-4">
                    <div class="card-header"><h5 class="mb-0"><i class="bi bi-file-earmark-text me-2"></i>Nội dung bài viết</h5></div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="title" class="form-label">Tiêu đề <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="title" name="title"
                                   value="{{ old('title', $post->title) }}" required>
                            @error('title')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                        </div>

                        <div class="mb-3">
                            <label for="slug" class="form-label">Slug</label>
                            <input type="text" class="form-control" id="slug" name="slug"
                                   value="{{ old('slug', $post->slug) }}">
                            <small class="text-muted">Cẩn thận khi thay đổi slug.</small>
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">Mô tả ngắn</label>
                            <textarea class="form-control" id="description" name="description" rows="3">{{ old('description', $post->description) }}</textarea>
                        </div>

                        <div class="mb-3">
                            <label for="content" class="form-label">Nội dung <span class="text-danger">*</span></label>
                            <textarea class="form-control" id="content" name="content" rows="10">{{ old('content', $post->content) }}</textarea>
                            @error('content')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header"><h5 class="mb-0"><i class="bi bi-image me-2"></i>Hình ảnh đại diện</h5></div>
                    <div class="card-body">
                        <input type="file" class="form-control" id="thumbnail" name="thumbnail" accept="image/*">
                        <small class="text-muted">Để trống nếu không muốn thay đổi.</small>
                        @error('thumbnail')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                        <div class="mt-3 text-center" id="imgPreview"
                             style="{{ $post->thumbnail ? '' : 'display:none;' }}">
                            @if($post->thumbnail)
                                <img src="{{ asset('images/post/' . $post->thumbnail) }}"
                                     alt="{{ $post->title }}" id="previewImg"
                                     class="img-thumbnail" style="max-width:100%;max-height:300px;object-fit:contain;">
                            @else
                                <img src="" alt="Preview" id="previewImg"
                                     class="img-thumbnail" style="max-width:100%;max-height:300px;object-fit:contain;">
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card mb-4">
                    <div class="card-body">
                        <h6 class="fw-bold mb-3">Cài đặt xuất bản</h6>
                        <div class="mb-3">
                            <label for="status" class="form-label">Trạng thái</label>
                            <select class="form-select" id="status" name="status">
                                <option value="1" {{ old('status', $post->status) == 1 ? 'selected' : '' }}>Xuất bản</option>
                                <option value="2" {{ old('status', $post->status) == 2 ? 'selected' : '' }}>Ẩn</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="topic_id" class="form-label">Chủ đề</label>
                            <select class="form-select" id="topic_id" name="topic_id">
                                <option value="">-- Chọn chủ đề --</option>
                                @foreach($topics as $topic)
                                    <option value="{{ $topic->id }}"
                                        {{ old('topic_id', $post->topic_id) == $topic->id ? 'selected' : '' }}>
                                        {{ $topic->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="type" class="form-label">Loại bài viết</label>
                            <select class="form-select" id="type" name="type">
                                @if(isset($types))
                                    @foreach($types as $type)
                                        <option value="{{ $type }}"
                                            {{ old('type', $post->type) == $type ? 'selected' : '' }}>{{ $type }}</option>
                                    @endforeach
                                @else
                                    <option value="post" {{ $post->type == 'post' ? 'selected' : '' }}>Bài viết</option>
                                    <option value="page" {{ $post->type == 'page' ? 'selected' : '' }}>Trang</option>
                                    <option value="news" {{ $post->type == 'news' ? 'selected' : '' }}>Tin tức</option>
                                @endif
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="sort_order" class="form-label">Thứ tự</label>
                            <input type="number" class="form-control" id="sort_order" name="sort_order"
                                   value="{{ old('sort_order', $post->sort_order) }}" min="0">
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-warning">
                                <i class="bi bi-save me-2"></i>Cập nhật
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script src="https://cdn.ckeditor.com/4.20.0/full/ckeditor.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    CKEDITOR.replace('content', {
        removePlugins: 'exportpdf',
        filebrowserUploadUrl: "{{ route('admin.upload.ckeditor') }}?_token={{ csrf_token() }}",
        filebrowserUploadMethod: 'form',
        height: 400,
    });

    const titleInput = document.getElementById('title');
    const slugInput = document.getElementById('slug');

    function removeVietnameseTones(str) {
        str = str.replace(/à|á|ạ|ả|ã|â|ầ|ấ|ậ|ẩ|ẫ|ă|ằ|ắ|ặ|ẳ|ẵ/g,"a");
        str = str.replace(/è|é|ẹ|ẻ|ẽ|ê|ề|ế|ệ|ể|ễ/g,"e");
        str = str.replace(/ì|í|ị|ỉ|ĩ/g,"i");
        str = str.replace(/ò|ó|ọ|ỏ|õ|ô|ồ|ố|ộ|ổ|ỗ|ơ|ờ|ớ|ợ|ở|ỡ/g,"o");
        str = str.replace(/ù|ú|ụ|ủ|ũ|ư|ừ|ứ|ự|ử|ữ/g,"u");
        str = str.replace(/ỳ|ý|ỵ|ỷ|ỹ/g,"y");
        str = str.replace(/đ/g,"d");
        str = str.replace(/Đ/g,"D");
        str = str.replace(/\u0300|\u0301|\u0303|\u0309|\u0323/g,"");
        str = str.trim();
        return str;
    }

    titleInput.addEventListener('input', function() {
        if (slugInput.value.trim() === '' || slugInput.dataset.auto === 'true') {
            slugInput.dataset.auto = 'true';
            slugInput.value = removeVietnameseTones(this.value).toLowerCase()
                .replace(/\s+/g, '-').replace(/[^\w\-]+/g, '')
                .replace(/\-\-+/g, '-').replace(/^-+/, '').replace(/-+$/, '');
        }
    });
    slugInput.addEventListener('input', function() { this.dataset.auto = 'false'; });

    document.getElementById('thumbnail').addEventListener('change', function() {
        if (this.files && this.files[0]) {
            const reader = new FileReader();
            const preview = document.getElementById('imgPreview');
            reader.onload = e => {
                document.getElementById('previewImg').src = e.target.result;
                preview.style.display = 'block';
            };
            reader.readAsDataURL(this.files[0]);
        }
    });
});
</script>
@endpush
