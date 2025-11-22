<?php
/**
 * Uploads Klasöründeki Resimleri Veritabanındaki Bitkilerle Eşleştir
 * Otomatik eşleştirme scripti - Sunucuda direkt çalışır
 */
require_once __DIR__ . '/config.php';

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

// Scan uploads directory for image files
$uploads_dir = UPLOAD_DIR;
$allowed_extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
$image_files = [];

if (is_dir($uploads_dir)) {
    $files = scandir($uploads_dir);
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
$skipped_count = 0;
$error_count = 0;
$messages = [];

// Function to normalize string for comparison
function normalizeForComparison($str) {
    if ($str === null || $str === '') {
        return '';
    }
    $str = (string) $str;
    $str = strtolower($str);
    $str = preg_replace('/[🌼🌿🌱\d\.\s\-–—_]+/', '', $str) ?? '';
    $str = preg_replace('/\([^)]*\)/', '', $str) ?? '';
    $str = preg_replace('/[^\p{L}\p{N}]/u', '', $str) ?? '';
    $str = trim($str);
    
    // Turkish character normalization
    $turkish = ['ç', 'ğ', 'ı', 'ö', 'ş', 'ü', 'Ç', 'Ğ', 'İ', 'Ö', 'Ş', 'Ü'];
    $english = ['c', 'g', 'i', 'o', 's', 'u', 'c', 'g', 'i', 'o', 's', 'u'];
    $str = str_replace($turkish, $english, $str);
    
    return $str;
}

// Function to extract keywords from filename
function extractKeywords($filename) {
    $keywords = [];
    $name = pathinfo($filename, PATHINFO_FILENAME);
    $name = preg_replace('/^plant_/', '', $name);
    $parts = preg_split('/[_\-\s]+/', $name);
    
    foreach ($parts as $part) {
        $normalized = normalizeForComparison($part);
        if (strlen($normalized) >= 3) {
            $keywords[] = $normalized;
        }
    }
    return $keywords;
}

// AŞAMA 1: Bitki → Resim Eşleştirme
$used_images = [];

foreach ($db_plants as $plant) {
    $plant_name_normalized = normalizeForComparison($plant['name'] ?? '');
    $plant_sci_name_normalized = normalizeForComparison($plant['scientific_name'] ?? '');
    
    $update_existing = isset($_GET['update']) && $_GET['update'] == '1';
    if (!$update_existing && !empty($plant['image_path'])) {
        $skipped_count++;
        continue;
    }
    
    $match_score = 0;
    $best_match = null;
    
    foreach ($image_files as $image_file) {
        if (in_array($image_file, $used_images)) {
            continue;
        }
        
        $image_name_normalized = normalizeForComparison(pathinfo($image_file, PATHINFO_FILENAME));
        $image_keywords = extractKeywords($image_file);
        $score = 0;
        
        // Exact match
        if ($plant_name_normalized === $image_name_normalized || 
            $plant_sci_name_normalized === $image_name_normalized) {
            $score = 100;
        }
        // Contains match
        else if ((!empty($plant_name_normalized) && strpos($image_name_normalized, $plant_name_normalized) !== false) ||
                 (!empty($plant_sci_name_normalized) && strpos($image_name_normalized, $plant_sci_name_normalized) !== false) ||
                 (!empty($plant_name_normalized) && strpos($plant_name_normalized, $image_name_normalized) !== false)) {
            $score = 80;
        }
        // Keyword match
        else {
            $plant_keywords = array_merge(
                array_filter(explode(' ', $plant_name_normalized)),
                array_filter(explode(' ', $plant_sci_name_normalized))
            );
            
            foreach ($plant_keywords as $pkw) {
                if (strlen($pkw) >= 3) {
                    foreach ($image_keywords as $ikw) {
                        if (strpos($ikw, $pkw) !== false || strpos($pkw, $ikw) !== false) {
                            $score += 20;
                            break;
                        }
                    }
                }
            }
        }
        
        if ($score > $match_score) {
            $match_score = $score;
            $best_match = $image_file;
        }
    }
    
    if ($match_score >= 20 && $best_match) {
        $check_stmt = $conn->prepare("SELECT id, name FROM plants WHERE image_path = ? AND id != ?");
        $check_stmt->execute([$best_match, $plant['id']]);
        $existing = $check_stmt->fetch();
        
        if ($existing) {
            $skipped_count++;
        } else {
            try {
                $stmt = $conn->prepare("UPDATE plants SET image_path = ? WHERE id = ?");
                $stmt->execute([$best_match, $plant['id']]);
                
                $used_images[] = $best_match;
                $updated_count++;
                $success_count++;
                
                $messages[] = "<p class='success'>✅ {$plant['flag_emoji']} <strong>{$plant['name']}</strong> - <em>{$best_match}</em></p>";
            } catch (PDOException $e) {
                $error_count++;
                $messages[] = "<p class='error'>❌ {$plant['name']} - Hata: " . htmlspecialchars($e->getMessage()) . "</p>";
            }
        }
    }
}

// AŞAMA 2: Resim → Bitki Eşleştirme (Dosya isminden bitki ismi çıkararak)
$unmatched_images = array_diff($image_files, $used_images);
$reverse_matched_count = 0;

if (count($unmatched_images) > 0) {
    // Veritabanındaki tüm bitki isimlerini normalize edilmiş haliyle sakla
    $db_plant_names_map = [];
    foreach ($db_plants as $plant) {
        $normalized_name = normalizeForComparison($plant['name'] ?? '');
        $normalized_sci_name = normalizeForComparison($plant['scientific_name'] ?? '');
        
        if (!empty($normalized_name)) {
            if (!isset($db_plant_names_map[$normalized_name])) {
                $db_plant_names_map[$normalized_name] = [];
            }
            $db_plant_names_map[$normalized_name][] = $plant;
        }
        
        if (!empty($normalized_sci_name)) {
            if (!isset($db_plant_names_map[$normalized_sci_name])) {
                $db_plant_names_map[$normalized_sci_name] = [];
            }
            $db_plant_names_map[$normalized_sci_name][] = $plant;
        }
    }
    
    foreach ($unmatched_images as $image_file) {
        $image_name_normalized = normalizeForComparison(pathinfo($image_file, PATHINFO_FILENAME));
        $image_keywords = extractKeywords($image_file);
        
        $best_match_plant = null;
        $best_match_score = 0;
        
        foreach ($db_plant_names_map as $normalized_db_name => $plants) {
            $score = 0;
            
            if ($image_name_normalized === $normalized_db_name) {
                $score = 100;
            }
            else if (strpos($image_name_normalized, $normalized_db_name) !== false ||
                     strpos($normalized_db_name, $image_name_normalized) !== false) {
                $score = 80;
            }
            else {
                $db_keywords = array_filter(explode(' ', $normalized_db_name));
                foreach ($db_keywords as $db_kw) {
                    if (strlen($db_kw) >= 3) {
                        foreach ($image_keywords as $img_kw) {
                            if (strpos($img_kw, $db_kw) !== false || strpos($db_kw, $img_kw) !== false) {
                                $score += 20;
                                break;
                            }
                        }
                    }
                }
            }
            
            if ($score > $best_match_score) {
                $best_match_score = $score;
                $best_match_plant = null;
                foreach ($plants as $p) {
                    if (empty($p['image_path'])) {
                        $best_match_plant = $p;
                        break;
                    }
                }
                if (!$best_match_plant && count($plants) > 0) {
                    $best_match_plant = $plants[0];
                }
            }
        }
        
        if ($best_match_score >= 20 && $best_match_plant && empty($best_match_plant['image_path'])) {
            try {
                $stmt = $conn->prepare("UPDATE plants SET image_path = ? WHERE id = ?");
                $stmt->execute([$image_file, $best_match_plant['id']]);
                
                $stmt = $conn->prepare("
                    SELECT p.*, c.name as country_name, c.flag_emoji 
                    FROM plants p 
                    LEFT JOIN countries c ON p.country_id = c.id 
                    WHERE p.id = ?
                ");
                $stmt->execute([$best_match_plant['id']]);
                $updated_plant = $stmt->fetch();
                
                $reverse_matched_count++;
                $updated_count++;
                $used_images[] = $image_file;
                
                $messages[] = "<p class='success'>✅ {$updated_plant['flag_emoji']} <strong>{$updated_plant['name']}</strong> - <em>{$image_file}</em> (dosya isminden)</p>";
            } catch (PDOException $e) {
                $error_count++;
                $messages[] = "<p class='error'>❌ {$image_file} - Hata: " . htmlspecialchars($e->getMessage()) . "</p>";
            }
        }
    }
}

// Sonuçları göster
$final_unmatched_images = array_diff($image_files, $used_images);
$final_unmatched_count = count($final_unmatched_images);

echo "<!DOCTYPE html>
<html lang='tr'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>Resim Eşleştirme</title>
    <link rel='stylesheet' href='assets/styles.css'>
    <style>
        .import-result { max-width: 1000px; margin: 40px auto; padding: 30px; }
        .success { color: #059669; margin: 8px 0; padding: 8px; background: #ecfdf5; border-left: 4px solid #059669; border-radius: 4px; }
        .error { color: #dc2626; margin: 8px 0; padding: 8px; background: #fef2f2; border-left: 4px solid #dc2626; border-radius: 4px; }
        .info { color: #0284c7; margin: 8px 0; padding: 8px; background: #f0f9ff; border-left: 4px solid #0284c7; border-radius: 4px; }
        .summary { background: #f5f5f5; padding: 20px; border-radius: 8px; margin: 20px 0; }
        .btn { padding: 12px 24px; text-decoration: none; display: inline-block; margin: 5px; border-radius: 6px; font-weight: 500; }
        .btn-primary { background: #4CAF50; color: white; }
        .btn-secondary { background: #2196F3; color: white; }
        .btn-danger { background: #f44336; color: white; }
    </style>
</head>
<body>
<div class='container'>
    <header class='header'>
        <h1>🖼️ Resim Eşleştirme</h1>
        <p class='subtitle'>Uploads klasöründeki resimler veritabanındaki bitkilerle eşleştiriliyor</p>
    </header>
    <main class='main-content'>
        <div class='import-result'>";

echo "<p class='info'>📊 <strong>Veritabanı:</strong> " . count($db_plants) . " bitki | <strong>Uploads:</strong> " . count($image_files) . " resim</p>";
echo "<hr style='margin: 20px 0;'>";

foreach ($messages as $message) {
    echo $message;
}

echo "<div class='summary'>
        <h3>📊 Özet</h3>
        <p><strong>✅ Eşleştirilen:</strong> {$updated_count} bitki</p>
        <p><strong>🔄 Dosya isminden:</strong> {$reverse_matched_count} bitki</p>
        <p><strong>⏭️ Atlanan:</strong> {$skipped_count} bitki</p>
        <p><strong>📁 Kullanılmayan:</strong> {$final_unmatched_count} resim</p>
        <p><strong>❌ Hatalar:</strong> {$error_count}</p>
      </div>";

if ($final_unmatched_count > 0 && $final_unmatched_count <= 20) {
    echo "<div class='info'>
            <h4>📁 Eşleştirilemeyen Resimler:</h4>
            <ul>";
    foreach ($final_unmatched_images as $img) {
        echo "<li>{$img}</li>";
    }
    echo "</ul></div>";
}

echo "<div style='text-align: center; margin-top: 30px;'>
        <a href='match_uploads_images.php' class='btn btn-primary'>🔄 Tekrar Çalıştır</a>
        <a href='match_uploads_images.php?update=1' class='btn btn-danger'>🔄 Mevcut Resimleri Güncelle</a>
        <a href='database/check_image_paths.php' class='btn btn-secondary'>🔍 Durum Kontrol</a>
        <a href='index.php' class='btn btn-secondary'>← Ana Sayfa</a>
      </div>
    </div>
    </main>
    <footer class='footer'>
        <p>&copy; 2025 Digital Library Project</p>
    </footer>
</div>
</body>
</html>";
?>
