# 🤖 Tài Liệu Hệ Thống AI - LanShop E-Commerce

## 📋 Mục Lục

1. [Tổng Quan Hệ Thống](#tổng-quan-hệ-thống)
2. [AI #1: Revenue Analysis AI (CFO AI)](#ai-1-revenue-analysis-ai)
3. [AI #2: Chatbot AI với Lọc Calo](#ai-2-chatbot-ai)
4. [Kiến Trúc Kỹ Thuật](#kiến-trúc-kỹ-thuật)
5. [Hướng Dẫn Sử Dụng](#hướng-dẫn-sử-dụng)
6. [API Documentation](#api-documentation)
7. [Testing & Verification](#testing--verification)

---

## 🎯 Tổng Quan Hệ Thống

LanShop tích hợp **2 hệ thống AI chuyên nghiệp** được xây dựng trên nền tảng **Google Gemini AI** với kiến trúc **RAG (Retrieval-Augmented Generation)**:

### ✅ **AI System #1: Revenue Analysis AI (CFO AI)**
- **Vai trò**: Giám đốc Tài chính (CFO) ảo
- **Chức năng**: Phân tích doanh thu, lợi nhuận, biên lợi nhuận, hiệu quả khuyến mãi
- **Đầu ra**: Báo cáo tài chính chuyên nghiệp với đề xuất chiến lược
- **Vị trí**: Admin Panel → Báo Cáo Doanh Thu
- **Endpoint**: `POST /admin/revenue/ai-analyze`

### ✅ **AI System #2: Chatbot AI với Lọc Calo**
- **Vai trò**: Trợ lý tư vấn sản phẩm 24/7
- **Chức năng**: Tư vấn sản phẩm, lọc theo calo, tra cứu đơn hàng
- **Kiến trúc**: RAG 2 lớp (Semantic Search + Metadata Filtering)
- **Vị trí**: Widget chat floating ở mọi trang frontend
- **Endpoint**: `POST /chat/send`

---

## 🎨 AI #1: Revenue Analysis AI


### 📊 Tính Năng Chính

#### 1. **4 Loại Phân Tích Chuyên Sâu**

**a) Sức Khỏe Tài Chính (General Analysis)**
- Đánh giá KPI tổng quan (Gross Revenue, Net Revenue, COGS, Gross Profit)
- Phân tích xu hướng tăng trưởng
- Đánh giá tính ổn định tài chính
- Chỉ ra điểm sáng và nguy cơ

**b) Tối Ưu Biên Lợi Nhuận (Profit Analysis)**
- Phân tích cấu trúc giá thành (COGS vs Revenue)
- Hiệu suất sinh lời của từng sản phẩm
- Đề xuất sản phẩm cần đẩy mạnh / thanh lý
- Tối ưu hóa dòng sản phẩm

**c) Hiệu Quả Khuyến Mãi (Discount Analysis)**
- ROI của giảm giá sản phẩm và voucher
- So sánh chi phí khuyến mãi vs lợi nhuận thực tế
- Đánh giá hiệu quả kích cầu
- Đề xuất điều chỉnh chiến lược sale

**d) Chiến Lược Tăng Trưởng (Growth Strategy)**
- Phân tích AOV (Average Order Value)
- Tối ưu dòng tiền theo phương thức thanh toán
- Đề xuất 3-4 hành động cụ thể
- Dự báo xu hướng ngắn hạn

#### 2. **Báo Cáo Excel Chuyên Nghiệp**

5 loại báo cáo xuất Excel (.xlsx):
1. **Executive Summary**: Tổng quan KPI và xu hướng
2. **Order Detail**: Đối soát chi tiết từng đơn hàng
3. **Product Performance**: Hiệu suất sản phẩm theo SKU
4. **Promotion Report**: Phân tích sale và voucher (2 tabs)
5. **Payment Method**: Dòng tiền theo cổng thanh toán


### 🔧 Cấu Hình Kỹ Thuật

**File Controller**: `app/Http/Controllers/backend/RevenueController.php`

**Phương thức AI**: `aiAnalyze(Request $request)`

**System Prompt**: Vai trò CFO chuyên nghiệp với yêu cầu nghiêm ngặt:
- Ngôn ngữ tiếng Việt chuyên nghiệp
- Định dạng Markdown phong phú
- Trích dẫn số liệu chính xác
- Đề xuất hành động cụ thể (Action Items)

**Dữ Liệu Đầu Vào**:
```json
{
  "period": {"start": "01/01/2026", "end": "31/01/2026"},
  "kpis": {
    "gross_revenue": "100,000,000₫",
    "net_revenue": "85,000,000₫",
    "cogs": "60,000,000₫",
    "gross_profit": "25,000,000₫",
    "profit_margin": "29.41%",
    "aov": "850,000₫",
    "order_count": 100
  },
  "payments": [...],
  "top_products": [...],
  "discount_analysis": [...]
}
```

---

## 💬 AI #2: Chatbot AI với Lọc Calo

### 🎯 Tính Năng Chính

#### 1. **Quy Chuẩn Dinh Dưỡng (Calorie Classification)**

Phân loại sản phẩm theo mức calo:

| Phân Loại | Ngưỡng Calo | Màu Sắc | Mô Tả |
|-----------|-------------|---------|-------|
| 🟢 Giảm cân cấp tốc | < 50 kcal | Xanh lá | Cực kỳ phù hợp ăn kiêng nghiêm ngặt |
| 🟡 Giảm cân an toàn | 50-150 kcal | Vàng | Phù hợp uống hàng ngày |
| 🔴 Năng lượng cao | > 150 kcal | Đỏ | Không khuyến khích giảm cân |

#### 2. **Kiến Trúc RAG 2 Lớp**

**Lớp 1: AI Intent Detection**
- Phát hiện ý định user: `INTENT_WEIGHT_LOSS`
- Sử dụng NLP để hiểu ngữ cảnh
- Router chuyển đến service phù hợp

**Lớp 2: Metadata Filtering (SQL)**
- Parse calo từ trường `content` của sản phẩm
- Lọc database với điều kiện `WHERE calories < threshold`
- Sắp xếp theo calo tăng dần
- Trả về top 5 sản phẩm phù hợp nhất


#### 3. **Luồng Hội Thoại Thông Minh**

**Ví dụ 1: Tìm sản phẩm giảm cân**
```
User: "Tớ muốn giảm cân"

AI Intent Router: INTENT_WEIGHT_LOSS detected
→ Call ProductLookupService::buildWeightLossContext()
→ Extract threshold: 150 kcal (default)
→ SQL Query: SELECT * FROM products WHERE calories < 150 ORDER BY calories ASC LIMIT 5

AI Response:
"Để hỗ trợ giảm cân tốt nhất, bạn nên ưu tiên nước uống dưới 150 kcal. 
Shop tìm thấy các sản phẩm sau:

🟢 Trà Xanh (chỉ 10 kcal) - Giảm cân cấp tốc
🟡 Nước Ép Cần Tây (35 kcal) - Giảm cân an toàn
🟡 Nước Chanh (120 kcal) - Duy trì vóc dáng

Bạn muốn đặt loại nào ạ?"
```

**Ví dụ 2: Lọc ngưỡng cụ thể**
```
User: "Lọc cho tớ loại dưới 50 calo đi"

AI Intent Router: INTENT_WEIGHT_LOSS detected
→ Extract threshold from query: 50 kcal
→ SQL Query: WHERE calories < 50

AI Response:
"Dạ, dựa trên dữ liệu hệ thống, shop có 2 loại dưới 50 kcal:
🟢 Nước ép dưa chuột (40 kcal) - ₫25,000
🟢 Trà hoa cúc (5 kcal) - ₫15,000

Cả 2 đều còn hàng. Bạn muốn thêm vào giỏ loại nào ạ?"
```

### 🔧 Cấu Hình Kỹ Thuật

**Service Files**:
- `app/Services/Chatbot/ChatbotService.php` - Orchestrator chính
- `app/Services/Chatbot/ProductLookupService.php` - Lọc sản phẩm theo calo
- `app/Services/Chatbot/IntentRouter.php` - Phát hiện ý định
- `app/Services/Chatbot/GeminiClient.php` - API client

**Key Methods**:
```php
// Parse calo từ nội dung sản phẩm
extractCaloriesFromContent(string $content): ?int

// Trích xuất ngưỡng từ câu hỏi
extractCalorieThresholdFromQuery(string $query): int

// Lọc sản phẩm theo calo
searchByCalories(int $maxCalories, int $limit = 5): array

// Build context cho weight loss
buildWeightLossContext(string $query): array
```


---

## 🏗️ Kiến Trúc Kỹ Thuật

### System Architecture

```
┌─────────────────────────────────────────────────────────────┐
│                    LanShop AI Systems                        │
├─────────────────────────────────────────────────────────────┤
│                                                               │
│  ┌────────────────────┐         ┌──────────────────────┐   │
│  │  Revenue AI (CFO)  │         │   Chatbot AI         │   │
│  │                    │         │                      │   │
│  │  - Financial KPIs  │         │  - Intent Detection  │   │
│  │  - Trend Analysis  │         │  - Calorie Filtering │   │
│  │  - Excel Reports   │         │  - RAG Architecture  │   │
│  └─────────┬──────────┘         └──────────┬───────────┘   │
│            │                               │                │
│            └───────────┬───────────────────┘                │
│                        │                                    │
│              ┌─────────▼─────────┐                         │
│              │  Gemini AI API    │                         │
│              │  (Google Cloud)   │                         │
│              └─────────┬─────────┘                         │
│                        │                                    │
│              ┌─────────▼─────────┐                         │
│              │  MySQL Database   │                         │
│              │  - products       │                         │
│              │  - orders         │                         │
│              │  - chat_histories │                         │
│              └───────────────────┘                         │
└─────────────────────────────────────────────────────────────┘
```

### Data Flow

**Revenue AI**:
```
Admin Request → RevenueController::aiAnalyze()
→ Aggregate Financial Data (SQL)
→ Build System Prompt (CFO Role)
→ GeminiClient::generate()
→ Parse Markdown Response
→ Return JSON {success, analysis}
```

**Chatbot AI**:
```
User Message → ChatbotController::handleChat()
→ IntentRouter::detect() → INTENT_WEIGHT_LOSS
→ ProductLookupService::buildWeightLossContext()
  → extractCalorieThresholdFromQuery("dưới 50 calo") → 50
  → searchByCalories(50, 5)
    → Load all active products
    → Parse calories from content
    → Filter calories < 50
    → Sort by calories ASC
    → Return top 5
→ Build System Prompt (Nutrition Expert)
→ GeminiClient::generate()
→ Return JSON {reply, intent, products}
```


---

## 📖 Hướng Dẫn Sử Dụng

### Revenue Analysis AI (Admin)

#### Bước 1: Truy cập trang Báo Cáo Doanh Thu
```
URL: /admin/revenue
Login: Tài khoản admin
```

#### Bước 2: Lọc dữ liệu
- Chọn **Khoảng thời gian**: Hôm nay / 7 ngày / 30 ngày / Tháng này / Tùy chỉnh
- Chọn **Danh mục** (optional): Lọc theo loại sản phẩm cụ thể
- Click **Lọc**

#### Bước 3: Chạy Phân Tích AI
Chọn một trong 4 loại phân tích:
- **Sức khỏe Tài chính**: Đánh giá tổng quan
- **Tối ưu Biên Lợi nhuận**: Phân tích sản phẩm
- **Hiệu quả Khuyến mãi**: Đánh giá ROI sale/voucher
- **Chiến lược Tăng trưởng**: Đề xuất hành động

#### Bước 4: Đọc Kết Quả
- AI sẽ phân tích 3-5 giây
- Hiển thị báo cáo dạng Markdown
- Bao gồm: Executive Summary, Phân tích chi tiết, Cảnh báo, Action Items

#### Bước 5: Xuất Báo Cáo Excel (Optional)
- Click nút **In báo cáo (PDF)** dropdown
- Chọn loại báo cáo: Executive Summary / Order Detail / Product Performance / Promotion / Payment Method
- File .xlsx tự động download

---

### Chatbot AI (Frontend)

#### Bước 1: Mở Widget Chat
- Nút chat nổi ở góc phải dưới màn hình
- Click vào nút có biểu tượng 💧
- Cửa sổ chat mở ra

#### Bước 2: Gửi Tin Nhắn
**Các câu hỏi mẫu**:
- "Tôi muốn giảm cân, cho xem sản phẩm ít calo"
- "Cho tôi xem nước uống dưới 50 calo"
- "Sản phẩm nào có từ 50-150 calo?"
- "Nước ép nào phù hợp để giảm cân?"

#### Bước 3: Xem Kết Quả
- AI trả lời kèm giải thích phân loại calo
- Hiển thị danh sách sản phẩm với:
  - 🟢/🟡/🔴 Badge theo mức calo
  - Tên sản phẩm
  - Giá
  - Tình trạng kho
- Click vào sản phẩm → Chuyển đến trang chi tiết

#### Bước 4: Sử Dụng Quick Actions
- **🟢 < 50 calo**: Lọc nhanh sản phẩm giảm cân cấp tốc
- **🟡 < 150 calo**: Lọc nhanh sản phẩm giảm cân an toàn
- **📦 Chính sách**: Xem chính sách đổi trả


---

## 🔌 API Documentation

### Revenue AI Endpoint

**URL**: `POST /admin/revenue/ai-analyze`

**Authentication**: Required (Admin only)

**Request Body**:
```json
{
  "type": "general|profit|discount|growth",
  "date_range": "today|7days|30days|3months|this_month|last_month|custom",
  "start_date": "2026-01-01",  // Optional, for custom range
  "end_date": "2026-01-31",    // Optional, for custom range
  "category_id": 5             // Optional, filter by category
}
```

**Response Success (200)**:
```json
{
  "success": true,
  "analysis": "# BÁO CÁO PHÂN TÍCH TÀI CHÍNH\n\n## Tóm tắt Điều hành\n..."
}
```

**Response Error (500)**:
```json
{
  "success": false,
  "message": "Hệ thống CFO AI đang bận. Vui lòng thử lại!",
  "error": "API timeout"  // Only in debug mode
}
```

---

### Chatbot AI Endpoint

**URL**: `POST /chat/send` hoặc `POST /chat`

**Authentication**: Optional (works for both guest and logged-in users)

**Request Body**:
```json
{
  "message": "Tôi muốn giảm cân, cho xem sản phẩm dưới 50 calo",
  "session_id": "sess_1234567890_abcdef"  // Optional
}
```

**Response Success (200)**:
```json
{
  "reply": "Dạ, shop có 2 sản phẩm dưới 50 kcal:\n🟢 Trà Xanh (10 kcal)...",
  "intent": "weight_loss",
  "products": [
    {
      "name": "Trà Xanh",
      "url": "https://example.com/product/tra-xanh",
      "thumbnail": "https://example.com/images/tra-xanh.jpg",
      "price": "₫15.000",
      "calories": 10,
      "in_stock": true
    }
  ]
}
```

**Response Error (400)**:
```json
{
  "error": "Vui lòng nhập tin nhắn."
}
```

**Response Error (422)**:
```json
{
  "error": "Tin nhắn quá dài (tối đa 1000 ký tự)."
}
```

**Response Error (500)**:
```json
{
  "error": "Hệ thống AI đang bận, bạn vui lòng thử lại sau vài giây nhé!"
}
```

---

### Chat Reset Endpoint

**URL**: `POST /chat/reset`

**Response**:
```json
{
  "success": true,
  "session_id": "sess_1736477123_xyz789"
}
```


---

## 🧪 Testing & Verification

### Chạy Test Suite

```bash
# Chạy tất cả test AI
php artisan test --filter AISystemsTest

# Chạy test cụ thể
php artisan test --filter test_chatbot_handles_weight_loss_queries

# Test với coverage
php artisan test --coverage --filter AISystemsTest
```

### Test Cases Coverage

**Revenue AI Tests (6 tests)**:
✅ Endpoint trả về response thành công  
✅ Hỗ trợ đầy đủ 4 loại phân tích  
✅ Bao gồm các chỉ số tài chính  
✅ Trang revenue load với đầy đủ data  
✅ Tất cả endpoints export hoạt động  

**Chatbot AI Tests (9 tests)**:
✅ Trả lời các câu hỏi cơ bản  
✅ Xử lý queries giảm cân với lọc calo  
✅ Bao gồm phân loại calo trong response  
✅ Phát hiện intent weight_loss  
✅ Trả về sản phẩm với dữ liệu calo  
✅ Validate độ dài tin nhắn  
✅ Từ chối tin nhắn rỗng  
✅ Chức năng reset hoạt động  

**Integration Tests (3 tests)**:
✅ Parse calo từ content chính xác  
✅ Trích xuất ngưỡng từ query  
✅ Gemini client generate response  

### Manual Testing Checklist

#### Revenue AI
- [ ] Lọc theo date range: today, 7days, 30days, custom
- [ ] Lọc theo category ID
- [ ] Chạy 4 loại phân tích: general, profit, discount, growth
- [ ] AI response có đầy đủ: Executive Summary, Analysis, Risks, Action Items
- [ ] Xuất 5 loại báo cáo Excel
- [ ] Báo cáo chứa số liệu chính xác
- [ ] Charts hiển thị đúng (Line Chart, Pie Chart)
- [ ] KPI cards update theo filter

#### Chatbot AI
- [ ] Widget mở/đóng mượt mà
- [ ] Quick action chips hoạt động
- [ ] Gửi tin nhắn: "Tôi muốn giảm cân"
- [ ] Response có phân loại 🟢🟡🔴
- [ ] Gửi: "Cho xem dưới 50 calo"
- [ ] Chỉ hiển thị sản phẩm < 50 kcal
- [ ] Product card có: name, price, calories badge, stock status
- [ ] Click sản phẩm → chuyển đến trang chi tiết
- [ ] Typing indicator hiển thị khi chờ
- [ ] Error handling: tin nhắn rỗng, quá dài
- [ ] Session persist khi reload trang


---

## ⚙️ Configuration

### Environment Variables

Add to `.env`:
```env
# Gemini AI Configuration
GEMINI_API_KEY=your_gemini_api_key_here
GEMINI_PROJECT_ID=803650619869
GEMINI_PROJECT_NAME="nước giải khát"
GEMINI_MODEL=gemini-2.5-flash
GEMINI_FALLBACK_MODEL=gemini-2.0-flash
```

### Config File

`config/chatbot.php`:
```php
return [
    'gemini' => [
        'api_key' => env('GEMINI_API_KEY'),
        'model' => env('GEMINI_MODEL', 'gemini-2.5-flash'),
        'fallback_model' => env('GEMINI_FALLBACK_MODEL', 'gemini-2.0-flash'),
        'base_url' => 'https://generativelanguage.googleapis.com/v1beta',
        'temperature' => 0.4,
        'max_output_tokens' => 1200,
    ],
    'shop' => [
        'name' => 'LanShop',
        'hotline' => '1900 1234',
    ],
];
```

### Database Requirements

**Products Table** cần có trường:
- `content` (TEXT): Chứa thông tin calo dạng "Năng lượng: X kcal"
- `status` (INT): 1 = active
- `price_buy`, `price_sale`, `qty`: Giá và tồn kho

**Orders Table**:
- `status`: 3 = Đã giao (tính vào doanh thu)
- `discount_total`: Giảm giá voucher tổng đơn
- `payment`: Phương thức thanh toán

**Orderdetail Table**:
- `final_price`: Giá sau giảm giá sản phẩm
- `cost_at_purchase`: Giá vốn tại thời điểm mua

---

## 🔒 Security & Best Practices

### API Key Security
- ✅ Lưu trong `.env`, không commit vào Git
- ✅ Add `.env` vào `.gitignore`
- ✅ Sử dụng Laravel Config caching trong production
- ✅ Rotate API key định kỳ

### Rate Limiting
- Revenue AI: Không giới hạn (chỉ admin truy cập)
- Chatbot AI: 60 requests/phút/IP (default Laravel throttle)

### Input Validation
- Chatbot message: Max 1000 ký tự
- SQL Injection: Sử dụng Eloquent ORM, prepared statements
- XSS: Laravel auto-escape Blade templates

### Error Handling
- Production: Ẩn error details, hiển thị thông báo thân thiện
- Development: Hiển thị full error trace
- Logging: Laravel Log facade → `storage/logs/laravel.log`


---

## 🚀 Performance Optimization

### Caching Strategy
```php
// Cache product data for 1 hour
Cache::remember('products_with_calories', 3600, function () {
    return Product::where('status', 1)->get();
});
```

### Database Indexing
```sql
-- Tăng tốc query lọc sản phẩm
ALTER TABLE products ADD INDEX idx_status (status);

-- Tăng tốc query doanh thu
ALTER TABLE `order` ADD INDEX idx_status_created (status, created_at);
```

### Async Processing (Optional)
```php
// Queue AI analysis for large datasets
dispatch(new GenerateRevenueAnalysisJob($params));
```

---

## 📊 Monitoring & Analytics

### Metrics to Track
1. **Revenue AI**:
   - Số lượng phân tích/ngày
   - Thời gian phản hồi trung bình
   - Tỷ lệ thành công/thất bại
   - Loại phân tích được dùng nhiều nhất

2. **Chatbot AI**:
   - Số tin nhắn/ngày
   - Intent distribution (weight_loss, product, order, policy)
   - Tỷ lệ conversion (chat → xem sản phẩm → đặt hàng)
   - Sản phẩm được hỏi nhiều nhất

### Logging Example
```php
Log::channel('ai')->info('Revenue AI Analysis', [
    'user_id' => Auth::id(),
    'type' => $request->type,
    'duration_ms' => $duration,
    'success' => true
]);
```

---

## 🐛 Troubleshooting

### Issue: "Chưa cấu hình GEMINI_API_KEY"
**Solution**: Thêm key vào `.env` và chạy `php artisan config:clear`

### Issue: AI không trả về sản phẩm
**Check**:
1. Sản phẩm có `status = 1`?
2. Trường `content` có chứa "Năng lượng: X kcal"?
3. Parse regex có khớp với format content?

### Issue: Revenue analysis timeout
**Solution**: 
- Tăng timeout trong GeminiClient (hiện tại 45s)
- Giảm range thời gian phân tích
- Tối ưu query SQL với index

### Issue: Markdown không render đúng
**Solution**: Đảm bảo thư viện `marked.min.js` đã được load

---

## 📈 Future Enhancements

### Planned Features
1. **Revenue AI**:
   - [ ] Dự báo doanh thu tháng sau (ML model)
   - [ ] So sánh với cùng kỳ năm trước
   - [ ] Alert tự động khi biên LN giảm
   - [ ] Export PDF thay vì Excel

2. **Chatbot AI**:
   - [ ] Voice input (Speech-to-Text)
   - [ ] Image recognition (AI nhận diện sản phẩm từ ảnh)
   - [ ] Multi-language support (English, Chinese)
   - [ ] Recommendation engine (Collaborative Filtering)
   - [ ] Sentiment analysis (Đánh giá cảm xúc khách hàng)

3. **Integration**:
   - [ ] Webhook cho Slack/Discord notifications
   - [ ] Mobile app (React Native)
   - [ ] WhatsApp Business API

---

## 👨‍💻 Credits & License

**Developed by**: LanShop Development Team  
**AI Model**: Google Gemini 2.5 Flash  
**Framework**: Laravel 10.x  
**License**: Proprietary

**Contact**: support@lanshop.vn

---

**Last Updated**: January 2026  
**Version**: 1.0.0
