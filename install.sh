#!/bin/bash

# Laravel Toastify Quick Install Script
# This script helps you quickly set up Laravel Toastify in your project

echo "╔═══════════════════════════════════════╗"
echo "║   Laravel Toastify Quick Installer   ║"
echo "╚═══════════════════════════════════════╝"
echo ""

# Check if composer is installed
if ! command -v composer &> /dev/null; then
    echo "❌ Error: Composer is not installed!"
    echo "Please install Composer first: https://getcomposer.org"
    exit 1
fi

# Check if we're in a Laravel project
if [ ! -f "artisan" ]; then
    echo "❌ Error: This doesn't appear to be a Laravel project!"
    echo "Please run this script from your Laravel project root."
    exit 1
fi

echo "✓ Composer found"
echo "✓ Laravel project detected"
echo ""

# Install the package
echo "📦 Installing Laravel Toastify..."
composer require thbappy7706/laravel-toastify

if [ $? -ne 0 ]; then
    echo "❌ Failed to install package"
    exit 1
fi

echo "✓ Package installed"
echo ""

# Publish configuration
echo "📝 Publishing configuration..."
php artisan vendor:publish --tag=toastify-config

echo "✓ Configuration published"
echo ""

# Publish assets
echo "🎨 Publishing assets..."
php artisan vendor:publish --tag=toastify-assets

echo "✓ Assets published"
echo ""

# Publish views (optional)
read -p "📄 Do you want to publish views for customization? (y/n): " -n 1 -r
echo ""
if [[ $REPLY =~ ^[Yy]$ ]]; then
    php artisan vendor:publish --tag=toastify-views
    echo "✓ Views published"
fi

echo ""
echo "═══════════════════════════════════════"
echo "✅ Installation Complete!"
echo "═══════════════════════════════════════"
echo ""
echo "Next Steps:"
echo ""
echo "1. Add to your layout file:"
echo "   <livewire:toastify-container />"
echo ""
echo "2. Use in your code:"
echo "   Toastify::success('Hello World!');"
echo ""
echo "3. Check documentation:"
echo "   https://github.com/thbappy7706/laravel-toastify"
echo ""
echo "═══════════════════════════════════════"
echo "Happy coding! 🚀"
echo ""
