# 🧪 Test Revenue AI - Hướng Dẫn Debug

## Bước 1: Kiểm Tra Cấu Hình

### Check .env
```bash
# Mở file .env và kiểm tra:
GEMINI_API_KEY=YOUR_GEMINI_API_KEY
GEMINI_MODEL=gemini-2.5-flash
```

### Clear Cache
```bash
php artisan config:clear
php artisan cache:clear
php artisan route:clear
```

## Bước 2: Test Route

### Check Routes
```bash
php artisan route:list | findstr revenue
```

Expected output phải có:
```
POST     admin/revenue/ai-analyze .... admin.revenue.aiAnalyze
```

## Bước 3: Test Manually

### Mở Browser Console (F12)

Paste code này vào console:

```javascript
// Test 1: Check CSRF Token
console.log('CSRF Token:', document.querySelector('meta[name="csrf-token"]')?.content);

// Test 2: Manual API Call
fetch('/admin/revenue/ai-analyze', {
    method: 'POST',
    headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
        'Accept': 'application/json'
    },
    body: JSON.stringify({
        type: 'general',
        date_range: '7days'
    })
})
.then(res => {
    console.log('Status:', res.status);
    return res.json();
})
.then(data => {
    console.log('Response:', data);
    if (data.success) {
        console.log('✅ AI hoạt động!');
        console.log('Analysis:', data.analysis.substring(0, 200) + '...');
    } else {
        console.error('❌ Lỗi:', data.message);
    }
})
.catch(err => console.error('❌ Network Error:', err));
```

## Bước 4: Check Logs

### Laravel Logs
```bash
tail -50 storage/logs/laravel.log
```

### Tìm lỗi:
```
- "SQLSTATE" → Lỗi database
- "GEMINI" → Lỗi API key
- "401" hoặc "403" → Lỗi authentication
- "500" → Lỗi server
```

## Bước 5: Debug Controller

Nếu vẫn lỗi, thêm log vào RevenueController:

```php
public function aiAnalyze(Request $request)
{
    \Log::info('AI Analyze Called', [
        'type' => $request->type,
        'user' => auth()->id()
    ]);
    
    try {
        // ... existing code
    } catch (\Throwable $e) {
        \Log::error('AI Analyze Error', [
            'message' => $e->getMessage(),
            'trace' => $e->getTraceAsString()
        ]);
        
        return response()->json([
            'success' => false,
            'message' => $e->getMessage()
        ], 500);
    }
}
```

## Các Lỗi Thường Gặp

### ❌ "CSRF token mismatch"
**Solution**: Clear cache và reload trang
```bash
php artisan config:clear
```

### ❌ "GEMINI_API_KEY not configured"
**Solution**: Thêm key vào .env
```
GEMINI_API_KEY=your_key_here
```

### ❌ "Route not found"
**Solution**: Check routes đã register chưa
```bash
php artisan route:list | findstr aiAnalyze
```

### ❌ "Unauthenticated"
**Solution**: Login admin trước
```
URL: /admin/login
```

### ❌ "Column not found"
**Solution**: Check database structure phù hợp với queries

## Test Success Indicators

✅ **Thành công khi**:
- Console log: "Status: 200"
- Response có: `{success: true, analysis: "..."}`
- Markdown hiển thị trên giao diện
- Không có error trong Laravel log

## Quick Test Script

Save file này và chạy:

```bash
# test_ai.sh
echo "=== Testing Revenue AI ==="
echo ""
echo "1. Checking routes..."
php artisan route:list | findstr aiAnalyze
echo ""
echo "2. Clearing cache..."
php artisan config:clear
echo ""
echo "3. ✅ Ready to test! Open browser:"
echo "http://localhost:8000/admin/revenue"
echo ""
echo "Click any AI button and check console (F12)"
```

## 🎯 Expected Behavior

1. Click button "Sức Khỏe Tài Chính"
2. Loading spinner xuất hiện
3. Status text rotate mỗi 3 giây
4. Sau 3-10 giây: Markdown report hiển thị
5. Report có: Executive Summary, Analysis, Risks, Actions

## 📞 Need Help?

Email: support@lanshop.vn
Log file: `storage/logs/laravel.log`
