# Hướng dẫn cài đặt và sử dụng hệ thống Login

## Cài đặt

### 1. Chạy migrations để tạo bảng database:
```bash
php artisan migrate
```

### 2. Tạo dữ liệu mẫu (users):
```bash
php artisan db:seed
```

### 3. Build frontend assets với Vite:
```bash
npm install
npm run dev
```

Hoặc để build cho production:
```bash
npm run build
```

### 4. Khởi động Laravel server:
```bash
php artisan serve
```

## Thông tin đăng nhập test

Sau khi chạy seeder, bạn có thể đăng nhập bằng:

**Admin Account:**
- Email: `admin@example.com`
- Password: `password`

**Test Account:**
- Email: `test@example.com`
- Password: `password`

## Các route đã tạo

- `GET /` - Redirect về trang login
- `GET /login` - Hiển thị form đăng nhập
- `POST /login` - Xử lý đăng nhập
- `POST /logout` - Đăng xuất
- `GET /dashboard` - Dashboard (yêu cầu đăng nhập)

## Tính năng

### Login Controller (`app/Http/Controllers/Auth/LoginController.php`)
- ✅ Hiển thị form login
- ✅ Xác thực thông tin đăng nhập
- ✅ Validation email và password
- ✅ Remember me functionality
- ✅ Session regeneration để bảo mật
- ✅ Thông báo lỗi bằng tiếng Việt
- ✅ Redirect về dashboard sau khi đăng nhập
- ✅ Logout với session invalidation

### Dashboard
- ✅ Hiển thị thông tin user đang đăng nhập
- ✅ Thống kê cơ bản (tổng users, trạng thái hệ thống)
- ✅ Navigation bar với nút đăng xuất
- ✅ Protected bởi middleware auth
- ✅ Giao diện responsive với Tailwind CSS

### Giao diện
- ✅ Sử dụng Tailwind CSS
- ✅ Responsive design
- ✅ Form validation styling
- ✅ Success/Error messages
- ✅ Modern UI với cards và shadows

## Cấu trúc file đã tạo

```
app/
├── Http/Controllers/
│   ├── Auth/
│   │   └── LoginController.php      # Xử lý authentication
│   └── DashboardController.php      # Dashboard controller

database/
└── seeders/
    ├── DatabaseSeeder.php           # Main seeder
    └── UserSeeder.php               # User test data

resources/
└── views/
    ├── layouts/
    │   └── app.blade.php            # Main layout
    ├── auth/
    │   └── login.blade.php          # Login form
    └── dashboard.blade.php          # Dashboard view

routes/
└── web.php                          # Web routes
```

## Bảo mật

- ✅ CSRF Protection
- ✅ Password hashing
- ✅ Session regeneration
- ✅ Guest/Auth middleware
- ✅ Validation
- ✅ Remember token

## Troubleshooting

### Nếu gặp lỗi 419 (CSRF token mismatch):
```bash
php artisan config:clear
php artisan cache:clear
```

### Nếu session không hoạt động:
Kiểm tra file `.env`:
```
SESSION_DRIVER=database
```

Và chạy:
```bash
php artisan migrate
```

### Nếu Vite assets không load:
```bash
npm install
npm run dev
```
