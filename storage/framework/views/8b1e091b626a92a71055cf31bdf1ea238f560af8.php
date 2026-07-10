
<div class="pd-card rounded-[24px] p-6 sm:p-8">
    <h2 class="pd-section-title mb-6 text-base font-bold uppercase tracking-wide text-slate-800">
        Đánh giá sản phẩm
    </h2>

    
    <div class="mb-8 overflow-hidden rounded-2xl bg-gradient-to-br from-cyan-50 via-teal-50/50 to-emerald-50/30 p-6 ring-1 ring-cyan-100/60 sm:p-8">
        <div class="flex flex-col gap-6 sm:flex-row sm:items-center">
            <div class="flex flex-col items-center sm:items-start sm:pr-8 sm:border-r sm:border-cyan-100">
                <div class="text-5xl font-black text-transparent bg-clip-text bg-gradient-to-r from-cyan-600 to-teal-600"><?php echo e($avgRating); ?></div>
                <div class="mt-2 flex text-amber-400">
                    <?php for($i = 1; $i <= 5; $i++): ?>
                        <svg class="h-5 w-5 fill-current <?php echo e($i <= ceil($avgRating) ? 'text-amber-400' : 'text-slate-200'); ?>" viewBox="0 0 14 14">
                            <polygon points="7 -0.1 8.8 4.7 14 4.7 9.8 7.8 11.4 12.6 7 9.5 2.6 12.6 4.2 7.8 0 4.7 5.2 4.7 7 -0.1"/>
                        </svg>
                    <?php endfor; ?>
                </div>
                <p class="mt-1 text-sm text-slate-500"><?php echo e($reviewsCount); ?> đánh giá</p>
            </div>

            
            <div class="flex-1 space-y-1.5">
                <?php $__currentLoopData = [5,4,3,2,1]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $star): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php
                        $count = $ratingTotals[$star] ?? 0;
                        $pct = $reviewsCount > 0 ? round($count / $reviewsCount * 100) : 0;
                    ?>
                    <div class="flex items-center gap-2 text-xs">
                        <span class="w-8 text-right font-medium text-slate-500"><?php echo e($star); ?>★</span>
                        <div class="h-2 flex-1 overflow-hidden rounded-full bg-white/80 ring-1 ring-slate-100">
                            <div class="h-full rounded-full bg-gradient-to-r from-cyan-400 to-teal-500 transition-all" style="width: <?php echo e($pct); ?>%"></div>
                        </div>
                        <span class="w-8 text-slate-400"><?php echo e($count); ?></span>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>

        
        <div class="mt-6 flex flex-wrap gap-2">
            <button type="button"
                class="filter-button rounded-xl border border-teal-500 bg-teal-50 px-4 py-1.5 text-xs font-semibold text-teal-700 transition hover:bg-teal-100"
                data-filter="all" onclick="filterReviews(this)">Tất cả (<?php echo e($reviewsCount); ?>)</button>
            <?php $__currentLoopData = [5,4,3,2,1]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $star): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <button type="button"
                    class="filter-button rounded-xl border border-slate-200 bg-white px-4 py-1.5 text-xs font-semibold text-slate-600 transition hover:border-teal-400 hover:text-teal-600"
                    data-filter="<?php echo e($star); ?>" onclick="filterReviews(this)"><?php echo e($star); ?> sao (<?php echo e($ratingTotals[$star]); ?>)</button>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <button type="button"
                class="filter-button rounded-xl border border-slate-200 bg-white px-4 py-1.5 text-xs font-semibold text-slate-600 transition hover:border-teal-400 hover:text-teal-600"
                data-filter="comments" onclick="filterReviews(this)">Có bình luận (<?php echo e($commentsCount); ?>)</button>
            <button type="button"
                class="filter-button rounded-xl border border-slate-200 bg-white px-4 py-1.5 text-xs font-semibold text-slate-600 transition hover:border-teal-400 hover:text-teal-600"
                data-filter="media" onclick="filterReviews(this)">Có hình ảnh (<?php echo e($reviewImagesCount); ?>)</button>
        </div>
    </div>

    
    <div class="space-y-0">
        <?php if($product->reviews->count() > 0): ?>
            <?php $__currentLoopData = $product->reviews; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $rv): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="review-item flex gap-4 border-b border-slate-100 py-6 last:border-0"
                    data-rating="<?php echo e($rv->rating); ?>" data-content="<?php echo e(!empty($rv->content) ? 1 : 0); ?>"
                    data-media="<?php echo e(!empty($rv->image) ? 1 : 0); ?>">
                    <div class="flex h-11 w-11 flex-shrink-0 items-center justify-center overflow-hidden rounded-full bg-gradient-to-br from-cyan-100 to-teal-100 text-teal-600">
                        <i class="fa-solid fa-user text-sm"></i>
                    </div>
                    <div class="min-w-0 flex-1">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="text-sm font-bold text-slate-800"><?php echo e($rv->author_name ?? 'Ẩn danh'); ?></span>
                            <div class="flex text-amber-400">
                                <?php for($i = 1; $i <= 5; $i++): ?>
                                    <svg class="h-3 w-3 fill-current <?php echo e($i <= (int) ($rv->rating ?? 5) ? 'text-amber-400' : 'text-slate-200'); ?>" viewBox="0 0 14 14">
                                        <polygon points="7 -0.1 8.8 4.7 14 4.7 9.8 7.8 11.4 12.6 7 9.5 2.6 12.6 4.2 7.8 0 4.7 5.2 4.7 7 -0.1"/>
                                    </svg>
                                <?php endfor; ?>
                            </div>
                        </div>
                        <p class="mt-1 text-xs text-slate-400">
                            <?php echo e(\Carbon\Carbon::parse($rv->created_at ?? now())->format('d/m/Y H:i')); ?>

                        </p>
                        <?php if(!empty($rv->content)): ?>
                            <p class="mt-3 text-sm leading-relaxed text-slate-700 whitespace-pre-wrap"><?php echo e($rv->content); ?></p>
                        <?php endif; ?>
                        <?php if(!empty($rv->image)): ?>
                            <div class="mt-3">
                                <div class="h-[80px] w-[80px] overflow-hidden rounded-xl ring-2 ring-slate-100 transition hover:ring-teal-300">
                                    <img src="<?php echo e(asset('images/product/' . $rv->image)); ?>" class="h-full w-full object-cover" alt="review image">
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <?php else: ?>
            <div class="py-12 text-center">
                <div class="mx-auto mb-3 flex h-14 w-14 items-center justify-center rounded-full bg-slate-100 text-slate-400">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                </div>
                <p class="text-sm text-slate-500">Chưa có đánh giá nào. Hãy là người đầu tiên!</p>
            </div>
        <?php endif; ?>
    </div>

    
    <div class="mt-8 border-t border-slate-100 pt-8">
        <h3 class="mb-5 text-sm font-bold uppercase tracking-wide text-slate-700">Viết đánh giá của bạn</h3>
        <form action="<?php echo e(route('site.product.review.store', ['id' => $product->id])); ?>" method="POST"
            class="space-y-5 rounded-2xl bg-slate-50/80 p-6 ring-1 ring-slate-100">
            <?php echo csrf_field(); ?>
            <div class="flex flex-col gap-2 sm:flex-row sm:items-center">
                <label class="w-[120px] flex-shrink-0 text-sm font-semibold text-slate-600">Chất lượng</label>
                <div class="rating-stars flex cursor-pointer flex-row-reverse justify-end text-slate-200">
                    <?php $__currentLoopData = [5,4,3,2,1]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $star): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <input type="radio" id="star<?php echo e($star); ?>" name="rating" value="<?php echo e($star); ?>" class="hidden peer" <?php echo e($star === 1 ? 'checked' : ''); ?> />
                        <label for="star<?php echo e($star); ?>" class="h-7 w-7 transition hover:text-amber-400 peer-checked:text-amber-400">
                            <svg class="h-full w-full fill-current" viewBox="0 0 14 14"><polygon points="7 -0.1 8.8 4.7 14 4.7 9.8 7.8 11.4 12.6 7 9.5 2.6 12.6 4.2 7.8 0 4.7 5.2 4.7 7 -0.1"/></svg>
                        </label>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
                <style>.rating-stars label:hover~label { color: #fbbf24; }</style>
            </div>
            <div class="flex flex-col gap-2 sm:flex-row">
                <label class="w-[120px] flex-shrink-0 pt-2 text-sm font-semibold text-slate-600">Tên hiển thị</label>
                <input name="author_name" placeholder="Tên của bạn"
                    class="flex-1 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm shadow-sm focus:border-teal-400 focus:outline-none focus:ring-2 focus:ring-teal-100" />
            </div>
            <div class="flex flex-col gap-2 sm:flex-row">
                <label class="w-[120px] flex-shrink-0 pt-2 text-sm font-semibold text-slate-600">Nhận xét</label>
                <textarea name="content" rows="4"
                    class="flex-1 resize-none rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm shadow-sm focus:border-teal-400 focus:outline-none focus:ring-2 focus:ring-teal-100"
                    placeholder="Chia sẻ cảm nhận của bạn về sản phẩm..."></textarea>
            </div>
            <div class="flex justify-end">
                <button type="submit"
                    class="rounded-xl bg-gradient-to-r from-cyan-500 to-teal-500 px-8 py-2.5 text-sm font-bold text-white shadow-md shadow-cyan-200/50 transition hover:from-cyan-600 hover:to-teal-600">
                    Gửi đánh giá
                </button>
            </div>
        </form>
    </div>
</div>
<?php /**PATH D:\Ổ Đĩa D\NguyenThiTuyetLan\nguyenthituyetlan_CDTT\resources\views/frontend/product/partials/comments.blade.php ENDPATH**/ ?>