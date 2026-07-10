<x-layout-site>
    <div class="relative bg-gradient-to-b from-white to-slate-50 pb-12">
        @if(!empty($heroImage))
            <div class="relative">
                <div class="h-44 md:h-56 bg-center bg-cover rounded-b-2xl overflow-hidden" style="background-image: url('{{ asset($heroImage) }}')">
                    <div class="absolute inset-0 bg-black/25"></div>
                    <div class="container mx-auto px-4 relative z-10 py-10">
                        <h1 class="text-3xl md:text-4xl font-extrabold text-white">{{ $title }}</h1>
                        @if(!empty($subtitle))
                            <p class="text-sm text-white/90 mt-2 max-w-2xl">{{ $subtitle }}</p>
                        @endif
                    </div>
                </div>
            </div>
        @else
            <div class="container mx-auto px-4 py-8 text-center">
                <h1 class="text-3xl md:text-4xl font-extrabold">{{ $title }}</h1>
                @if(!empty($subtitle))
                    <p class="text-sm text-slate-500 mt-2 max-w-2xl mx-auto">{{ $subtitle }}</p>
                @endif
            </div>
        @endif

        <div class="container mx-auto max-w-7xl px-4 mt-8">
            @if(isset($slug) && $slug === 'voucher')
                @php
                    $vouchers = \App\Models\Voucher::where('status', 'active')
                        ->where(function($q){ $q->whereNull('expires_at')->orWhere('expires_at', '>', now()); })
                        ->orderBy('expires_at', 'asc')
                        ->take(12)
                        ->get();
                @endphp

                <div class="mb-6">
                    <h3 class="text-lg font-extrabold">Mã giảm giá nổi bật</h3>
                    <p class="text-sm text-slate-500">Sưu tập mã giảm giá bạn có thể áp dụng ngay.</p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 mb-8">
                    @forelse($vouchers as $v)
                        <div class="bg-white border border-slate-100 rounded-xl p-4 shadow-sm flex items-center justify-between">
                            <div>
                                <div class="text-sm font-bold text-slate-800">{{ $v->code }}</div>
                                <div class="text-xs text-slate-500 mt-1">{{ $v->description ?? ($v->type == 'percent' ? $v->value . '% giảm' : number_format($v->value) . 'đ') }}</div>
                                <div class="text-[11px] text-slate-400 mt-2">Hạn dùng: {{ $v->expires_at ? $v->expires_at->format('d/m/Y') : 'Không giới hạn' }}</div>
                            </div>
                            <div class="text-right">
                                <button class="px-3 py-2 rounded-lg bg-sky-600 text-white font-semibold">Sao chép</button>
                            </div>
                        </div>
                    @empty
                        <div class="col-span-full text-slate-500">Hiện không có mã giảm giá nào.</div>
                    @endforelse
                </div>
            @endif
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-xl font-extrabold">Sản phẩm nổi bật</h2>
                <div>
                    <a href="{{ url()->current() }}?sort=created_at" class="text-sm text-slate-500 hover:text-sky-600">Mới nhất</a>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @forelse($products as $product)
                    @include('frontend.components.product-card', ['product' => $product])
                @empty
                    <div class="col-span-full text-center py-20 bg-white rounded-3xl border border-slate-100">Không có sản phẩm nào.</div>
                @endforelse
            </div>

            <div class="mt-8 flex justify-center">
                {{ $products->links('vendor.pagination.tailwind') }}
            </div>
        </div>
    </div>
</x-layout-site>
