# ERP-Lite Deployment Guide

## Server Requirements

### Minimum Specifications
- **PHP:** 8.2 or higher
- **Composer:** 2.0+
- **Node.js:** 18.x or higher
- **npm/yarn:** Latest stable version
- **Database:** MySQL 8.0+ or MariaDB 10.5+
- **Web Server:** Apache 2.4+ or Nginx 1.18+
- **Memory:** 2GB RAM minimum (4GB recommended)
- **Storage:** 10GB minimum for application and database

### Required PHP Extensions
```bash
php -m  # Check installed extensions
```

**Required:**
- OpenSSL
- PDO
- Mbstring
- Tokenizer
- XML
- Ctype
- JSON
- BCMath
- Fileinfo
- GD (for image processing)

**Optional but Recommended:**
- Redis (for caching and queues)
- OPcache (for performance)

---

## Installation Steps

### 1. Clone Repository
```bash
cd /var/www
git clone <repository-url> erp-lite
cd erp-lite
```

### 2. Set Permissions
```bash
# Ubuntu/Debian
sudo chown -R www-data:www-data /var/www/erp-lite
sudo chmod -R 755 /var/www/erp-lite
sudo chmod -R 775 /var/www/erp-lite/storage
sudo chmod -R 775 /var/www/erp-lite/bootstrap/cache

# CentOS/RHEL
sudo chown -R apache:apache /var/www/erp-lite
sudo chmod -R 755 /var/www/erp-lite
sudo chmod -R 775 /var/www/erp-lite/storage
sudo chmod -R 775 /var/www/erp-lite/bootstrap/cache
```

### 3. Install PHP Dependencies
```bash
composer install --optimize-autoloader --no-dev
```

For development:
```bash
composer install
```

### 4. Install Node Dependencies
```bash
npm install
```

### 5. Environment Configuration
```bash
cp .env.example .env
php artisan key:generate
```

Edit `.env` file:
```env
APP_NAME="ERP Lite"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://yourdomain.com

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=erp_lite
DB_USERNAME=your_db_user
DB_PASSWORD=your_db_password

# Session & Cache
SESSION_DRIVER=database
CACHE_DRIVER=database
QUEUE_CONNECTION=database

# Mail Configuration
MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=null
MAIL_PASSWORD=null
MAIL_ENCRYPTION=null
MAIL_FROM_ADDRESS="noreply@yourdomain.com"
MAIL_FROM_NAME="${APP_NAME}"

# Sanctum
SANCTUM_STATEFUL_DOMAINS=yourdomain.com
SESSION_DOMAIN=yourdomain.com
```

### 6. Database Setup
```bash
# Create database (if not exists)
mysql -u root -p
CREATE DATABASE erp_lite CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'erp_user'@'localhost' IDENTIFIED BY 'secure_password';
GRANT ALL PRIVILEGES ON erp_lite.* TO 'erp_user'@'localhost';
FLUSH PRIVILEGES;
EXIT;

# Run migrations
php artisan migrate --force

# Seed initial data (optional - for demo)
php artisan db:seed --force
```

### 7. Build Frontend Assets
```bash
# Production build
npm run build

# This generates optimized files in public/build/
```

### 8. Optimize Laravel
```bash
# Production optimizations
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan event:cache

# Clear caches if needed
php artisan optimize:clear
```

---

## Web Server Configuration

### Nginx Configuration
Create `/etc/nginx/sites-available/erp-lite`:

```nginx
server {
    listen 80;
    server_name yourdomain.com;
    root /var/www/erp-lite/public;

    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";

    index index.php;

    charset utf-8;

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
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

Enable site:
```bash
sudo ln -s /etc/nginx/sites-available/erp-lite /etc/nginx/sites-enabled/
sudo nginx -t
sudo systemctl reload nginx
```

### Apache Configuration (.htaccess already included)
Enable modules:
```bash
sudo a2enmod rewrite
sudo a2enmod headers
sudo systemctl restart apache2
```

Create VirtualHost `/etc/apache2/sites-available/erp-lite.conf`:
```apache
<VirtualHost *:80>
    ServerName yourdomain.com
    DocumentRoot /var/www/erp-lite/public

    <Directory /var/www/erp-lite/public>
        AllowOverride All
        Require all granted
    </Directory>

    ErrorLog ${APACHE_LOG_DIR}/erp-lite-error.log
    CustomLog ${APACHE_LOG_DIR}/erp-lite-access.log combined
</VirtualHost>
```

Enable site:
```bash
sudo a2ensite erp-lite
sudo systemctl reload apache2
```

---

## SSL/TLS Configuration (Let's Encrypt)

```bash
# Install Certbot
sudo apt install certbot python3-certbot-nginx  # For Nginx
sudo apt install certbot python3-certbot-apache # For Apache

# Obtain certificate
sudo certbot --nginx -d yourdomain.com  # Nginx
sudo certbot --apache -d yourdomain.com # Apache

# Auto-renewal (already configured by certbot)
sudo certbot renew --dry-run
```

---

## Background Processes

### Queue Worker (Systemd Service)

Create `/etc/systemd/system/erp-lite-queue.service`:

```ini
[Unit]
Description=ERP Lite Queue Worker
After=network.target

[Service]
Type=simple
User=www-data
Group=www-data
WorkingDirectory=/var/www/erp-lite
ExecStart=/usr/bin/php /var/www/erp-lite/artisan queue:work database --sleep=3 --tries=3 --max-time=3600
Restart=always
RestartSec=10

[Install]
WantedBy=multi-user.target
```

Enable and start:
```bash
sudo systemctl daemon-reload
sudo systemctl enable erp-lite-queue
sudo systemctl start erp-lite-queue
sudo systemctl status erp-lite-queue
```

### Scheduler (Cron Job)

Add to crontab:
```bash
sudo crontab -e -u www-data
```

Add line:
```cron
* * * * * cd /var/www/erp-lite && php artisan schedule:run >> /dev/null 2>&1
```

---

## Database Backup Strategy

### Automated Daily Backups

Create backup script `/usr/local/bin/erp-backup.sh`:
```bash
#!/bin/bash
DATE=$(date +%Y%m%d_%H%M%S)
BACKUP_DIR="/var/backups/erp-lite"
DB_NAME="erp_lite"
DB_USER="erp_user"
DB_PASS="your_password"

mkdir -p $BACKUP_DIR

# Database backup
mysqldump -u $DB_USER -p$DB_PASS $DB_NAME | gzip > $BACKUP_DIR/db_$DATE.sql.gz

# Keep only last 30 days
find $BACKUP_DIR -name "db_*.sql.gz" -mtime +30 -delete

# Optional: Upload to S3
# aws s3 cp $BACKUP_DIR/db_$DATE.sql.gz s3://your-bucket/backups/
```

Make executable and add to cron:
```bash
sudo chmod +x /usr/local/bin/erp-backup.sh
sudo crontab -e
```

Add:
```cron
0 2 * * * /usr/local/bin/erp-backup.sh
```

---

## Monitoring & Logging

### Laravel Logs
```bash
# View real-time logs
tail -f storage/logs/laravel.log

# Rotate logs (already configured in config/logging.php)
# Logs auto-rotate daily, keep 14 days
```

### Web Server Logs
```bash
# Nginx
tail -f /var/log/nginx/access.log
tail -f /var/log/nginx/error.log

# Apache
tail -f /var/log/apache2/access.log
tail -f /var/log/apache2/error.log
```

### Performance Monitoring (Optional)
- **New Relic:** Application performance monitoring
- **Sentry:** Error tracking and monitoring
- **Laravel Telescope:** Development debugging (not for production)

---

## Security Hardening

### 1. Firewall Configuration
```bash
# UFW (Ubuntu)
sudo ufw allow 22/tcp  # SSH
sudo ufw allow 80/tcp  # HTTP
sudo ufw allow 443/tcp # HTTPS
sudo ufw enable

# Fail2Ban for brute-force protection
sudo apt install fail2ban
sudo systemctl enable fail2ban
```

### 2. Environment Security
- Never commit `.env` file to version control
- Set `APP_DEBUG=false` in production
- Use strong database passwords
- Rotate `APP_KEY` on security incidents
- Limit database user permissions (no DROP/ALTER on production)

### 3. File Permissions
```bash
# Ensure correct permissions
sudo find /var/www/erp-lite -type f -exec chmod 644 {} \;
sudo find /var/www/erp-lite -type d -exec chmod 755 {} \;
sudo chmod -R 775 /var/www/erp-lite/storage
sudo chmod -R 775 /var/www/erp-lite/bootstrap/cache
sudo chmod 600 /var/www/erp-lite/.env
```

---

## Production Checklist

Before going live, verify:

- [ ] All environment variables properly set
- [ ] Database migrations run successfully
- [ ] Frontend assets built and accessible
- [ ] SSL/TLS certificate installed and working
- [ ] Queue worker running as systemd service
- [ ] Cron job configured for scheduler
- [ ] Database backups automated
- [ ] Log rotation configured
- [ ] Firewall rules applied
- [ ] Error monitoring configured (Sentry, etc.)
- [ ] Performance optimizations applied (config cache, route cache)
- [ ] Web server configured with proper headers
- [ ] Session domain and Sanctum domains set correctly
- [ ] Email delivery tested
- [ ] API rate limiting configured
- [ ] File upload limits set appropriately

---

## Updating the Application

### Standard Update Process

```bash
# 1. Enable maintenance mode
php artisan down

# 2. Pull latest changes
git pull origin main

# 3. Update dependencies
composer install --optimize-autoloader --no-dev
npm install
npm run build

# 4. Run migrations
php artisan migrate --force

# 5. Clear and rebuild caches
php artisan optimize:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan event:cache

# 6. Restart queue worker
sudo systemctl restart erp-lite-queue

# 7. Disable maintenance mode
php artisan up
```

### Zero-Downtime Deployments (Advanced)

Use Laravel Envoyer or Deployer for automated deployments with symlinks:
- Build assets locally or in CI/CD
- Deploy to new directory
- Run migrations
- Swap symlink atomically
- Restart services

---

## Troubleshooting

### Common Issues

**500 Internal Server Error**
```bash
# Check logs
tail -f storage/logs/laravel.log

# Verify permissions
sudo chmod -R 775 storage bootstrap/cache
sudo chown -R www-data:www-data storage bootstrap/cache
```

**Database Connection Errors**
```bash
# Verify credentials in .env
# Test connection manually
mysql -u erp_user -p -h 127.0.0.1 erp_lite
```

**Queue Jobs Not Processing**
```bash
# Check queue worker status
sudo systemctl status erp-lite-queue

# View failed jobs
php artisan queue:failed

# Restart worker
sudo systemctl restart erp-lite-queue
```

**Frontend Assets Not Loading**
```bash
# Rebuild assets
npm run build

# Clear browser cache or hard refresh (Ctrl+Shift+R)
```

---

## Support & Maintenance

### Regular Maintenance Tasks
- **Daily:** Check error logs for unusual activity
- **Weekly:** Review slow query logs, check disk space
- **Monthly:** Update dependencies (`composer update`, `npm update`)
- **Quarterly:** Security audit, performance review

### Performance Optimization Tips
1. Enable OPcache for PHP
2. Use Redis for cache and sessions (instead of database)
3. Enable query result caching for reports
4. Add CDN for static assets
5. Configure database indexes (already included in migrations)

---

## Additional Resources

- **Laravel Documentation:** https://laravel.com/docs
- **Vue.js Documentation:** https://vuejs.org/guide/
- **PRD.md:** Full project specification and requirements
- **README.md:** Quick start guide for development

---

**Document Version:** 1.0  
**Last Updated:** 2024-01-16  
**Author:** ERP-Lite Development Team
