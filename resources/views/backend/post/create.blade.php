<x-layout-admin>
    <x-slot:title>
        Thêm mới Bài Viết
    </x-slot>

    <div>
        <form action="{{ route('admin.post.store') }}" method="post" enctype="multipart/form-data">
            @csrf
            <div class="flex justify-between items-start mb-3 p-3 gap-5 rounded-md border">
                <h3 class="text-xl font-bold text-gray-900">Quản Lí Bài Viết</h3>
                <div class="flex gap-3">
                    <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">
                        Lưu
                    </button>
                    <a href="{{ route('admin.post.index') }}" class="bg-gray-600 text-white px-4 py-2 rounded hover:bg-gray-700">
                        Quay lại
                    </a>
                </div>
            </div>

            <div class="grid grid-cols-3 gap-5">
                <!-- Cột trái -->
                <div class="col-span-2 bg-white p-4 rounded-md shadow">
                    <!-- Tiêu đề -->
                    <div class="mb-4">
                        <label for="title" class="block text-base font-medium text-gray-600">
                            Tiêu đề <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="title" name="title" value="{{ old('title') }}"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-base">
                        @error('title')
                            <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Slug -->
                    <div class="mb-4">
                        <label for="slug" class="block text-base font-medium text-gray-600">
                            Slug <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="slug" name="slug" value="{{ old('slug') }}"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-base">
                        @error('slug')
                            <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Nội dung -->
                    <div class="mb-4">
                        <label for="content" class="block text-base font-medium text-gray-600">
                            Nội Dung <span class="text-red-500">*</span>
                        </label>
                        <textarea id="content" name="content" rows="6"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-base">{{ old('content') }}</textarea>
                        @error('content')
                            <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Mô tả -->
                    <div class="mb-4">
                        <label for="description" class="block text-base font-medium text-gray-600">
                            Mô tả
                        </label>
                        <textarea id="description" name="description" rows="4"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-base">{{ old('description') }}</textarea>
                    </div>

                    <!-- Hình ảnh -->
                    <div class="mb-4">
                        <label for="thumbnail" class="block text-base font-medium text-gray-600">
                            Hình ảnh <span class="text-red-500">*</span>
                        </label>
                        <input type="file" id="thumbnail" name="thumbnail"
                            class="mt-1 block w-full text-base text-gray-500
                            file:mr-4 file:py-2 file:px-4
                            file:rounded-md file:border-0
                            file:text-sm file:font-semibold
                            file:bg-indigo-50 file:text-indigo-700
                            hover:file:bg-indigo-100">
                        @error('thumbnail')
                            <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Cột phải -->
                <div class="bg-white p-4 rounded-md shadow space-y-4">
                    <!-- Loại -->
                    <div>
                        <label for="type" class="block text-base font-medium text-gray-600">
                            Loại <span class="text-red-500">*</span>
                        </label>
                        <select id="type" name="type"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-base">
                            @foreach($types as $type)
                                <option value="{{ $type }}">{{ $type }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Chủ đề -->
                    <div>
                        <label for="topic_id" class="block text-base font-medium text-gray-600">
                            Chủ đề <span class="text-red-500">*</span>
                        </label>
                        <select id="topic_id" name="topic_id"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-base">
                            @foreach($topics as $topic)
                                <option value="{{ $topic->id }}">{{ $topic->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Sắp xếp -->
                    <div>
                        <label for="sort_order" class="block text-base font-medium text-gray-600">
                            Sắp xếp <span class="text-red-500">*</span>
                        </label>
                        <select id="sort_order" name="sort_order"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-base">
                            @foreach($posts as $post)
                                <option value="{{ $post->id }}">Sau: {{ $post->title }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Trạng thái -->
                    <div>
                        <label for="status" class="block text-base font-medium text-gray-600">
                            Trạng thái
                        </label>
                        <select id="status" name="status"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-base">
                            <option value="2">Chưa xuất bản</option>
                            <option value="1">Xuất bản</option>
                        </select>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <!-- CKEditor -->
    <script src="https://cdn.ckeditor.com/4.20.0/full/ckeditor.js"></script>
<script>
    CKEDITOR.replace('content', {
        removePlugins: 'exportpdf', // Vô hiệu hóa Export PDF
        filebrowserUploadUrl: "{{ route('admin.upload.ckeditor') }}?_token={{ csrf_token() }}", // URL upload Laravel
        filebrowserUploadMethod: 'form', // Phương thức POST
        height: 400, // Chiều cao editor
        toolbarGroups: [
            { name: 'clipboard', groups: [ 'clipboard', 'undo' ] },
            { name: 'basicstyles', groups: [ 'basicstyles', 'cleanup' ] },
            { name: 'paragraph', groups: [ 'list', 'indent', 'blocks', 'align' ] },
            { name: 'links' },
            { name: 'insert' },
            { name: 'styles' },
            { name: 'colors' },
            { name: 'tools' },
            { name: 'document', groups: [ 'mode', 'document', 'doctools' ] }
        ],
        removeButtons: 'Subscript,Superscript,Anchor,Styles,SpecialChar', // Tùy chọn loại bỏ thêm nút không cần
        extraPlugins: 'uploadimage', // Kích hoạt plugin upload hình (nếu cần)
        imageUploadUrl: "{{ route('admin.upload.ckeditor') }}?_token={{ csrf_token() }}" // đảm bảo upload image
    });
</script>

</x-layout-admin>
