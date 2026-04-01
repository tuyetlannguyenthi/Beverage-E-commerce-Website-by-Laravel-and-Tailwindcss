<div class="relative rounded-2xl overflow-hidden" id="heroSlider">
    <!-- Slideshow container -->
    <div class="overflow-hidden relative">
        <div class="flex transition-transform duration-500 ease-in-out" id="slider">
            @foreach($banners as $banner)
                <div class="min-w-full relative">
                    <img src="{{ asset('images/banner/' . $banner->image) }}" 
                         alt="{{ $banner->name }}"
                         class="w-full h-[360px] md:h-[420px] lg:h-[480px] object-cover select-none" loading="lazy">
                    <div class="absolute inset-0 bg-gradient-to-b from-black/0 via-black/0 to-black/20 pointer-events-none"></div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Navigation buttons -->
    <button class="absolute left-4 top-1/2 -translate-y-1/2 bg-white/30 hover:bg-white/50 p-2 rounded-full shadow" 
            onclick="moveSlide(-1)" aria-label="Slide trước">
        <i class="fas fa-chevron-left text-white text-xl"></i>
    </button>
    <button class="absolute right-4 top-1/2 -translate-y-1/2 bg-white/30 hover:bg-white/50 p-2 rounded-full shadow"
            onclick="moveSlide(1)" aria-label="Slide sau">
        <i class="fas fa-chevron-right text-white text-xl"></i>
    </button>

    <!-- Indicators -->
    <div class="absolute bottom-4 left-1/2 -translate-x-1/2 flex space-x-2">
        @foreach($banners as $key => $banner)
            <button class="indicator h-2 w-2 rounded-full bg-white/50 ring-1 ring-white/70 hover:bg-white transition-colors duration-200"
                    onclick="currentSlide({{ $key }})" aria-label="Chuyển đến slide {{ $key + 1 }}"></button>
        @endforeach
    </div>
</div>

<script>
(() => {
    const slider = document.getElementById('slider');
    if (!slider) return;

    const slides = slider.querySelectorAll(':scope > div');
    const indicators = document.querySelectorAll('#heroSlider .indicator');
    const totalSlides = slides.length;
    if (totalSlides === 0) return;

    let currentIndex = 0;

    function updateSlider() {
        slider.style.transform = `translateX(-${currentIndex * 100}%)`;
        indicators.forEach((ind, idx) => {
            ind.classList.toggle('bg-white', idx === currentIndex);
            ind.classList.toggle('bg-white/50', idx !== currentIndex);
            ind.classList.toggle('scale-110', idx === currentIndex);
        });
    }

    function move(direction) {
        currentIndex = (currentIndex + direction + totalSlides) % totalSlides;
        updateSlider();
    }

    function goTo(index) {
        currentIndex = index;
        updateSlider();
    }

    // expose for buttons
    window.moveSlide = move;
    window.currentSlide = goTo;

    // Auto slide with pause on hover
    let timer = setInterval(() => move(1), 5000);
    const root = document.getElementById('heroSlider');
    root?.addEventListener('mouseenter', () => { clearInterval(timer); });
    root?.addEventListener('mouseleave', () => { timer = setInterval(() => move(1), 5000); });

    updateSlider();
})();
</script> 