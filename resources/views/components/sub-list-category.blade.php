<ul class="list-none space-y-2">
    @forelse ($category_list ?? [] as $item)
        <li>
            <a href="{{ route('site.product.category', ['slug' => $item->slug]) }}" 
               class="group flex items-center gap-3 text-gray-800 hover:text-gray-900 transition-colors">
                {{-- Nếu không muốn dấu tròn nhỏ, bỏ luôn <span> này --}}
                {{-- <span class="h-2 w-2 rounded-full bg-gray-300 group-hover:bg-gray-800"></span> --}}
                <span class="text-[17px] md:text-lg font-semibold">{{ $item->name }}</span>
            </a>
        </li>
    @empty
        <p class="text-gray-500">Không có danh mục nào</p>
    @endforelse
</ul>
