<?php
require_once __DIR__ . '/../config.php';

// Get ALL plants with their image paths
$conn = getDBConnection();
$stmt = $conn->prepare("
    SELECT p.id, p.name, p.scientific_name, p.image_path, c.name as country_name, c.flag_emoji 
    FROM plants p 
    LEFT JOIN countries c ON p.country_id = c.id 
    ORDER BY c.name, p.name
");
$stmt->execute();
$plants = $stmt->fetchAll();

echo "<!DOCTYPE html>
<html lang='tr'>
<head>
    <meta charset='UTF-8'>
    <title>Image Path Kontrolü</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        table { border-collapse: collapse; width: 100%; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }
        th { background-color: #4CAF50; color: white; }
        .has-image { background-color: #e8f5e9; }
        .no-image { background-color: #fff3e0; }
        .missing-file { background-color: #ffebee; }
    </style>
</head>
<body>
    <h1>🔍 Tüm Bitkiler - Image Path Kontrolü</h1>
    <p><strong>Toplam bitki:</strong> " . count($plants) . "</p>
    
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Ülke</th>
                <th>Bitki Adı</th>
                <th>Image Path (DB)</th>
                <th>Fiziksel Dosya</th>
                <th>Durum</th>
            </tr>
        </thead>
        <tbody>";

foreach ($plants as $plant) {
    $image_path = $plant['image_path'];
    $status_class = 'no-image';
    $file_status = '-';
    $status_text = 'Resim yok';
    
    if ($image_path) {
        $full_path = UPLOAD_DIR . $image_path;
        if (file_exists($full_path)) {
            $status_class = 'has-image';
            $file_status = '✅ Var';
            $status_text = 'OK';
        } else {
            $status_class = 'missing-file';
            $file_status = '❌ Yok';
            $status_text = 'DB\'de kayıt var ama dosya yok';
        }
    }
    
    echo "<tr class='{$status_class}'>
            <td>{$plant['id']}</td>
            <td>{$plant['flag_emoji']} {$plant['country_name']}</td>
            <td><strong>{$plant['name']}</strong><br><small>{$plant['scientific_name']}</small></td>
            <td>" . ($image_path ?: '<em>NULL</em>') . "</td>
            <td>{$file_status}</td>
            <td>{$status_text}</td>
          </tr>";
}

echo "    </tbody>
    </table>
    
    <div style='margin-top: 30px;'>
        <a href='import_turkish_plants.php' style='padding: 10px 20px; background: #4CAF50; color: white; text-decoration: none; border-radius: 4px;'>📥 Resimleri Eşleştir</a>
        <a href='../country.php?id=" . ($plants[0]['id'] ?? 1) . "' style='padding: 10px 20px; background: #2196F3; color: white; text-decoration: none; border-radius: 4px; margin-left: 10px;'>🇹🇷 Türk Bitkilerini Görüntüle</a>
    </div>
</body>
</html>";
?>

