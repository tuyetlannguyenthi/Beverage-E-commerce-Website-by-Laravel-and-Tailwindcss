<?php $__env->startSection('title', 'Chi tiết Đơn Hàng #' . $orders->id); ?>

<?php $__env->startSection('content'); ?>
    <div class="main-content">
        <!-- 1. Khu vực Thông tin chung (Header) -->
        <div class="page-header d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="page-title text-2xl font-bold text-gray-800">Đơn hàng #<?php echo e($orders->id); ?></h1>
                <p class="page-subtitle text-gray-600 mt-1">
                    <i class="bi bi-calendar3 me-2"></i>Ngày đặt:
                    <?php echo e(\Carbon\Carbon::parse($orders->created_at)->format('d/m/Y - H:i')); ?>

                </p>
            </div>
            <div class="d-flex gap-2">
                <?php
                    $status = $orders->status;
                    $statusClasses = [
                        0 => 'bg-gray-100 text-gray-800 border-gray-200',
                        1 => 'bg-yellow-100 text-yellow-800 border-yellow-200',
                        2 => 'bg-blue-100 text-blue-800 border-blue-200',
                        3 => 'bg-green-100 text-green-800 border-green-200',
                        4 => 'bg-red-100 text-red-800 border-red-200',
                        5 => 'bg-purple-100 text-purple-800 border-purple-200',
                    ];
                    $statusLabels = \App\Models\Order::statusMap();
                ?>
                <span
                    class="inline-flex items-center px-4 py-2 rounded-lg text-sm font-bold border <?php echo e($statusClasses[$status] ?? 'bg-gray-100'); ?>">
                    <?php echo e($statusLabels[$status] ?? 'Không xác định'); ?>

                </span>

                <button onclick="window.print()" class="btn btn-outline-secondary px-4 py-2 rounded-lg">
                    <i class="bi bi-printer me-2"></i>In hóa đơn
                </button>

                <form action="<?php echo e(route('admin.order.delete', $orders->id)); ?>" method="GET"
                    onsubmit="return confirm('Bạn có chắc chắn muốn xóa đơn hàng này vào thùng rác?');">
                    <button type="submit" class="btn btn-danger px-4 py-2 rounded-lg">
                        <i class="bi bi-trash me-2"></i>Xóa đơn
                    </button>
                </form>

                <a href="<?php echo e(route('admin.order.index')); ?>" class="btn btn-light px-4 py-2 rounded-lg border">
                    <i class="bi bi-arrow-left me-2"></i>Quay lại
                </a>
            </div>
        </div>

        <!-- 2. Khu vực Định danh Hai bên (Bên Bán & Bên Mua) -->
        <div class="row g-4 mb-4">
            <!-- Cột Bên Bán (Thông tin Shop) -->
            <div class="col-md-6">
                <div class="card h-100 border-0 shadow-sm rounded-xl">
                    <div class="card-header bg-gray-50 border-0 py-3">
                        <h6 class="mb-0 text-gray-700 font-bold"><i class="bi bi-shop me-2 text-primary"></i>BÊN BÁN (SHOP
                            INFO)</h6>
                    </div>
                    <div class="card-body">
                        <div class="space-y-3">
                            <div>
                                <label class="text-xs text-gray-500 uppercase font-bold">Tên cửa hàng</label>
                                <div class="font-semibold text-gray-800"><?php echo e(config('app.name', 'Beverage Store')); ?></div>
                            </div>
                            <div>
                                <label class="text-xs text-gray-500 uppercase font-bold">Địa chỉ kho</label>
                                <div class="text-gray-700">79 Hồ Tùng Mậu, Mai Dịch, Cầu Giấy, Hà Nội</div>
                            </div>
                            <div>
                                <label class="text-xs text-gray-500 uppercase font-bold">Số điện thoại/Hotline</label>
                                <div class="text-gray-700">0987.654.321</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Cột Bên Mua (Thông tin Khách hàng) -->
            <div class="col-md-6">
                <div class="card h-100 border-0 shadow-sm rounded-xl">
                    <div class="card-header bg-gray-50 border-0 py-3">
                        <h6 class="mb-0 text-gray-700 font-bold"><i class="bi bi-person-badge me-2 text-success"></i>BÊN MUA
                            (CUSTOMER INFO)</h6>
                    </div>
                    <div class="card-body">
                        <div class="space-y-3">
                            <div class="row">
                                <div class="col-6">
                                    <label class="text-xs text-gray-500 uppercase font-bold">Người đặt</label>
                                    <div class="font-semibold text-gray-800"><?php echo e($orders->user->fullname ?? $orders->name); ?>

                                    </div>
                                </div>
                                <div class="col-6">
                                    <label class="text-xs text-gray-500 uppercase font-bold">Người nhận</label>
                                    <div class="font-semibold text-gray-800"><?php echo e($orders->name); ?></div>
                                </div>
                            </div>
                            <div>
                                <label class="text-xs text-gray-500 uppercase font-bold">Số điện thoại nhận hàng</label>
                                <div class="text-gray-700"><?php echo e($orders->phone); ?></div>
                            </div>
                            <div>
                                <label class="text-xs text-gray-500 uppercase font-bold">Địa chỉ giao hàng chi tiết</label>
                                <div class="text-gray-700"><?php echo e($orders->address); ?></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- 3. Khu vực Danh sách Sản phẩm (Snapshot) -->
        <div class="card border-0 shadow-sm rounded-xl mb-4">
            <div class="card-header bg-gray-50 border-0 py-3">
                <h6 class="mb-0 text-gray-700 font-bold"><i class="bi bi-box-seam me-2 text-indigo-500"></i>DANH SÁCH SẢN
                    PHẨM</h6>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="ps-4 py-3 text-xs font-bold text-gray-500 uppercase">Sản phẩm</th>
                                <th class="py-3 text-xs font-bold text-gray-500 uppercase text-center">Đơn giá</th>
                                <th class="py-3 text-xs font-bold text-gray-500 uppercase text-center">Số lượng</th>
                                <th class="pe-4 py-3 text-xs font-bold text-gray-500 uppercase text-end">Thành tiền</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $subtotal = 0; ?>
                            <?php $__currentLoopData = $orders->details; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $detail): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php $subtotal += ($detail->price * $detail->qty); ?>
                                <tr>
                                    <td class="ps-4">
                                        <div class="d-flex align-items-center">
                                            <img src="<?php echo e(asset('images/product/' . ($detail->product->thumbnail ?? 'default.png'))); ?>"
                                                class="rounded-lg object-cover me-3 shadow-sm"
                                                style="width: 50px; height: 50px;">
                                            <div>
                                                <div class="font-bold text-gray-800">
                                                    <?php echo e($detail->product->name ?? 'Sản phẩm không tồn tại'); ?></div>
                                                <div class="text-xs text-gray-500 italic"><?php echo e($detail->meta ?? ''); ?></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-center font-medium text-gray-700"><?php echo e(number_format($detail->price)); ?> đ</td>
                                    <td class="text-center">
                                        <span
                                            class="px-2 py-1 bg-gray-100 rounded text-gray-800 font-bold"><?php echo e($detail->qty); ?></span>
                                    </td>
                                    <td class="pe-4 text-end font-bold text-gray-900">
                                        <?php echo e(number_format($detail->price * $detail->qty)); ?> đ</td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <!-- 4. Khu vực Tổng kết & Thanh toán (Footer đơn hàng) -->
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm rounded-xl h-100">
                    <div class="card-header bg-gray-50 border-0 py-3">
                        <h6 class="mb-0 text-gray-700 font-bold"><i class="bi bi-wallet2 me-2 text-warning"></i>TỔNG KẾT &
                            THANH TOÁN</h6>
                    </div>
                    <div class="card-body">
                        <div class="space-y-3">
                            <div class="d-flex justify-between text-gray-600">
                                <span>Tiền hàng:</span>
                                <span class="font-semibold"><?php echo e(number_format($subtotal)); ?> đ</span>
                            </div>
                            <div class="d-flex justify-between text-gray-600">
                                <span>Phí vận chuyển:</span>
                                <span class="font-semibold">+ <?php echo e(number_format($orders->shipping_fee ?? 0)); ?> đ</span>
                            </div>
                            <?php if($orders->discount_total > 0): ?>
                                <div class="d-flex justify-between text-red-500">
                                    <span>Giảm giá (Voucher):</span>
                                    <span class="font-semibold">- <?php echo e(number_format($orders->discount_total)); ?> đ</span>
                                </div>
                            <?php endif; ?>
                            <hr class="my-2 border-gray-100">
                            <div class="d-flex justify-between text-xl font-bold text-blue-800">
                                <span>Tổng thanh toán:</span>
                                <span><?php echo e(number_format($subtotal + ($orders->shipping_fee ?? 0) - ($orders->discount_total ?? 0))); ?>

                                    đ</span>
                            </div>
                            <div class="mt-4 p-3 bg-blue-50 rounded-lg">
                                <label class="text-xs text-blue-600 uppercase font-bold">Phương thức thanh toán</label>
                                <div class="font-bold text-blue-800 mt-1">
                                    <i class="bi bi-credit-card me-2"></i><?php echo e(strtoupper($orders->payment ?? 'COD')); ?>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 5. Khu vực Trạng thái & Hàng lỗi (Phần nghiệp vụ mới) -->
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm rounded-xl h-100">
                    <div class="card-header bg-gray-50 border-0 py-3">
                        <h6 class="mb-0 text-gray-700 font-bold"><i class="bi bi-lightning-charge me-2 text-danger"></i>THAO
                            TÁC & NGHIỆP VỤ</h6>
                    </div>
                    <div class="card-body">
                        <div class="d-flex flex-wrap gap-2 mb-4">
                            <?php if($orders->status == 0): ?>
                                <button onclick="updateStatus(1)" class="btn btn-success rounded-lg px-4">
                                    <i class="bi bi-check2-circle me-2"></i>Xác nhận & Trừ kho
                                </button>
                                <button onclick="openCancelModal()" class="btn btn-danger rounded-lg px-4">
                                    <i class="bi bi-x-circle me-2"></i>Hủy đơn
                                </button>
                            <?php elseif($orders->status == 1): ?>
                                <button onclick="updateStatus(2)" class="btn btn-primary rounded-lg px-4">
                                    <i class="bi bi-truck me-2"></i>Bắt đầu giao hàng
                                </button>
                                <button onclick="openCancelModal()" class="btn btn-danger rounded-lg px-4">
                                    <i class="bi bi-x-circle me-2"></i>Hủy đơn
                                </button>
                            <?php elseif($orders->status == 2): ?>
                                <button onclick="updateStatus(3)" class="btn btn-success rounded-lg px-4">
                                    <i class="bi bi-house-check me-2"></i>Đã giao thành công
                                </button>
                                <button onclick="openCancelModal()" class="btn btn-danger rounded-lg px-4">
                                    <i class="bi bi-x-circle me-2"></i>Hủy đơn
                                </button>
                            <?php elseif($orders->status == 3): ?>
                                <button onclick="openReturnModal()"
                                    class="btn btn-purple rounded-lg px-4 bg-purple-600 text-white hover:bg-purple-700">
                                    <i class="bi bi-arrow-return-left me-2"></i>Hoàn trả hàng
                                </button>
                            <?php else: ?>
                                <div class="alert alert-light border w-100 rounded-lg">
                                    <i class="bi bi-info-circle me-2 text-gray-500"></i>Đơn hàng đã ở trạng thái kết thúc
                                    (Hủy/Hoàn), không thể thay đổi thêm.
                                </div>
                            <?php endif; ?>
                        </div>

                        <?php if($orders->status == 4 || $orders->status == 5): ?>
                            <div class="bg-red-50 p-4 rounded-xl border border-red-100">
                                <h6 class="text-red-800 font-bold mb-3"><i class="bi bi-info-square me-2"></i>Thông tin Hủy/Hoàn
                                </h6>
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="text-xs text-red-600 uppercase font-bold">Lý do</label>
                                        <div class="text-gray-800 font-medium">
                                            <?php echo e($orders->status == 4 ? $orders->cancel_reason : $orders->return_reason); ?></div>
                                    </div>
                                    <?php if($orders->status == 5): ?>
                                        <div class="col-md-6">
                                            <label class="text-xs text-red-600 uppercase font-bold">Phân loại hoàn</label>
                                            <div class="text-gray-800 font-medium">
                                                <?php if($orders->return_type == 'damaged'): ?>
                                                    <span class="badge bg-danger">Nhập kho Hàng lỗi</span>
                                                <?php else: ?>
                                                    <span class="badge bg-success">Nhập lại kho Bán</span>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- 6. Khu vực Nhật ký đơn hàng (Order Logs) -->
        <div class="card border-0 shadow-sm rounded-xl mt-4 mb-5">
            <div class="card-header bg-gray-50 border-0 py-3">
                <h6 class="mb-0 text-gray-700 font-bold"><i class="bi bi-clock-history me-2 text-gray-500"></i>NHẬT KÝ ĐƠN
                    HÀNG (TIMELINE)</h6>
            </div>
            <div class="card-body">
                <div class="timeline">
                    <?php $__empty_1 = true; $__currentLoopData = $orders->histories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $history): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <div class="timeline-item pb-4 position-relative ps-4 border-l-2 border-gray-100 ml-2">
                            <div class="timeline-marker position-absolute rounded-circle bg-gray-200 border-4 border-white shadow-sm"
                                style="width: 16px; height: 16px; left: -9px; top: 0;"></div>
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <div class="font-bold text-gray-800">
                                        <?php echo e(\App\Models\Order::statusMap()[$history->status] ?? 'Cập nhật'); ?>

                                    </div>
                                    <div class="text-sm text-gray-600 mt-1"><?php echo e($history->note); ?></div>
                                    <div class="text-xs text-gray-400 mt-1">
                                        <i class="bi bi-person me-1"></i>Thực hiện bởi:
                                        <?php echo e($history->user->fullname ?? 'Hệ thống'); ?>

                                    </div>
                                </div>
                                <div class="text-xs font-bold text-gray-400 bg-gray-50 px-2 py-1 rounded">
                                    <?php echo e($history->created_at->format('H:i - d/m/Y')); ?>

                                </div>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <div class="text-center text-gray-400 py-4 italic">Chưa có lịch sử hoạt động</div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Modals from previous turn (Keeping logic) -->
    <!-- Modal Hủy đơn -->
    <div class="modal fade" id="cancelModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content border-0 shadow-xl rounded-xl">
                <div class="modal-header bg-gray-50 rounded-t-xl">
                    <h5 class="modal-title font-bold text-gray-800">Hủy đơn hàng</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label font-bold text-gray-700">Lý do hủy</label>
                        <textarea id="cancelReason" class="form-control rounded-lg" rows="3"
                            placeholder="Nhập lý do hủy đơn hàng (Khách không nghe máy, khách đổi ý...)..."></textarea>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-light rounded-lg" data-bs-dismiss="modal">Đóng</button>
                    <button type="button" onclick="confirmCancel()" class="btn btn-danger rounded-lg px-4">Xác nhận hủy
                        đơn</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Hoàn hàng -->
    <div class="modal fade" id="returnModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content border-0 shadow-xl rounded-xl">
                <div class="modal-header bg-purple-50 rounded-t-xl">
                    <h5 class="modal-title font-bold text-purple-800">Xác nhận hoàn hàng</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-4">
                        <label class="form-label font-bold text-gray-700 mb-3">Tình trạng hàng hóa khi hoàn</label>
                        <div class="d-flex flex-column gap-3">
                            <label
                                class="d-flex align-items-center p-3 border rounded-lg cursor-pointer hover:bg-blue-50 transition-colors">
                                <input type="radio" name="returnType" value="normal" checked class="w-4 h-4 text-blue-600">
                                <div class="ms-3">
                                    <div class="font-bold text-gray-800">Hàng bình thường</div>
                                    <div class="text-xs text-gray-500">Sản phẩm còn nguyên vẹn, nhập lại kho để bán tiếp.
                                    </div>
                                </div>
                            </label>
                            <label
                                class="d-flex align-items-center p-3 border rounded-lg cursor-pointer hover:bg-red-50 transition-colors">
                                <input type="radio" name="returnType" value="damaged" class="w-4 h-4 text-red-600">
                                <div class="ms-3">
                                    <div class="font-bold text-red-600">Hàng hư hỏng / Lỗi</div>
                                    <div class="text-xs text-gray-500">Sản phẩm bị vỡ, hỏng, chuyển vào danh sách hàng lỗi.
                                    </div>
                                </div>
                            </label>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label font-bold text-gray-700">Lý do khách hoàn hàng</label>
                        <textarea id="returnReason" class="form-control rounded-lg" rows="3"
                            placeholder="Nhập lý do cụ thể (Chai bị vỡ trong lúc ship, hết hạn sử dụng...)..."></textarea>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-light rounded-lg" data-bs-dismiss="modal">Đóng</button>
                    <button type="button" onclick="confirmReturn()"
                        class="btn btn-purple bg-purple-600 text-white rounded-lg px-4">Xác nhận hoàn hàng</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function updateStatus(status) {
            Swal.fire({
                title: 'Xác nhận thay đổi?',
                text: "Bạn có chắc chắn muốn chuyển trạng thái đơn hàng này?",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Đồng ý',
                cancelButtonText: 'Hủy'
            }).then((result) => {
                if (result.isConfirmed) {
                    sendUpdate(status);
                }
            })
        }

        function openCancelModal() {
            var myModal = new bootstrap.Modal(document.getElementById('cancelModal'));
            myModal.show();
        }

        function confirmCancel() {
            const reason = document.getElementById('cancelReason').value;
            if (!reason) {
                Swal.fire('Lỗi', 'Vui lòng nhập lý do hủy', 'error');
                return;
            }
            sendUpdate(4, reason);
        }

        function openReturnModal() {
            var myModal = new bootstrap.Modal(document.getElementById('returnModal'));
            myModal.show();
        }

        function confirmReturn() {
            const reason = document.getElementById('returnReason').value;
            const returnType = document.querySelector('input[name="returnType"]:checked').value;
            if (!reason) {
                Swal.fire('Lỗi', 'Vui lòng nhập lý do hoàn hàng', 'error');
                return;
            }
            sendUpdate(5, reason, returnType);
        }

        function sendUpdate(status, reason = '', returnType = '') {
            fetch('<?php echo e(route("admin.order.changeStatus", $orders->id)); ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>'
                },
                body: JSON.stringify({
                    status: status,
                    reason: reason,
                    return_type: returnType
                })
            })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        Swal.fire('Thành công', data.message, 'success').then(() => {
                            location.reload();
                        });
                    } else {
                        Swal.fire('Lỗi', data.message, 'error');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    Swal.fire('Lỗi', 'Đã xảy ra lỗi kết nối', 'error');
                });
        }
    </script>

    <style>
        @media print {

            .btn,
            .page-header .d-flex,
            .card-header i,
            .card-body .d-flex.gap-2,
            .modal,
            script,
            style {
                display: none !important;
            }

            .main-content {
                padding: 0;
            }

            .card {
                border: 1px solid #eee !important;
                box-shadow: none !important;
            }

            .bg-gray-50 {
                background-color: #f9fafb !important;
            }
        }

        .timeline-item:last-child {
            border-left: none !important;
        }
    </style>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('backend.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\Ổ Đĩa D\NguyenThiTuyetLan\nguyenthituyetlan_CDTT\resources\views/backend/order/show.blade.php ENDPATH**/ ?>