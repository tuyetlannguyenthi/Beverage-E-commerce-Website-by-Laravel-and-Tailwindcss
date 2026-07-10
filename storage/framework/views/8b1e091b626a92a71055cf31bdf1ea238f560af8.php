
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

                        
                        <?php if(!empty($rv->admin_reply)): ?>
                            <div class="mt-4 rounded-xl border-l-4 border-cyan-500 bg-slate-50 p-4">
                                <div class="flex items-center gap-2">
                                    <div class="flex h-6 w-6 items-center justify-center rounded-full bg-cyan-100 text-[10px] font-bold text-cyan-700">
                                        Ad
                                    </div>
                                    <span class="text-xs font-bold text-cyan-800">Phản hồi từ shop</span>
                                </div>
                                <p class="mt-2 text-sm leading-relaxed text-slate-600"><?php echo e($rv->admin_reply); ?></p>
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

    
    <?php
        $userSite = session()->get('user_site');
        $hasDeliveredOrder = false;
        $alreadyReviewed = false;
        
        if ($userSite) {
            // Check xem đã có đơn hàng ĐÃ GIAO (status = 3) chứa sản phẩm này chưa
            $deliveredOrder = \App\Models\Order::where('user_id', $userSite['id'])
                ->where('status', 3)
                ->whereHas('details', fn($q) => $q->where('product_id', $product->id))
                ->first();
                
            if ($deliveredOrder) {
                $hasDeliveredOrder = true;
                
                // Check xem đơn hàng này đã review sản phẩm này chưa
                $alreadyReviewed = \App\Models\ProductReview::where('user_id', $userSite['id'])
                    ->where('product_id', $product->id)
                    ->where('order_id', $deliveredOrder->id)
                    ->exists();
            }
        }
    ?>

    <div class="mt-8 border-t border-slate-100 pt-8">
        <h3 class="mb-5 text-sm font-bold uppercase tracking-wide text-slate-700">Viết đánh giá của bạn</h3>
        
        <?php if(!$userSite): ?>
            <div class="rounded-2xl border border-dashed border-slate-200 bg-slate-50 p-6 text-center">
                <p class="text-sm text-slate-500 mb-3">Vui lòng đăng nhập bằng tài khoản thành viên để đánh giá sản phẩm.</p>
                <a href="<?php echo e(route('site.login')); ?>" class="inline-flex items-center justify-center rounded-xl bg-gradient-to-r from-cyan-500 to-teal-500 px-6 py-2 text-xs font-bold text-white shadow hover:from-cyan-600 hover:to-teal-600">
                    Đăng nhập ngay
                </a>
            </div>
        <?php elseif($isAdmin): ?>
            <div class="rounded-2xl border border-dashed border-amber-200 bg-amber-50/50 p-6 text-center">
                <p class="text-sm font-semibold text-amber-800">Tài khoản Admin không được phép tạo đánh giá ở giao diện Client.</p>
            </div>
        <?php elseif(!$hasDeliveredOrder): ?>
            <div class="rounded-2xl border border-dashed border-slate-200 bg-slate-50 p-6 text-center">
                <p class="text-sm text-slate-500"><i class="bi bi-info-circle me-1"></i> Bạn chỉ được đánh giá khi ĐÃ MUA hàng và đơn hàng đã chuyển sang trạng thái <strong>"Đã giao hàng thành công"</strong>.</p>
            </div>
        <?php elseif($alreadyReviewed): ?>
            <div class="rounded-2xl border border-teal-200 bg-teal-50 p-6 text-center">
                <p class="text-sm font-bold text-teal-800"><i class="bi bi-check2-circle me-1"></i> Bạn đã gửi đánh giá cho sản phẩm này trong đơn hàng của mình.</p>
                <span class="mt-2 inline-flex items-center gap-1 text-xs font-semibold text-teal-600">
                    Trạng thái: Đã đánh giá thành công
                </span>
            </div>
        <?php else: ?>
            
            <form action="<?php echo e(route('site.product.review.store', ['id' => $product->id])); ?>" method="POST"
                class="space-y-5 rounded-2xl bg-slate-50/80 p-6 ring-1 ring-slate-100">
                <?php echo csrf_field(); ?>
                <div class="flex flex-col gap-2 sm:flex-row sm:items-center">
                    <label class="w-[120px] flex-shrink-0 text-sm font-semibold text-slate-600">Chất lượng</label>
                    <div class="rating-stars flex cursor-pointer flex-row-reverse justify-end text-slate-200">
                        <?php $__currentLoopData = [5,4,3,2,1]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $star): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <input type="radio" id="star<?php echo e($star); ?>" name="rating" value="<?php echo e($star); ?>" class="hidden peer" <?php echo e($star === 5 ? 'checked' : ''); ?> required />
                            <label for="star<?php echo e($star); ?>" class="h-7 w-7 transition hover:text-amber-400 peer-checked:text-amber-400">
                                <svg class="h-full w-full fill-current" viewBox="0 0 14 14"><polygon points="7 -0.1 8.8 4.7 14 4.7 9.8 7.8 11.4 12.6 7 9.5 2.6 12.6 4.2 7.8 0 4.7 5.2 4.7 7 -0.1"/></svg>
                            </label>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                    <style>.rating-stars label:hover~label { color: #fbbf24; }</style>
                </div>
                <div class="flex flex-col gap-2 sm:flex-row">
                    <label class="w-[120px] flex-shrink-0 pt-2 text-sm font-semibold text-slate-600 font-medium">Người viết</label>
                    <input name="author_name" readonly value="<?php echo e($userSite['fullname'] ?? $userSite['name'] ?? 'Thành viên'); ?>"
                        class="flex-1 rounded-xl border border-slate-200 bg-slate-100 px-4 py-2.5 text-sm text-slate-500 shadow-sm outline-none cursor-not-allowed" />
                </div>
                <div class="flex flex-col gap-2 sm:flex-row">
                    <label class="w-[120px] flex-shrink-0 pt-2 text-sm font-semibold text-slate-600">Nhận xét</label>
                    <div class="flex-1">
                        <textarea name="content" rows="4" required minlength="3" maxlength="500"
                            class="w-full resize-none rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm shadow-sm focus:border-teal-400 focus:outline-none focus:ring-2 focus:ring-teal-100"
                            placeholder="Chia sẻ cảm nhận thật của bạn về sản phẩm (từ 3 đến 500 ký tự)..."></textarea>
                        <div class="mt-1 text-right text-[11px] text-slate-400" id="charCount">0/500 ký tự</div>
                    </div>
                </div>
                <div class="flex justify-end">
                    <button type="submit"
                        class="rounded-xl bg-gradient-to-r from-cyan-500 to-teal-500 px-8 py-2.5 text-sm font-bold text-white shadow-md shadow-cyan-200/50 transition hover:from-cyan-600 hover:to-teal-600">
                        Gửi đánh giá
                    </button>
                </div>
            </form>
            <script>
                document.querySelector('textarea[name="content"]').addEventListener('input', function() {
                    document.getElementById('charCount').textContent = this.value.length + '/500 ký tự';
                });
            </script>
        <?php endif; ?>
    </div>
</div>
<?php /**PATH D:\Ổ Đĩa D\NguyenThiTuyetLan\nguyenthituyetlan_CDTT\resources\views/frontend/product/partials/comments.blade.php ENDPATH**/ ?>