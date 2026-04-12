#!/bin/bash
# =====================================================
# 常州道声 Laravel 部署脚本
# 用法：bash deploy-laravel.sh
# =====================================================
set -e

SERVER="root@8.130.48.235"
REMOTE_DIR="/var/www/czdsyx.com"
LOCAL_DIR="$(cd "$(dirname "$0")" && pwd)"
BACKUP_DIR="/var/www/czdsyx.com.bak.$(date +%Y%m%d_%H%M%S)"

echo "=========================================="
echo " 常州道声 Laravel 部署开始"
echo " 本地目录: $LOCAL_DIR"
echo " 服务器:   $SERVER:$REMOTE_DIR"
echo "=========================================="

# --------------------------------------------------
# 1. 同步文件（排除 vendor、node_modules、.env）
# --------------------------------------------------
echo ""
echo "[1/6] 同步文件到服务器..."
rsync -avz --progress \
  --exclude='.git' \
  --exclude='vendor/' \
  --exclude='node_modules/' \
  --exclude='.env' \
  --exclude='storage/logs/' \
  --exclude='storage/framework/sessions/' \
  --exclude='storage/framework/cache/data/' \
  --exclude='storage/app/public/' \
  "$LOCAL_DIR/" "$SERVER:$REMOTE_DIR/"

echo "文件同步完成"

# --------------------------------------------------
# 2. 在服务器上执行部署命令
# --------------------------------------------------
echo ""
echo "[2/6] 在服务器上执行部署命令..."

ssh "$SERVER" bash << 'REMOTE_SCRIPT'
set -e
cd /var/www/czdsyx.com

echo "--- 检查 PHP 版本 ---"
php --version

# 确保 Composer 存在
if ! command -v composer &> /dev/null; then
    echo "--- 安装 Composer ---"
    curl -sS https://getcomposer.org/installer | php
    mv composer.phar /usr/local/bin/composer
fi

echo "--- Composer 版本 ---"
composer --version

# 安装 / 更新依赖（生产模式）
echo "--- 安装 PHP 依赖 ---"
COMPOSER_ALLOW_SUPERUSER=1 composer install --no-dev --optimize-autoloader --no-interaction

# 创建 .env（如不存在）
if [ ! -f .env ]; then
    echo "--- 创建 .env ---"
    cp .env.example .env
    php artisan key:generate
fi

# 确保存储目录存在并有写权限
echo "--- 设置存储目录权限 ---"
mkdir -p storage/logs
mkdir -p storage/framework/{sessions,views,cache/data}
mkdir -p bootstrap/cache
mkdir -p public/storage
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache || true

# 软链接 storage
echo "--- 创建 storage 软链接 ---"
php artisan storage:link || true

# 确保新数据库存在
echo "--- 确保新数据库 czds_laravel 已创建 ---"
mysql -u root -pQwertyuiop[1 -e "CREATE DATABASE IF NOT EXISTS czds_laravel CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;" 2>/dev/null || true

# 数据库迁移
echo "--- 运行数据库迁移 ---"
php artisan migrate --force

# 清除旧缓存
echo "--- 清除缓存 ---"
php artisan config:clear
php artisan route:clear
php artisan view:clear

# 生成生产缓存
echo "--- 生成生产缓存 ---"
php artisan config:cache
php artisan route:cache
php artisan view:cache

# 修复权限（composer 以 root 运行后缓存文件 owner 会变成 root）
echo "--- 修复文件权限 ---"
chown -R www-data:www-data storage bootstrap/cache

# 重启 PHP-FPM 并清除 OPcache
echo "--- 重启 PHP-FPM ---"
systemctl restart php8.3-fpm

# 通过 HTTP 请求重置 OPcache（FPM 的 OPcache 必须从 Web 端清除）
echo "--- 清除 OPcache ---"
echo '<?php opcache_reset(); echo "opcache_reset_done";' > /var/www/czdsyx.com/public/opcache_reset.php
curl -sk "https://www.czdsyx.com/opcache_reset.php" && echo ""
rm -f /var/www/czdsyx.com/public/opcache_reset.php

echo ""
echo "✅ 服务器部署命令执行完毕"
REMOTE_SCRIPT

echo ""
echo "[3/6] 检查旧数据是否需要迁移..."
echo ""
echo "  如需从旧数据库导入数据，请在服务器上执行："
echo "  ssh $SERVER"
echo "  cd $REMOTE_DIR"
echo "  php artisan db:seed --class=ImportFromOldDbSeeder"
echo ""

echo "=========================================="
echo " 部署完成！"
echo " 前台：http://www.czdsyx.com"
echo " 后台：http://www.czdsyx.com/admin"
echo "=========================================="
