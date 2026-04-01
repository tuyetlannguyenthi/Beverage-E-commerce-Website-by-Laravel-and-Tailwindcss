@extends('backend.layouts.app')

@section('title', 'Thùng rác Đơn Hàng')

@section('content')
<div class="main-content">
    <div class="page-header d-flex justify-content-between align-items-center">
        <h1 class="page-title">Thùng rác Đơn Hàng</h1>
        <a href="{{ route('admin.order.index') }}" class="btn btn-outline-secondary">Về danh sách</a>
    </div>

    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th width="60">#</th>
                            <th>Tên khách</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Địa chỉ</th>
                            <th width="160">Thao tác</th>
                            <th width="80">ID</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($orders as $order)
                        <tr>
                            <td><input type="checkbox"></td>
                            <td>{{ $order->name }}</td>
                            <td>{{ $order->email }}</td>
                            <td>{{ $order->phone }}</td>
                            <td>{{ $order->address }}</td>
                            <td>
                                <!-- Khôi phục -->
                                <a href="{{ route('admin.order.restore', ['order' => $order->id]) }}" class="btn btn-outline-primary btn-sm" title="Khôi phục">
                                    <i class="bi bi-arrow-counterclockwise"></i>
                                </a>

                                <!-- Xóa vĩnh viễn -->
                                <form action="{{ route('admin.order.destroy', ['order' => $order->id]) }}" method="POST" style="display:inline-block;" onsubmit="return confirm('Xóa vĩnh viễn đơn hàng #{{ $order->id }}?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-sm" title="Xóa vĩnh viễn">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                            <td>{{ $order->id }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        @if($orders->hasPages())
        <div class="card-footer">
            {{ $orders->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
