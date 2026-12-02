<x-layout-site>
    <h1>Flash Sale</h1>
    @if($campaign)
        <p>Chiến dịch đang hoạt động: {{ $campaign->id }}</p>
        @foreach($products as $flashProduct)
            <p>{{ $flashProduct->product->name ?? 'Sản phẩm' }} - {{ number_format($flashProduct->flash_sale_price) }}đ</p>
        @endforeach
    @else
        <p>Hiện không có chương trình Flash Sale đang hoạt động.</p>
    @endif
</x-layout-site>
