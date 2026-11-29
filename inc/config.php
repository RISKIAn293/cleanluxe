<?php
/**
 * CleanLuxe - Configuration & Bootstrap Init
 * Sesuai Standar Modul PBWL (Pemrograman Berbasis Web Lanjutan)
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Error Reporting
error_reporting(E_ALL);
ini_set('display_errors', '1');

// Dynamic URL detection
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || (isset($_SERVER['SERVER_PORT']) && $_SERVER['SERVER_PORT'] == 443) ? "https://" : "http://";
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
$scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/Cleanluxe/index.php'));
$baseUrl = rtrim($protocol . $host . $scriptDir, '/');

// Base Constants
define("URL", $baseUrl);
define("AST", URL . "/layouts/assets");
define("ROOT", dirname(__DIR__) . DIRECTORY_SEPARATOR);

// Database Configurations (Default XAMPP)
define("DB_HOST", "localhost");
define("DB_USER", "root");
define("DB_PASS", "");
define("DB_NAME", "dbcleanluxe");

// Autoloader (Composer & Fallback PSR-4)
if (file_exists(ROOT . "vendor/autoload.php")) {
    require_once ROOT . "vendor/autoload.php";
}

spl_autoload_register(function ($class) {
    // Prefix App\
    $prefix = 'App\\';
    $base_dir = ROOT . 'app' . DIRECTORY_SEPARATOR;

    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }

    $relative_class = substr($class, $len);
    $file = $base_dir . str_replace('\\', DIRECTORY_SEPARATOR, $relative_class) . '.php';

    if (file_exists($file)) {
        require_once $file;
    } else {
        // Fallback for case sensitivity (e.g. controllers -> Controllers)
        $parts = explode('\\', $relative_class);
        if (count($parts) > 1) {
            $folder = strtolower($parts[0]);
            $className = $parts[1];
            $altFile = $base_dir . $folder . DIRECTORY_SEPARATOR . $className . '.php';
            if (file_exists($altFile)) {
                require_once $altFile;
            }
        }
    }
});

// Helper Functions
function rupiah($angka) {
    return "Rp " . number_format($angka, 0, ',', '.');
}

function tanggal_indo($tanggal) {
    if (empty($tanggal) || $tanggal == '0000-00-00') return '-';
    $bulan = [
        1 => 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun',
        'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'
    ];
    $pecahkan = explode('-', substr($tanggal, 0, 10));
    if (count($pecahkan) === 3) {
        return $pecahkan[2] . ' ' . ($bulan[(int)$pecahkan[1]] ?? $pecahkan[1]) . ' ' . $pecahkan[0];
    }
    return $tanggal;
}

function set_flash($type, $message) {
    $_SESSION['flash'] = [
        'type' => $type,
        'message' => $message
    ];
}

function get_flash() {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}
