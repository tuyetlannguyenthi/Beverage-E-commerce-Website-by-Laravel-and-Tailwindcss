<x-layout-site>
    <div class="min-h-screen bg-gray-50 py-10">
        <div class="container mx-auto max-w-3xl px-4">
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="px-6 py-4 border-b">
                    <h1 class="text-2xl font-bold text-gray-900">Hồ sơ cá nhân</h1>
                    <p class="text-gray-600 text-sm">Xem và cập nhật thông tin tài khoản của bạn</p>
                </div>

                @if(session('success'))
                    <div class="m-6 p-4 rounded-lg bg-green-50 text-green-700 border border-green-200">
                        {{ session('success') }}
                    </div>
                @endif
                @if($errors->any())
                    <div class="m-6 p-4 rounded-lg bg-red-50 text-red-700 border border-red-200">
                        <ul class="list-disc list-inside">
                            @foreach($errors->all() as $e)
                                <li>{{ $e }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('site.profile.update') }}" class="p-6 space-y-5" id="profileForm">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm text-gray-700 mb-1">Tên đăng nhập</label>
                            <input name="username" value="{{ old('username', $user->username) }}" class="w-full border rounded-lg px-3 py-2 focus:ring-black focus:border-black" disabled />
                        </div>
                        <div>
                            <label class="block text-sm text-gray-700 mb-1">Email</label>
                            <input type="email" name="email" value="{{ old('email', $user->email) }}" class="w-full border rounded-lg px-3 py-2 focus:ring-black focus:border-black" disabled />
                        </div>
                        <div>
                            <label class="block text-sm text-gray-700 mb-1">Họ tên</label>
                            <input name="fullname" value="{{ old('fullname', $user->fullname) }}" class="w-full border rounded-lg px-3 py-2 focus:ring-black focus:border-black" disabled />
                        </div>
                        <div>
                            <label class="block text-sm text-gray-700 mb-1">Điện thoại</label>
                            <input name="phone" value="{{ old('phone', $user->phone) }}" class="w-full border rounded-lg px-3 py-2 focus:ring-black focus:border-black" disabled />
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm text-gray-700 mb-1">Địa chỉ</label>
                            <input name="address" value="{{ old('address', $user->address) }}" class="w-full border rounded-lg px-3 py-2 focus:ring-black focus:border-black" disabled />
                        </div>
                    </div>

                    <div class="border-t pt-4">
                        <h2 class="text-sm font-semibold text-gray-900 mb-2">Đổi mật khẩu (tuỳ chọn)</h2>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <input type="password" name="password" placeholder="Mật khẩu mới" class="w-full border rounded-lg px-3 py-2 focus:ring-black focus:border-black" disabled />
                            <input type="password" name="password_confirmation" placeholder="Nhập lại mật khẩu" class="w-full border rounded-lg px-3 py-2 focus:ring-black focus:border-black" disabled />
                        </div>
                    </div>

                    <div class="flex items-center justify-end gap-3 pt-2">
                        <button type="button" id="editBtn" class="px-4 py-2 rounded-lg border text-gray-800 hover:bg-gray-50">Chỉnh sửa</button>
                        <button type="submit" id="saveBtn" class="px-4 py-2 rounded-lg bg-black text-white hover:bg-gray-800 hidden">Lưu thay đổi</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        const editBtn = document.getElementById('editBtn');
        const saveBtn = document.getElementById('saveBtn');
        const form = document.getElementById('profileForm');
        editBtn.addEventListener('click', () => {
            form.querySelectorAll('input').forEach(i => {
                if (i.name !== '_token') i.disabled = false;
            });
            editBtn.classList.add('hidden');
            saveBtn.classList.remove('hidden');
        });
    </script>
</x-layout-site>
