<x-layout-site>
    @php
        $hasSale = ($product->price_sale ?? 0) > 0;
        $salePercent = $hasSale && ($product->price_buy ?? 0) > 0
            ? max(0, min(100, round(100 - ($product->price_sale / $product->price_buy) * 100)))
            : 0;
        $images = $product->images->count() ? $product->images->take(3) : collect([(object)['image' => $product->thumbnail]]);
        $variants = $product->variants;
    @endphp

    <!-- Updated to luxury white/black design with elegant styling -->
    <div class="min-h-screen bg-white">
        <div class="container mx-auto max-w-7xl px-4 py-8">
            <!-- Breadcrumb with luxury styling -->
            <nav class="text-sm text-gray-500 mb-8">
                <ol class="flex items-center flex-wrap gap-2">
                    <li><a href="{{ route('site.home') }}" class="hover:text-black transition-colors">Trang chủ</a></li>
                    <li class="text-gray-300">/</li>
                    @if(!empty($product->category))
                        <li>
                            <a href="{{ route('site.product.category', ['slug' => $product->category->slug]) }}" class="hover:text-black transition-colors">{{ $product->category->name }}</a>
                        </li>
                        <li class="text-gray-300">/</li>
                    @endif
                    <li class="text-black font-medium">{{ $product->name }}</li>
                </ol>
            </nav>

            <!-- Main product card with luxury white design -->
            <div class="bg-white border border-gray-100 rounded-3xl shadow-sm overflow-hidden">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-0">
                    <!-- Gallery Section -->
                    <div class="p-8 lg:p-12 bg-gray-50">
                        <div class="relative rounded-2xl overflow-hidden bg-white border border-gray-100">
                            @if($hasSale)
                                <span class="absolute left-4 top-4 z-10 inline-flex items-center rounded-full bg-red-600 text-white text-sm font-bold px-3 py-1.5 shadow-lg">-{{ $salePercent }}%</span>
                            @endif
                            <img id="mainImage" src="{{ asset('images/product/' . $images->first()->image) }}"
                             alt="{{ $product->name }}"
                                 class="w-full h-[500px] lg:h-[600px] object-contain select-none transition-all duration-500 hover:scale-105" />
                        </div>
                        
                        <!-- Thumbnail gallery (max 3 images) -->
                        <div class="mt-6 grid grid-cols-3 gap-3">
                            @foreach($images as $img)
                                <button type="button" class="aspect-square rounded-xl overflow-hidden bg-white border border-gray-200 hover:border-black transition-all duration-300 hover:shadow-md" onclick="document.getElementById('mainImage').src='{{ asset('images/product/' . $img->image) }}'">
                                    <img src="{{ asset('images/product/' . $img->image) }}" class="w-full h-full object-contain" alt="thumbnail">
                                </button>
                            @endforeach
                        </div>
                    </div>

                    <!-- Product Info Section -->
                    <div class="p-8 lg:p-12 space-y-8">
                        <!-- Product header -->
                        <div>
                            <div class="text-sm font-medium text-gray-500 mb-2 tracking-wide uppercase">Nước giải khát nổi bật</div>
                            <h1 class="text-4xl lg:text-5xl font-bold text-black leading-tight mb-4">{{ $product->name }}</h1>
                            <div class="flex items-center gap-3">
                                <div class="flex">
                                    @for($i=1;$i<=5;$i++)
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 {{ $i <= round($avgRating ?? 0) ? 'text-yellow-400' : 'text-gray-300' }}" fill="currentColor" viewBox="0 0 20 20">
                                            <polygon points="10 1.5 12.59 7.36 18.9 7.97 14.18 12.14 15.45 18.36 10 15.27 4.55 18.36 5.82 12.14 1.1 7.97 7.41 7.36 10 1.5" />
                                        </svg>
                                    @endfor
                                </div>
                                <span class="text-sm text-gray-600">{{ $avgRating ?? 0 }}/5 • {{ $reviewsCount ?? 0 }} đánh giá</span>
                            </div>
                        </div>

                        <!-- Price section with luxury styling -->
                        <div class="py-4">
                            @if($hasSale)
                                <div class="flex items-end gap-4 mb-3">
                                    <span id="priceSale" class="text-4xl font-bold text-red-600">{{ number_format($product->price_sale) }}đ</span>
                                    <span id="priceBuy" class="text-xl text-gray-400 line-through">{{ number_format($product->price_buy) }}đ</span>
                                </div>
                                <span id="saveAmount" class="inline-flex items-center rounded-full bg-green-50 text-green-700 text-sm font-semibold px-3 py-1.5 border border-green-200">Tiết kiệm {{ number_format(max(0,$product->price_buy - $product->price_sale)) }}đ</span>
                            @else
                                <span id="priceBuyOnly" class="text-4xl font-bold text-black">{{ number_format($product->price_buy) }}đ</span>
                            @endif
                        </div>

                        <!-- Variants with elegant styling -->
                        @if($variants->count())
                            <div>
                                <div class="text-sm font-medium text-gray-700 mb-3">Dung tích:</div>
                                <div class="flex flex-wrap gap-3" id="variantGroup">
                                    @foreach($variants as $index => $v)
                                        <button type="button" 
                                                data-price-buy="{{ $v->price_buy ?? $product->price_buy }}" 
                                                data-price-sale="{{ $v->price_sale ?? $product->price_sale }}" 
                                                class="variant-btn px-6 py-3 rounded-full border-2 text-sm font-medium transition-all duration-300 {{ $index === 1 ? 'bg-black text-white border-black' : 'border-gray-200 text-gray-700 hover:border-black hover:bg-gray-50' }}" 
                                                onclick="selectVariant(this, '{{ $v->name }}')">
                                            {{ $v->name }}
                                        </button>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        <!-- Product description -->
                        @if(!empty($product->description))
                            <div class="prose prose-gray max-w-none text-gray-600 leading-relaxed">
                                {!! $product->description !!}
                            </div>
                        @endif

                        <!-- Purchase form -->
                        <div class="space-y-6">
                            @if($variants->count())
                                <input type="hidden" name="variant" id="variantInput" value="{{ $variants[1]->name ?? ($variants[0]->name ?? '') }}">
                            @endif
                            
                            <!-- Quantity selector with luxury styling -->
                            <div class="flex items-center gap-4">
    <label class="text-gray-700 font-medium">Số lượng:</label>
    <div class="flex">
        <!-- Ô trừ -->
        <button type="button" onclick="decreaseQuantity()" class="w-10 h-10 flex items-center justify-center bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-l-lg">
            -
        </button>
        <!-- Ô hiển thị số lượng -->
        <input type="number" id="quantity" name="quantity" value="1" min="1" class="w-16 h-10 text-center border-t border-b border-gray-200 focus:outline-none font-medium">
        <!-- Ô cộng -->
        <button type="button" onclick="increaseQuantity()" class="w-10 h-10 flex items-center justify-center bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-r-lg">
            +
        </button>
    </div>
</div>
<!-- Add to cart button with luxury styling -->
                            <button type="button" 
                                    onclick="addToCartWithAlert('{{ $product->id }}', '{{ $product->name }}')"
                                    class="w-full bg-black text-white py-4 px-8 rounded-full font-semibold text-lg hover:bg-gray-800 transition-all duration-300 flex items-center justify-center gap-3 shadow-lg hover:shadow-xl">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                                </svg>
                                            <span>Thêm vào giỏ hàng</span>
                                    </button>

                            <!-- Free shipping card with elegant design -->
                            <div class="bg-gray-50 border border-gray-200 rounded-2xl p-6 flex items-start gap-4">
                                <div class="w-12 h-12 bg-black text-white rounded-full flex items-center justify-center flex-shrink-0">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                                    </svg>
                                        </div>
                                <div>
                                    <div class="font-semibold text-black text-lg">Miễn phí vận chuyển</div>
                                    <div class="text-gray-600">Đơn hàng từ 500.000đ • Giao hàng 1-2 ngày</div>
                                </div>
                                </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Product tabs with luxury styling -->
            <div class="mt-12 bg-white border border-gray-100 rounded-3xl overflow-hidden shadow-sm">
                <div class="border-b border-gray-100 p-8">
                    <div class="flex gap-2">
                        <button id="tab-desc" class="px-6 py-3 rounded-full text-sm font-semibold bg-black text-white transition-all">Mô tả</button>
                        <button id="tab-detail" class="px-6 py-3 rounded-full text-sm font-semibold bg-gray-100 text-gray-700 hover:bg-gray-200 transition-all">Thành phần</button>
                        <button id="tab-reviews" class="px-6 py-3 rounded-full text-sm font-semibold bg-gray-100 text-gray-700 hover:bg-gray-200 transition-all">Đánh giá</button>
                    </div>
                </div>
                
                <div class="p-8">
                    <div id="panel-desc" class="prose prose-gray max-w-none text-gray-700 leading-relaxed">{!! $product->description !!}</div>
                    <div id="panel-detail" class="prose prose-gray max-w-none text-gray-700 leading-relaxed hidden">{!! $product->content !!}</div>
                    <div id="panel-reviews" class="hidden">
                        <div class="mb-8 flex items-center gap-6">
                            <div class="text-4xl font-bold text-black">{{ $avgRating ?? 0 }}/5</div>
                            <div class="text-yellow-400 text-xl flex">
                                @for($i=1;$i<=5;$i++)
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 {{ $i <= round($avgRating ?? 0) ? 'text-yellow-400' : 'text-gray-300' }}" fill="currentColor" viewBox="0 0 20 20">
                                        <polygon points="10 1.5 12.59 7.36 18.9 7.97 14.18 12.14 15.45 18.36 10 15.27 4.55 18.36 5.82 12.14 1.1 7.97 7.41 7.36 10 1.5" />
                                    </svg>
                                @endfor
                            </div>
                            <div class="text-gray-600">{{ $reviewsCount ?? 0 }} đánh giá</div>
                        </div>

                        <div class="space-y-6">
                            @foreach($product->reviews->take(10) as $rv)
                                <div class="bg-gray-50 border border-gray-100 rounded-2xl p-6">
                                    <div class="flex items-center justify-between mb-4">
                                        <div class="flex items-center gap-4">
                                            <div class="w-12 h-12 bg-black text-white rounded-full flex items-center justify-center font-bold">
                                                {{ mb_substr($rv->author_name ?? 'A',0,1) }}
                                            </div>
                                            <div>
                                                <div class="font-semibold text-black">{{ $rv->author_name ?? 'Ẩn danh' }}</div>
                                                <div class="text-yellow-400 text-xl flex">
                                                    @for($i=1;$i<=5;$i++)
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 {{ $i <= (int)$rv->rating ? '' : 'opacity-30' }}" fill="currentColor" viewBox="0 0 20 20">
                                                            <polygon points="10 1.5 12.59 7.36 18.9 7.97 14.18 12.14 15.45 18.36 10 15.27 4.55 18.36 5.82 12.14 1.1 7.97 7.41 7.36 10 1.5" />
                                                        </svg>
                                                    @endfor
                                                </div>
                                            </div>
                                        </div>
                                        <div class="text-sm text-gray-500">{{ $rv->created_at->diffForHumans() }}</div>
                                    </div>
                                    @if($rv->content)
                                        <p class="text-gray-700 leading-relaxed">{{ $rv->content }}</p>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                        
                        <!-- Review form -->
                        <form action="{{ route('site.product.review.store', ['id' => $product->id]) }}" method="POST" class="mt-8 space-y-4 bg-gray-50 border border-gray-100 rounded-2xl p-6">
                            @csrf
                            <div class="flex items-center gap-4 flex-wrap">
                                <label class="text-sm font-medium text-gray-700">Đánh giá:</label>
                                <select name="rating" class="rounded-full border-gray-200 text-sm focus:ring-black focus:border-black">
                                    @for($i=5;$i>=1;$i--)
                                        <option value="{{ $i }}">{{ $i }} sao</option>
                                    @endfor
                                </select>
                                <input name="author_name" placeholder="Tên của bạn (tuỳ chọn)" class="rounded-full border-gray-200 text-sm focus:ring-black focus:border-black flex-1 min-w-[200px]" />
                            </div>
                            <textarea name="content" rows="4" class="w-full rounded-2xl border-gray-200 focus:ring-black focus:border-black resize-none" placeholder="Chia sẻ cảm nhận của bạn về sản phẩm..."></textarea>
                            <button class="bg-black text-white px-6 py-3 rounded-full font-semibold hover:bg-gray-800 transition-all">Gửi đánh giá</button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Related products with luxury styling -->
            @if(isset($related_products) && $related_products->count() > 0)
                <div class="mt-12 bg-white border border-gray-100 rounded-3xl overflow-hidden shadow-sm relative">
                    <div class="p-8 border-b border-gray-100">
                        <h2 class="text-3xl font-bold text-black">Sản phẩm liên quan</h2>
                    </div>
                    
                    <div class="p-8">
                        <div id="relatedTrack" class="flex gap-6 overflow-x-auto snap-x snap-mandatory pb-4 scroll-smooth">
                        @foreach($related_products as $related)
                                @php $relSale = ($related->price_sale ?? 0) > 0; @endphp
                                <div class="snap-start shrink-0 w-72 group bg-white border border-gray-100 rounded-2xl overflow-hidden hover:shadow-lg hover:border-black transition-all duration-300">
                                    <a href="{{ route('site.product.detail', ['slug' => $related->slug]) }}" class="block bg-gray-50 aspect-[4/3] overflow-hidden">
                                        <img class="w-full h-full object-contain group-hover:scale-105 transition-transform duration-500" src="{{ asset('images/product/' . $related->thumbnail) }}" alt="{{ $related->name }}">
                                    </a>
                                    <div class="p-6">
                                        <h3 class="text-black font-semibold text-center mb-3 line-clamp-2 min-h-[48px] leading-tight">{{ $related->name }}</h3>
                                        <div class="flex items-center justify-center gap-3 mb-4">
                                            @if($relSale)
                                                <span class="text-red-600 font-bold text-lg">{{ number_format($related->price_sale) }}đ</span>
                                                <span class="text-gray-400 line-through">{{ number_format($related->price_buy) }}đ</span>
                                        @else
                                                <span class="text-black font-bold text-lg">{{ number_format($related->price_buy) }}đ</span>
                                        @endif
                                        </div>
                                        <a href="{{ route('site.product.detail', ['slug' => $related->slug]) }}" class="w-full bg-gray-100 text-black px-4 py-2 rounded-full font-medium hover:bg-black hover:text-white transition-all duration-300 flex items-center justify-center gap-2">
                                            Xem ngay <i class="fa-solid fa-arrow-right text-xs"></i>
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                            </div>
                    </div>

                    <!-- Navigation arrows -->
                    <button type="button" aria-label="Previous" class="hidden lg:flex absolute left-4 top-1/2 -translate-y-1/2 w-12 h-12 bg-white border border-gray-200 rounded-full items-center justify-center hover:bg-black hover:text-white hover:border-black transition-all duration-300 shadow-lg" onclick="scrollRelated(-1)">
                        <i class="fa-solid fa-chevron-left"></i>
                    </button>
                    <button type="button" aria-label="Next" class="hidden lg:flex absolute right-4 top-1/2 -translate-y-1/2 w-12 h-12 bg-white border border-gray-200 rounded-full items-center justify-center hover:bg-black hover:text-white hover:border-black transition-all duration-300 shadow-lg" onclick="scrollRelated(1)">
                        <i class="fa-solid fa-chevron-right"></i>
                    </button>
                </div>
            @endif
        </div>
    </div>

<!-- SweetAlert2 CDN -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    function increaseQuantity() {
        const quantityInput = document.getElementById('quantity');
        quantityInput.value = parseInt(quantityInput.value) + 1;
    }

    function decreaseQuantity() {
        const quantityInput = document.getElementById('quantity');
        if (quantityInput.value > 1) {
            quantityInput.value = parseInt(quantityInput.value) - 1;
        }
    }
        
    function selectVariant(el, name) {
        document.getElementById('variantInput').value = name;
        // Reset all buttons styles
        document.querySelectorAll('#variantGroup .variant-btn').forEach(btn => {
            btn.classList.remove('bg-black','text-white','border-black');
            btn.classList.add('border-gray-200','text-gray-700','hover:border-black','hover:bg-gray-50');
        });
        // Activate selected
        el.classList.add('bg-black','text-white','border-black');
        el.classList.remove('border-gray-200','text-gray-700','hover:border-black','hover:bg-gray-50');

        const buy = parseFloat(el.getAttribute('data-price-buy') || '0');
        const sale = parseFloat(el.getAttribute('data-price-sale') || '0');
        if (!isNaN(sale) && sale > 0) {
            document.getElementById('priceSale')?.replaceChildren(document.createTextNode(new Intl.NumberFormat().format(sale) + 'đ'));
            document.getElementById('priceBuy')?.replaceChildren(document.createTextNode(new Intl.NumberFormat().format(buy) + 'đ'));
            const save = buy - sale;
            const saveEl = document.getElementById('saveAmount');
            if (saveEl) { 
                saveEl.textContent = 'Tiết kiệm ' + new Intl.NumberFormat().format(Math.max(0, Math.round(save))) + 'đ'; 
                saveEl.classList.remove('hidden'); 
            }
        } else {
            document.getElementById('priceBuyOnly')?.replaceChildren(document.createTextNode(new Intl.NumberFormat().format(buy) + 'đ'));
            document.getElementById('saveAmount')?.classList.add('hidden');
        }
    }

    async function addToCartWithAlert(productId, productName) {
        // Lấy dung tích đang chọn
        const variantInput = document.getElementById('variantInput');
        const selectedVariant = variantInput ? variantInput.value : '';
        const quantity = document.getElementById('quantity').value;

        // Show loading state
        Swal.fire({
            title: 'Đang thêm vào giỏ hàng...',
            text: 'Vui lòng chờ trong giây lát',
            allowOutsideClick: false,
            showConfirmButton: false,
            willOpen: () => {
                Swal.showLoading();
            }
        });

        // Create form data
        const formData = new FormData();
        formData.append('_token', '{{ csrf_token() }}');
        formData.append('qty', quantity);
        if (selectedVariant) {
            formData.append('variant', selectedVariant);
        }

        try {
            // Send AJAX request
            const response = await fetch(`/addcart/${productId}`, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });

            // Check response
            const ct = (response.headers.get('content-type') || '').toLowerCase();
            let success = response.ok;
            
            if (ct.includes('application/json')) {
                try {
                    const data = await response.json();
                    success = !!(data && (data.success === true || data.status === 'ok'));
                } catch (_) {
                    // Ignore parse error, fallback below
                }
            }

            if (success) {
                // Success alert
                Swal.fire({
                    icon: 'success',
                    title: 'Đã thêm vào giỏ hàng!',
                    html: `
                        <div class="text-center">
                            <div class="text-lg font-semibold text-gray-800 mb-2">${productName}</div>
                            ${selectedVariant ? `<div class="text-sm text-gray-600">Dung tích: <span class="font-medium">${selectedVariant}</span></div>` : ''}
                            <div class="text-sm text-gray-600">Số lượng: <span class="font-medium">${quantity}</span></div>
                            <div class="text-sm text-green-600 mt-2">Sản phẩm đã được thêm thành công!</div>
                        </div>
                    `,
                    showConfirmButton: true,
                    confirmButtonText: 'Tiếp tục mua sắm',
                    confirmButtonColor: '#1f2937',
                    showCancelButton: true,
                    cancelButtonText: 'Xem giỏ hàng',
                    cancelButtonColor: '#6b7280'
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Continue shopping - do nothing
                    } else {
                        // View cart
                        window.location.href = '{{ route("site.cart") }}';
                    }
                });
            } else {
                throw new Error('Thêm giỏ hàng không thành công');
            }
        } catch (error) {
            console.error('Error:', error);
            Swal.fire({
                icon: 'error',
                title: 'Có lỗi xảy ra!',
                text: 'Không thể thêm sản phẩm vào giỏ hàng. Vui lòng thử lại.',
                confirmButtonText: 'Thử lại',
                confirmButtonColor: '#dc2626'
            });
        }
    }
        
    // Tabs functionality
    const tabDesc = document.getElementById('tab-desc');
    const tabDetail = document.getElementById('tab-detail');
    const tabReviews = document.getElementById('tab-reviews');
    const panelDesc = document.getElementById('panel-desc');
    const panelDetail = document.getElementById('panel-detail');
    const panelReviews = document.getElementById('panel-reviews');
    
    function activate(tab) {
        const allTabs = [tabDesc, tabDetail, tabReviews];
        const allPanels = [panelDesc, panelDetail, panelReviews];
        
        allTabs.forEach(t => {
            t.classList.remove('bg-black','text-white');
            t.classList.add('bg-gray-100','text-gray-700','hover:bg-gray-200');
        });
        allPanels.forEach(p => p.classList.add('hidden'));
        
        if (tab === 'desc') { 
            tabDesc.classList.add('bg-black','text-white'); 
            tabDesc.classList.remove('bg-gray-100','text-gray-700','hover:bg-gray-200');
            panelDesc.classList.remove('hidden'); 
        }
        if (tab === 'detail') { 
            tabDetail.classList.add('bg-black','text-white'); 
            tabDetail.classList.remove('bg-gray-100','text-gray-700','hover:bg-gray-200');
            panelDetail.classList.remove('hidden'); 
        }
        if (tab === 'reviews') { 
            tabReviews.classList.add('bg-black','text-white'); 
            tabReviews.classList.remove('bg-gray-100','text-gray-700','hover:bg-gray-200');
            panelReviews.classList.remove('hidden'); 
        }
    }
    
    tabDesc?.addEventListener('click', () => activate('desc'));
    tabDetail?.addEventListener('click', () => activate('detail'));
    tabReviews?.addEventListener('click', () => activate('reviews'));
    
    // Initialize default variant
    (function(){
        const group = document.getElementById('variantGroup');
        if(!group) return; 
        const active = group.querySelector('.variant-btn.bg-black');
        if(active){
            const buy = parseFloat(active.getAttribute('data-price-buy') || '0');
            const sale = parseFloat(active.getAttribute('data-price-sale') || '0');
            if (!isNaN(sale) && sale > 0) {
                document.getElementById('priceSale')?.replaceChildren(document.createTextNode(new Intl.NumberFormat().format(sale) + 'đ'));
                document.getElementById('priceBuy')?.replaceChildren(document.createTextNode(new Intl.NumberFormat().format(buy) + 'đ'));
                const save = buy - sale;
                const saveEl = document.getElementById('saveAmount');
                if (saveEl) { 
                    saveEl.textContent = 'Tiết kiệm ' + new Intl.NumberFormat().format(Math.max(0, Math.round(save))) + 'đ'; 
                    saveEl.classList.remove('hidden'); 
                }
            } else if (!isNaN(buy)) {
                document.getElementById('priceBuyOnly')?.replaceChildren(document.createTextNode(new Intl.NumberFormat().format(buy) + 'đ'));
                document.getElementById('saveAmount')?.classList.add('hidden');
            }
        }
    })();

    function scrollRelated(dir) {
        const track = document.getElementById('relatedTrack');
        if (!track) return;
        const amount = 300 * dir;
        track.scrollBy({ left: amount, behavior: 'smooth' });
    }
</script>
</x-layout-site>
