<x-layout-site>
    <div class="container mx-auto max-w-7xl px-4 py-10">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            <aside class="lg:col-span-3">
                <h2 class="text-2xl font-bold mb-4">Sản phẩm Thương hiệu</h2>
                <x-home-list-brand />
            </aside>

            <main class="lg:col-span-9">
                <h1 class="font-extrabold text-2xl md:text-3xl text-center mb-6 uppercase">{{ $brand->name }}</h1>

                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
                    <form method="GET" action="" class="flex items-center gap-3">
                        <label for="sort" class="text-sm text-gray-600">Sắp xếp:</label>
                        <input type="hidden" name="view" value="{{ request('view', 'grid') }}">
                        <select name="sort" id="sort" class="rounded-lg border-gray-300 text-sm focus:ring-gray-900 focus:border-gray-900" onchange="this.form.submit()">
                            <option value="created_at" {{ request('sort') == 'created_at' ? 'selected' : '' }}>Mới nhất</option>
                            <option value="price_buy" {{ request('sort') == 'price_buy' ? 'selected' : '' }}>Giá thấp nhất</option>
                            <option value="price_buy_desc" {{ request('sort') == 'price_buy_desc' ? 'selected' : '' }}>Giá cao nhất</option>
                        </select>
                    </form>

                    <div class="flex justify-end">
                        <a href="?view=grid&sort={{ request('sort', 'created_at') }}" 
                           class="px-4 py-2 rounded-full text-sm font-medium {{ request('view', 'grid') == 'grid' ? 'bg-gray-900 text-white' : 'bg-gray-100 text-gray-800 hover:bg-gray-200' }}">
                            Lưới
                        </a>
                        <a href="?view=list&sort={{ request('sort', 'created_at') }}" 
                           class="ml-2 px-4 py-2 rounded-full text-sm font-medium {{ request('view') == 'list' ? 'bg-gray-900 text-white' : 'bg-gray-100 text-gray-800 hover:bg-gray-200' }}">
                            Danh sách
                        </a>
                    </div>
                </div>

                @if(request('view', 'grid') == 'grid')
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach($products as $product)
                            <div class="group bg-white rounded-2xl shadow-sm ring-1 ring-gray-100 hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                                <div class="relative overflow-hidden rounded-t-2xl bg-gray-50 aspect-[4/3]">
                                    <a href="{{ route('site.product.detail', ['slug' => $product->slug]) }}" class="block h-full w-full">
                                        <img class="h-full w-full object-contain group-hover:scale-105 transition-transform duration-300" 
                                             src="{{ asset('images/product/' . $product->thumbnail) }}" 
                                             alt="{{ $product->name }}" loading="lazy">
                                    </a>
                                </div>
                                <div class="p-5">
                                    <h3 class="text-gray-900 text-base md:text-lg font-semibold mb-3 text-center line-clamp-2 min-h-[48px]">
                                        {{ $product->name }}
                                    </h3>
                                    <div class="mt-2">
                                        <div class="flex items-center justify-between">
                                            <span class="text-gray-900 text-lg font-bold">{{ number_format($product->price_buy) }} VNĐ</span>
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
                                                Chi tiết <i class="fa-solid fa-arrow-right text-xs"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="space-y-4">
                        @foreach($products as $product)
                            <div class="bg-white rounded-2xl shadow-sm ring-1 ring-gray-100 hover:shadow-xl transition-shadow duration-300 p-4 md:p-5 flex items-center gap-5">
                                <a href="{{ route('site.product.detail', ['slug' => $product->slug]) }}" class="shrink-0 w-28 h-28 md:w-36 md:h-36 rounded-xl overflow-hidden bg-gray-50 grid place-items-center">
                                    <img class="h-full w-full object-contain" src="{{ asset('images/product/' . $product->thumbnail) }}" alt="{{ $product->name }}" loading="lazy">
                                </a>
                                <div class="flex-1">
                                    <h3 class="text-gray-900 text-base md:text-lg font-semibold line-clamp-2">{{ $product->name }}</h3>
                                    <div class="mt-3 flex items-center justify-between">
                                        <span class="text-gray-900 text-lg font-bold">{{ number_format($product->price_buy) }} VNĐ</span>
                                        <div class="flex gap-2">
                                            <form method="POST" action="{{ route('site.addcart', ['id' => $product->id]) }}">
                                                @csrf
                                                <input type="hidden" name="qty" value="1">
                                                <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-full bg-gray-900 text-white px-4 py-2 text-sm font-medium hover:bg-gray-800 transition-colors">
                                                    <i class="fa-solid fa-cart-plus text-xs"></i> Thêm giỏ hàng
                                                </button>
                                            </form>
                                            <a href="{{ route('site.product.detail', ['slug' => $product->slug]) }}"
                                               class="inline-flex items-center justify-center gap-2 rounded-full bg-gray-100 text-gray-900 px-4 py-2 text-sm font-medium hover:bg-gray-200 transition-colors">
                                                Chi tiết <i class="fa-solid fa-arrow-right text-xs"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif

                <div class="mt-12">
    {{ $products->links('vendor.pagination.tailwind') }}
</div>

                
            </main>
        </div>
    </div>
    
</x-layout-site>
