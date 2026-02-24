#!/bin/bash

echo "🚀 DPMPTSP CMS Setup Script"
echo "================================"
echo ""

# Check if .env exists
if [ ! -f .env ]; then
    echo "❌ .env file not found!"
    echo "Please copy .env.example to .env and configure it first."
    exit 1
fi

echo "📦 Installing dependencies..."
composer install

echo ""
echo "🔑 Generating application key..."
php artisan key:generate

echo ""
echo "🗄️  Running migrations..."
php artisan migrate:fresh

echo ""
echo "🌱 Seeding database..."
php artisan db:seed

echo ""
echo "🔗 Creating storage link..."
php artisan storage:link

echo ""
echo "🧹 Clearing cache..."
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear

echo ""
echo "✅ CMS Setup Complete!"
echo ""
echo "📝 Default Admin Credentials:"
echo "   Email: admin@example.com"
echo "   Password: password"
echo ""
echo "🌐 Start the server with:"
echo "   php artisan serve"
echo ""
echo "📚 API Documentation:"
echo "   docs/13-cms-api-documentation.md"
echo "   docs/14-cms-testing-guide.md"
echo "   docs/CMS-README.md"
echo ""
