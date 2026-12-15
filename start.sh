#!/bin/bash
set -e

# Render assigns dynamic $PORT (defaults to 10000)
PORT="${PORT:-10000}"
echo "[INIT] Render Apache starting on PORT: ${PORT}..."

# Update Apache listening ports
sed -i "s/Listen 80/Listen ${PORT}/" /etc/apache2/ports.conf
sed -i "s/<VirtualHost \*:80>/<VirtualHost \*:${PORT}>/" /etc/apache2/sites-available/000-default.conf

# Enable AllowOverride All for /var/www/
sed -i '/<Directory \/var\/www\/>/,/<\/Directory>/ s/AllowOverride None/AllowOverride All/' /etc/apache2/apache2.conf

# Configure reverse proxy headers and prevent Apache from appending internal container ports
cat << 'EOF' > /etc/apache2/conf-available/render-reverse-proxy.conf
ServerName localhost
UseCanonicalName Off
UseCanonicalPhysicalPort Off

# Recognize HTTPS protocol behind Render TLS termination
SetEnvIf X-Forwarded-Proto "^https$" HTTPS=on

<Directory /var/www/html>
    Options -Indexes +FollowSymLinks
    AllowOverride All
    Require all granted
</Directory>
EOF

a2enconf render-reverse-proxy

echo "[INIT] Launching apache2-foreground on port ${PORT}..."
exec apache2-foreground
