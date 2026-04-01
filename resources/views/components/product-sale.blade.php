<div class="container mx-auto max-w-7xl px-4 py-10">
    <h2 class="text-3xl font-extrabold tracking-tight text-center mb-8 text-gray-900">Sản phẩm Khuyến Mãi</h2>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        @foreach($products as $product)
            @php
                $discountPercent = ($product->price_buy > 0 && $product->price_sale > 0)
                    ? max(0, min(100, round(100 - ($product->price_sale / $product->price_buy) * 100)))
                    : 0;
                $avgRating = $product->average_rating ?? 0;
                $reviewsCount = $product->reviews_count ?? 0;
            @endphp
            <div class="group bg-white shadow-lg ring-1 ring-gray-200 hover:shadow-xl hover:-translate-y-1 transition-all duration-300 rounded-2xl">
                <div class="relative overflow-hidden rounded-t-2xl bg-white aspect-[4/3]">
                    <a href="{{ route('site.product.detail', ['slug' => $product->slug]) }}" class="block h-full w-full">
                        <img class="h-full w-full object-contain group-hover:scale-105 transition-transform duration-300"
                             src="{{ asset('images/product/' . $product->thumbnail) }}"
                             alt="{{ $product->name }}" loading="lazy">
                    </a>
                    <span class="absolute left-3 top-3 inline-flex items-center rounded-full bg-rose-600/95 px-2.5 py-1 text-xs font-semibold text-white shadow-sm">
                        Sale {{ $discountPercent }}%
                    </span>
                </div>

                <div class="p-5 bg-white">
                    <h3 class="text-gray-900 text-base md:text-lg font-semibold mb-3 text-center line-clamp-2 min-h-[48px]">
                        {{ $product->name }}
                    </h3>

                    <!-- Rating and reviews section -->
                    <div class="flex items-center justify-center gap-2 mb-3">
                        <div class="flex items-center gap-1">
                            @for($i = 1; $i <= 5; $i++)
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 {{ $i <= round($avgRating) ? 'text-yellow-400' : 'text-gray-300' }}" fill="currentColor" viewBox="0 0 20 20">
                                    <polygon points="10 1.5 12.59 7.36 18.9 7.97 14.18 12.14 15.45 18.36 10 15.27 4.55 18.36 5.82 12.14 1.1 7.97 7.41 7.36 10 1.5" />
                                </svg>
                            @endfor
                        </div>
                        <span class="text-sm text-gray-600">{{ $avgRating }}/5 • {{ $reviewsCount }} đánh giá</span>
                    </div>

                    <div class="mt-2">
                        <div class="flex items-end justify-between gap-2">
                            <div class="flex flex-col">
                                <span class="text-rose-600 text-lg font-bold">{{ number_format($product->price_sale) }}đ</span>
                                <span class="text-gray-500 line-through text-sm">{{ number_format($product->price_buy) }}đ</span>
                            </div>
                        </div>
                        <div class="mt-3">
                            <a href="{{ route('site.product.detail', ['slug' => $product->slug]) }}"
                               class="w-full inline-flex items-center justify-center gap-2 rounded-full bg-black text-white px-4 py-2 text-sm font-medium hover:bg-gray-800 transition-colors shadow-md">
                                Xem ngay <i class="fa-solid fa-arrow-right text-xs"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>

<!-- SweetAlert2 CDN -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
function selectVariantSale(button, productId, variantName) {
    // Reset all buttons in this product card
    const productCard = button.closest('.group');
    const allButtons = productCard.querySelectorAll('.variant-select-btn');
    allButtons.forEach(btn => {
        btn.classList.remove('bg-black', 'text-white', 'border-black');
        btn.classList.add('border-gray-200', 'text-gray-700', 'hover:border-black', 'hover:bg-gray-50');
    });
    
    // Activate selected button
    button.classList.add('bg-black', 'text-white', 'border-black');
    button.classList.remove('border-gray-200', 'text-gray-700', 'hover:border-black', 'hover:bg-gray-50');
    
    // Update variant input
    const variantInput = productCard.querySelector('.variant-input');
    if (variantInput) {
        variantInput.value = variantName;
    }
    
    // Update prices if needed
    const priceBuy = parseFloat(button.getAttribute('data-price-buy') || '0');
    const priceSale = parseFloat(button.getAttribute('data-price-sale') || '0');
    
    if (priceSale > 0) {
        // Update sale price
        const priceElement = productCard.querySelector('.text-rose-600');
        if (priceElement) {
            priceElement.textContent = new Intl.NumberFormat().format(priceSale) + 'đ';
        }
        
        // Update original price
        const originalPriceElement = productCard.querySelector('.text-gray-500');
        if (originalPriceElement) {
            originalPriceElement.textContent = new Intl.NumberFormat().format(priceBuy) + 'đ';
        }
    }
}

function addToCartWithAlert(productId, productName, selectedVariant) {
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
    formData.append('qty', '1');
    if (selectedVariant) {
        formData.append('variant', selectedVariant);
    }

    // Send AJAX request
    fetch(`/addcart/${productId}`, {
        method: 'POST',
        body: formData,
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Success alert
            Swal.fire({
                icon: 'success',
                title: 'Đã thêm vào giỏ hàng!',
                html: `
                    <div class="text-center">
                        <div class="text-lg font-semibold text-gray-800 mb-2">${productName}</div>
                        ${selectedVariant ? `<div class="text-sm text-gray-600">Dung tích: <span class="font-medium">${selectedVariant}</span></div>` : ''}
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
            // Error alert
            Swal.fire({
                icon: 'error',
                title: 'Có lỗi xảy ra!',
                text: data.message || 'Không thể thêm sản phẩm vào giỏ hàng. Vui lòng thử lại.',
                confirmButtonText: 'Thử lại',
                confirmButtonColor: '#dc2626'
            });
        }
    })
    .catch(error => {
        console.error('Error:', error);
        Swal.fire({
            icon: 'error',
            title: 'Có lỗi xảy ra!',
            text: 'Không thể kết nối đến máy chủ. Vui lòng thử lại.',
            confirmButtonText: 'Thử lại',
            confirmButtonColor: '#dc2626'
        });
    });
}
</script> 