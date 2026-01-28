<?php 
echo "Testing Laravel Load...\n\n"; 
 
// 1. PHP Version 
echo "1. PHP Version: " . phpversion() . "\n"; 
 
// 2. Load autoload 
if (!file_exists('vendor/autoload.php')) { 
    die("2. ✗ vendor/autoload.php missing\n"); 
} 
require_once 'vendor/autoload.php'; 
echo "2. ✓ Autoload loaded\n"; 
 
// 3. Check Laravel class 
if (!class_exists('Illuminate\Foundation\Application')) { 
    die("3. ✗ Laravel Application class not found\n"); 
} 
echo "3. ✓ Laravel Application class found\n"; 
 
// 4. Load application 
if (!file_exists('bootstrap/app.php')) { 
    die("4. ✗ bootstrap/app.php missing\n"); 
} 
$app = require_once 'bootstrap/app.php'; 
echo "4. ✓ Application loaded\n"; 
