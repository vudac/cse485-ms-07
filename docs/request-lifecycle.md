# Vòng đời Request cho URL: `/admin/products`

Dưới đây là sơ đồ ASCII mô tả chi tiết luồng đi của một request trong Laravel từ khi người dùng gõ URL cho đến khi nhìn thấy giao diện.

```text
┌───────────┐      GET /admin/products
│  Browser  │ ──────────────────────────────┐
└───────────┘                               │
      ▲                                     ▼
      │                             ┌────────────────┐
      │                             │public/index.php│ (Cửa ngõ Front Controller)
      │                             └───────┬────────┘
      │                                     │
      │                                     ▼
      │                             ┌────────────────┐
      │                             │   Bootstrap    │ (Load .env, cấu hình)
      │                             │ & Middleware   │ (Kiểm tra bảo mật)
      │                             └───────┬────────┘
      │                                     │
      │                                     ▼
      │                             ┌────────────────┐
      │                             │ routes/web.php │ (Tìm Route khớp URI)
      │                             └───────┬────────┘
      │                                     │
      │                                     ▼
      │                             ┌────────────────┐
      │                             │ProductController (Gọi hàm index)
      │                             └───────┬────────┘
      │                                     │
      │                                     ▼
┌───────────┐                       ┌────────────────┐
│ HTML View │ ◄──────────────────── │  admin.products│ (Render file Blade)
└───────────┘    Trả về Response    │  .index (View) │
                                    └────────────────┘