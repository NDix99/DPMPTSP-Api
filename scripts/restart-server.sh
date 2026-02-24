#!/bin/bash

# Stop any running Laravel server
pkill -f "php artisan serve"

# Clear all caches
php artisan config:clear
php artisan cache:clear
php artisan route:clear
php artisan view:clear

# Start Laravel server
php artisan serve --host=0.0.0.0 --port=8000

echo "Laravel server started on http://localhost:8000"
