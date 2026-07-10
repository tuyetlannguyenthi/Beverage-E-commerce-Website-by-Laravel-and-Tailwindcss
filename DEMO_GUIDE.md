# 🎬 DEMO GUIDE - Hệ Thống AI LanShop

## 🚀 Chuẩn Bị Demo (2 phút)

### Bước 1: Start Development Server
```bash
cd "d:\Ổ Đĩa D\NguyenThiTuyetLan\nguyenthituyetlan_CDTT"
php artisan serve
```

Server sẽ chạy tại: `http://localhost:8000`

---

## 📊 DEMO 1: Revenue Analysis AI (5 phút)

### Truy cập Admin Panel
```
URL: http://localhost:8000/admin/revenue
Login: Dùng tài khoản admin của bạn
```

### Scenario Demo

**Màn 1: Tổng Quan Dữ Liệu**
1. ✅ Xem các KPI cards:
   - Doanh thu thuần
   - Giá vốn hàng bán
   - Lợi nhuận gộp
   - Biên lợi nhuận %
   - AOV (Average Order Value)

2. ✅ Xem biểu đồ:
   - **Line Chart**: Xu hướng Doanh thu & Lợi nhuận theo ngày
   - **Pie Chart**: Cơ cấu thanh toán (COD, VNPay, Bank)

3. ✅ Xem bảng:
   - **Hiệu Suất Sản Phẩm**: Top sản phẩm theo lợi nhuận
   - **Phân Tích Giảm Giá**: Sản phẩm đang sale

**Màn 2: AI Analysis - Sức Khỏe Tài Chính**
1. ✅ Scroll xuống phần "CFO AI - Trợ Lý Tài Chính"
2. ✅ Click nút **"❤️ Sức khỏe Tài chính"**
3. ✅ Chờ 3-5 giây (loading spinner với status text)
4. ✅ Xem kết quả:
   - Executive Summary
   - Phân tích chi tiết với số liệu
   - Cảnh báo rủi ro
   - Hành động đề xuất (Action Items)

**Màn 3: AI Analysis - Tối Ưu Biên Lợi Nhuận**
1. ✅ Click nút **"📈 Tối ưu Biên Lợi nhuận"**
2. ✅ AI sẽ phân tích:
   - COGS vs Revenue
   - Top sản phẩm sinh lời cao
   - Sản phẩm cần điều chỉnh/thanh lý
   - Đề xuất tối ưu dòng sản phẩm

**Màn 4: AI Analysis - Hiệu Quả Khuyến Mãi**
1. ✅ Click nút **"🏷️ Hiệu quả Khuyến mãi"**
2. ✅ AI phân tích:
   - ROI của giảm giá sản phẩm
   - ROI của voucher
   - So sánh chi phí vs lợi nhuận thực tế

**Màn 5: AI Analysis - Chiến Lược Tăng Trưởng**
1. ✅ Click nút **"⚡ Chiến lược Tăng trưởng"**
2. ✅ AI đề xuất:
   - Cách tăng AOV
   - Tối ưu dòng tiền
   - 3-4 hành động cụ thể

**Màn 6: Export Báo Cáo Excel**
1. ✅ Click nút **"In báo cáo (PDF)"** dropdown
2. ✅ Chọn loại báo cáo:
   - Báo cáo Tổng quan Tài chính
   - Báo cáo Đối soát Chi tiết Đơn hàng
   - Báo cáo Hiệu suất Sản phẩm
   - Báo cáo Hiệu quả Khuyến mãi
   - Báo cáo Dòng tiền & Cổng thanh toán
3. ✅ File .xlsx tự động download

---

## 💬 DEMO 2: Chatbot AI với Lọc Calo (5 phút)

### Truy cập Frontend
```
URL: http://localhost:8000/
```

### Scenario Demo

**Màn 1: Mở Chat Widget**
1. ✅ Nhìn góc phải dưới màn hình
2. ✅ Thấy nút chat 💧 floating với:
   - Gradient cyan-teal-emerald
   - Pulse animation (online indicator)
3. ✅ Click vào nút
4. ✅ Chat window xuất hiện với animation smooth

**Màn 2: Xem Welcome Message**
1. ✅ Đọc thông điệp chào mừng với:
   - Giới thiệu LanShop AI Assistant
   - 4 chức năng chính (icons)
   - **Phân loại calo dinh dưỡng**:
     - 🟢 < 50 kcal → Giảm cân cấp tốc
     - 🟡 50-150 kcal → Giảm cân an toàn
     - 🔴 > 150 kcal → Năng lượng cao

**Màn 3: Test Quick Action - Giảm Cân Cấp Tốc**
1. ✅ Click chip **"🟢 < 50 calo"**
2. ✅ AI typing indicator xuất hiện (3 dots animation)
3. ✅ AI trả lời sau 2-3 giây với:
   - Giải thích về ngưỡng calo
   - Danh sách sản phẩm dưới 50 kcal
   - Phân loại 🟢 badge cho từng sản phẩm
4. ✅ Product cards hiển thị:
   - Hình ảnh sản phẩm
   - Tên sản phẩm
   - Giá tiền
   - **🟢 X kcal** badge (màu xanh)
   - ✓ Còn hàng / ✗ Tạm hết
5. ✅ Click vào product card → Chuyển đến trang chi tiết

**Màn 4: Test Quick Action - Giảm Cân An Toàn**
1. ✅ Click chip **"🟡 < 150 calo"**
2. ✅ AI trả lời với sản phẩm 50-150 kcal
3. ✅ Product cards có badge **🟡** màu vàng

**Màn 5: Test Manual Input - Tìm Sản Phẩm Giảm Cân**
1. ✅ Gõ: **"Tôi muốn giảm cân"**
2. ✅ Nhấn Enter hoặc click nút gửi
3. ✅ AI phản hồi:
   - Hỏi ngưỡng calo mong muốn
   - Hoặc tự động gợi ý sản phẩm dưới 150 kcal
   - Giải thích phân loại 🟢🟡🔴

**Màn 6: Test Specific Threshold**
1. ✅ Gõ: **"Cho tôi xem sản phẩm dưới 80 calo"**
2. ✅ AI parse threshold = 80
3. ✅ SQL filter: `WHERE calories < 80`
4. ✅ Trả về chỉ sản phẩm < 80 kcal
5. ✅ Badge tự động phân loại (🟢 hoặc 🟡)

**Màn 7: Test Other Queries**
1. ✅ Gõ: **"Giá Sprite 500ml bao nhiêu?"**
2. ✅ AI tìm sản phẩm Sprite và trả về giá với biến thể

3. ✅ Click chip **"📦 Chính sách"**
4. ✅ AI giải thích chính sách đổi trả

**Màn 8: Test Mobile Responsive**
1. ✅ Resize browser về mobile size
2. ✅ Chat widget vẫn hiển thị đẹp
3. ✅ Chat window thu nhỏ phù hợp (340px)

---

## 🎯 Điểm Nhấn Khi Demo

### Revenue AI
- ⭐ **Real-time data**: Dữ liệu tính từ database thực tế
- ⭐ **4 loại phân tích**: Mỗi loại có góc nhìn khác nhau
- ⭐ **CFO-level insights**: Phân tích chuyên sâu như một CFO thực thụ
- ⭐ **Actionable recommendations**: Đề xuất hành động cụ thể
- ⭐ **Professional Excel reports**: 5 loại báo cáo chuyên nghiệp

### Chatbot AI
- ⭐ **Calorie-based filtering**: Lọc chính xác theo ngưỡng calo
- ⭐ **3-tier classification**: 🟢🟡🔴 dễ nhận biết
- ⭐ **Smart threshold extraction**: Parse "dưới 50", "ít hơn 150"
- ⭐ **Quick actions**: 1-click để lọc nhanh
- ⭐ **Modern UI/UX**: Gradient, animations, smooth transitions
- ⭐ **Product cards**: Hiển thị đầy đủ info + calorie badge

---

## 💡 Talking Points

### Technical Excellence
- ✅ **Google Gemini AI 2.5 Flash** - Model AI mới nhất
- ✅ **RAG Architecture** - Retrieval-Augmented Generation
- ✅ **2-Layer RAG** - Intent Detection + Metadata Filtering
- ✅ **Real-time SQL** - Không dùng vector DB, truy vấn trực tiếp
- ✅ **Professional Prompts** - System prompts được optimize kỹ

### Business Value
- 💰 **Tăng doanh thu**: AI tư vấn chính xác → tăng conversion
- 📊 **Tối ưu lợi nhuận**: Phân tích CFO giúp ra quyết định đúng
- ⚡ **Tiết kiệm thời gian**: Tự động hóa phân tích tài chính
- 🎯 **Cá nhân hóa**: Lọc sản phẩm theo nhu cầu cụ thể
- 🏆 **Competitive advantage**: Ít shop có AI chuyên sâu như vậy

---

## 🎬 Kết Thúc Demo

### Summary
- ✅ **2 AI systems** hoạt động hoàn hảo
- ✅ **Professional UI/UX** design modern
- ✅ **Real data** từ database production
- ✅ **Production-ready** code
- ✅ **Comprehensive documentation**

### Next Steps
1. 🚀 Deploy lên production
2. 📊 Monitor AI usage metrics
3. 🔄 Iterate based on user feedback
4. 📈 Add more AI features (voice, image recognition)

---

**Thời lượng demo**: ~10 phút  
**Người demo**: Kiro AI Engineer  
**Ngày**: January 2026
