<div class="sidebar-brands mb-10">
    <h3 class="text-lg font-black text-slate-900 uppercase tracking-widest mb-6 pb-2 border-b-2 border-black inline-block">
        Thương hiệu
    </h3>
    <div class="space-y-2">
        @foreach($brands as $branditem)
            <a href="{{ route('site.product.brand', ['slug' => $branditem->slug ?: $branditem->id]) }}" 
               class="flex items-center justify-between p-3 rounded-xl hover:bg-white hover:shadow-md transition-all group {{ request()->route('slug') == $branditem->slug ? 'bg-white shadow-sm ring-1 ring-slate-100' : '' }}">
                <span class="text-sm font-medium text-slate-600 group-hover:text-black transition-colors">{{ $branditem->name }}</span>
                <i class="fa-solid fa-chevron-right text-[10px] text-slate-300 group-hover:text-black transition-colors"></i>
            </a>
        @endforeach
    </div>
</div>
