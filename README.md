# MiniShop - Phiếu 07 (Blade Layout)

Dự án thực hành Buổi 7: Xây dựng bộ khung giao diện (Master Layout) cho hệ thống Admin bằng công cụ Blade Template Engine của Laravel.

## 🚀 Các mục tiêu đã hoàn thành
- [x] Tạo `layouts/admin.blade.php` chứa khung xương chuẩn (Sidebar, Topbar).
- [x] Sử dụng các chỉ thị `@extends`, `@section`, `@yield` để các trang con (Dashboard, Products, Categories, About) kế thừa layout một cách linh hoạt.
- [x] Tích hợp tính năng **Active menu** giúp menu tự động đổi màu khi người dùng đang ở trang tương ứng (`request()->routeIs()`).
- [x] Hoàn thiện bảng dữ liệu giả (Skeleton) và cấu hình thành công Flash Message Demo (chẩn bị sẵn `@csrf` cho form POST sau này).

## ⚙️ Cài đặt hệ thống
Để chạy dự án này trên máy tính, vui lòng thực hiện các bước sau:

1. Yêu cầu hệ thống: PHP version 8.2 trở lên.
2. Mở terminal và chạy lệnh cài đặt thư viện: `composer install`
3. Cấu hình file môi trường gốc: `cp .env.example .env`
4. Tạo mã bảo mật: `php artisan key:generate`
5. Khởi động server cục bộ: `php artisan serve`

*Lưu ý: File `.env` và thư mục `vendor` đã được thiết lập không đưa lên GitHub để đảm bảo tính bảo mật và nhẹ máy.*

## 📌 Tiến độ MiniShop
- [x] Route admin (Phiếu 06)
- [x] Blade layout (Phiếu 07)
- [ ] Migration 2 bang (Phiếu 08)
- [ ] CRUD 2 bang (Phiếu 12)