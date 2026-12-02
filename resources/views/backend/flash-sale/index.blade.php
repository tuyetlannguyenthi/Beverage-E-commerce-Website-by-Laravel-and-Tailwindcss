@extends('backend.layouts.app')

@section('content')
<h1>Quản lý Flash Sale</h1>
<p>Số khung giờ: {{ $stats['slots'] }} | Chiến dịch: {{ $stats['campaigns'] }} | Sản phẩm: {{ $stats['products'] }}</p>
@endsection
