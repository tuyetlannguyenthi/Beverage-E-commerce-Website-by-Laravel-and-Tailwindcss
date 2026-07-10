<x-layout-site>
    <div class="bg-gray-50 py-12">
        <div class="container mx-auto max-w-7xl px-4">

            <div
                class="flex flex-col md:flex-row md:items-end justify-between mb-10 gap-4 border-b border-gray-200 pb-6">
                <div>
                    <div
                        class="flex items-center gap-2 text-orange-600 font-bold text-sm uppercase tracking-widest mb-2">
                        <span class="relative flex h-3 w-3">
                            <span
                                class="animate-ping absolute inline-flex h-full w-full rounded-full bg-orange-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-3 w-3 bg-orange-500"></span>
                        </span>
                        Chương trình đang diễn ra
                    </div>
                    <h1 class="text-4xl font-extrabold text-gray-900 tracking-tight">
                        ⚡ FLASH <span class="text-orange-500">SALE</span>
                    </h1>
                </div>
                <div class="text-gray-500 text-sm font-medium">
                    Khám phá ưu đãi giới hạn mỗi ngày
                </div>
            </div>

            @if(isset($products) && $products->count() > 0)
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 md:gap-6">
                    @foreach($products->take(8) as $product)
                        <div
                            class="group bg-white rounded-2xl shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300 border border-gray-100 overflow-hidden">
                            <div class="relative aspect-square overflow-hidden bg-gray-100">
                                <a href="{{ route('site.product.detail', ['slug' => $product->slug]) }}">
                                    <img src="{{ asset('images/product/' . $product->thumbnail) }}" alt="{{ $product->name }}"
                                        class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                                </a>

                                @php
                                    $discount = ($product->price_buy > 0) ? round(100 - ($product->price_sale / $product->price_buy) * 100) : 0;
                                @endphp

                                @if($discount > 0)
                                    <div
                                        class="absolute top-0 left-0 bg-red-600 text-white text-xs font-bold px-3 py-1.5 rounded-br-xl z-10 shadow-lg">
                                        TIẾT KIỆM {{ $discount }}%
                                    </div>
                                @endif
                            </div>

                            <div class="p-4">
                                <h3
                                    class="text-sm font-semibold text-gray-800 line-clamp-2 h-10 group-hover:text-orange-600 transition-colors">
                                    <a href="{{ route('site.product.detail', ['slug' => $product->slug]) }}">
                                        {{ $product->name }}
                                    </a>
                                </h3>

                                <div class="mt-4 flex flex-col">
                                    <span class="text-red-600 font-black text-xl">
                                        {{ number_format($product->price_sale, 0, ',', '.') }}<span
                                            class="text-sm underline ml-0.5">đ</span>
                                    </span>
                                    <span class="text-gray-400 text-xs line-through mt-1">
                                        {{ number_format($product->price_buy, 0, ',', '.') }}đ
                                    </span>
                                </div>

                                <div class="mt-4">
                                    <div class="flex justify-between items-center mb-1.5">
                                        <span class="text-[10px] font-bold text-orange-600 uppercase italic">🔥 Vừa mở
                                            bán</span>
                                        <span class="text-[10px] font-medium text-gray-400">Đã bán 65%</span>
                                    </div>
                                    <div class="w-full bg-gray-100 rounded-full h-2.5 overflow-hidden border border-gray-50">
                                        <div class="bg-gradient-to-r from-orange-600 to-yellow-400 h-full rounded-full shadow-inner animate-pulse-slow"
                                            style="width: 75%"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="max-w-md mx-auto text-center py-24">
                    <div class="bg-white p-10 rounded-3xl shadow-sm border border-gray-100">
                        <div class="text-6xl mb-4">🎁</div>
                        <h2 class="text-xl font-bold text-gray-800 mb-2">Hẹn gặp lại bạn sau!</h2>
                        <p class="text-gray-500 mb-6 text-sm">Hiện tại các sản phẩm Flash Sale đã hết lượt ưu đãi. Đừng lo,
                            chúng mình sẽ quay trở lại sớm thôi.</p>
                        <a href="{{ route('site.product.index') }}"
                            class="inline-flex items-center justify-center px-8 py-3 font-bold text-white bg-gray-900 rounded-full hover:bg-orange-600 transition-all shadow-lg">
                            Tiếp tục mua sắm
                        </a>
                    </div>
                </div>
            @endif

        </div>
    </div>

    <style>
        .animate-pulse-slow {
            animation: pulse 3s cubic-bezier(0.4, 0, 0.6, 1) infinite;
        }

        @keyframes pulse {

            0%,
            100% {
                opacity: 1;
            }

            50% {
                opacity: 0.8;
            }
        }
    </style>
</x-layout-site>