<x-layout-site>
    <section class="min-h-screen bg-gradient-to-br from-slate-50 to-blue-50 py-8">
        <div class="container mx-auto max-w-7xl px-4">
            <form method="GET" action="{{ route('site.search') }}" class="mb-6">
                <div class="flex flex-col md:flex-row gap-3">
                    <div class="flex-1">
                        <input name="q" value="{{ request('q','') }}" placeholder="Tìm sản phẩm..." class="w-full px-4 py-3 rounded-xl bg-white text-slate-900 border border-slate-200 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500" />
                    </div>
                    <button class="px-5 py-3 rounded-xl bg-black text-white font-semibold">Tìm kiếm</button>
                </div>

                <div class="mt-3 grid md:grid-cols-4 gap-3">
                    <div class="flex items-center gap-2">
                        <input type="number" step="1000" min="0" name="min_price" value="{{ request('min_price') }}" placeholder="Giá từ" class="w-full px-3 py-2 rounded-lg border border-slate-200" />
                        <span class="text-slate-500">-</span>
                        <input type="number" step="1000" min="0" name="max_price" value="{{ request('max_price') }}" placeholder="đến" class="w-full px-3 py-2 rounded-lg border border-slate-200" />
                    </div>
                    <div>
                        <select name="capacity" class="w-full px-3 py-2 rounded-lg border border-slate-200">
                            <option value="">Dung tích</option>
                            @foreach($capacities as $cap)
                                <option value="{{ $cap }}" {{ request('capacity')===$cap?'selected':'' }}>{{ $cap }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="md:col-span-2 flex items-center">
                        <div class="flex flex-wrap gap-2 text-sm font-medium">
                            @php 
                                $currentSort = request('sort','relevance'); 
                                $bestsellerUrl = request()->fullUrlWithQuery(['sort' => $currentSort==='bestseller' ? 'relevance' : 'bestseller', 'page' => 1]);
                                $discountUrl   = request()->fullUrlWithQuery(['sort' => $currentSort==='discount'   ? 'relevance' : 'discount',   'page' => 1]);
                                $newestUrl     = request()->fullUrlWithQuery(['sort' => $currentSort==='newest'     ? 'relevance' : 'newest',     'page' => 1]);
                            @endphp
                            <a href="{{ $bestsellerUrl }}" class="px-3 py-2 rounded-full {{ $currentSort==='bestseller' ? 'bg-blue-600 text-white' : 'bg-white text-slate-700 border border-slate-200' }}">Bán chạy</a>
                            <a href="{{ $discountUrl }}" class="px-3 py-2 rounded-full {{ $currentSort==='discount' ? 'bg-blue-600 text-white' : 'bg-white text-slate-700 border border-slate-200' }}">Giảm giá</a>
                            <a href="{{ $newestUrl }}" class="px-3 py-2 rounded-full {{ $currentSort==='newest' ? 'bg-blue-600 text-white' : 'bg-white text-slate-700 border border-slate-200' }}">Mới nhất</a>
                            <div class="relative">
                                <select name="sort" class="appearance-none pl-3 pr-8 py-2 rounded-full {{ in_array($currentSort, ['price_asc','price_desc']) ? 'bg-blue-600 text-white' : 'bg-white text-slate-700' }} border border-slate-200" onchange="this.form.submit()">
                                    <option value="price_asc" {{ $currentSort==='price_asc' ? 'selected' : '' }}>Giá tăng dần</option>
                                    <option value="price_desc" {{ $currentSort==='price_desc' ? 'selected' : '' }}>Giá giảm dần</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
            </form>

            @if(request('sort') === 'bestseller')
                <div class="mb-6">
                    <h3 class="font-semibold text-slate-900 mb-3">Top 3 bán chạy</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        @foreach($products as $product)
                            @php 
                                $selectedCap = request('capacity'); 
                                $capVariant = $selectedCap ? $product->variants->firstWhere('name', $selectedCap) : null;
                                $displaySale = $capVariant && ($capVariant->price_sale ?? 0) > 0 ? $capVariant->price_sale : ($product->price_sale ?? 0);
                                $displayBuy  = $capVariant && ($capVariant->price_buy  ?? 0) > 0 ? $capVariant->price_buy  : ($product->price_buy  ?? 0);
                                $currentPrice = $displaySale > 0 ? $displaySale : $displayBuy;
                            @endphp
                            <div class="group bg-white rounded-xl shadow-sm border border-slate-100 p-4 hover:shadow-lg transition">
                                <a href="{{ route('site.product.detail', $product->slug) }}" class="block aspect-[4/3] bg-slate-50 rounded-lg overflow-hidden mb-3">
                                    <img src="{{ asset('images/product/'.$product->thumbnail) }}" class="w-full h-full object-contain" />
                                </a>
                                <div class="font-medium text-slate-900 line-clamp-2 min-h-[44px]">{{ $product->name }}</div>
                                <div class="mt-2 text-gray-900 font-bold">{{ number_format($currentPrice) }} đ</div>
                                @if($displaySale > 0)
                                    <div class="text-slate-500 line-through text-sm">{{ number_format($displayBuy) }} đ</div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    @forelse($products as $product)
                        @php 
                            $selectedCap = request('capacity'); 
                            $capVariant = $selectedCap ? $product->variants->firstWhere('name', $selectedCap) : null;
                            $displaySale = $capVariant && ($capVariant->price_sale ?? 0) > 0 ? $capVariant->price_sale : ($product->price_sale ?? 0);
                            $displayBuy  = $capVariant && ($capVariant->price_buy  ?? 0) > 0 ? $capVariant->price_buy  : ($product->price_buy  ?? 0);
                            $currentPrice = $displaySale > 0 ? $displaySale : $displayBuy;
                        @endphp
                        <div class="group bg-white rounded-2xl shadow-sm ring-1 ring-gray-100 hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                            <div class="relative overflow-hidden rounded-t-2xl bg-gray-50 aspect-[4/3]">
                                <a href="{{ route('site.product.detail', ['slug' => $product->slug]) }}" class="block h-full w-full">
                                    <img class="h-full w-full object-contain group-hover:scale-105 transition-transform duration-300" 
                                         src="{{ asset('images/product/' . $product->thumbnail) }}" 
                                         alt="{{ $product->name }}" loading="lazy">
                                </a>
                            </div>
                            <div class="p-5">
                                <h3 class="text-gray-900 text-base md:text-lg font-semibold mb-2 text-center line-clamp-2 min-h-[48px]">
                                    {{ $product->name }}
                                </h3>
                                <div class="text-center">
                                    <div class="text-gray-900 text-lg font-bold">{{ number_format($currentPrice) }} đ</div>
                                    @if($displaySale > 0)
                                        <div class="text-slate-500 line-through text-sm">{{ number_format($displayBuy) }} đ</div>
                                    @endif
                                </div>

                                @if($selectedCap && $capVariant)
                                    <div class="mt-3 text-center">
                                        <span class="inline-flex items-center px-3 py-1 rounded-full bg-blue-50 text-blue-700 text-xs font-semibold">{{ $selectedCap }}</span>
                                    </div>
                                    <form method="POST" action="{{ route('site.addcart', ['id' => $product->id]) }}" class="mt-4">
                                        @csrf
                                        <input type="hidden" name="qty" value="1">
                                        <input type="hidden" name="variant" value="{{ $selectedCap }}">
                                        <button type="submit" class="w-full inline-flex items-center justify-center gap-2 rounded-full bg-black text-white px-4 py-2 text-sm font-semibold hover:bg-gray-800 transition-colors">
                                            <i class="fa-solid fa-cart-plus text-xs"></i> Thêm giỏ hàng
                                        </button>
                                    </form>
                                @else
                                    <a href="{{ route('site.product.detail', ['slug' => $product->slug]) }}" class="mt-4 w-full inline-flex items-center justify-center gap-2 rounded-full bg-white text-slate-800 px-4 py-2 text-sm font-semibold border border-slate-200 hover:bg-slate-50 transition-colors">
                                        Xem ngay
                                    </a>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="col-span-4 text-center text-slate-600">Không tìm thấy sản phẩm phù hợp.</div>
                    @endforelse
                </div>

                <div class="mt-8">
                    {{ $products->links() }}
                </div>
            @endif
        </div>
    </section>
</x-layout-site> 