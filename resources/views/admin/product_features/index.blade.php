@extends('layouts.app')

@section('content')
<div class="container mx-auto p-6">
    <h1 class="text-2xl font-bold mb-4">Quản lý Featured / VIP</h1>

    @if(session('success'))
        <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">{{ session('success') }}</div>
    @endif

    <div class="bg-white rounded shadow overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-slate-50">
                <tr>
                    <th class="p-3 text-left">ID</th>
                    <th class="p-3 text-left">Ảnh</th>
                    <th class="p-3 text-left">Tên</th>
                    <th class="p-3 text-left">Featured</th>
                    <th class="p-3 text-left">VIP</th>
                    <th class="p-3"></th>
                </tr>
            </thead>
            <tbody>
                @foreach($products as $p)
                    <tr class="border-t">
                        <td class="p-3">{{ $p->id }}</td>
                        <td class="p-3"><img src="{{ asset('images/product/' . ($p->thumbnail ?? 'default.png')) }}" class="w-12 h-12 object-cover rounded" alt=""></td>
                        <td class="p-3">{{ $p->name }}</td>
                        <td class="p-3">
                            <form method="POST" action="{{ route('admin.product_features.update', $p->id) }}">
                                @csrf
                                <input type="hidden" name="is_featured" value="0">
                                <label class="inline-flex items-center gap-2">
                                    <input type="checkbox" name="is_featured" value="1" {{ $p->is_featured ? 'checked' : '' }} class="form-checkbox">
                                    <span class="text-xs">Hiện</span>
                                </label>
                                <button class="ml-3 px-2 py-1 text-xs bg-sky-600 text-white rounded">Lưu</button>
                            </form>
                        </td>
                        <td class="p-3">
                            <form method="POST" action="{{ route('admin.product_features.update', $p->id) }}">
                                @csrf
                                <input type="hidden" name="is_premium" value="0">
                                <label class="inline-flex items-center gap-2">
                                    <input type="checkbox" name="is_premium" value="1" {{ $p->is_premium ? 'checked' : '' }} class="form-checkbox">
                                    <span class="text-xs">VIP</span>
                                </label>
                                <button class="ml-3 px-2 py-1 text-xs bg-sky-600 text-white rounded">Lưu</button>
                            </form>
                        </td>
                        <td class="p-3 text-right"></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $products->links() }}
    </div>
</div>
@endsection
