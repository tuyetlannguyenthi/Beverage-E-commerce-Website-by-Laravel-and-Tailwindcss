@extends('backend.layouts.app')

@section('title', 'Chi tiết Voucher')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Chi tiết Voucher: {{ $voucher->name }}</h3>
                    <div class="float-end">
                        <a href="{{ route('admin.voucher.edit', $voucher) }}" class="btn btn-warning">
                            <i class="bi bi-pencil"></i> Chỉnh sửa
                        </a>
                        <a href="{{ route('admin.voucher.index') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-left"></i> Quay lại
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Voucher Info -->
                    <div class="row">
                        <div class="col-md-8">
                            <div class="card">
                                <div class="card-header">
                                    <h5>Thông tin Voucher</h5>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <p><strong>Mã voucher:</strong> <span class="badge bg-secondary">{{ $voucher->code }}</span></p>
                                            <p><strong>Tên:</strong> {{ $voucher->name }}</p>
                                            <p><strong>Mô tả:</strong> {{ $voucher->description ?: 'Không có' }}</p>
                                            <p><strong>Loại:</strong>
                                                @switch($voucher->type)
                                                    @case('fixed')
                                                        <span class="badge bg-success">Giảm {{ number_format($voucher->value) }}đ</span>
                                                        @break
                                                    @case('percent')
                                                        <span class="badge bg-info">Giảm {{ $voucher->value }}%</span>
                                                        @break
                                                    @case('free_shipping')
                                                        <span class="badge bg-warning">Miễn phí vận chuyển</span>
                                                        @break
                                                    @case('gift')
                                                        <span class="badge bg-danger">Quà tặng</span>
                                                        @break
                                                @endswitch
                                            </p>
                                            <p><strong>Giá trị:</strong>
                                                @if($voucher->type === 'fixed' || $voucher->type === 'percent')
                                                    {{ $voucher->type === 'percent' ? $voucher->value . '%' : number_format($voucher->value) . 'đ' }}
                                                @else
                                                    -
                                                @endif
                                            </p>
                                        </div>
                                        <div class="col-md-6">
                                            <p><strong>Đối tượng:</strong>
                                                @switch($voucher->customer_type)
                                                    @case('all')
                                                        Tất cả khách hàng
                                                        @break
                                                    @case('new')
                                                        Khách hàng mới
                                                        @break
                                                    @case('dormant')
                                                        Khách hàng không hoạt động
                                                        @break
                                                    @case('vip')
                                                        Khách hàng VIP
                                                        @break
                                                @endswitch
                                            </p>
                                            <p><strong>Đơn hàng tối thiểu:</strong> {{ $voucher->min_order_amount ? number_format($voucher->min_order_amount) . 'đ' : 'Không giới hạn' }}</p>
                                            <p><strong>Số lượng còn lại:</strong> {{ $voucher->remaining_quantity ?: 'Không giới hạn' }}</p>
                                            <p><strong>Giới hạn mỗi khách:</strong> {{ $voucher->per_user_limit ?: 'Không giới hạn' }}</p>
                                            <p><strong>Hết hạn:</strong> {{ $voucher->expires_at ? \Carbon\Carbon::parse($voucher->expires_at)->format('d/m/Y H:i') : 'Không giới hạn' }}</p>
                                            <p><strong>Trạng thái:</strong>
                                                @if($voucher->status && $voucher->expires_at > now())
                                                    <span class="badge bg-success">Hoạt động</span>
                                                @elseif(!$voucher->status)
                                                    <span class="badge bg-secondary">Không hoạt động</span>
                                                @else
                                                    <span class="badge bg-danger">Hết hạn</span>
                                                @endif
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card">
                                <div class="card-header">
                                    <h5>Thống kê sử dụng</h5>
                                </div>
                                <div class="card-body">
                                    <div class="text-center">
                                        <h3 class="text-primary">{{ number_format($usageStats['total_redemptions']) }}</h3>
                                        <p class="text-muted">Tổng lần sử dụng</p>
                                    </div>
                                    <hr>
                                    <div class="text-center">
                                        <h4 class="text-success">{{ number_format($usageStats['total_discount']) }}đ</h4>
                                        <p class="text-muted">Tổng giảm giá</p>
                                    </div>
                                    <hr>
                                    <div class="text-center">
                                        <h4 class="text-info">{{ $usageStats['unique_users'] }}</h4>
                                        <p class="text-muted">Khách hàng sử dụng</p>
                                    </div>
                                    <hr>
                                    <div class="text-center">
                                        <h4 class="text-warning">{{ $usageStats['conversion_rate'] }}%</h4>
                                        <p class="text-muted">Tỷ lệ chuyển đổi</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Send Email Form -->
                            <div class="card mt-3">
                                <div class="card-header">
                                    <h5>Gửi Voucher qua Email</h5>
                                </div>
                                <div class="card-body">
                                    <form action="{{ route('admin.voucher.send', $voucher) }}" method="POST">
                                        @csrf
                                        <div class="mb-3">
                                            <label for="customer_type" class="form-label">Gửi đến</label>
                                            <select class="form-select" id="customer_type" name="customer_type" required>
                                                <option value="new">Khách hàng mới</option>
                                                <option value="dormant">Khách hàng không hoạt động</option>
                                                <option value="vip">Khách hàng VIP</option>
                                            </select>
                                        </div>
                                        <div class="mb-3">
                                            <label for="subject" class="form-label">Tiêu đề email</label>
                                            <input type="text" class="form-control" id="subject" name="subject"
                                                   value="Khuyến mãi đặc biệt từ {{ config('app.name') }}" required>
                                        </div>
                                        <div class="mb-3">
                                            <label for="message" class="form-label">Nội dung email</label>
                                            <textarea class="form-control" id="message" name="message" rows="3" required>
Chào bạn,

Chúng tôi có chương trình khuyến mãi đặc biệt dành cho bạn!
Sử dụng mã voucher: {{ $voucher->code }}
{{ $voucher->description }}

Trân trọng,
{{ config('app.name') }}
                                            </textarea>
                                        </div>
                                        <button type="submit" class="btn btn-primary w-100">
                                            <i class="bi bi-envelope"></i> Gửi Email
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Redemption History -->
                    <div class="card mt-4">
                        <div class="card-header">
                            <h5>Lịch sử sử dụng Voucher</h5>
                        </div>
                        <div class="card-body">
                            @if($redemptions->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>Thời gian</th>
                                            <th>Khách hàng</th>
                                            <th>Email</th>
                                            <th>Mã đơn hàng</th>
                                            <th>Giảm giá</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($redemptions as $redemption)
                                        <tr>
                                            <td>{{ \Carbon\Carbon::parse($redemption->created_at)->format('d/m/Y H:i') }}</td>
                                            <td>{{ $redemption->user->name ?? 'N/A' }}</td>
                                            <td>{{ $redemption->user->email ?? 'N/A' }}</td>
                                            <td>
                                                @if($redemption->order)
                                                <a href="{{ route('admin.order.show', $redemption->order) }}" target="_blank">
                                                    #{{ $redemption->order->id }}
                                                </a>
                                                @else
                                                    N/A
                                                @endif
                                            </td>
                                            <td>{{ number_format($redemption->discount_amount) }}đ</td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <!-- Pagination -->
                            @if($redemptions->hasPages())
                            <div class="d-flex justify-content-center mt-3">
                                {{ $redemptions->links() }}
                            </div>
                            @endif
                            @else
                            <div class="text-center text-muted">
                                <p>Chưa có ai sử dụng voucher này</p>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection