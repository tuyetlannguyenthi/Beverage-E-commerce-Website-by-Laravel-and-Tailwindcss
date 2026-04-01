<aside class="lg:col-span-3">
    <h2 class="text-2xl font-bold mb-4"></h2>
    
    <div class="flex flex-wrap w-full justify-start gap-4">
        @foreach($brands as $branditem)
            <div class="flex-1 min-w-[150px] max-w-[180px] border rounded-xl bg-white hover:bg-blue-100 transition duration-200 p-3 text-center">
                <a href="{{ route('site.product.brand', ['slug' => $branditem->slug]) }}" class="text-black">
                    <h1 class="font-bold text-sm uppercase mb-0">{{ $branditem->name }}</h1>
                </a>
            </div>
        @endforeach
    </div>
</aside>
