<x-layout-site>
    <div class="container mx-auto max-w-7xl px-4 py-10">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            <!-- Sticky Brand Sidebar Wrapper -->
            <aside class="lg:col-span-3 lg:sticky lg:top-24 h-fit">
                <div class="bg-white rounded-[24px] border border-slate-100 p-6 shadow-[0_10px_30px_-5px_rgba(0,0,0,0.03)]">
                    <h2 class="text-xs uppercase tracking-[0.2em] text-slate-400 font-black mb-5 flex items-center gap-2">
                        <i class="fa-solid fa-tags text-blue-500"></i>
                        <span>Thương hiệu</span>
                    </h2>
                    <x-sidebar-brand-list />
                </div>
            </aside>

            <main class="lg:col-span-9">
                <!-- Premium Brand Hero Banner -->
                <div class="relative rounded-[32px] overflow-hidden mb-10 bg-slate-950 text-white p-8 md:p-10 shadow-xl">
                    <!-- Background Glows -->
                    <div class="absolute inset-0 overflow-hidden">
                        <div class="absolute w-[300px] h-[300px] bg-blue-600/35 rounded-full blur-[80px] top-[-50px] right-[-50px]"></div>
                        <div class="absolute w-[200px] h-[200px] bg-indigo-600/35 rounded-full blur-[60px] bottom-[-50px] left-[-50px]"></div>
                    </div>
                    
                    <div class="relative z-10 flex flex-col md:flex-row items-center gap-6 md:gap-8">
                        <!-- Brand Logo -->
                        <div class="shrink-0 w-24 h-24 bg-white rounded-2xl p-2 flex items-center justify-center shadow-lg">
                            @if($brand->image)
                                <img src="{{ asset('images/brand/' . $brand->image) }}" alt="{{ $brand->name }}" class="w-full h-full object-contain">
                            @else
                                <span class="text-3xl font-black text-slate-950 uppercase">{{ mb_substr($brand->name, 0, 1) }}</span>
                            @endif
                        </div>
                        
                        <!-- Brand info -->
                        <div class="flex-grow text-center md:text-left space-y-2.5">
                            <div class="flex flex-col md:flex-row items-center gap-2.5 justify-center md:justify-start">
                                <h1 class="font-black text-2xl md:text-3xl uppercase tracking-tight">{{ $brand->name }}</h1>
                                @if($brand->is_verified)
                                    <span class="bg-blue-500 text-white text-[9px] font-black px-2.5 py-1 rounded-full uppercase tracking-wider flex items-center gap-1 shadow-sm">
                                        <i class="fa-solid fa-circle-check"></i> Verified
                                    </span>
                                @endif
                            </div>
                            
                            @if($brand->description)
                                <p class="text-xs text-slate-400 font-semibold leading-relaxed max-w-2xl">{{ $brand->description }}</p>
                            @else
                                <p class="text-xs text-slate-400 font-semibold leading-relaxed max-w-2xl">
                                    Khám phá các sản phẩm nước giải khát chất lượng cao chính hãng từ thương hiệu {{ $brand->name }}.
                                </p>
                            @endif
                            
                            <!-- Brand Stats -->
                            <div class="flex flex-wrap items-center justify-center md:justify-start gap-x-6 gap-y-2 text-[10px] font-black uppercase tracking-wider text-slate-400">
                                <span><i class="fa-solid fa-bottle-water text-blue-400 mr-1.5"></i>{{ $brand->products()->where('status', 1)->count() }} sản phẩm</span>
                                <span><i class="fa-solid fa-star text-yellow-500 mr-1.5"></i>{{ number_format($brand->rating ?? 5.0, 1) }}/5.0</span>
                                <span><i class="fa-solid fa-users text-purple-400 mr-1.5"></i>{{ number_format($brand->total_followers ?? 120) }} followers</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8 border-b pb-5 border-slate-100">
                    <div class="flex items-center gap-3 flex-wrap">
                        <span class="text-xs font-black uppercase tracking-wider text-slate-400">Sắp xếp:</span>
                        <a href="?sort=created_at&view={{ request('view', 'grid') }}"
                           class="px-4 py-2 rounded-lg text-xs font-bold transition-all duration-200 {{ request('sort', 'created_at') == 'created_at' ? 'bg-slate-900 text-white shadow-md' : 'bg-white border border-slate-200 text-slate-700 hover:border-slate-400' }}">
                            Mới nhất
                        </a>
                        <a href="?sort=price_buy&view={{ request('view', 'grid') }}"
                           class="px-4 py-2 rounded-lg text-xs font-bold transition-all duration-200 {{ request('sort') == 'price_buy' ? 'bg-slate-900 text-white shadow-md' : 'bg-white border border-slate-200 text-slate-700 hover:border-slate-400' }}">
                            Giá thấp
                        </a>
                        <a href="?sort=price_buy_desc&view={{ request('view', 'grid') }}"
                           class="px-4 py-2 rounded-lg text-xs font-bold transition-all duration-200 {{ request('sort') == 'price_buy_desc' ? 'bg-slate-900 text-white shadow-md' : 'bg-white border border-slate-200 text-slate-700 hover:border-slate-400' }}">
                            Giá cao
                        </a>
                    </div>

                    <div class="flex justify-end gap-2">
                        <a href="?view=grid&sort={{ request('sort', 'created_at') }}"
                           class="w-9 h-9 rounded-xl flex items-center justify-center transition-all {{ request('view', 'grid') == 'grid' ? 'bg-slate-950 text-white shadow-md' : 'bg-white border border-slate-200 text-slate-600 hover:bg-slate-50' }}"
                           title="Xem dạng lưới">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M5 3a2 2 0 00-2 2v2a2 2 0 002 2h2a2 2 0 002-2V5a2 2 0 00-2-2H5zM5 11a2 2 0 00-2 2v2a2 2 0 002 2h2a2 2 0 002-2v-2a2 2 0 00-2-2H5zM11 5a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V5zM11 13a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>
                        </a>
                        <a href="?view=list&sort={{ request('sort', 'created_at') }}"
                           class="w-9 h-9 rounded-xl flex items-center justify-center transition-all {{ request('view') == 'list' ? 'bg-slate-950 text-white shadow-md' : 'bg-white border border-slate-200 text-slate-600 hover:bg-slate-50' }}"
                           title="Xem dạng danh sách">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M3 5a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zM3 10a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zM3 15a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1z" clip-rule="evenodd"/></svg>
                        </a>
                    </div>
                </div>

                @if($products->count() > 0)
                    @if(request('view', 'grid') == 'grid')
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                            @foreach($products as $product)
                                @include('frontend.components.product-card', ['product' => $product])
                            @endforeach
                        </div>
                    @else
                        <div class="space-y-4">
                            @foreach($products as $product)
                                @php
                                    $hasSale = $product->price_sale && $product->price_sale > 0 && $product->price_sale < $product->price_buy;
                                    $discountPercent = $hasSale ? round(($product->price_buy - $product->price_sale) / $product->price_buy * 100) : 0;
                                    $displayPrice = $hasSale ? $product->price_sale : $product->price_buy;
                                @endphp
                                <div class="bg-white rounded-[28px] border border-slate-100 p-4.5 flex flex-col md:flex-row items-center gap-5 shadow-[0_10px_30px_-5px_rgba(0,0,0,0.03)] hover:shadow-[0_15px_35px_-5px_rgba(0,0,0,0.07)] hover:-translate-y-0.5 transition-all duration-300">
                                    <a href="{{ route('site.product.detail', ['slug' => $product->slug]) }}" 
                                       class="shrink-0 w-full md:w-32 md:h-32 rounded-2xl overflow-hidden bg-slate-50 flex items-center justify-center p-3 relative aspect-square">
                                        <img class="h-full w-full object-contain hover:scale-105 transition-transform duration-500" src="{{ asset('images/product/' . $product->thumbnail) }}" alt="{{ $product->name }}" loading="lazy">
                                        
                                        @if($hasSale)
                                            <div class="absolute top-2 left-2 z-10">
                                                <span class="inline-block bg-[#E11D48] text-white text-[9px] font-bold px-2 py-1 rounded-full shadow-sm">
                                                    -{{ $discountPercent }}%
                                                </span>
                                            </div>
                                        @endif
                                    </a>
                                    <div class="flex-1 min-w-0 w-full text-center md:text-left flex flex-col md:flex-row md:items-center justify-between gap-4">
                                        <div>
                                            <h3 class="text-slate-900 text-base md:text-lg font-bold line-clamp-2 hover:text-blue-600 transition-colors duration-200">
                                                <a href="{{ route('site.product.detail', ['slug' => $product->slug]) }}">{{ $product->name }}</a>
                                            </h3>
                                            <div class="mt-2 flex items-center justify-center md:justify-start gap-2.5">
                                                <span class="text-xl font-extrabold text-slate-950">{{ number_format($displayPrice) }} đ</span>
                                                @if($hasSale)
                                                    <span class="text-xs text-slate-400 line-through">{{ number_format($product->price_buy) }} đ</span>
                                                @endif
                                            </div>
                                        </div>
                                        
                                        <div class="flex flex-col sm:flex-row gap-2 w-full md:w-auto">
                                            <form method="POST" action="{{ route('site.addcart', ['id' => $product->id]) }}" class="add-to-cart-form w-full sm:w-auto">
                                                @csrf
                                                <input type="hidden" name="qty" value="1">
                                                <button type="submit" class="w-full inline-flex items-center justify-center gap-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white px-5 py-3 text-xs font-black uppercase tracking-widest transition-colors shadow-md shadow-blue-100">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 100 4 2 2 0 000-4z"></path>
                                                    </svg>
                                                    Thêm giỏ hàng
                                                </button>
                                            </form>
                                            
                                            <a href="{{ route('site.product.detail', ['slug' => $product->slug]) }}"
                                               class="inline-flex items-center justify-center gap-2 rounded-xl bg-slate-50 text-slate-800 px-5 py-3 text-xs font-black uppercase tracking-widest border border-slate-100 hover:bg-slate-100 transition-colors">
                                                Chi tiết
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    <div class="mt-12 flex justify-center">
                        <div class="bg-white rounded-2xl shadow-sm px-6 py-4 border border-slate-100 flex items-center justify-center">
                            {{ $products->links('vendor.pagination.tailwind') }}
                        </div>
                    </div>
                @else
                    <div class="bg-white rounded-[32px] border border-slate-100 p-16 text-center shadow-sm max-w-xl mx-auto my-12">
                        <div class="w-16 h-16 bg-slate-50 rounded-2xl flex items-center justify-center mx-auto mb-6 text-slate-400">
                            <i class="fa-solid fa-box-open text-3xl"></i>
                        </div>
                        <h3 class="text-lg font-bold text-slate-800 mb-2">Thương hiệu chưa có sản phẩm</h3>
                        <p class="text-xs text-slate-400 font-semibold mb-6">Thương hiệu này hiện đang cập nhật sản phẩm mới.</p>
                        <a href="{{ route('site.home') }}" class="px-5 py-2.5 rounded-xl text-xs font-black uppercase tracking-widest bg-slate-950 text-white hover:bg-slate-900 transition-colors">
                            Quay lại trang chủ
                        </a>
                    </div>
                @endif
            </main>
        </div>
    </div>
</x-layout-site>

<!-- SweetAlert2 CDN & Add to Cart Ajax Handling -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const addToCartForms = document.querySelectorAll('.add-to-cart-form');
    
    addToCartForms.forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            
            Swal.fire({
                title: 'Đang thêm vào giỏ hàng...',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });

            fetch(this.action, {
                method: 'POST',
                body: new FormData(this),
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Thành công!',
                        text: data.message || 'Sản phẩm đã được thêm vào giỏ hàng',
                        timer: 2000,
                        showConfirmButton: false
                    });
                    
                    if (data.cart_count) {
                        const cartBadge = document.querySelector('.cart-count');
                        const cartContainer = document.getElementById('cart-badge-container');
                        if (cartBadge) {
                            cartBadge.textContent = data.cart_count;
                        }
                        if (cartContainer) {
                            cartContainer.classList.remove('hidden');
                        }
                    }
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Lỗi!',
                        text: data.message || 'Có lỗi xảy ra, vui lòng thử lại'
                    });
                }
            })
            .catch(error => {
                Swal.fire({
                    icon: 'error',
                    title: 'Lỗi!',
                    text: 'Có lỗi xảy ra, vui lòng thử lại'
                });
            });
        });
    });
});
</script>
