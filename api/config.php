<?php
// =====================================================
// DATABASE CONFIGURATION
// After creating your InfinityFree hosting account,
// replace the values below with your actual details
// from InfinityFree MySQL Databases section
// =====================================================

define('DB_HOST', 'sql112.infinityfree.com');
// Example: sql200.infinityfree.com

define('DB_NAME', 'if0_41386748_clinic_db');
// Example: if0_12345678_clinic_db

define('DB_USER', 'if0_41386748');
// Example: if0_12345678

define('DB_PASS', 'vubTiYHqyvmt');
// The password you set when creating the database

// =====================================================
// EMAIL CONFIGURATION (optional - for notifications)
// =====================================================
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_USER', 'your-email@gmail.com');
define('SMTP_PASS', 'your-app-password');
define('SMTP_PORT', 587);
define('CLINIC_OWNER_EMAIL', 'owner@example.com');

// =====================================================
// ERROR REPORTING
// Change to 0 after testing is done
// =====================================================
error_reporting(E_ALL);
ini_set('display_errors', 1);

// =====================================================
// DATABASE CONNECTION FUNCTION
// =====================================================
function getDBConnection() {
    try {
        $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
        $pdo = new PDO($dsn, DB_USER, DB_PASS);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        return $pdo;
    } catch (PDOException $e) {
        die(json_encode([
            "status" => "error",
            "message" => "Database connection failed. Please check config.php"
        ]));
    }
}
?>
