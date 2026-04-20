# Social Login - Laravel Socialite

<!--
Họ tên: Nguyễn Bá Tuấn Anh
Mã sinh viên: 23810310109
Lớp: D18CNPM2
-->

Ứng dụng web Laravel tích hợp đăng nhập bằng Google và Facebook OAuth 2.0.

---

## Yêu cầu hệ thống

- PHP >= 8.2
- Composer
- SQLite (mặc định) hoặc MySQL

---

## Cài đặt

```bash
# 1. Clone repository
git clone <repo-url>
cd social-login

# 2. Cài dependencies
composer install

# 3. Tạo file .env
cp .env.example .env

# 4. Tạo application key
php artisan key:generate

# 5. Chạy migration
php artisan migrate

# 6. Khởi động server
php artisan serve
```

Truy cập: http://localhost:8000

---

## Cấu hình Google OAuth

1. Vào [Google Cloud Console](https://console.cloud.google.com)
2. Tạo project mới → **APIs & Services** → **Credentials**
3. Tạo **OAuth 2.0 Client ID** (loại: Web application)
4. Thêm Authorized redirect URI: `http://localhost:8000/auth/google/callback`
5. Copy **Client ID** và **Client Secret** vào `.env`:

```env
GOOGLE_CLIENT_ID=your-client-id
GOOGLE_CLIENT_SECRET=your-client-secret
GOOGLE_REDIRECT_URI=http://localhost:8000/auth/google/callback
```

---

## Cấu hình Facebook OAuth

1. Vào [Facebook Developers](https://developers.facebook.com)
2. Tạo app mới → **Facebook Login** → **Settings**
3. Thêm Valid OAuth Redirect URI: `http://localhost:8000/auth/facebook/callback`
4. Copy **App ID** và **App Secret** vào `.env`:

```env
FACEBOOK_CLIENT_ID=your-app-id
FACEBOOK_CLIENT_SECRET=your-app-secret
FACEBOOK_REDIRECT_URI=http://localhost:8000/auth/facebook/callback
```

---

## Cấu trúc code

```
app/
├── Http/Controllers/
│   └── SocialAuthController.php   # Xử lý redirect & callback OAuth
├── Services/
│   └── SocialAuthService.php      # Logic tìm/tạo user
└── Models/
    └── User.php

resources/views/
├── auth/login.blade.php           # Trang đăng nhập
└── dashboard.blade.php            # Trang sau đăng nhập

routes/web.php                     # Định nghĩa routes
database/migrations/               # Migration bảng users
```

---

## Luồng hoạt động

1. Người dùng click "Đăng nhập với Google/Facebook"
2. Chuyển hướng đến trang xác thực của provider
3. Sau khi xác thực, callback về `/auth/{provider}/callback`
4. Hệ thống tìm user theo `provider_id` hoặc `email`:
   - Đã tồn tại → đăng nhập
   - Chưa tồn tại → tạo mới rồi đăng nhập
5. Chuyển hướng đến `/dashboard`

---

## Database

Bảng `users` có thêm các field:

| Field | Mô tả |
|-------|-------|
| `student_id` | Mã sinh viên |
| `avatar` | URL ảnh đại diện |
| `provider` | google / facebook |
| `provider_id` | ID từ provider |
