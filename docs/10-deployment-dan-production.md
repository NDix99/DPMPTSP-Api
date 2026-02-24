# 10. Deployment dan Production

## Overview Deployment

Dokumentasi ini menjelaskan cara deploy Laravel API Starter Kit ke berbagai platform production, konfigurasi yang diperlukan, dan best practices untuk production environment.

## Pre-deployment Checklist

### 1. Code Optimization

```bash
# Optimize autoloader
composer install --optimize-autoloader --no-dev

# Cache configuration
php artisan config:cache

# Cache routes
php artisan route:cache

# Cache views (jika menggunakan Blade)
php artisan view:cache

# Clear application cache
php artisan cache:clear
```

### 2. Environment Configuration

**File**: `.env.production`
```env
APP_NAME="Laravel API"
APP_ENV=production
APP_KEY=base64:your-production-key
APP_DEBUG=false
APP_URL=https://yourdomain.com

LOG_CHANNEL=stack
LOG_LEVEL=error
LOG_DEPRECATIONS_CHANNEL=null

# Database Production
DB_CONNECTION=mysql
DB_HOST=your-db-host
DB_PORT=3306
DB_DATABASE=your_production_db
DB_USERNAME=your_db_user
DB_PASSWORD=your_secure_password

# Session Configuration
SESSION_DRIVER=database
SESSION_LIFETIME=120
SESSION_ENCRYPT=true
SESSION_PATH=/
SESSION_DOMAIN=.yourdomain.com
SESSION_SECURE_COOKIE=true
SESSION_HTTP_ONLY=true
SESSION_SAME_SITE=strict

# Cache Configuration
CACHE_DRIVER=redis
REDIS_HOST=127.0.0.1
REDIS_PASSWORD=null
REDIS_PORT=6379

# Queue Configuration
QUEUE_CONNECTION=redis

# Mail Configuration
MAIL_MAILER=smtp
MAIL_HOST=your-smtp-host
MAIL_PORT=587
MAIL_USERNAME=your-email@yourdomain.com
MAIL_PASSWORD=your-email-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS="noreply@yourdomain.com"
MAIL_FROM_NAME="${APP_NAME}"

# Sanctum Configuration
SANCTUM_STATEFUL_DOMAINS=yourdomain.com,app.yourdomain.com
SANCTUM_TOKEN_PREFIX=

# Security
BCRYPT_ROUNDS=12
```

### 3. Security Hardening

**File**: `config/app.php`
```php
// Disable debug in production
'debug' => env('APP_DEBUG', false),

// Set proper timezone
'timezone' => 'UTC',

// Configure trusted proxies if behind load balancer
'trusted_proxies' => env('TRUSTED_PROXIES', ''),
```

## Server Requirements

### Minimum Requirements
- PHP 8.2 atau lebih tinggi
- MySQL 8.0+ atau PostgreSQL 13+
- Redis (untuk cache dan queue)
- Nginx atau Apache
- SSL Certificate
- Composer
- Git

### Recommended Server Specs
- **CPU**: 2+ cores
- **RAM**: 4GB+ (8GB recommended)
- **Storage**: SSD 20GB+
- **Bandwidth**: 100Mbps+

## Deployment Methods

## 1. Traditional VPS/Dedicated Server

### Server Setup (Ubuntu 22.04)

```bash
# Update system
sudo apt update && sudo apt upgrade -y

# Install PHP 8.2
sudo apt install software-properties-common
sudo add-apt-repository ppa:ondrej/php
sudo apt update
sudo apt install php8.2 php8.2-fpm php8.2-mysql php8.2-redis php8.2-xml php8.2-curl php8.2-mbstring php8.2-zip php8.2-bcmath php8.2-tokenizer

# Install Composer
curl -sS https://getcomposer.org/installer | php
sudo mv composer.phar /usr/local/bin/composer

# Install Nginx
sudo apt install nginx

# Install MySQL
sudo apt install mysql-server
sudo mysql_secure_installation

# Install Redis
sudo apt install redis-server
```

### Nginx Configuration

**File**: `/etc/nginx/sites-available/laravel-api`
```nginx
server {
    listen 80;
    server_name yourdomain.com www.yourdomain.com;
    return 301 https://$server_name$request_uri;
}

server {
    listen 443 ssl http2;
    server_name yourdomain.com www.yourdomain.com;
    root /var/www/laravel-api/public;

    # SSL Configuration
    ssl_certificate /path/to/your/certificate.crt;
    ssl_certificate_key /path/to/your/private.key;
    ssl_protocols TLSv1.2 TLSv1.3;
    ssl_ciphers ECDHE-RSA-AES256-GCM-SHA512:DHE-RSA-AES256-GCM-SHA512:ECDHE-RSA-AES256-GCM-SHA384:DHE-RSA-AES256-GCM-SHA384;
    ssl_prefer_server_ciphers off;

    # Security Headers
    add_header X-Frame-Options "SAMEORIGIN" always;
    add_header X-XSS-Protection "1; mode=block" always;
    add_header X-Content-Type-Options "nosniff" always;
    add_header Referrer-Policy "no-referrer-when-downgrade" always;
    add_header Content-Security-Policy "default-src 'self' http: https: data: blob: 'unsafe-inline'" always;

    index index.php;

    charset utf-8;

    # Handle API routes
    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location = /favicon.ico { access_log off; log_not_found off; }
    location = /robots.txt  { access_log off; log_not_found off; }

    error_page 404 /index.php;

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
        fastcgi_hide_header X-Powered-By;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }

    # Rate limiting
    limit_req_zone $binary_remote_addr zone=api:10m rate=10r/s;
    location /api/ {
        limit_req zone=api burst=20 nodelay;
        try_files $uri $uri/ /index.php?$query_string;
    }
}
```

### Deployment Script

**File**: `deploy.sh`
```bash
#!/bin/bash

# Configuration
REPO_URL="https://github.com/yourusername/laravel-api.git"
DEPLOY_PATH="/var/www/laravel-api"
BRANCH="main"

echo "Starting deployment..."

# Pull latest code
cd $DEPLOY_PATH
git fetch origin
git reset --hard origin/$BRANCH

# Install dependencies
composer install --optimize-autoloader --no-dev

# Run migrations
php artisan migrate --force

# Clear and cache
php artisan config:clear
php artisan cache:clear
php artisan route:clear
php artisan view:clear

php artisan config:cache
php artisan route:cache

# Set permissions
sudo chown -R www-data:www-data $DEPLOY_PATH
sudo chmod -R 755 $DEPLOY_PATH
sudo chmod -R 775 $DEPLOY_PATH/storage
sudo chmod -R 775 $DEPLOY_PATH/bootstrap/cache

# Restart services
sudo systemctl reload nginx
sudo systemctl restart php8.2-fpm

# Restart queue workers
sudo supervisorctl restart laravel-worker:*

echo "Deployment completed successfully!"
```

## 2. Docker Deployment

### Dockerfile

**File**: `Dockerfile`
```dockerfile
FROM php:8.2-fpm

# Install system dependencies
RUN apt-get update && apt-get install -y \
    git \
    curl \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    zip \
    unzip \
    nginx \
    supervisor

# Clear cache
RUN apt-get clean && rm -rf /var/lib/apt/lists/*

# Install PHP extensions
RUN docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd

# Install Redis extension
RUN pecl install redis && docker-php-ext-enable redis

# Get latest Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Set working directory
WORKDIR /var/www

# Copy existing application directory contents
COPY . /var/www

# Copy existing application directory permissions
COPY --chown=www-data:www-data . /var/www

# Install dependencies
RUN composer install --optimize-autoloader --no-dev

# Copy nginx configuration
COPY docker/nginx.conf /etc/nginx/sites-available/default

# Copy supervisor configuration
COPY docker/supervisord.conf /etc/supervisor/conf.d/supervisord.conf

# Copy PHP configuration
COPY docker/php.ini /usr/local/etc/php/conf.d/app.ini

# Set permissions
RUN chmod -R 775 /var/www/storage /var/www/bootstrap/cache

# Expose port 80
EXPOSE 80

# Start supervisor
CMD ["/usr/bin/supervisord", "-c", "/etc/supervisor/conf.d/supervisord.conf"]
```

### Docker Compose

**File**: `docker-compose.yml`
```yaml
version: '3.8'

services:
  app:
    build:
      context: .
      dockerfile: Dockerfile
    ports:
      - "80:80"
    volumes:
      - .:/var/www
      - ./docker/nginx.conf:/etc/nginx/sites-available/default
    environment:
      - APP_ENV=production
      - APP_DEBUG=false
    depends_on:
      - db
      - redis
    networks:
      - laravel

  db:
    image: mysql:8.0
    environment:
      MYSQL_DATABASE: laravel_api
      MYSQL_ROOT_PASSWORD: root_password
      MYSQL_USER: laravel_user
      MYSQL_PASSWORD: laravel_password
    volumes:
      - mysql_data:/var/lib/mysql
    ports:
      - "3306:3306"
    networks:
      - laravel

  redis:
    image: redis:7-alpine
    ports:
      - "6379:6379"
    networks:
      - laravel

volumes:
  mysql_data:

networks:
  laravel:
    driver: bridge
```

## 3. Cloud Platform Deployment

### AWS Elastic Beanstalk

**File**: `.ebextensions/01-packages.config`
```yaml
packages:
  yum:
    git: []

option_settings:
  aws:elasticbeanstalk:container:php:
    document_root: /public
  aws:elasticbeanstalk:application:environment:
    COMPOSER_HOME: /root
```

**File**: `.ebextensions/02-composer.config`
```yaml
commands:
  01_composer_install:
    command: "composer install --optimize-autoloader --no-dev"
    cwd: "/var/app/ondeck"
```

### Heroku Deployment

**File**: `Procfile`
```
web: vendor/bin/heroku-php-apache2 public/
worker: php artisan queue:work --sleep=3 --tries=3
```

**File**: `app.json`
```json
{
  "name": "Laravel API Starter Kit",
  "description": "A Laravel API starter kit with authentication and user management",
  "keywords": ["laravel", "api", "php"],
  "website": "https://github.com/yourusername/laravel-api",
  "repository": "https://github.com/yourusername/laravel-api",
  "env": {
    "APP_KEY": {
      "description": "Laravel application key",
      "generator": "secret"
    },
    "APP_ENV": {
      "description": "Application environment",
      "value": "production"
    },
    "APP_DEBUG": {
      "description": "Debug mode",
      "value": "false"
    }
  },
  "addons": [
    "heroku-postgresql:hobby-dev",
    "heroku-redis:hobby-dev"
  ],
  "buildpacks": [
    {
      "url": "heroku/php"
    }
  ]
}
```

### DigitalOcean App Platform

**File**: `.do/app.yaml`
```yaml
name: laravel-api
services:
- name: web
  source_dir: /
  github:
    repo: yourusername/laravel-api
    branch: main
  run_command: heroku-php-apache2 public/
  environment_slug: php
  instance_count: 1
  instance_size_slug: basic-xxs
  envs:
  - key: APP_ENV
    value: production
  - key: APP_DEBUG
    value: "false"
  - key: APP_KEY
    type: SECRET
    value: your-app-key
databases:
- name: db
  engine: PG
  version: "13"
- name: redis
  engine: REDIS
  version: "6"
```

## Database Migration Strategies

### Zero-Downtime Migrations

```php
// Use database transactions for migrations
public function up()
{
    DB::transaction(function () {
        Schema::table('users', function (Blueprint $table) {
            $table->string('new_column')->nullable();
        });
        
        // Populate new column
        DB::table('users')->update(['new_column' => 'default_value']);
        
        // Make column non-nullable
        Schema::table('users', function (Blueprint $table) {
            $table->string('new_column')->nullable(false)->change();
        });
    });
}
```

### Blue-Green Deployment

```bash
#!/bin/bash
# Blue-Green deployment script

BLUE_PATH="/var/www/laravel-api-blue"
GREEN_PATH="/var/www/laravel-api-green"
CURRENT_LINK="/var/www/laravel-api"

# Determine current and new environments
if [ -L $CURRENT_LINK ]; then
    CURRENT=$(readlink $CURRENT_LINK)
    if [ "$CURRENT" = "$BLUE_PATH" ]; then
        NEW_ENV="green"
        NEW_PATH=$GREEN_PATH
    else
        NEW_ENV="blue"
        NEW_PATH=$BLUE_PATH
    fi
else
    NEW_ENV="blue"
    NEW_PATH=$BLUE_PATH
fi

echo "Deploying to $NEW_ENV environment..."

# Deploy to new environment
cd $NEW_PATH
git pull origin main
composer install --optimize-autoloader --no-dev
php artisan migrate --force
php artisan config:cache
php artisan route:cache

# Health check
if curl -f http://localhost/health; then
    echo "Health check passed. Switching traffic..."
    ln -sfn $NEW_PATH $CURRENT_LINK
    sudo systemctl reload nginx
    echo "Deployment completed successfully!"
else
    echo "Health check failed. Deployment aborted."
    exit 1
fi
```

## Monitoring dan Logging

### Application Monitoring

**File**: `config/logging.php`
```php
'channels' => [
    'stack' => [
        'driver' => 'stack',
        'channels' => ['single', 'slack'],
        'ignore_exceptions' => false,
    ],

    'single' => [
        'driver' => 'single',
        'path' => storage_path('logs/laravel.log'),
        'level' => env('LOG_LEVEL', 'debug'),
    ],

    'slack' => [
        'driver' => 'slack',
        'url' => env('LOG_SLACK_WEBHOOK_URL'),
        'username' => 'Laravel Log',
        'emoji' => ':boom:',
        'level' => env('LOG_LEVEL', 'critical'),
    ],
],
```

### Health Check Endpoint

**File**: `routes/web.php`
```php
Route::get('/health', function () {
    $checks = [
        'database' => false,
        'redis' => false,
        'storage' => false,
    ];

    // Database check
    try {
        DB::connection()->getPdo();
        $checks['database'] = true;
    } catch (Exception $e) {
        Log::error('Database health check failed: ' . $e->getMessage());
    }

    // Redis check
    try {
        Redis::ping();
        $checks['redis'] = true;
    } catch (Exception $e) {
        Log::error('Redis health check failed: ' . $e->getMessage());
    }

    // Storage check
    try {
        Storage::disk('local')->put('health-check.txt', 'OK');
        Storage::disk('local')->delete('health-check.txt');
        $checks['storage'] = true;
    } catch (Exception $e) {
        Log::error('Storage health check failed: ' . $e->getMessage());
    }

    $healthy = array_reduce($checks, function ($carry, $check) {
        return $carry && $check;
    }, true);

    return response()->json([
        'status' => $healthy ? 'healthy' : 'unhealthy',
        'checks' => $checks,
        'timestamp' => now()->toISOString(),
    ], $healthy ? 200 : 503);
});
```

### Performance Monitoring

```php
// Add to AppServiceProvider
public function boot()
{
    // Log slow queries
    DB::listen(function ($query) {
        if ($query->time > 1000) { // Log queries slower than 1 second
            Log::warning('Slow query detected', [
                'sql' => $query->sql,
                'bindings' => $query->bindings,
                'time' => $query->time
            ]);
        }
    });

    // Monitor memory usage
    if (app()->environment('production')) {
        register_shutdown_function(function () {
            $memory = memory_get_peak_usage(true);
            if ($memory > 128 * 1024 * 1024) { // 128MB
                Log::warning('High memory usage detected', [
                    'memory_peak' => $memory,
                    'memory_formatted' => number_format($memory / 1024 / 1024, 2) . ' MB'
                ]);
            }
        });
    }
}
```

## Security Configuration

### SSL/TLS Setup

```bash
# Install Certbot for Let's Encrypt
sudo apt install certbot python3-certbot-nginx

# Obtain SSL certificate
sudo certbot --nginx -d yourdomain.com -d www.yourdomain.com

# Auto-renewal
sudo crontab -e
# Add: 0 12 * * * /usr/bin/certbot renew --quiet
```

### Firewall Configuration

```bash
# Configure UFW
sudo ufw default deny incoming
sudo ufw default allow outgoing
sudo ufw allow ssh
sudo ufw allow 'Nginx Full'
sudo ufw enable

# Rate limiting (fail2ban)
sudo apt install fail2ban
sudo cp /etc/fail2ban/jail.conf /etc/fail2ban/jail.local

# Configure fail2ban for nginx
cat > /etc/fail2ban/jail.d/nginx.conf << EOF
[nginx-http-auth]
enabled = true
filter = nginx-http-auth
logpath = /var/log/nginx/error.log
maxretry = 3
bantime = 3600

[nginx-limit-req]
enabled = true
filter = nginx-limit-req
logpath = /var/log/nginx/error.log
maxretry = 10
bantime = 600
EOF
```

## Backup Strategy

### Database Backup

**File**: `scripts/backup-db.sh`
```bash
#!/bin/bash

# Configuration
DB_NAME="laravel_api"
DB_USER="laravel_user"
DB_PASS="your_password"
BACKUP_DIR="/var/backups/mysql"
DATE=$(date +%Y%m%d_%H%M%S)

# Create backup directory
mkdir -p $BACKUP_DIR

# Create backup
mysqldump -u $DB_USER -p$DB_PASS $DB_NAME | gzip > $BACKUP_DIR/backup_$DATE.sql.gz

# Keep only last 7 days of backups
find $BACKUP_DIR -name "backup_*.sql.gz" -mtime +7 -delete

# Upload to S3 (optional)
aws s3 cp $BACKUP_DIR/backup_$DATE.sql.gz s3://your-backup-bucket/database/

echo "Database backup completed: backup_$DATE.sql.gz"
```

### Application Backup

```bash
#!/bin/bash

# Backup application files
tar -czf /var/backups/app/laravel-api_$(date +%Y%m%d_%H%M%S).tar.gz \
    --exclude='vendor' \
    --exclude='node_modules' \
    --exclude='storage/logs' \
    --exclude='storage/framework/cache' \
    /var/www/laravel-api

# Backup storage files
tar -czf /var/backups/storage/storage_$(date +%Y%m%d_%H%M%S).tar.gz \
    /var/www/laravel-api/storage/app
```

## Performance Optimization

### PHP-FPM Configuration

**File**: `/etc/php/8.2/fpm/pool.d/www.conf`
```ini
[www]
user = www-data
group = www-data
listen = /run/php/php8.2-fpm.sock
listen.owner = www-data
listen.group = www-data

pm = dynamic
pm.max_children = 50
pm.start_servers = 5
pm.min_spare_servers = 5
pm.max_spare_servers = 35
pm.max_requests = 500

php_admin_value[memory_limit] = 256M
php_admin_value[max_execution_time] = 30
php_admin_value[upload_max_filesize] = 10M
php_admin_value[post_max_size] = 10M
```

### Redis Configuration

**File**: `/etc/redis/redis.conf`
```conf
# Memory optimization
maxmemory 256mb
maxmemory-policy allkeys-lru

# Persistence
save 900 1
save 300 10
save 60 10000

# Security
requirepass your_redis_password
```

### MySQL Optimization

**File**: `/etc/mysql/mysql.conf.d/mysqld.cnf`
```ini
[mysqld]
# InnoDB settings
innodb_buffer_pool_size = 1G
innodb_log_file_size = 256M
innodb_flush_log_at_trx_commit = 2
innodb_flush_method = O_DIRECT

# Query cache
query_cache_type = 1
query_cache_size = 64M

# Connection settings
max_connections = 200
wait_timeout = 28800
```

## Queue Management

### Supervisor Configuration

**File**: `/etc/supervisor/conf.d/laravel-worker.conf`
```ini
[program:laravel-worker]
process_name=%(program_name)s_%(process_num)02d
command=php /var/www/laravel-api/artisan queue:work redis --sleep=3 --tries=3 --max-time=3600
autostart=true
autorestart=true
stopasgroup=true
killasgroup=true
user=www-data
numprocs=4
redirect_stderr=true
stdout_logfile=/var/www/laravel-api/storage/logs/worker.log
stopwaitsecs=3600
```

### Queue Monitoring

```php
// Add to routes/web.php for monitoring
Route::get('/queue-status', function () {
    $redis = Redis::connection();
    
    return response()->json([
        'queues' => [
            'default' => $redis->llen('queues:default'),
            'high' => $redis->llen('queues:high'),
            'low' => $redis->llen('queues:low'),
        ],
        'failed_jobs' => DB::table('failed_jobs')->count(),
        'workers' => exec('ps aux | grep "queue:work" | grep -v grep | wc -l'),
    ]);
})->middleware('auth:sanctum');
```

## Troubleshooting Common Issues

### 1. Permission Issues

```bash
# Fix Laravel permissions
sudo chown -R www-data:www-data /var/www/laravel-api
sudo chmod -R 755 /var/www/laravel-api
sudo chmod -R 775 /var/www/laravel-api/storage
sudo chmod -R 775 /var/www/laravel-api/bootstrap/cache
```

### 2. Memory Issues

```bash
# Check memory usage
free -h
ps aux --sort=-%mem | head

# Optimize PHP memory
echo "memory_limit = 512M" >> /etc/php/8.2/fpm/conf.d/99-custom.ini
sudo systemctl restart php8.2-fpm
```

### 3. Database Connection Issues

```bash
# Check MySQL status
sudo systemctl status mysql

# Check connections
mysql -u root -p -e "SHOW PROCESSLIST;"

# Check slow queries
mysql -u root -p -e "SHOW VARIABLES LIKE 'slow_query_log';"
```

## Maintenance Mode

```bash
# Enable maintenance mode
php artisan down --message="Scheduled maintenance" --retry=60

# Enable maintenance mode with secret
php artisan down --secret="maintenance-secret-key"

# Disable maintenance mode
php artisan up
```

## Production Checklist

### Pre-Launch
- [ ] Environment variables configured
- [ ] SSL certificate installed
- [ ] Database optimized
- [ ] Caching configured
- [ ] Queue workers running
- [ ] Backup system setup
- [ ] Monitoring configured
- [ ] Security headers set
- [ ] Rate limiting configured
- [ ] Error logging setup

### Post-Launch
- [ ] Health checks passing
- [ ] Performance monitoring active
- [ ] Backup verification
- [ ] Log rotation configured
- [ ] Security scanning
- [ ] Load testing completed
- [ ] Documentation updated
- [ ] Team training completed

## Best Practices Summary

### 1. Security
- Always use HTTPS in production
- Keep dependencies updated
- Implement proper authentication
- Use environment variables for secrets
- Regular security audits

### 2. Performance
- Enable caching at all levels
- Optimize database queries
- Use CDN for static assets
- Implement proper indexing
- Monitor application performance

### 3. Reliability
- Implement health checks
- Set up monitoring and alerting
- Regular backups
- Zero-downtime deployments
- Proper error handling

### 4. Scalability
- Use load balancers
- Implement horizontal scaling
- Database read replicas
- Queue processing
- Microservices architecture (when needed)

### 5. Maintenance
- Regular updates
- Log monitoring
- Performance optimization
- Security patches
- Documentation updates

Dengan mengikuti panduan deployment ini, Laravel API Starter Kit Anda akan siap untuk production environment yang aman, performant, dan scalable.