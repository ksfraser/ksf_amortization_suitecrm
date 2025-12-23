# KSF Amortization - SuiteCRM Module

This is the SuiteCRM module for the KSF Amortization system.

## Installation

```bash
# Copy the module to your SuiteCRM modules directory
cp -r . /path/to/suitecrm/custom/modules/Amortizations/

# Navigate to module directory
cd /path/to/suitecrm/custom/modules/Amortizations/

# Install dependencies
composer install

# Run the installation script
php install.php
```

## Activation

1. Login to SuiteCRM as Administrator
2. Navigate to **Admin → Module Installer**
3. Upload or select the Amortizations module
4. Click **Install**

The module will automatically:
- Run composer install if needed
- Create necessary database tables
- Register custom fields and relationships
- Initialize settings

## Structure

- `index.php` - Module entry point
- `hooks.php` - SuiteCRM hook implementations
- `install.php` - Installation script
- `INSTALL.md` - Detailed installation instructions
- `composer.json` - Dependency configuration
- `src/` - SuiteCRM-specific code
- `vardefs.php` - SuiteCRM variable definitions
- `sugarmetrics.php` - SuiteCRM metrics configuration

## Requirements

- SuiteCRM 7.10+
- PHP 7.3+
- Composer

## Development

Tests are located in the main repository and can be run with:
```bash
cd ../.. && composer test-suite
```
