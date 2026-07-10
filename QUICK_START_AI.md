# 🚀 Quick Start Guide - AI Systems

## Kiểm Tra Nhanh 2 Hệ Thống AI

### ⚡ Bước 1: Kiểm Tra Cấu Hình

```bash
# Check file .env có GEMINI_API_KEY chưa
cat .env | grep GEMINI

# Expected output:
# GEMINI_API_KEY=YOUR_GEMINI_API_KEY
# GEMINI_MODEL=gemini-2.5-flash
```

### ⚡ Bước 2: Test Revenue AI (5 phút)

**Mở trình duyệt**:
```
http://localhost:8000/admin/revenue
```

**Login** với tài khoản admin

**Click vào một trong 4 nút AI**:
- ❤️ Sức khỏe Tài chính
- 📈 Tối ưu Biên Lợi nhuận  
- 🏷️ Hiệu quả Khuyến mãi
- ⚡ Chiến lược Tăng trưởng

**Chờ 3-5 giây** → Xem kết quả phân tích chuyên nghiệp!

✅ **Test thành công nếu**:
- Hiển thị báo cáo Markdown đầy đủ
- Có số liệu cụ thể (₫, %, số lượng)
- Có phần Executive Summary, Analysis, Risks, Action Items

---

### ⚡ Bước 3: Test Chatbot AI (3 phút)

**Mở trang bất kỳ**:
```
http://localhost:8000/
```

**Click nút chat** 💧 ở góc phải dưới màn hình

**Gửi tin nhắn test**:
```
Tôi muốn giảm cân, cho xem sản phẩm dưới 50 calo
```

**Hoặc click Quick Action**: 🟢 < 50 calo

✅ **Test thành công nếu**:
- AI trả lời trong 2-3 giây
- Có phân loại 🟢/🟡/🔴
- Hiển thị sản phẩm với badge calo
- Click vào sản phẩm → Mở trang chi tiết


---

## 🧪 Chạy Test Suite (Optional - 2 phút)

```bash
# Test tất cả AI features
php artisan test --filter AISystemsTest

# Expected output:
# Tests:    18 passed (36 assertions)
# Duration: 15.2s
```

---

## 📸 Screenshots & Demo

### Revenue AI - CFO Dashboard
```
┌─────────────────────────────────────────────────────────┐
│  💼 CFO AI - Trợ Lý Tài Chính Chuyên Nghiệp            │
│                                                          │
│  [Sức khỏe TC] [Tối ưu LN] [Khuyến mãi] [Tăng trưởng]  │
│                                                          │
│  📊 Đang phân tích dữ liệu doanh thu...                 │
│  ────────────────────────────────────────────────        │
│                                                          │
│  # BÁO CÁO PHÂN TÍCH TÀI CHÍNH                          │
│                                                          │
│  ## Tóm tắt Điều hành                                   │
│  Doanh thu thuần đạt **85,000,000₫** với biên lợi       │
│  nhuận **29.41%**, cho thấy sức khỏe tài chính ổn định. │
│                                                          │
│  ## Phân tích Chi tiết                                  │
│  - Top 3 sản phẩm sinh lời cao nhất...                  │
│  - Giảm giá sản phẩm chiếm 12% doanh thu gộp...         │
│                                                          │
│  ## Hành động Đề xuất                                   │
│  1. Tập trung đẩy mạnh sản phẩm X (biên LN 45%)         │
│  2. Xem xét giảm sale cho sản phẩm Y (LN âm)            │
│  3. Tối ưu voucher để tăng AOV lên 950,000₫             │
└─────────────────────────────────────────────────────────┘
```

### Chatbot AI - Weight Loss Query
```
┌─────────────────────────────────────────────────────────┐
│  💧 LanShop AI Assistant       [Trực tuyến 24/7] [×]   │
├─────────────────────────────────────────────────────────┤
│                                                          │
│  👤 User:                                                │
│  │ Tôi muốn giảm cân, cho xem sản phẩm dưới 50 calo │   │
│                                                          │
│  💧 AI:                                                  │
│  │ Dạ, để hỗ trợ giảm cân tốt nhất, bạn nên ưu tiên   │
│  │ nước uống có calo < 50 kcal. Shop tìm thấy:         │
│  │                                                      │
│  │ 🟢 Trà Xanh (10 kcal) - Giảm cân cấp tốc            │
│  │ 🟢 Nước Ép Dưa Chuột (40 kcal)                       │
│  │                                                      │
│  │ ┌─────────────────────────────────────────┐         │
│  │ │ 🖼️  Trà Xanh                            │         │
│  │ │     ₫15.000                              │         │
│  │ │     🟢 10 kcal  ✓ Còn hàng              │         │
│  │ └─────────────────────────────────────────┘         │
│  │                                                      │
│  │ Bạn muốn đặt loại nào ạ?                            │
│                                                          │
│  [🟢 < 50 calo] [🟡 < 150 calo] [📦 Chính sách]        │
│  [Hỏi về giá, calo, chính sách...        ] [📤]        │
└─────────────────────────────────────────────────────────┘
```

---

## ⚠️ Troubleshooting

### ❌ Problem: "Chưa cấu hình GEMINI_API_KEY"
```bash
# Solution:
echo 'GEMINI_API_KEY=your_api_key' >> .env
php artisan config:clear
```

### ❌ Problem: AI không trả lời
```bash
# Check logs:
tail -f storage/logs/laravel.log

# Check API status:
curl -X POST https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent?key=YOUR_KEY
```

### ❌ Problem: Không tìm thấy sản phẩm theo calo
```sql
-- Check products có content với calo không:
SELECT id, name, content FROM products WHERE content LIKE '%kcal%' LIMIT 5;

-- Nếu không có, thêm mẫu:
UPDATE products SET content = 'Năng lượng: 120 kcal\nĐường: 30g' WHERE id = 1;
```

---

## ✅ Checklist Triển Khai Production

- [ ] Cấu hình `.env` với GEMINI_API_KEY production
- [ ] Chạy `php artisan config:cache`
- [ ] Test cả 2 hệ thống AI
- [ ] Kiểm tra logs không có error
- [ ] Backup database trước khi deploy
- [ ] Monitor API quota Gemini (free tier: 60 requests/minute)
- [ ] Setup rate limiting cho chatbot
- [ ] Enable HTTPS cho bảo mật

---

## 📞 Support

**Gặp vấn đề?** Đọc tài liệu đầy đủ tại:
```
AI_SYSTEMS_DOCUMENTATION.md
```

**Email**: support@lanshop.vn  
**Hotline**: 1900 1234

---

🎉 **Chúc bạn triển khai thành công!**
