# Publishing Laravel Toastify to Packagist

This guide will walk you through publishing your Laravel Toastify package to Packagist and making it available via Composer.

## Prerequisites

1. **GitHub Account** - You need a GitHub account
2. **Packagist Account** - Create a free account at https://packagist.org
3. **Git Installed** - Make sure Git is installed on your machine

## Step-by-Step Publishing Guide

### 1. Prepare Your Package

Before publishing, make sure you have:
- ✅ Completed all code
- ✅ Written comprehensive README.md
- ✅ Added LICENSE.md
- ✅ Created proper composer.json
- ✅ Tested the package locally

### 2. Update composer.json

**IMPORTANT:** Change the package name in `composer.json`:

```json
{
    "name": "your-github-username/laravel-toastify"
}
```

Replace `your-github-username` with your actual GitHub username or organization name.

For example:
- `johndoe/laravel-toastify`
- `acme-corp/laravel-toastify`

### 3. Create a GitHub Repository

1. Go to https://github.com
2. Click "New repository" (green button)
3. **Repository name:** `laravel-toastify`
4. **Description:** "A beautiful, customizable toast notification package for Laravel Blade and Livewire v3/v4"
5. **Visibility:** Public (required for free Packagist)
6. **DO NOT** initialize with README (you already have one)
7. Click "Create repository"

### 4. Initialize Git and Push to GitHub

Open terminal in your package directory and run:

```bash
# Initialize git repository
git init

# Add all files
git add .

# Create initial commit
git commit -m "Initial commit - Laravel Toastify v1.0.0"

# Add your GitHub repository as remote
# Replace YOUR-USERNAME with your GitHub username
git remote add origin https://github.com/YOUR-USERNAME/laravel-toastify.git

# Push to GitHub
git branch -M main
git push -u origin main
```

### 5. Create a Release Tag

Tags are important for versioning:

```bash
# Create a tag for version 1.0.0
git tag -a v1.0.0 -m "Release version 1.0.0"

# Push the tag to GitHub
git push origin v1.0.0
```

### 6. Submit to Packagist

1. Go to https://packagist.org
2. Log in (or create account)
3. Click "Submit" in the top navigation
4. Enter your GitHub repository URL:
   ```
   https://github.com/YOUR-USERNAME/laravel-toastify
   ```
5. Click "Check"
6. If validation passes, click "Submit"

**Congratulations! Your package is now on Packagist!** 🎉

### 7. Set Up Auto-Update (Recommended)

To automatically update Packagist when you push changes:

1. On Packagist, go to your package page
2. Click your username → "My Profile"
3. Copy your API Token
4. Go to your GitHub repository
5. Settings → Webhooks → Add webhook
6. **Payload URL:** `https://packagist.org/api/github?username=YOUR-PACKAGIST-USERNAME`
7. **Content type:** `application/json`
8. **Secret:** Your Packagist API token
9. **Which events:** Just the push event
10. Click "Add webhook"

Now Packagist will auto-update when you push to GitHub!

## Installation by Users

Once published, users can install your package with:

```bash
composer require your-username/laravel-toastify
```

## Updating Your Package

### Making Changes

1. Make your code changes
2. Update CHANGELOG.md
3. Update version in README if needed
4. Commit and push changes

```bash
git add .
git commit -m "Add new feature: XYZ"
git push origin main
```

### Creating New Releases

For significant updates:

```bash
# Create new version tag
git tag -a v1.1.0 -m "Release version 1.1.0 - Added XYZ feature"

# Push tag
git push origin v1.1.0
```

### Version Numbering (Semantic Versioning)

Follow semantic versioning (MAJOR.MINOR.PATCH):

- **MAJOR (1.0.0 → 2.0.0)**: Breaking changes
- **MINOR (1.0.0 → 1.1.0)**: New features (backward compatible)
- **PATCH (1.0.0 → 1.0.1)**: Bug fixes (backward compatible)

## Package Name Best Practices

✅ **Good names:**
- `vendor/laravel-toastify`
- `vendor/toastify-laravel`
- `yourname/laravel-notifications`

❌ **Avoid:**
- Names without vendor prefix
- Too generic names
- Names with special characters
- Trademarked names

## composer.json Tips

### Required Fields
```json
{
    "name": "vendor/package-name",
    "description": "Clear description",
    "type": "library",
    "license": "MIT",
    "authors": [
        { "name": "Your Name", "email": "you@example.com" }
    ]
}
```

### Version Constraints
```json
{
    "require": {
        "php": "^8.1",
        "illuminate/support": "^10.0|^11.0"
    }
}
```

## Testing Locally Before Publishing

Test your package locally by adding it to a Laravel project:

### Method 1: Path Repository

In your Laravel project's `composer.json`:

```json
{
    "repositories": [
        {
            "type": "path",
            "url": "../laravel-toastify"
        }
    ],
    "require": {
        "thbappy7706/laravel-toastify": "@dev"
    }
}
```

Then run:
```bash
composer update thbappy7706/laravel-toastify
```

### Method 2: VCS Repository

Before publishing to Packagist, test from GitHub:

```json
{
    "repositories": [
        {
            "type": "vcs",
            "url": "https://github.com/YOUR-USERNAME/laravel-toastify"
        }
    ],
    "require": {
        "thbappy7706/laravel-toastify": "dev-main"
    }
}
```

## Common Issues and Solutions

### Issue: "Package not found"
**Solution:** 
- Check package name matches composer.json
- Wait 1-2 minutes after publishing
- Verify repository is public

### Issue: "Version constraint conflict"
**Solution:** 
- Review your version constraints in composer.json
- Make sure they're not too restrictive

### Issue: "Class not found"
**Solution:**
- Run `composer dump-autoload`
- Check PSR-4 autoloading configuration
- Verify namespace matches directory structure

### Issue: "Assets not published"
**Solution:**
- Run `php artisan vendor:publish --tag=toastify-assets`
- Check publishable paths in ServiceProvider

## Maintenance Checklist

- [ ] Respond to issues within 48 hours
- [ ] Review and merge PRs regularly
- [ ] Keep dependencies updated
- [ ] Document breaking changes clearly
- [ ] Test with latest Laravel/Livewire versions
- [ ] Update README for new features
- [ ] Maintain CHANGELOG.md
- [ ] Tag releases properly

## Promoting Your Package

1. **Add badges to README:**
   - Packagist version
   - Downloads
   - License
   - Tests status

2. **Share on:**
   - Twitter/X
   - Reddit (r/laravel, r/PHP)
   - Laravel News
   - Dev.to
   - Medium

3. **Submit to:**
   - Awesome Laravel list
   - Laravel News links
   - Spatie's package newsletter

## Example README Badge

```markdown
[![Latest Version on Packagist](https://img.shields.io/packagist/v/thbappy7706/laravel-toastify.svg?style=flat-square)](https://packagist.org/packages/thbappy7706/laravel-toastify)
[![Total Downloads](https://img.shields.io/packagist/dt/thbappy7706/laravel-toastify.svg?style=flat-square)](https://packagist.org/packages/thbappy7706/laravel-toastify)
[![License](https://img.shields.io/packagist/l/thbappy7706/laravel-toastify.svg?style=flat-square)](https://packagist.org/packages/thbappy7706/laravel-toastify)
```

## Resources

- **Packagist:** https://packagist.org
- **Composer Documentation:** https://getcomposer.org/doc/
- **Semantic Versioning:** https://semver.org
- **Laravel Package Development:** https://laravel.com/docs/packages
- **PSR-12 Coding Standard:** https://www.php-fig.org/psr/psr-12/

## Support

If you encounter issues during publishing:
1. Check Packagist documentation
2. Review GitHub repository settings
3. Verify composer.json syntax
4. Ask in Laravel community forums

Good luck with your package! 🚀
