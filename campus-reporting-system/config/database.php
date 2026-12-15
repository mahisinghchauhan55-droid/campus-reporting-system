<?php
/**
 * Database Connection and Application Path Configuration
 *
 * Update DB_HOST, DB_USER, DB_PASS, and DB_NAME when deploying
 * to a live hosting server (such as InfinityFree).
 */

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'campus_reporting_system');

// Establish MySQLi connection
mysqli_report(MYSQLI_REPORT_OFF);
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if ($conn->connect_error) {
    die(
        '<div style="font-family: Arial, sans-serif; max-width: 600px; margin: 40px auto; padding: 20px; border: 1px solid #f5c2c7; background: #f8d7da; color: #842029; border-radius: 6px;">'
        . '<h3 style="margin-top: 0;">Database Connection Error</h3>'
        . '<p>Unable to connect to the <strong>campus_reporting_system</strong> database.</p>'
        . '<p>Please verify that MySQL is running in XAMPP and that you have imported <code>database/campus_reporting_system.sql</code> in phpMyAdmin.</p>'
        . '</div>'
    );
}

$conn->set_charset('utf8mb4');

/**
 * Determine base URL dynamically so the project works in any subfolder
 * (e.g. /campus-reporting-system) or at the domain root (/).
 */
if (!defined('BASE_URL')) {
    $scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/'));
    $scriptDir = preg_replace('#/(student|admin)$#', '', $scriptDir);
    define('BASE_URL', rtrim($scriptDir, '/'));
}

/**
 * Build a URL relative to the application root.
 */
function app_url(string $path = ''): string
{
    $cleanPath = ltrim($path, '/');
    return $cleanPath === '' ? (BASE_URL === '' ? '/' : BASE_URL . '/') : BASE_URL . '/' . $cleanPath;
}
