<div class="container mx-auto max-w-7xl px-4 py-10">
    <h2 class="text-3xl font-extrabold tracking-tight text-center mb-8 text-gray-900">Sản phẩm Mới</h2>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        @foreach($products as $product)
            <div class="group bg-white rounded-2xl shadow-sm ring-1 ring-gray-100 hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                <div class="relative overflow-hidden rounded-t-2xl bg-gray-50 aspect-[4/3]">
                    <a href="{{ route('site.product.detail', ['slug' => $product->slug]) }}" class="block h-full w-full">
                        <img class="h-full w-full object-contain group-hover:scale-105 transition-transform duration-300" 
                             src="{{ asset('images/product/' . $product->thumbnail) }}" 
                             alt="{{ $product->name }}" loading="lazy">
                    </a>
                    <span class="absolute left-3 top-3 inline-flex items-center rounded-full bg-emerald-600/90 px-2.5 py-1 text-xs font-semibold text-white shadow-sm">
                        Mới
                    </span>
                </div>

                <div class="p-5">
                    <h3 class="text-gray-900 text-base md:text-lg font-semibold mb-3 text-center line-clamp-2 min-h-[48px]">
                        {{ $product->name }}
                    </h3>

                    <div class="mt-2">
                        <div class="flex items-center justify-between">
                            <span class="text-gray-900 text-lg font-bold">{{ number_format($product->price_buy) }}đ</span>
                        </div>
                        <div class="mt-3 flex gap-2">
                            <form method="POST" action="{{ route('site.addcart', ['id' => $product->id]) }}" class="flex-1">
                                @csrf
                                <input type="hidden" name="qty" value="1">
                                <button type="submit" class="w-full inline-flex items-center justify-center gap-2 rounded-full bg-gray-900 text-white px-4 py-2 text-sm font-medium hover:bg-gray-800 transition-colors">
                                    <i class="fa-solid fa-cart-plus text-xs"></i> Thêm giỏ hàng
                                </button>
                            </form>
                            <a href="{{ route('site.product.detail', ['slug' => $product->slug]) }}"
                               class="inline-flex items-center justify-center gap-2 rounded-full bg-gray-100 text-gray-900 px-4 py-2 text-sm font-medium hover:bg-gray-200 transition-colors">
                                Xem ngay <i class="fa-solid fa-arrow-right text-xs"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
