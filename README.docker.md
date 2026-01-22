# Docker Setup cho Laravel App

## Yêu cầu
- Docker Desktop (Windows/Mac) hoặc Docker Engine (Linux)
- Docker Compose

## Cài đặt và chạy

### 1. Khởi động containers
```bash
docker-compose up -d
```

### 2. Cài đặt dependencies
```bash
# Install Composer dependencies
docker-compose exec app composer install

# Copy file .env
docker-compose exec app cp .env.docker .env

# Generate application key
docker-compose exec app php artisan key:generate

# Run migrations
docker-compose exec app php artisan migrate

# Install NPM dependencies (nếu cần)
docker-compose exec node npm install
```

### 3. Truy cập ứng dụng
- Web: http://localhost:8000
- Vite Dev Server: http://localhost:5173
- MySQL: localhost:3306
- Redis: localhost:6379

## Các lệnh thường dùng

### Artisan commands
```bash
docker-compose exec app php artisan [command]
```

### Composer
```bash
docker-compose exec app composer [command]
```

### NPM
```bash
docker-compose exec node npm [command]
```

### Database
```bash
# Migrate
docker-compose exec app php artisan migrate

# Seed
docker-compose exec app php artisan db:seed

# Fresh migrate
docker-compose exec app php artisan migrate:fresh --seed
```

### Logs
```bash
# Xem logs của tất cả containers
docker-compose logs

# Xem logs của container cụ thể
docker-compose logs app
docker-compose logs nginx
docker-compose logs db
```

### Dừng và xóa containers
```bash
# Dừng
docker-compose stop

# Dừng và xóa
docker-compose down

# Xóa cả volumes (database data)
docker-compose down -v
```

## Cấu trúc
- **app**: PHP 8.2 FPM container
- **nginx**: Nginx web server
- **db**: MySQL 8.0 database
- **redis**: Redis cache/queue
- **node**: Node.js 20 cho Vite/NPM

## Troubleshooting

### Permission issues
```bash
docker-compose exec app chown -R www-data:www-data /var/www/html/storage
docker-compose exec app chmod -R 755 /var/www/html/storage
```

### Rebuild containers
```bash
docker-compose down
docker-compose build --no-cache
docker-compose up -d
```
