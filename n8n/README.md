# n8n cho Beverage Ecommerce

## Chạy n8n

PowerShell:

```powershell
npm run n8n:start
```

n8n chạy tại `http://127.0.0.1:5678`.

## Kết nối Laravel

Các giá trị trong `.env`:

```dotenv
N8N_ENABLED=true
N8N_WEBHOOK_URL=http://127.0.0.1:5678
N8N_WEBHOOK_SECRET=change-this-n8n-secret
```

Laravel gửi các sự kiện:

- `order-created`
- `order-status-changed`
- `subscriber-created`
- `chat-message`

## Import workflow

Mở n8n, chọn **Import from File**, import:
`n8n/workflows/ecommerce-events.json`.

Sau đó bấm **Activate** trên workflow. Các webhook bảo vệ ở Laravel được xác thực bằng header `X-N8N-Secret`; secret mặc định chỉ dành cho môi trường local và phải đổi trước khi triển khai production.
