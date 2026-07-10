<div class="max-w-[1500px] mx-auto px-4 py-6">
    <div class="bg-white rounded-[14px] p-6 shadow-lg">
        <div class="grid grid-cols-4 gap-8">
            {{-- Feature items using banner images --}}
            @php
                $items = [
                    ['slug' => 'deal', 'label' => 'Deal Từ 1.000Đ', 'image' => 'feature/deal-hero.png'],
                    ['slug' => 'home', 'label' => 'Shopee Home', 'image' => 'feature/home-hero.png'],
                    ['slug' => 'vip', 'label' => 'Khách Hàng Thân Thiết', 'image' => 'feature/vip-hero.jpg'],
                    ['slug' => 'voucher', 'label' => 'Mã Giảm Giá', 'image' => 'feature/voucher-hero.png'],
                ];
            @endphp

            @foreach($items as $it)
                <a href="{{ route('site.feature.show', $it['slug']) }}" class="group flex flex-col items-center text-center hover:scale-110 transition-all">
                    @php $imgPath = 'images/' . $it['image']; @endphp
                    <div class="w-20 h-20 rounded-xl bg-gradient-to-br from-sky-50 to-white flex items-center justify-center overflow-hidden border border-slate-100 mb-3 shadow-sm">
                        @if(file_exists(public_path($imgPath)))
                            <img src="{{ asset($imgPath) }}" alt="{{ $it['label'] }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-300">
                        @else
                            <div class="w-full h-full flex items-center justify-center bg-white rounded-xl">
                                <svg width="40" height="40" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <rect width="24" height="24" rx="4" fill="#F1F5F9"/>
                                    <path d="M7 11l3 3 7-7" stroke="#94A3B8" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </div>
                        @endif
                    </div>
                    <div class="text-xs text-slate-700 font-semibold line-clamp-2">{{ $it['label'] }}</div>
                </a>
            @endforeach
        </div>
    </div>
</div>
