<?php
/**
 * Digital Library Configuration
 * 
 * Bu dosya hem localhost hem de production (digital-library.free.nf) için çalışır.
 * Production'da kullanmak için veritabanı bilgilerini güncelleyin.
 */

// Ortam Tespiti (Development veya Production)
$is_local = (strpos($_SERVER['HTTP_HOST'], 'localhost') !== false || 
             strpos($_SERVER['HTTP_HOST'], '127.0.0.1') !== false ||
             strpos($_SERVER['HTTP_HOST'], '::1') !== false);

// Veritabanı Yapılandırması
if ($is_local) {
    // Localhost için (WAMP/XAMPP)
    define('DB_HOST', 'localhost');
    define('DB_USER', 'root');
    define('DB_PASS', '');
    define('DB_NAME', 'digital_library');
} else {
    // Production için (zkgigs4p.infinityfree.com / digital-library.free.nf)
    define('DB_HOST', 'sql100.infinityfree.com');
    define('DB_USER', 'if0_40308535');
    define('DB_PASS', 'igMKnFlwAJjAO');  // ⚠️ Veritabanı oluşturduktan sonra buraya şifreyi girin
    define('DB_NAME', 'if0_40308535_digital_library'); // Veritabanı adı - oluştururken bu adı kullanın
}

// Veritabanı Bağlantısı
function getDBConnection() {
    try {
        $conn = new PDO(
            "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
            DB_USER,
            DB_PASS,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false
            ]
        );
        return $conn;
    } catch(PDOException $e) {
        // Production'da detaylı hata mesajı gösterme
        if (defined('DB_HOST') && strpos(DB_HOST, 'localhost') === false) {
            die("Veritabanı bağlantı hatası. Lütfen yöneticiyle iletişime geçin.");
        }
        die("Connection failed: " . $e->getMessage());
    }
}

// Otomatik URL Tespiti
function getBaseUrl() {
    $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https://' : 'http://';
    $host = $_SERVER['HTTP_HOST'];
    
    // Script'in klasör yolunu bul
    $script_path = dirname($_SERVER['SCRIPT_NAME']);
    
    // Eğer root'daysa '/' yoksa yolu ekle
    $base_path = ($script_path === '/' || $script_path === '\\') ? '/' : $script_path . '/';
    
    return $protocol . $host . $base_path;
}

// Base URL Tanımlamaları
define('BASE_URL', getBaseUrl());
define('SITE_URL', rtrim(BASE_URL, '/')); // Trailing slash olmadan
define('UPLOAD_DIR', __DIR__ . '/uploads/');
define('UPLOAD_URL', BASE_URL . 'uploads/');

// Uploads Klasörünü Oluştur
if (!file_exists(UPLOAD_DIR)) {
    @mkdir(UPLOAD_DIR, 0755, true);
}

// Hata Raporlama (Production'da kapalı olmalı)
if ($is_local) {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(E_ALL);
    ini_set('display_errors', 0);
    ini_set('log_errors', 1);
}
?>


