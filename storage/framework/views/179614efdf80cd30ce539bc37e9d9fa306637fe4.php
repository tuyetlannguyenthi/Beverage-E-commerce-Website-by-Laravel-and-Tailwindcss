<?php $__env->startSection('title', 'Hồ Sơ: ' . $user->fullname); ?>

<?php $__env->startPush('scripts'); ?>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>

    <?php
        $statusMap = \App\Models\Order::statusMap();
        $roleMap = [
            'admin' => ['label' => 'Quản trị viên', 'color' => '#ef4444', 'bg' => '#fef2f2', 'icon' => 'bi-shield-fill-check'],
            'vendor' => ['label' => 'Chủ đại lý', 'color' => '#8b5cf6', 'bg' => '#f5f3ff', 'icon' => 'bi-shop-window'],
            'customer' => ['label' => 'Khách hàng', 'color' => '#0ea5e9', 'bg' => '#f0f9ff', 'icon' => 'bi-person-fill'],
        ];
        $role = $roleMap[$user->roles] ?? $roleMap['customer'];
        $isActive = $user->status == 1;
        $totalOrders = $user->orders->count();
        // Tính tổng chi tiêu an toàn: cộng tất cả details đã eager-load
        $totalSpent = 0;
        foreach ($user->orders as $_o) {
            if ($_o->details && $_o->details->count() > 0) {
                foreach ($_o->details as $_d) {
                    $totalSpent += (float) ($_d->price ?? 0) * (int) ($_d->qty ?? 0);
                }
            }
        }
        $memberColors = ['bronze' => ['#92400e', '#fef3c7'], 'silver' => ['#374151', '#f3f4f6'], 'gold' => ['#92400e', '#fef08a'], 'diamond' => ['#1d4ed8', '#eff6ff']];
        $mc = $memberColors[$user->membership_level ?? 'bronze'] ?? $memberColors['bronze'];
    ?>

    <style>
        /* ─── User-Show Specific ─── */
        .up-sidebar-card {
            background: linear-gradient(155deg, #1e293b 0%, #0f172a 100%);
            border-radius: 20px;
            color: #fff;
            position: sticky;
            top: 88px;
            overflow: hidden;
        }

        .up-sidebar-card::before {
            content: '';
            position: absolute;
            top: -60px;
            right: -60px;
            width: 220px;
            height: 220px;
            background: radial-gradient(circle, rgba(99, 102, 241, .35) 0%, transparent 70%);
            pointer-events: none;
        }

        .up-avatar-wrap {
            position: relative;
            display: inline-block;
        }

        .up-avatar-wrap img {
            width: 110px;
            height: 110px;
            object-fit: cover;
            border-radius: 50%;
            border: 4px solid rgba(255, 255, 255, .2);
            box-shadow: 0 8px 32px rgba(0, 0, 0, .4);
        }

        .up-avatar-online {
            position: absolute;
            bottom: 6px;
            right: 6px;
            width: 18px;
            height: 18px;
            border-radius: 50%;
            border: 3px solid #1e293b;
        }

        .up-stat-box {
            background: rgba(255, 255, 255, .08);
            border: 1px solid rgba(255, 255, 255, .12);
            border-radius: 12px;
            padding: 12px 16px;
            text-align: center;
            flex: 1;
        }

        .up-stat-box .val {
            font-size: 1.3rem;
            font-weight: 800;
        }

        .up-stat-box .lbl {
            font-size: .72rem;
            color: rgba(255, 255, 255, .6);
            margin-top: 2px;
        }

        .up-info-row {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 0;
            border-bottom: 1px solid rgba(255, 255, 255, .08);
            font-size: .88rem;
        }

        .up-info-row:last-child {
            border-bottom: none;
        }

        .up-info-row .ico {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            background: rgba(255, 255, 255, .1);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .up-info-row .lbl {
            color: rgba(255, 255, 255, .5);
            font-size: .75rem;
        }

        .up-info-row .val {
            color: #fff;
            font-weight: 600;
            word-break: break-all;
        }

        .section-card {
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 2px 16px rgba(0, 0, 0, .07);
            overflow: hidden;
            margin-bottom: 22px;
            border: none !important;
        }

        .section-card:hover {
            transform: none;
            box-shadow: 0 4px 24px rgba(0, 0, 0, .11);
        }

        .section-hdr {
            padding: 16px 22px;
            border-bottom: 1px solid #f1f5f9;
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: #f8fafc;
        }

        .section-hdr h6 {
            margin: 0;
            font-weight: 800;
            color: #1e293b;
            font-size: .92rem;
            letter-spacing: .3px;
        }

        .section-hdr .ico-wrap {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: .9rem;
        }

        /* Address cards */
        .addr-card {
            border: 1.5px solid #e2e8f0;
            border-radius: 12px;
            padding: 16px;
            position: relative;
            transition: border-color .2s;
            background: #f8fafc;
        }

        .addr-card:hover {
            border-color: #6366f1;
        }

        .addr-card .default-badge {
            position: absolute;
            top: 10px;
            right: 12px;
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            color: #fff;
            font-size: .68rem;
            font-weight: 700;
            padding: 2px 9px;
            border-radius: 20px;
        }

        /* Order table */
        .order-table thead th {
            background: #f8fafc;
            color: #64748b;
            font-size: .78rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .5px;
            border: none;
            padding: 12px 16px;
        }

        .order-table tbody td {
            padding: 13px 16px;
            border: none;
            border-bottom: 1px solid #f1f5f9;
            vertical-align: middle;
            font-size: .9rem;
            background: #fff !important;
        }

        .order-table tbody tr:hover td {
            background: #f8fafc !important;
        }

        /* Status badges */
        .status-pill {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: .75rem;
            font-weight: 700;
        }

        /* Action buttons in sidebar */
        .action-btn {
            display: flex;
            align-items: center;
            gap: 10px;
            width: 100%;
            padding: 11px 16px;
            border-radius: 10px;
            border: none;
            cursor: pointer;
            font-weight: 700;
            font-size: .88rem;
            transition: all .2s;
            text-decoration: none;
        }

        .action-btn:hover {
            filter: brightness(1.08);
            transform: translateX(3px);
        }

        .action-btn .ico {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        /* Page header tweaks */
        .up-page-breadcrumb {
            font-size: .82rem;
            color: #94a3b8;
            margin-bottom: 6px;
        }

        .up-page-breadcrumb a {
            color: #6366f1;
            text-decoration: none;
        }

        .up-page-breadcrumb a:hover {
            text-decoration: underline;
        }
    </style>

    <div class="main-content" style="background: #f1f5f9; padding: 24px;">
        
        <div class="up-page-breadcrumb">
            <a href="<?php echo e(route('admin.user.index')); ?>"><i class="bi bi-people me-1"></i>Người dùng</a>
            <i class="bi bi-chevron-right mx-1" style="font-size:.7rem"></i>
            <span><?php echo e($user->fullname); ?></span>
        </div>
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="page-title" style="font-size:1.9rem">Hồ Sơ Người Dùng</h1>
            </div>
            <a href="<?php echo e(route('admin.user.index')); ?>" class="btn btn-outline-secondary btn-sm px-4">
                <i class="bi bi-arrow-left me-1"></i>Danh sách
            </a>
        </div>

        <div class="row g-4 align-items-start">

            
            <div class="col-lg-4 col-xl-3">

                
                <div class="up-sidebar-card p-4 mb-4 position-relative">
                    
                    <div class="text-center mb-4">
                        <div class="up-avatar-wrap mb-3">
                            <img src="<?php echo e(asset('images/user/' . ($user->thumbnail ?: 'default-user.png'))); ?>"
                                onerror="this.src='<?php echo e(asset('images/user/default-user.png')); ?>'">
                            <span class="up-avatar-online <?php echo e($isActive ? 'bg-success' : 'bg-danger'); ?>"></span>
                        </div>
                        <h5 class="fw-bold mb-1" style="font-size:1.1rem"><?php echo e($user->fullname); ?></h5>
                        <div style="color:rgba(255,255,255,.55); font-size:.82rem"><?php echo e(strtok($user->email, '@')); ?></div>

                        <div class="d-flex justify-content-center gap-2 mt-3 flex-wrap">
                            
                            <span
                                style="background:<?php echo e($role['bg']); ?>; color:<?php echo e($role['color']); ?>; border:1.5px solid <?php echo e($role['color']); ?>33; padding:4px 14px; border-radius:20px; font-size:.75rem; font-weight:700;">
                                <i class="bi <?php echo e($role['icon']); ?> me-1"></i><?php echo e($role['label']); ?>

                            </span>
                            
                            <span class="<?php echo e($isActive ? 'bg-success' : 'bg-danger'); ?> bg-opacity-20 px-3 py-1 rounded-pill"
                                style="font-size:.75rem; font-weight:700; color:<?php echo e($isActive ? '#22c55e' : '#ef4444'); ?>">
                                <i class="bi <?php echo e($isActive ? 'bi-check-circle' : 'bi-lock'); ?> me-1"></i>
                                <?php echo e($isActive ? 'Hoạt động' : 'Đã khóa'); ?>

                            </span>
                        </div>
                    </div>

                    
                    <div class="d-flex gap-2 mb-4">
                        <div class="up-stat-box">
                            <div class="val"><?php echo e($totalOrders); ?></div>
                            <div class="lbl">Đơn hàng</div>
                        </div>
                        <div class="up-stat-box">
                            <div class="val" style="font-size:1rem"><?php echo e(number_format($totalSpent / 1000)); ?>K</div>
                            <div class="lbl">Đã chi tiêu</div>
                        </div>
                        <div class="up-stat-box">
                            <div class="val">
                                <span
                                    style="background:<?php echo e($mc[1]); ?>; color:<?php echo e($mc[0]); ?>; font-size:.7rem; padding:2px 8px; border-radius:8px; font-weight:700; white-space:nowrap;">
                                    <?php echo e(strtoupper($user->membership_level ?? 'BRONZE')); ?>

                                </span>
                            </div>
                            <div class="lbl">Hạng thành viên</div>
                        </div>
                    </div>

                    
                    <div class="up-info-row">
                        <div class="ico"><i class="bi bi-hash" style="color:#818cf8"></i></div>
                        <div>
                            <div class="lbl">User ID</div>
                            <div class="val">#<?php echo e($user->id); ?></div>
                        </div>
                    </div>
                    <div class="up-info-row">
                        <div class="ico"><i class="bi bi-envelope" style="color:#38bdf8"></i></div>
                        <div style="min-width:0">
                            <div class="lbl">Email
                                <?php if($user->email_verified_at): ?>
                                    <span style="color:#22c55e; font-size:.65rem"> ✓ Đã xác thực</span>
                                <?php else: ?>
                                    <span style="color:#f59e0b; font-size:.65rem"> ⚠ Chưa xác thực</span>
                                <?php endif; ?>
                            </div>
                            <div class="val" style="font-size:.82rem"><?php echo e($user->email); ?></div>
                        </div>
                    </div>
                    <div class="up-info-row">
                        <div class="ico"><i class="bi bi-telephone" style="color:#34d399"></i></div>
                        <div>
                            <div class="lbl">Số điện thoại</div>
                            <div class="val"><?php echo e($user->phone ?: '—'); ?></div>
                        </div>
                    </div>
                    <div class="up-info-row">
                        <div class="ico"><i class="bi bi-person-badge" style="color:#fb923c"></i></div>
                        <div>
                            <div class="lbl">Giới tính</div>
                            <div class="val"><?php echo e($user->gender ?: '—'); ?></div>
                        </div>
                    </div>
                    <div class="up-info-row">
                        <div class="ico"><i class="bi bi-calendar3" style="color:#a78bfa"></i></div>
                        <div>
                            <div class="lbl">Ngày đăng ký</div>
                            <div class="val"><?php echo e($user->created_at->format('d/m/Y')); ?></div>
                        </div>
                    </div>
                    <div class="up-info-row">
                        <div class="ico"><i class="bi bi-clock-history" style="color:#64748b"></i></div>
                        <div>
                            <div class="lbl">Cập nhật lần cuối</div>
                            <div class="val"><?php echo e($user->updated_at->format('d/m/Y H:i')); ?></div>
                        </div>
                    </div>
                </div>

                
                <div class="section-card">
                    <div class="section-hdr">
                        <h6><i class="bi bi-lightning-charge-fill text-warning me-2"></i>THAO TÁC ADMIN</h6>
                    </div>
                    <div class="p-3 d-flex flex-column gap-2">
                        
                        <a href="<?php echo e(route('admin.user.edit', $user->id)); ?>" class="action-btn text-dark"
                            style="background:#f0f9ff; border:1.5px solid #bae6fd;">
                            <span class="ico" style="background:#dbeafe"><i class="bi bi-pencil-fill text-blue-600"
                                    style="color:#2563eb"></i></span>
                            Chỉnh sửa thông tin
                        </a>

                        
                        <button id="toggleStatusBtn" onclick="toggleStatus()" class="action-btn"
                            style="background:<?php echo e($isActive ? '#fff7ed' : '#f0fdf4'); ?>; border:1.5px solid <?php echo e($isActive ? '#fed7aa' : '#bbf7d0'); ?>; color:<?php echo e($isActive ? '#c2410c' : '#15803d'); ?>">
                            <span class="ico" style="background:<?php echo e($isActive ? '#ffedd5' : '#dcfce7'); ?>">
                                <i class="bi <?php echo e($isActive ? 'bi-lock-fill' : 'bi-unlock-fill'); ?>" id="toggleStatusIcon"></i>
                            </span>
                            <span id="toggleStatusText"><?php echo e($isActive ? 'Khóa tài khoản' : 'Mở khóa tài khoản'); ?></span>
                        </button>

                        
                        <button onclick="openPasswordModal()" class="action-btn"
                            style="background:#fdf4ff; border:1.5px solid #e9d5ff; color:#7c3aed;">
                            <span class="ico" style="background:#f3e8ff"><i class="bi bi-key-fill"
                                    style="color:#7c3aed"></i></span>
                            Đổi mật khẩu
                        </button>

                        
                        <form action="<?php echo e(route('admin.user.delete', $user->id)); ?>" method="GET"
                            onsubmit="return confirm('Xóa người dùng <?php echo e($user->fullname); ?> vào thùng rác?')">
                            <button type="submit" class="action-btn w-100"
                                style="background:#fff1f2; border:1.5px solid #fecdd3; color:#be123c;">
                                <span class="ico" style="background:#ffe4e6"><i class="bi bi-trash3-fill"
                                        style="color:#be123c"></i></span>
                                Xóa vào thùng rác
                            </button>
                        </form>
                    </div>
                </div>

            </div>

            
            <div class="col-lg-8 col-xl-9">

                
                <div class="section-card">
                    <div class="section-hdr">
                        <div class="d-flex align-items-center gap-2">
                            <span class="ico-wrap" style="background:#eff6ff"><i
                                    class="bi bi-geo-alt-fill text-primary"></i></span>
                            <h6>SỔ ĐỊA CHỈ GIAO HÀNG</h6>
                        </div>
                        <?php
                            $addrCount = method_exists($user, 'addresses') && $user->addresses ? $user->addresses->count() : ($user->address ? 1 : 0);
                        ?>
                        <span class="badge" style="background:#eff6ff; color:#1d4ed8; font-weight:700">
                            <?php echo e($addrCount); ?> địa chỉ
                        </span>
                    </div>
                    <div class="p-3">
                        <?php
                            /* Fallback: dùng địa chỉ cũ nếu chưa có relation addresses */
                            $addresses = collect();
                            if (method_exists($user, 'addresses')) {
                                try {
                                    $addresses = $user->addresses ?? collect();
                                } catch (\Exception $e) {
                                    $addresses = collect();
                                }
                            }
                            $hasAddressRelation = $addresses->count() > 0;
                        ?>

                        <?php if($hasAddressRelation): ?>
                            <div class="row g-3">
                                <?php $__currentLoopData = $addresses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $addr): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <div class="col-md-6">
                                        <div class="addr-card">
                                            <?php if($addr->is_default): ?> <span class="default-badge">⭐ Mặc định</span> <?php endif; ?>
                                            <div class="fw-bold text-dark mb-1"><?php echo e($addr->fullname ?? $user->fullname); ?></div>
                                            <div class="text-muted small mb-1"><i
                                                    class="bi bi-telephone me-1"></i><?php echo e($addr->phone); ?></div>
                                            <div class="text-muted small"><i class="bi bi-map me-1"></i><?php echo e($addr->detail); ?>,
                                                <?php echo e($addr->ward); ?>, <?php echo e($addr->district); ?>, <?php echo e($addr->province); ?></div>
                                        </div>
                                    </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                        <?php else: ?>
                            
                            <?php if($user->address): ?>
                                <div class="addr-card">
                                    <span class="default-badge">⭐ Mặc định</span>
                                    <div class="fw-bold text-dark mb-1"><?php echo e($user->fullname); ?></div>
                                    <div class="text-muted small mb-1"><i class="bi bi-telephone me-1"></i><?php echo e($user->phone); ?></div>
                                    <div class="text-muted small"><i class="bi bi-map me-1"></i><?php echo e($user->address); ?></div>
                                </div>
                            <?php else: ?>
                                <div class="text-center py-4 text-muted">
                                    <i class="bi bi-geo-alt display-6 d-block mb-2 opacity-25"></i>
                                    Người dùng chưa lưu địa chỉ giao hàng nào
                                </div>
                            <?php endif; ?>
                        <?php endif; ?>
                    </div>
                </div>

                
                <div class="section-card">
                    <div class="section-hdr">
                        <div class="d-flex align-items-center gap-2">
                            <span class="ico-wrap" style="background:#f0fdf4"><i
                                    class="bi bi-bag-heart-fill text-success"></i></span>
                            <h6>LỊCH SỬ ĐƠN HÀNG</h6>
                        </div>
                        <span class="badge" style="background:#f0fdf4; color:#15803d; font-weight:700"><?php echo e($totalOrders); ?>

                            đơn</span>
                    </div>

                    <?php if($user->orders->isEmpty()): ?>
                        <div class="text-center py-5 text-muted">
                            <i class="bi bi-cart-x display-6 d-block mb-2 opacity-25"></i>
                            Chưa có đơn hàng nào
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table order-table mb-0">
                                <thead>
                                    <tr>
                                        <th>Mã đơn</th>
                                        <th>Ngày đặt</th>
                                        <th>Tổng tiền</th>
                                        <th>Trạng thái đơn</th>
                                        <th>Thanh toán</th>
                                        <th class="text-center">Chi tiết</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $__currentLoopData = $user->orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <?php
                                            $oStatus = (int) $order->status;
                                            $statusStyleMap = [
                                                0 => ['bg' => '#fef9c3', 'color' => '#854d0e', 'icon' => 'bi-clock'],
                                                1 => ['bg' => '#dbeafe', 'color' => '#1e40af', 'icon' => 'bi-check2-circle'],
                                                2 => ['bg' => '#e0f2fe', 'color' => '#0369a1', 'icon' => 'bi-truck'],
                                                3 => ['bg' => '#dcfce7', 'color' => '#15803d', 'icon' => 'bi-house-check'],
                                                4 => ['bg' => '#fee2e2', 'color' => '#b91c1c', 'icon' => 'bi-x-circle'],
                                                5 => ['bg' => '#f3e8ff', 'color' => '#7c3aed', 'icon' => 'bi-arrow-return-left'],
                                            ];
                                            $orderStatusStyle = $statusStyleMap[$oStatus] ?? ['bg' => '#f1f5f9', 'color' => '#475569', 'icon' => 'bi-question'];
                                            $pMethod = strtolower($order->payment ?? 'cod');
                                            $isPaid = ($oStatus === 3);
                                            // Tính tổng đơn an toàn
                                            $orderItemsTotal = 0;
                                            if ($order->details) {
                                                foreach ($order->details as $_d) {
                                                    $orderItemsTotal += (float) ($_d->price ?? 0) * (int) ($_d->qty ?? 0);
                                                }
                                            }
                                            $orderTotal = $orderItemsTotal + (float) ($order->shipping_fee ?? 0) - (float) ($order->discount_total ?? 0);
                                        ?>
                                        <tr>
                                            <td>
                                                <span class="fw-bold" style="color:#1e293b">#<?php echo e($order->id); ?></span>
                                            </td>
                                            <td>
                                                <div style="color:#1e293b; font-weight:600">
                                                    <?php echo e(\Carbon\Carbon::parse($order->created_at)->format('d/m/Y')); ?></div>
                                                <div style="color:#94a3b8; font-size:.75rem">
                                                    <?php echo e(\Carbon\Carbon::parse($order->created_at)->format('H:i')); ?></div>
                                            </td>
                                            <td>
                                                <span class="fw-bold" style="color:#0f172a"><?php echo e(number_format($orderTotal)); ?>đ</span>
                                            </td>
                                            <td>
                                                <span class="status-pill"
                                                    style="background:<?php echo e($orderStatusStyle['bg']); ?>; color:<?php echo e($orderStatusStyle['color']); ?>">
                                                    <i class="bi <?php echo e($orderStatusStyle['icon']); ?>"></i>
                                                    <?php echo e($statusMap[$oStatus] ?? 'Không xác định'); ?>

                                                </span>
                                            </td>
                                            <td>
                                                <div class="d-flex flex-column gap-1">
                                                    <span class="status-pill"
                                                        style="background:#f8fafc; color:#475569; border:1px solid #e2e8f0">
                                                        <i class="bi <?php echo e($pMethod == 'vnpay' ? 'bi-credit-card' : 'bi-cash-coin'); ?>"></i>
                                                        <?php echo e(strtoupper($pMethod)); ?>

                                                    </span>
                                                    <?php if($isPaid): ?>
                                                        <span class="status-pill"
                                                            style="background:#dcfce7; color:#15803d; font-size:.68rem">
                                                            <i class="bi bi-check-circle-fill"></i> Đã thanh toán
                                                        </span>
                                                    <?php else: ?>
                                                        <span class="status-pill"
                                                            style="background:#fef3c7; color:#92400e; font-size:.68rem">
                                                            <i class="bi bi-hourglass-split"></i> Chờ thanh toán
                                                        </span>
                                                    <?php endif; ?>
                                                </div>
                                            </td>
                                            <td class="text-center">
                                                <a href="<?php echo e(route('admin.order.show', $order->id)); ?>" class="btn btn-sm"
                                                    style="background:#eff6ff; color:#1d4ed8; border:1px solid #bfdbfe; border-radius:8px; font-weight:700; font-size:.78rem; padding:5px 12px">
                                                    <i class="bi bi-eye me-1"></i>Xem
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </tbody>
                            </table>
                        </div>
                        <?php if($user->orders->count() >= 20): ?>
                            <div class="text-center py-3 border-top" style="background:#f8fafc">
                                <small class="text-muted">Hiển thị 20 đơn gần nhất —
                                    <a href="<?php echo e(route('admin.order.index')); ?>?search=<?php echo e(urlencode($user->email)); ?>"
                                        style="color:#6366f1; font-weight:700">Xem tất cả</a>
                                </small>
                            </div>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>

                
                <div class="section-card">
                    <div class="section-hdr">
                        <div class="d-flex align-items-center gap-2">
                            <span class="ico-wrap" style="background:#fdf4ff"><i class="bi bi-bar-chart-line-fill"
                                    style="color:#9333ea"></i></span>
                            <h6>TÓM TẮT HOẠT ĐỘNG</h6>
                        </div>
                    </div>
                    <div class="p-4">
                        <?php
                            $completedOrders = $user->orders->where('status', 3)->count();
                            $cancelledOrders = $user->orders->where('status', 4)->count();
                            $pendingOrders = $user->orders->whereIn('status', [0, 1, 2])->count();
                            $completionRate = $totalOrders > 0 ? round($completedOrders / $totalOrders * 100) : 0;
                        ?>
                        <div class="row g-3 text-center">
                            <div class="col-6 col-md-3">
                                <div style="background:#f0fdf4; border-radius:12px; padding:16px">
                                    <div style="font-size:1.6rem; font-weight:800; color:#16a34a"><?php echo e($completedOrders); ?>

                                    </div>
                                    <div style="font-size:.75rem; color:#64748b; margin-top:4px">Đã giao thành công</div>
                                </div>
                            </div>
                            <div class="col-6 col-md-3">
                                <div style="background:#fff7ed; border-radius:12px; padding:16px">
                                    <div style="font-size:1.6rem; font-weight:800; color:#ea580c"><?php echo e($pendingOrders); ?></div>
                                    <div style="font-size:.75rem; color:#64748b; margin-top:4px">Đang xử lý</div>
                                </div>
                            </div>
                            <div class="col-6 col-md-3">
                                <div style="background:#fef2f2; border-radius:12px; padding:16px">
                                    <div style="font-size:1.6rem; font-weight:800; color:#dc2626"><?php echo e($cancelledOrders); ?>

                                    </div>
                                    <div style="font-size:.75rem; color:#64748b; margin-top:4px">Đã hủy</div>
                                </div>
                            </div>
                            <div class="col-6 col-md-3">
                                <div style="background:#eff6ff; border-radius:12px; padding:16px">
                                    <div style="font-size:1.6rem; font-weight:800; color:#2563eb"><?php echo e($completionRate); ?>%
                                    </div>
                                    <div style="font-size:.75rem; color:#64748b; margin-top:4px">Tỉ lệ hoàn thành</div>
                                </div>
                            </div>
                        </div>

                        
                        <?php if($totalOrders > 0): ?>
                            <div class="mt-4">
                                <div class="d-flex justify-content-between mb-1"
                                    style="font-size:.78rem; font-weight:700; color:#64748b">
                                    <span>Tỉ lệ hoàn thành đơn hàng</span><span><?php echo e($completionRate); ?>%</span>
                                </div>
                                <div style="height:8px; background:#e2e8f0; border-radius:10px; overflow:hidden">
                                    <div
                                        style="height:100%; width:<?php echo e($completionRate); ?>%; background:linear-gradient(90deg,#22c55e,#16a34a); border-radius:10px; transition:width .8s ease">
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

            </div>
        </div>
    </div>

    
    <div class="modal fade" id="passwordModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
                <div class="modal-header border-0 py-4" style="background:linear-gradient(135deg,#7c3aed,#6366f1)">
                    <h5 class="modal-title fw-bold text-white"><i class="bi bi-key-fill me-2"></i>Đổi mật khẩu cho
                        <?php echo e($user->fullname); ?></h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Mật khẩu mới <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="password" id="newPassword" class="form-control rounded-start-3"
                                placeholder="Tối thiểu 6 ký tự">
                            <button class="btn btn-outline-secondary rounded-end-3" type="button"
                                onclick="togglePw('newPassword',this)">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                    </div>
                    <div class="mb-1">
                        <label class="form-label fw-bold">Xác nhận mật khẩu <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="password" id="confirmPassword" class="form-control rounded-start-3"
                                placeholder="Nhập lại mật khẩu mới">
                            <button class="btn btn-outline-secondary rounded-end-3" type="button"
                                onclick="togglePw('confirmPassword',this)">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0 pb-4 px-4 gap-2">
                    <button type="button" class="btn btn-light rounded-3 flex-fill" data-bs-dismiss="modal">Hủy</button>
                    <button type="button" class="btn rounded-3 flex-fill text-white fw-bold"
                        style="background:linear-gradient(135deg,#7c3aed,#6366f1)" onclick="submitChangePassword()">
                        <i class="bi bi-check-circle me-1"></i>Xác nhận đổi
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        const CSRF_TOKEN = '<?php echo e(csrf_token()); ?>';
        const USER_ID = <?php echo e($user->id); ?>;
        const USER_NAME = <?php echo json_encode($user->fullname, 15, 512) ?>;
        const TOGGLE_URL = '<?php echo e(route("admin.user.toggleStatus", $user->id)); ?>';
        const PW_URL = '<?php echo e(route("admin.user.changePassword", $user->id)); ?>';
        let isActive = <?php echo e($isActive ? 'true' : 'false'); ?>;

        /* ── Toggle lock / unlock ── */
        function toggleStatus() {
            const actionText = isActive ? 'khóa' : 'mở khóa';
            Swal.fire({
                title: 'Xác nhận ' + actionText + ' tài khoản?',
                text: 'Bạn có chắc muốn ' + actionText + ' tài khoản của ' + USER_NAME + '?',
                icon: isActive ? 'warning' : 'question',
                showCancelButton: true,
                confirmButtonText: 'Đồng ý',
                cancelButtonText: 'Hủy',
                confirmButtonColor: isActive ? '#dc2626' : '#16a34a',
            }).then(function (result) {
                if (!result.isConfirmed) return;
                fetch(TOGGLE_URL, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN,
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    }
                })
                    .then(function (r) { return r.json(); })
                    .then(function (data) {
                        if (data.success) {
                            Swal.fire('Thành công!', data.message, 'success')
                                .then(function () { location.reload(); });
                        } else {
                            Swal.fire('Lỗi', data.message || 'Thao tác thất bại', 'error');
                        }
                    })
                    .catch(function () { Swal.fire('Lỗi', 'Đã xảy ra lỗi kết nối', 'error'); });
            });
        }

        /* ── Open change-password modal ── */
        function openPasswordModal() {
            document.getElementById('newPassword').value = '';
            document.getElementById('confirmPassword').value = '';
            var modal = new bootstrap.Modal(document.getElementById('passwordModal'));
            modal.show();
        }

        /* ── Toggle password visibility ── */
        function togglePw(id, btn) {
            var inp = document.getElementById(id);
            var isText = inp.type === 'text';
            inp.type = isText ? 'password' : 'text';
            btn.innerHTML = '<i class="bi bi-eye' + (isText ? '' : '-slash') + '"></i>';
        }

        /* ── Submit change password ── */
        function submitChangePassword() {
            var pw = document.getElementById('newPassword').value.trim();
            var cpw = document.getElementById('confirmPassword').value.trim();
            if (!pw || pw.length < 6) {
                Swal.fire('Lỗi', 'Mật khẩu phải ít nhất 6 ký tự', 'error');
                return;
            }
            if (pw !== cpw) {
                Swal.fire('Lỗi', 'Xác nhận mật khẩu không khớp', 'error');
                return;
            }
            fetch(PW_URL, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': CSRF_TOKEN,
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ new_password: pw, new_password_confirmation: cpw })
            })
                .then(function (r) { return r.json(); })
                .then(function (data) {
                    var modalEl = document.getElementById('passwordModal');
                    var bsModal = bootstrap.Modal.getInstance(modalEl);
                    if (bsModal) bsModal.hide();
                    if (data.success) {
                        Swal.fire('Thành công!', data.message, 'success');
                    } else {
                        Swal.fire('Lỗi', data.message || 'Đổi mật khẩu thất bại', 'error');
                    }
                })
                .catch(function () { Swal.fire('Lỗi', 'Đã xảy ra lỗi kết nối', 'error'); });
        }
    </script>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('backend.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\Ổ Đĩa D\NguyenThiTuyetLan\nguyenthituyetlan_CDTT\resources\views/backend/user/show.blade.php ENDPATH**/ ?>