# Installation & Deployment Guide - SuiteCRM Module

## Quick Start

The module automatically handles composer installation on activation.

### 1. Copy Module to SuiteCRM

```bash
# Copy the module to your SuiteCRM modules directory
cp -r . /path/to/suitecrm/custom/modules/Amortizations/

# Or for Windows:
xcopy . C:\path\to\suitecrm\custom\modules\Amortizations\ /E /I /Y
```

### 2. Install Dependencies

```bash
cd /path/to/suitecrm/custom/modules/Amortizations/
composer install
```

### 3. Activate in SuiteCRM

1. Login to SuiteCRM as Administrator
2. Navigate to **Admin → Module Installer**
3. Find "Amortizations" module
4. Click **Install** button

The module will automatically:
- Install composer dependencies if needed
- Create necessary database tables
- Register custom fields
- Initialize relationships

### 4. Verify Installation

```bash
# Test dependencies are installed
php -r "require 'vendor/autoload.php'; echo 'OK';"
```

## What Happens During Installation

The `install.php` script:

1. **Checks Dependencies** - Verifies if composer packages are installed
2. **Auto-runs Composer** - If `vendor/` missing, automatically runs `composer install`
3. **Initializes Database** - Creates required tables
4. **Registers Fields** - Sets up custom fields and relationships

## Manual Installation

If automatic installation fails:

```bash
cd /path/to/suitecrm/custom/modules/Amortizations/
composer install
php install.php
```

## Troubleshooting

### "Composer command not found"
- Ensure composer is installed: `composer --version`
- Add composer to system PATH
- Fallback: Manually run `composer install` in module directory

### "vendor/autoload.php not found"
- Check composer.json is valid
- Verify internet connection to download packages
- Check disk space and file permissions
- Review SuiteCRM error logs

### "Module not showing in SuiteCRM"
- Verify files are in correct location
- Check module directory permissions
- Ensure database user has permissions
- Review SuiteCRM error logs

## Testing

```bash
# Run tests from main repository
cd ../../.. && composer test-suite
```

---

**Version:** 1.0.0  
**Last Updated:** December 23, 2025
