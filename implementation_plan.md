# Thiết kế lại Quản lý Sản phẩm Nhiều Biến thể

## Tổng quan
Triển khai hệ thống quản lý sản phẩm hỗ trợ 2 loại: **Sản phẩm đơn giản** (Simple) và **Sản phẩm biến thể** (Variable). Khi có biến thể, giá/kho tự động tính từ biến thể, không cho nhập tay ở cấp sản phẩm.

## User Review Required

> [!IMPORTANT]
> **Hình ảnh biến thể**: BRD yêu cầu mỗi biến thể có ảnh riêng. Cần thêm cột `thumbnail` vào bảng `product_variants`. Cần chạy migration mới.

> [!WARNING]
> **Cart key hiện tại dùng `variant name`**: Giỏ hàng đang lưu `variant` bằng tên (`"Lon 330ml"`) thay vì `variant_id`. Sẽ chuyển sang dùng `variant_id` theo BRD, nhưng **giỏ hàng cũ (session) sẽ bị mất tương thích** sau khi deploy.

> [!IMPORTANT]
> **Orderdetail chưa có cột `variant_id`**: Cần thêm cột `variant_id` vào bảng `orderdetail` để lưu biến thể cụ thể khi đặt hàng, đúng theo BRD.

## Open Questions

> [!IMPORTANT]
> 1. **Đăng ký trên trang admin có nên cho phép chọn quyền admin không?** Hiện tại tôi đặt mặc định là `customer` → admin phải cấp quyền sau. Nếu muốn tự chọn, cần thay đổi logic.
> 2. **Sản phẩm đã có trong DB**: Một số sản phẩm cũ đã có biến thể nhưng trường `price_buy`, `qty` ở product level vẫn nhập tay (VD: Sprite Lemonade có qty=243 nhưng tổng biến thể=195). Có cần chạy script migration để đồng bộ lại dữ liệu cũ không?
> 3. **Frontend product-detail.blade.php** hiện rất lớn (59KB). Có muốn giữ design hiện tại hay thiết kế lại hoàn toàn?

## Proposed Changes

### Phase 1: Database & Model (Nền tảng)

#### [NEW] Migration: Thêm `thumbnail` vào `product_variants`, thêm `variant_id` vào `orderdetail`
- File: `database/migrations/2026_06_23_000001_add_variant_thumbnail_and_orderdetail_variant_id.php`
- Thêm cột `thumbnail` (nullable string) vào `product_variants` cho ảnh biến thể
- Thêm cột `variant_id` (nullable unsigned integer) vào `orderdetail` 

#### [MODIFY] [ProductVariant.php](file:///d:/%E1%BB%94%20%C4%90%C4%A9a%20D/NguyenThiTuyetLan/nguyenthituyetlan_CDTT/app/Models/ProductVariant.php)
- Thêm `thumbnail` vào `$fillable`

#### [MODIFY] [Product.php](file:///d:/%E1%BB%94%20%C4%90%C4%A9a%20D/NguyenThiTuyetLan/nguyenthituyetlan_CDTT/app/Models/Product.php)
- Thêm relationship `allVariants()` (không filter status, dùng cho admin)
- Thêm accessor `getHasVariantsAttribute()` → `$product->has_variants`
- Thêm accessor `getPriceRangeAttribute()` → `['min' => ..., 'max' => ...]`
- Thêm accessor `getTotalVariantStockAttribute()` → tổng qty tất cả biến thể active
- Sửa `variants()` relationship giữ nguyên (filter status=1)

#### [MODIFY] [Orderdetail.php](file:///d:/%E1%BB%94%20%C4%90%C4%A9a%20D/NguyenThiTuyetLan/nguyenthituyetlan_CDTT/app/Models/Orderdetail.php)
- Thêm `variant_id` vào `$fillable`
- Thêm relationship `variant()` → `belongsTo(ProductVariant::class)`

---

### Phase 2: Admin Backend (Controller + Views)

#### [MODIFY] [ProductController.php](file:///d:/%E1%BB%94%20%C4%90%C4%A9a%20D/NguyenThiTuyetLan/nguyenthituyetlan_CDTT/app/Http/Controllers/backend/ProductController.php) (Backend)
- **`store()`**: Khi có biến thể → auto-calculate `price_buy`, `price_sale`, `qty` từ variants trước khi save
- **`update()`**: Khi có biến thể → auto-sync `price_buy` = min price, `qty` = sum variant qty. Xử lý upload ảnh biến thể
- **`addVariant()`**: Hỗ trợ upload `thumbnail` cho variant
- **`updateVariant()`**: Hỗ trợ upload `thumbnail` cho variant
- **`edit()`**: Load variants kèm thumbnail

#### [MODIFY] [edit.blade.php](file:///d:/%E1%BB%94%20%C4%90%C4%A9a%20D/NguyenThiTuyetLan/nguyenthituyetlan_CDTT/resources/views/backend/product/edit.blade.php)
- **Trường hợp A (Simple)**: Giá bán, Giá sale, Số lượng ở trạng thái Editable
- **Trường hợp B (Variable)**: 3 trường trên → Read-only, hiển thị giá trị tự động tính
  - `Giá bán` → hiển thị khoảng giá "Min - Max"
  - `Số lượng` → hiển thị tổng tự động từ variants
- Variant modal thêm trường upload ảnh biến thể
- JavaScript: Auto-detect khi thêm/xóa variant → toggle editable/readonly cho price/qty

#### [MODIFY] [create.blade.php](file:///d:/%E1%BB%94%20%C4%90%C4%A9a%20D/NguyenThiTuyetLan/nguyenthituyetlan_CDTT/resources/views/backend/product/create.blade.php)
- Cùng logic như edit: auto-toggle editable/readonly khi có/không có variant
- Variant modal thêm trường upload ảnh biến thể

#### [MODIFY] [show.blade.php](file:///d:/%E1%BB%94%20%C4%90%C4%A9a%20D/NguyenThiTuyetLan/nguyenthituyetlan_CDTT/resources/views/backend/product/show.blade.php)
- Hiển thị khoảng giá nếu có biến thể, hiển thị ảnh biến thể trong bảng variants

#### [MODIFY] [index.blade.php](file:///d:/%E1%BB%94%20%C4%90%C4%A9a%20D/NguyenThiTuyetLan/nguyenthituyetlan_CDTT/resources/views/backend/product/index.blade.php)
- Cột Giá: Hiển thị khoảng giá cho sản phẩm biến thể
- Cột Tồn kho: Hiển thị tổng từ variants cho sản phẩm biến thể

---

### Phase 3: Frontend (Hiển thị người dùng)

#### [MODIFY] [ProductController.php](file:///d:/%E1%BB%94%20%C4%90%C4%A9a%20D/NguyenThiTuyetLan/nguyenthituyetlan_CDTT/app/Http/Controllers/frontend/ProductController.php) (Frontend)
- `detail()`: Truyền thêm dữ liệu variants (kèm ảnh) để JS xử lý chọn biến thể
- `suggest()`: Hiển thị khoảng giá thay vì giá đơn lẻ

#### [MODIFY] [product-detail.blade.php](file:///d:/%E1%BB%94%20%C4%90%C4%A9a%20D/NguyenThiTuyetLan/nguyenthituyetlan_CDTT/resources/views/frontend/product-detail.blade.php)
- **Chưa chọn biến thể**: Hiển thị khoảng giá, tổng kho, nút mua Disabled + thông báo "Vui lòng chọn Loại và Dung tích"
- **Đã chọn biến thể**: Cập nhật giá chính xác, kho riêng biến thể, ảnh biến thể, mở khóa nút mua
- Thêm UI chọn Loại/Dung tích (dạng button group/chip)
- Hidden input gửi `variant_id` thay vì `variant name`

#### Các trang danh sách (Home, Category, Search, Product listing)
- Card sản phẩm hiển thị khoảng giá cho sản phẩm biến thể: "1.092đ - 2.156đ"
- Nút "Mua nhanh" → redirect đến trang chi tiết nếu sản phẩm có biến thể

---

### Phase 4: Cart & Checkout

#### [MODIFY] [CartController.php](file:///d:/%E1%BB%94%20%C4%90%C4%A9a%20D/NguyenThiTuyetLan/nguyenthituyetlan_CDTT/app/Http/Controllers/frontend/CartController.php)
- **`addcart()`**: Nhận `variant_id` thay vì `variant name`. Lấy giá từ `ProductVariant` trực tiếp
- Cart key: `product_id:variant_id` thay vì `product_id:variant_name`
- Cart item lưu `variant_id` thay vì `variant`
- **`checkout()`**: Validate giá từ variant_id tại thời điểm thanh toán. Lưu `variant_id` vào orderdetail
- **`vnpayReturn()`**: Cùng logic checkout, lưu variant_id

#### [MODIFY] [cart.blade.php](file:///d:/%E1%BB%94%20%C4%90%C4%A9a%20D/NguyenThiTuyetLan/nguyenthituyetlan_CDTT/resources/views/frontend/cart.blade.php)
- Hiển thị tên biến thể (Loại + Dung tích) trong giỏ hàng
- Hiển thị ảnh biến thể (nếu có) thay vì ảnh sản phẩm chung

---

### Phase 5: Product Model - Auto-sync Logic

#### [MODIFY] [Product.php](file:///d:/%E1%BB%94%20%C4%90%C4%A9a%20D/NguyenThiTuyetLan/nguyenthituyetlan_CDTT/app/Models/Product.php)
- **`syncFromVariants()`**: Method tự động cập nhật `price_buy`, `price_sale`, `qty` từ variants active
  - `qty` = SUM(variant.qty)
  - `price_buy` = MIN(variant.price_buy)  
  - `price_sale` = MIN(variant.price_sale) nếu tất cả có sale, null nếu không
- Gọi method này trong controller sau khi add/update/delete variant

## Verification Plan

### Automated Tests
```bash
php artisan migrate --pretend  # Kiểm tra migration không lỗi
php artisan route:list --name=admin.product  # Verify routes
```

### Manual Verification
1. **Admin - Tạo sản phẩm đơn giản**: Nhập giá/kho thủ công → lưu thành công
2. **Admin - Tạo sản phẩm biến thể**: Thêm variants → giá/kho tự readonly + tự tính
3. **Admin - Chỉnh sửa**: Thêm/xóa variant → giá/kho tự cập nhật
4. **Frontend - Danh sách**: Sản phẩm biến thể hiện khoảng giá
5. **Frontend - Chi tiết**: Chọn biến thể → giá/kho/ảnh cập nhật, nút mua mở khóa
6. **Cart**: Thêm sản phẩm biến thể → giỏ hàng lưu variant_id, hiển thị đúng
7. **Checkout**: Thanh toán → orderdetail có variant_id, trừ kho đúng biến thể
