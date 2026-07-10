// Product Variant Handler for Beverage E-commerce Website
// Manages Shopee-like variant selection with Type & Volume, price updates, stock updates, and image changes.

(function () {
    let selectedType = null;
    let selectedVolume = null;
    let selectedVariant = null;

    // Dom elements
    let variantIdInput = null;
    let priceDisplay = null;
    let stockDisplay = null;
    let mainImage = null;
    let variantWarningMessage = null;
    let btnAddToCart = null;
    let btnBuyNow = null;

    function init() {
        variantIdInput = document.getElementById('variantIdInput');
        priceDisplay = document.getElementById('priceDisplay');
        stockDisplay = document.getElementById('stockDisplay');
        mainImage = document.getElementById('mainImage');
        variantWarningMessage = document.getElementById('variantWarningMessage');
        
        // Find Add To Cart and Buy Now buttons by onclick handler
        document.querySelectorAll('button[onclick]').forEach(btn => {
            const onclick = btn.getAttribute('onclick') || '';
            if (onclick.includes('addToCartWithAlert')) btnAddToCart = btn;
            if (onclick.includes('buyNow')) btnBuyNow = btn;
        });

        // Initialize state
        updateVariantState();
    }

    function selectType(type, element) {
        const activeClasses = ['border-teal-500', 'text-teal-600', 'bg-teal-50/20', 'ring-2', 'ring-teal-100'];
        const inactiveClasses = ['border-slate-200', 'text-slate-700', 'bg-white'];

        if (selectedType === type) {
            // Deselect
            selectedType = null;
            element.classList.remove(...activeClasses);
            element.classList.add(...inactiveClasses);
        } else {
            selectedType = type;
            document.querySelectorAll('.variant-type-btn').forEach(btn => {
                btn.classList.remove(...activeClasses);
                btn.classList.add(...inactiveClasses);
            });
            element.classList.remove(...inactiveClasses);
            element.classList.add(...activeClasses);
        }

        updateAvailability();
        updateVariantState();
    }

    function selectVolume(volume, element) {
        const activeClasses = ['border-teal-500', 'text-teal-600', 'bg-teal-50/20', 'ring-2', 'ring-teal-100'];
        const inactiveClasses = ['border-slate-200', 'text-slate-700', 'bg-white'];

        if (selectedVolume === volume) {
            // Deselect
            selectedVolume = null;
            element.classList.remove(...activeClasses);
            element.classList.add(...inactiveClasses);
        } else {
            selectedVolume = volume;
            document.querySelectorAll('.variant-volume-btn').forEach(btn => {
                btn.classList.remove(...activeClasses);
                btn.classList.add(...inactiveClasses);
            });
            element.classList.remove(...inactiveClasses);
            element.classList.add(...activeClasses);
        }

        updateAvailability();
        updateVariantState();
    }

    // Disable volume/type buttons that are not available for the currently selected options
    function updateAvailability() {
        const variants = window.productVariants || [];
        const activeClasses = ['border-teal-500', 'text-teal-600', 'bg-teal-50/20', 'ring-2', 'ring-teal-100'];
        const inactiveClasses = ['border-slate-200', 'text-slate-700', 'bg-white'];
        
        // If type selected, check which volumes are available
        if (selectedType) {
            const availableVolumes = variants
                .filter(v => v.type === selectedType && v.status === 1)
                .map(v => v.volume);

            document.querySelectorAll('.variant-volume-btn').forEach(btn => {
                const vol = btn.innerText.trim();
                if (availableVolumes.includes(vol)) {
                    btn.disabled = false;
                    btn.classList.remove('opacity-40', 'cursor-not-allowed');
                } else {
                    btn.disabled = true;
                    btn.classList.add('opacity-40', 'cursor-not-allowed');
                    if (selectedVolume === vol) {
                        // deselect if selected volume becomes unavailable
                        selectedVolume = null;
                        btn.classList.remove(...activeClasses);
                        btn.classList.add(...inactiveClasses);
                    }
                }
            });
        } else {
            // Reset disabled states for volumes
            document.querySelectorAll('.variant-volume-btn').forEach(btn => {
                btn.disabled = false;
                btn.classList.remove('opacity-40', 'cursor-not-allowed');
            });
        }

        // If volume selected, check which types are available
        if (selectedVolume) {
            const availableTypes = variants
                .filter(v => v.volume === selectedVolume && v.status === 1)
                .map(v => v.type);

            document.querySelectorAll('.variant-type-btn').forEach(btn => {
                const typ = btn.innerText.trim();
                if (availableTypes.includes(typ)) {
                    btn.disabled = false;
                    btn.classList.remove('opacity-40', 'cursor-not-allowed');
                } else {
                    btn.disabled = true;
                    btn.classList.add('opacity-40', 'cursor-not-allowed');
                    if (selectedType === typ) {
                        // deselect if selected type becomes unavailable
                        selectedType = null;
                        btn.classList.remove(...activeClasses);
                        btn.classList.add(...inactiveClasses);
                    }
                }
            });
        } else {
            // Reset disabled states for types
            document.querySelectorAll('.variant-type-btn').forEach(btn => {
                btn.disabled = false;
                btn.classList.remove('opacity-40', 'cursor-not-allowed');
            });
        }
    }

    function updateVariantState() {
        const variants = window.productVariants || [];
        const hasTypes = document.querySelectorAll('.variant-type-btn').length > 0;
        const hasVolumes = document.querySelectorAll('.variant-volume-btn').length > 0;

        // Determine if selection is complete
        let isSelectionComplete = true;
        if (hasTypes && !selectedType) isSelectionComplete = false;
        if (hasVolumes && !selectedVolume) isSelectionComplete = false;

        if (isSelectionComplete && (selectedType || selectedVolume)) {
            // Find variant
            selectedVariant = variants.find(v => {
                const matchType = !hasTypes || v.type === selectedType;
                const matchVolume = !hasVolumes || v.volume === selectedVolume;
                return matchType && matchVolume && v.status === 1;
            });
        } else {
            selectedVariant = null;
        }

        const formatter = new Intl.NumberFormat('vi-VN');

        if (selectedVariant) {
            // Update Price
            const buy = parseFloat(selectedVariant.price_buy || '0');
            const sale = parseFloat(selectedVariant.price_sale || '0');
            const actualPrice = (sale > 0) ? sale : buy;

            if (priceDisplay) {
                const priceClass = 'text-3xl font-black tracking-tight text-transparent bg-clip-text bg-gradient-to-r from-cyan-600 to-teal-600 sm:text-4xl';
                if (sale > 0) {
                    const pct = buy > 0 ? Math.round(100 - (sale / buy) * 100) : 0;
                    priceDisplay.innerHTML = `
                        <span class="text-base font-medium text-slate-400 line-through">₫${formatter.format(buy)}</span>
                        <span class="${priceClass}">₫${formatter.format(sale)}</span>
                        <span class="rounded-lg bg-gradient-to-r from-rose-500 to-pink-500 px-2.5 py-1 text-xs font-bold text-white shadow-sm">Tiết kiệm ${pct}%</span>
                    `;
                } else {
                    priceDisplay.innerHTML = `<span class="${priceClass}">₫${formatter.format(buy)}</span>`;
                }
            }

            // Update Stock
            if (stockDisplay) {
                stockDisplay.textContent = `${selectedVariant.qty} sản phẩm có sẵn`;
            }

            // Update Thumbnail
            if (selectedVariant.thumbnail && mainImage) {
                mainImage.src = `/images/product/${selectedVariant.thumbnail}`;
            }

            // Update variant input
            if (variantIdInput) {
                variantIdInput.value = selectedVariant.id;
            }

            // Hide warning
            if (variantWarningMessage) {
                variantWarningMessage.classList.add('hidden');
            }

            // Enable buttons
            if (btnAddToCart) {
                btnAddToCart.disabled = false;
                btnAddToCart.classList.remove('opacity-50', 'cursor-not-allowed');
            }
            if (btnBuyNow) {
                btnBuyNow.disabled = false;
                btnBuyNow.classList.remove('opacity-50', 'cursor-not-allowed');
            }
        } else {
            // Reset to range display or prompt
            if (variantIdInput) {
                variantIdInput.value = '';
            }

            if (priceDisplay && window.productPriceRange) {
                const range = window.productPriceRange;
                const priceClass = 'text-3xl font-black tracking-tight text-transparent bg-clip-text bg-gradient-to-r from-cyan-600 to-teal-600 sm:text-4xl';
                if (range.min_actual === range.max_actual) {
                    priceDisplay.innerHTML = `<span class="${priceClass}">₫${formatter.format(range.min_actual)}</span>`;
                } else {
                    priceDisplay.innerHTML = `<span class="${priceClass}">₫${formatter.format(range.min_actual)} – ₫${formatter.format(range.max_actual)}</span>`;
                }
            }

            if (stockDisplay && window.productTotalStock !== undefined) {
                stockDisplay.textContent = `${window.productTotalStock} sản phẩm có sẵn`;
            }

            // Show warning
            if (variantWarningMessage) {
                variantWarningMessage.classList.remove('hidden');
            }

            // Disable buttons visual if product is variable
            if (variants.length > 0) {
                if (btnAddToCart) {
                    btnAddToCart.classList.add('opacity-50', 'cursor-not-allowed');
                }
                if (btnBuyNow) {
                    btnBuyNow.classList.add('opacity-50', 'cursor-not-allowed');
                }
            }
        }
    }

    // Expose select functions to global scope
    window.selectType = selectType;
    window.selectVolume = selectVolume;

    // Run on load
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();
