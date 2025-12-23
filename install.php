<?php
/**
 * SuiteCRM Module Installation Script
 * Handles automatic installation of KSF Amortization module in SuiteCRM
 */

if (!defined('SUITECRM_ROOT')) {
    exit('SuiteCRM installation not detected');
}

require_once SUITECRM_ROOT . '/include/entryPoint.php';

/**
 * Install KSF Amortization module
 */
function install_ksf_amortization() {
    global $db;
    
    // Ensure composer dependencies are installed
    ensure_composer_dependencies();
    
    // Load autoloader
    $autoload = __DIR__ . '/vendor/autoload.php';
    if (!file_exists($autoload)) {
        throw new Exception('Composer dependencies not installed. Run: composer install');
    }
    require_once $autoload;
    
    // Run database migrations
    $installer = new \Ksfraser\Amortizations\SuiteCRM\Installer($db);
    $installer->install();
    
    error_log('KSF Amortization module installed successfully');
}

/**
 * Ensure composer dependencies are installed
 */
function ensure_composer_dependencies() {
    $moduleDir = __DIR__;
    $vendorDir = $moduleDir . '/vendor';
    $composerJson = $moduleDir . '/composer.json';
    
    if (!file_exists($composerJson)) {
        return; // No composer.json, skip
    }
    
    if (file_exists($vendorDir) && file_exists($vendorDir . '/autoload.php')) {
        return; // Already installed
    }
    
    // Try to run composer install
    if (function_exists('shell_exec') || function_exists('exec')) {
        $command = 'cd ' . escapeshellarg($moduleDir) . ' && composer install --no-dev 2>&1';
        $output = shell_exec($command);
        
        if (file_exists($vendorDir . '/autoload.php')) {
            error_log('KSF Amortization: Dependencies installed successfully');
            return;
        }
        
        error_log('KSF Amortization: Composer install output: ' . $output);
    }
    
    throw new Exception('Could not install composer dependencies. Please run: composer install');
}

// Run installation
try {
    install_ksf_amortization();
    echo "Installation successful!\n";
} catch (Exception $e) {
    echo "Installation failed: " . $e->getMessage() . "\n";
    exit(1);
}
