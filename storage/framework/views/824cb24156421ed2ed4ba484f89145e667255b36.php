<div class="relative w-full overflow-hidden" id="heroSlider">
    <div class="overflow-hidden relative w-full">
        <div class="flex transition-transform duration-700 cubic-bezier(0.4, 0, 0.2, 1)" id="slider">
            <?php $__currentLoopData = $banners; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $banner): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="min-w-full relative">
                    <img src="<?php echo e(asset('images/banner/' . $banner->image)); ?>" 
                         alt="<?php echo e($banner->name); ?>"
                         class="w-full h-auto min-h-[400px] md:min-h-[600px] lg:min-h-[750px] object-cover select-none block" 
                         loading="lazy">
                    
                    <div class="absolute inset-0 bg-gradient-to-t from-black/40 via-transparent to-transparent pointer-events-none"></div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>

    <button class="absolute left-6 top-1/2 -translate-y-1/2 bg-white/20 hover:bg-white/90 backdrop-blur-md p-4 rounded-full shadow-2xl transition-all group" 
            onclick="moveSlide(-1)" aria-label="Slide trước">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white group-hover:text-black transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
        </svg>
    </button>
    <button class="absolute right-6 top-1/2 -translate-y-1/2 bg-white/20 hover:bg-white/90 backdrop-blur-md p-4 rounded-full shadow-2xl transition-all group"
            onclick="moveSlide(1)" aria-label="Slide sau">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white group-hover:text-black transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
        </svg>
    </button>

    <div class="absolute bottom-8 left-1/2 -translate-x-1/2 flex space-x-3">
        <?php $__currentLoopData = $banners; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $banner): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <button class="indicator h-1.5 transition-all duration-300 rounded-full bg-white/40 hover:bg-white"
                    onclick="currentSlide(<?php echo e($key); ?>)" aria-label="Slide <?php echo e($key + 1); ?>"></button>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</div>

<style>
    /* Thanh indicator dài ra khi active giống các web cao cấp */
    .indicator.active {
        width: 2rem;
        background-color: white !important;
    }
    .indicator:not(.active) {
        width: 0.75rem;
    }
</style>

<script>
(() => {
    const slider = document.getElementById('slider');
    if (!slider) return;

    const indicators = document.querySelectorAll('#heroSlider .indicator');
    const totalSlides = <?php echo e(count($banners)); ?>;
    let currentIndex = 0;

    function updateSlider() {
        slider.style.transform = `translateX(-${currentIndex * 100}%)`;
        indicators.forEach((ind, idx) => {
            ind.classList.toggle('active', idx === currentIndex);
        });
    }

    window.moveSlide = (direction) => {
        currentIndex = (currentIndex + direction + totalSlides) % totalSlides;
        updateSlider();
    };

    window.currentSlide = (index) => {
        currentIndex = index;
        updateSlider();
    };

    let timer = setInterval(() => window.moveSlide(1), 6000);
    const root = document.getElementById('heroSlider');
    root?.addEventListener('mouseenter', () => clearInterval(timer));
    root?.addEventListener('mouseleave', () => {
        clearInterval(timer);
        timer = setInterval(() => window.moveSlide(1), 6000);
    });

    updateSlider();
})();
</script><?php /**PATH D:\Ổ Đĩa D\NguyenThiTuyetLan\nguyenthituyetlan_CDTT\resources\views/components/main-slideshow.blade.php ENDPATH**/ ?>