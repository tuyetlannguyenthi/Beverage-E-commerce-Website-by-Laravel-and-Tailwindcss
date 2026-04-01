<x-layout-site>
    <!-- Search block under menu, not overlapping -->
    <div class="container mx-auto max-w-4xl px-4 pt-3 md:pt-5">
        <form action="{{ route('site.product.index') }}" method="GET" aria-label="Tìm kiếm sản phẩm" class="mx-auto max-w-3xl">
            <div class="rounded-full bg-gradient-to-r from-black to-slate-700 p-[2px] shadow-2xl transition focus-within:shadow-[0_10px_30px_rgba(0,0,0,0.25)]">
                <div class="flex items-center bg-white rounded-full overflow-hidden">
                    <div class="pl-4 pr-2 text-slate-500">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-5 h-5 md:w-6 md:h-6">
                            <path fill-rule="evenodd" d="M10.5 3a7.5 7.5 0 015.93 12.21l4.19 4.19a.75.75 0 11-1.06 1.06l-4.19-4.19A7.5 7.5 0 1110.5 3zm0 1.5a6 6 0 100 12 6 6 0 000-12z" clip-rule="evenodd" />
                        </svg>
                    </div>
                    <input name="q" value="{{ request('q') }}" placeholder="Tìm kiếm nước giải khát, thương hiệu, dung tích…"
                           class="flex-1 px-2 md:px-3 py-2.5 md:py-3 text-sm md:text-base text-slate-900 bg-transparent placeholder-slate-400 focus:outline-none" />
                           <button class="px-5 md:px-6 py-2.5 md:py-3 bg-black hover:bg-slate-900 active:bg-black text-white font-semibold text-sm md:text-base rounded-full transition-colors">Tìm</button>
                </div>
            </div>
        </form>
    </div>

    <x-main-slideshow />
    
    <!-- Các component khác -->
  
    <x-product-sale />
    <script src="https://app.tudongchat.com/js/chatbox.js"></script>
<script>
  const tudong_chatbox = new TuDongChat('DywHKt-QZybuW8wuWtYLa')
  tudong_chatbox.initial()
</script>
</x-layout-site>

