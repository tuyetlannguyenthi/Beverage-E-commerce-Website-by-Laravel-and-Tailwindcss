@extends('backend.layouts.app')

@section('title', 'Chi tiết Đơn Hàng')

@section('content')
<div class="main-content">
    <div class="page-header d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="page-title text-2xl font-bold text-gray-800">Chi tiết Đơn hàng #{{ $orders->id }}</h1>
            <p class="page-subtitle text-gray-600 mt-1">Thông tin khách hàng và tình trạng đơn hàng</p>
        </div>
        <div class="d-flex gap-3">
            @if($orders->status != 3)
                <a href="{{ route('admin.order.edit', ['order' => $orders->id]) }}" class="btn btn-primary px-4 py-2 rounded-lg shadow-sm hover:shadow-md transition-all duration-200">
                   <i class="bi bi-pencil me-2"></i>Cập nhật
                </a>
            @else
                <span class="btn btn-secondary px-4 py-2 rounded-lg cursor-not-allowed opacity-75" title="Đơn hàng đã giao, không thể chỉnh sửa">
                    <i class="fa-solid fa-lock me-2"></i>Đã hoàn thành
                </span>
            @endif
            <a href="{{ route('admin.order.index') }}" class="btn btn-outline-secondary px-4 py-2 rounded-lg hover:bg-gray-100 transition-colors duration-200">
                <i class="bi bi-arrow-left me-2"></i>Quay lại
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Thông tin đơn hàng -->
        <div class="card shadow-sm border-0 rounded-xl">
            <div class="card-header bg-gradient-to-r from-blue-50 to-indigo-50 border-0 rounded-t-xl py-4">
                <h5 class="card-title mb-0 text-blue-800 font-semibold">
                    <i class="bi bi-receipt me-2"></i>Thông tin đơn hàng
                </h5>
            </div>
            <div class="card-body p-4">
                <div class="space-y-4">
                    <div class="flex justify-between items-center py-2 border-b border-gray-100">
                        <span class="font-medium text-gray-700">Mã đơn hàng:</span>
                        <span class="font-bold text-blue-600 text-lg">#{{ $orders->id }}</span>
                    </div>
                    <div class="flex justify-between items-center py-2 border-b border-gray-100">
                        <span class="font-medium text-gray-700">Ngày đặt:</span>
                        <span class="text-gray-600">{{ \Carbon\Carbon::parse($orders->created_at)->format('d/m/Y H:i') }}</span>
                    </div>
                    <div class="flex justify-between items-center py-2 border-b border-gray-100">
                        <span class="font-medium text-gray-700">Trạng thái:</span>
                        <div class="flex items-center">
                            @if($orders->status == 1)
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-yellow-100 text-yellow-800 border border-yellow-200">
                                    <i class="fa-solid fa-clock mr-2"></i>Đang xác nhận
                                </span>
                            @elseif($orders->status == 2)
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-800 border border-blue-200">
                                    <i class="fa-solid fa-truck mr-2"></i>Đang giao
                                </span>
                            @elseif($orders->status == 3)
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800 border border-green-200">
                                    <i class="fa-solid fa-check-circle mr-2"></i>Đã giao
                                </span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Thông tin khách hàng -->
        <div class="card shadow-sm border-0 rounded-xl">
            <div class="card-header bg-gradient-to-r from-green-50 to-emerald-50 border-0 rounded-t-xl py-4">
                <h5 class="card-title mb-0 text-green-800 font-semibold">
                    <i class="bi bi-person me-2"></i>Thông tin khách hàng
                </h5>
            </div>
            <div class="card-body p-4">
                <div class="space-y-4">
                    <div class="flex justify-between items-center py-2 border-b border-gray-100">
                        <span class="font-medium text-gray-700">Tên khách hàng:</span>
                        <span class="font-semibold text-gray-900">{{ $orders->name }}</span>
                    </div>
                    <div class="flex justify-between items-center py-2 border-b border-gray-100">
                        <span class="font-medium text-gray-700">Email:</span>
                        <span class="text-blue-600">{{ $orders->email }}</span>
                    </div>
                    <div class="flex justify-between items-center py-2 border-b border-gray-100">
                        <span class="font-medium text-gray-700">Số điện thoại:</span>
                        <span class="text-gray-600">{{ $orders->phone }}</span>
                    </div>
                    <div class="flex justify-between items-start py-2">
                        <span class="font-medium text-gray-700">Địa chỉ giao hàng:</span>
                        <span class="text-gray-600 text-right max-w-xs">{{ $orders->address }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Chi tiết sản phẩm -->
    @if(isset($orders->details) && count($orders->details) > 0)
    <div class="card shadow-sm border-0 rounded-xl mt-6">
        <div class="card-header bg-gradient-to-r from-purple-50 to-pink-50 border-0 rounded-t-xl py-4">
            <h5 class="card-title mb-0 text-purple-800 font-semibold">
                <i class="bi bi-box me-2"></i>Chi tiết sản phẩm
            </h5>
        </div>
        <div class="card-body p-4">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Sản phẩm</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Dung tích</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Số lượng</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Đơn giá</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Thành tiền</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($orders->details as $detail)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 h-10 w-10">
                                        <img class="h-10 w-10 rounded-lg object-cover" src="{{ asset('images/product/' . ($detail->product->thumbnail ?? '20240127053617.png')) }}" alt="{{ $detail->product->name ?? 'SP#'.$detail->product_id }}">
                                    </div>
                                    <div class="ml-4">
                                        <div class="text-sm font-medium text-gray-900">{{ $detail->product->name ?? ('SP#'.$detail->product_id) }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">
                                {{ $detail->variant ?? 'N/A' }}
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">{{ $detail->qty }}</td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">{{ number_format($detail->price) }} đ</td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm font-semibold text-gray-900">{{ number_format($detail->price * $detail->qty) }} đ</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection
