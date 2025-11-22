<?php
require_once __DIR__ . '/../config.php';

// Get database connection
$conn = getDBConnection();

// Get ALL existing plants from database
$stmt = $conn->prepare("
    SELECT p.*, c.name as country_name, c.flag_emoji 
    FROM plants p 
    LEFT JOIN countries c ON p.country_id = c.id 
    ORDER BY c.name, p.name
");
$stmt->execute();
$db_plants = $stmt->fetchAll();

// Scan example_plants directory for image files
$source_dir = dirname(__DIR__) . '/example_plants/';
$allowed_extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
$image_files = [];

if (is_dir($source_dir)) {
    $files = scandir($source_dir);
    foreach ($files as $file) {
        if ($file === '.' || $file === '..') continue;
        
        $extension = strtolower(pathinfo($file, PATHINFO_EXTENSION));
        if (in_array($extension, $allowed_extensions)) {
            $image_files[] = $file;
        }
    }
}

$success_count = 0;
$updated_count = 0;
$error_count = 0;
$messages = [];

echo "<!DOCTYPE html>
<html lang='tr'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>Türk Bitkilerine Resim Ekleme</title>
    <link rel='stylesheet' href='styles.css'>
    <style>
        .import-result { max-width: 900px; margin: 40px auto; padding: 30px; }
        .success { color: #059669; margin: 10px 0; padding: 8px; background: #ecfdf5; border-left: 4px solid #059669; }
        .warning { color: #d97706; margin: 10px 0; padding: 8px; background: #fffbeb; border-left: 4px solid #d97706; }
        .error { color: #dc2626; margin: 10px 0; padding: 8px; background: #fef2f2; border-left: 4px solid #dc2626; }
        .info { color: #0284c7; margin: 10px 0; padding: 8px; background: #f0f9ff; border-left: 4px solid #0284c7; }
        .summary { background: var(--bg-secondary); padding: 20px; border-radius: var(--radius-md); margin: 20px 0; }
        .plant-list { margin: 20px 0; }
    </style>
</head>
<body>
<div class='container'>
    <header class='header'>
        <h1>🌿 Tüm Bitkilere Resim Ekleme</h1>
        <p class='subtitle'>Veritabanındaki TÜM bitkilere example_plants klasöründen resim eşleştiriliyor</p>
    </header>
    <main class='main-content'>
        <div class='import-result'>";

$messages[] = "<p class='info'>📊 <strong>Veritabanında:</strong> " . count($db_plants) . " bitki bulundu</p>";
$messages[] = "<p class='info'>📁 <strong>example_plants klasöründe:</strong> " . count($image_files) . " resim dosyası bulundu</p>";
$messages[] = "<hr style='margin: 20px 0;'>";

// Function to normalize string for comparison
function normalizeForComparison($str) {
    $str = strtolower($str);
    // Remove special characters, numbers, emoji
    $str = preg_replace('/[🌼\d\.\s\-–—_]+/', '', $str);
    $str = preg_replace('/\([^)]*\)/', '', $str); // Remove parentheses content
    $str = trim($str);
    return $str;
}

// Try to match images with database plants
foreach ($db_plants as $plant) {
    $plant_name_normalized = normalizeForComparison($plant['name']);
    $plant_sci_name_normalized = normalizeForComparison($plant['scientific_name'] ?? '');
    
    $matched_image = null;
    
    // Try to find matching image
    foreach ($image_files as $image_file) {
        $image_name_normalized = normalizeForComparison(pathinfo($image_file, PATHINFO_FILENAME));
        
        // Check if image name contains plant name or scientific name
        if (
            (!empty($plant_name_normalized) && strpos($image_name_normalized, $plant_name_normalized) !== false) ||
            (!empty($plant_sci_name_normalized) && strpos($image_name_normalized, $plant_sci_name_normalized) !== false) ||
            (!empty($plant_name_normalized) && strpos($plant_name_normalized, $image_name_normalized) !== false)
        ) {
            $matched_image = $image_file;
            break;
        }
    }
    
    if ($matched_image) {
        // Copy image to uploads
        $source_file = $source_dir . $matched_image;
        $extension = pathinfo($matched_image, PATHINFO_EXTENSION);
        $new_filename = uniqid('plant_') . '.' . $extension;
        $dest_file = UPLOAD_DIR . $new_filename;
        
        if (copy($source_file, $dest_file)) {
            // Update plant with image path
            try {
                $stmt = $conn->prepare("UPDATE plants SET image_path = ? WHERE id = ?");
                $stmt->execute([$new_filename, $plant['id']]);
                
                $updated_count++;
                $messages[] = "<p class='success'>✅ {$plant['flag_emoji']} <strong>{$plant['name']}</strong> ({$plant['country_name']}) - Resim eşleştirildi: <em>{$matched_image}</em></p>";
            } catch (PDOException $e) {
                $error_count++;
                $messages[] = "<p class='error'>❌ {$plant['flag_emoji']} <strong>{$plant['name']}</strong> ({$plant['country_name']}) - Veritabanı güncelleme hatası: " . $e->getMessage() . "</p>";
            }
        } else {
            $error_count++;
            $messages[] = "<p class='error'>⚠️ {$plant['flag_emoji']} <strong>{$plant['name']}</strong> ({$plant['country_name']}) - Resim kopyalanamadı: {$matched_image}</p>";
        }
    } else {
        $messages[] = "<p class='warning'>⚠️ {$plant['flag_emoji']} <strong>{$plant['name']}</strong> ({$plant['country_name']}) - Eşleşen resim bulunamadı</p>";
    }
}

// Display results
foreach ($messages as $message) {
    echo $message;
}

echo "<div class='summary'>
        <h3>📊 İşlem Özeti</h3>
        <p><strong>🗄️ Veritabanındaki bitkiler:</strong> " . count($db_plants) . "</p>
        <p><strong>✅ Resim eşleştirilen:</strong> {$updated_count} bitki</p>
        <p><strong>⚠️ Eşleşmeyenler:</strong> " . (count($db_plants) - $updated_count) . " bitki</p>
        <p><strong>❌ Hatalar:</strong> {$error_count}</p>
        <p><strong>📁 Taranan klasör:</strong> example_plants/</p>
      </div>
      
      <div style='text-align: center; margin-top: 30px;'>
        <a href='check_image_paths.php' class='btn btn-primary' style='padding: 12px 24px; text-decoration: none; display: inline-block; margin: 5px;'>🔍 Resim Durumunu Kontrol Et</a>
        <a href='../index.php' class='btn btn-secondary' style='padding: 12px 24px; text-decoration: none; display: inline-block; margin: 5px;'>← Ana Sayfaya Dön</a>
      </div>
    </div>
    </main>
    <footer class='footer'>
        <p>&copy; 2025 Digital Library Project | Erasmus+ Program</p>
    </footer>
</div>
</body>
</html>";
?>
