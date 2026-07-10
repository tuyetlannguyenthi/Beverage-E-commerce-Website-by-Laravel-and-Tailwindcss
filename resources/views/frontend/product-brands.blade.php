<x-layout-site>
    <div class="bg-slate-50 py-12 border-b border-slate-100">
        <div class="container mx-auto px-4 text-center">
            <h1 class="text-4xl md:text-5xl font-black text-slate-900 tracking-tight mb-4">THƯƠNG HIỆU ĐỐI TÁC</h1>
            <p class="text-slate-500 max-w-2xl mx-auto">
                Khám phá những thương hiệu đồ uống hàng đầu thế giới, mang đến cho bạn những trải nghiệm hương vị tinh tế và chất lượng vượt trội.
            </p>
        </div>
    </div>

    <div class="container mx-auto max-w-7xl px-4 py-20">
        @if($brands->count() > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                @foreach($brands as $brand)
                    <a href="{{ route('site.product.brand', ['slug' => $brand->slug ?: $brand->id]) }}" 
                       class="group bg-white rounded-[2rem] p-8 border border-slate-100 shadow-sm hover:shadow-2xl hover:-translate-y-2 transition-all duration-500 flex flex-col items-center text-center">
                        
                        <div class="w-full aspect-square mb-6 flex items-center justify-center p-4 bg-slate-50 rounded-3xl group-hover:bg-white transition-colors duration-500">
                            @if($brand->image)
                                <img class="max-h-full max-w-full object-contain grayscale group-hover:grayscale-0 transition-all duration-700" 
                                     src="{{ asset('images/brand/' . $brand->image) }}" 
                                     alt="{{ $brand->name }}">
                            @else
                                <div class="text-4xl font-black text-slate-200 group-hover:text-slate-900 transition-colors">
                                    {{ mb_substr($brand->name, 0, 1) }}
                                </div>
                            @endif
                        </div>

                        <h2 class="text-xl font-bold text-slate-900 mb-3 group-hover:text-blue-600 transition-colors">
                            {{ $brand->name }}
                        </h2>
                        
                        <p class="text-sm text-slate-500 line-clamp-2 mb-6">
                            {{ $brand->description ?? 'Thương hiệu uy tín với nhiều sản phẩm chất lượng cao, mang lại giá trị bền vững cho khách hàng.' }}
                        </p>

                        <div class="mt-auto px-6 py-2 rounded-full border border-slate-200 text-xs font-bold uppercase tracking-widest text-slate-400 group-hover:bg-black group-hover:text-white group-hover:border-black transition-all">
                            Xem sản phẩm
                        </div>
                    </a>
                @endforeach
            </div>

            <div class="mt-16 flex justify-center">
                {{ $brands->appends(request()->all())->links('vendor.pagination.tailwind') }}
            </div>
        @else
            <div class="max-w-md mx-auto text-center py-20">
                <div class="w-24 h-24 bg-slate-100 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fa-solid fa-tag text-3xl text-slate-300"></i>
                </div>
                <h3 class="text-2xl font-bold text-slate-900 mb-4">Chưa có thương hiệu</h3>
                <p class="text-slate-500 mb-8">Chúng tôi đang cập nhật thêm nhiều thương hiệu mới. Vui lòng quay lại sau.</p>
                <a href="{{ route('site.home') }}" class="inline-flex items-center justify-center px-8 py-3 rounded-full bg-black text-white font-bold uppercase tracking-widest hover:bg-slate-800 transition-all shadow-lg">
                    Quay về trang chủ
                </a>
            </div>
        @endif
    </div>
</x-layout-site>
