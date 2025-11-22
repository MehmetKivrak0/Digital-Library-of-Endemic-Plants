<?php
/**
 * Bitki Silme Scripti
 * Admin olmadan istediğiniz bitkileri silmek için kullanın
 */

require_once 'config.php';

// Session başlat
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Güvenlik: Şifre koruması
$script_password = 'bitki_sil_2024'; // ⚠️ Bu şifreyi değiştirin!

// Şifre kontrolü
$authenticated = false;
if (isset($_POST['password'])) {
    if ($_POST['password'] === $script_password) {
        $_SESSION['delete_plants_auth'] = true;
        $authenticated = true;
    } else {
        $login_error = 'Hatalı şifre!';
    }
}

if (isset($_SESSION['delete_plants_auth'])) {
    $authenticated = true;
}

// Logout
if (isset($_GET['logout'])) {
    unset($_SESSION['delete_plants_auth']);
    header('Location: delete_plants.php');
    exit;
}

// Şifre girişi kontrolü
if (!$authenticated) {
    $login_error = $login_error ?? '';
    ?>
    <!DOCTYPE html>
    <html lang="tr">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Bitki Silme - Giriş</title>
        <style>
            * {
                margin: 0;
                padding: 0;
                box-sizing: border-box;
            }
            
            body {
                font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
                background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 50%, #e0f2fe 100%);
                min-height: 100vh;
                display: flex;
                align-items: center;
                justify-content: center;
                padding: 20px;
            }
            
            .login-container {
                background: white;
                border-radius: 12px;
                box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
                padding: 40px;
                max-width: 400px;
                width: 100%;
            }
            
            h1 {
                color: #059669;
                margin-bottom: 10px;
                text-align: center;
            }
            
            .subtitle {
                color: #6b7280;
                margin-bottom: 30px;
                text-align: center;
            }
            
            .form-group {
                margin-bottom: 20px;
            }
            
            label {
                display: block;
                margin-bottom: 8px;
                color: #374151;
                font-weight: 600;
            }
            
            input[type="password"] {
                width: 100%;
                padding: 12px;
                border: 2px solid #e5e7eb;
                border-radius: 8px;
                font-size: 16px;
                transition: border-color 0.3s;
            }
            
            input[type="password"]:focus {
                outline: none;
                border-color: #059669;
            }
            
            .btn {
                width: 100%;
                padding: 12px;
                background: #059669;
                color: white;
                border: none;
                border-radius: 8px;
                font-size: 16px;
                font-weight: 600;
                cursor: pointer;
                transition: background 0.3s;
            }
            
            .btn:hover {
                background: #047857;
            }
            
            .alert-error {
                background: #fee2e2;
                color: #991b1b;
                padding: 12px;
                border-radius: 8px;
                margin-bottom: 20px;
                border: 1px solid #fca5a5;
            }
            
            .info {
                margin-top: 20px;
                padding: 12px;
                background: #f9fafb;
                border-radius: 8px;
                font-size: 14px;
                color: #6b7280;
                text-align: center;
            }
        </style>
    </head>
    <body>
        <div class="login-container">
            <h1>🔐 Bitki Silme Scripti</h1>
            <p class="subtitle">Devam etmek için şifre girin</p>
            
            <?php if ($login_error): ?>
                <div class="alert-error">
                    ❌ <?php echo htmlspecialchars($login_error); ?>
                </div>
            <?php endif; ?>
            
            <form method="POST">
                <div class="form-group">
                    <label for="password">Şifre</label>
                    <input type="password" id="password" name="password" required autofocus placeholder="Şifreyi girin">
                </div>
                <button type="submit" class="btn">Giriş Yap</button>
            </form>
            
            <div class="info">
                ⚠️ Bu sayfa hassas işlemler içerir. Sadece yetkili kişiler kullanmalıdır.
            </div>
        </div>
    </body>
    </html>
    <?php
    exit;
}

$conn = getDBConnection();
$message = '';
$error = '';

// Bitki silme işlemi
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_plants'])) {
    $plant_ids = isset($_POST['plant_ids']) ? $_POST['plant_ids'] : [];
    
    if (empty($plant_ids)) {
        $error = 'Lütfen silmek istediğiniz bitkileri seçin.';
    } else {
        $deleted_count = 0;
        $errors = [];
        
        foreach ($plant_ids as $plant_id) {
            $plant_id = (int)$plant_id;
            
            if ($plant_id <= 0) {
                continue;
            }
            
            try {
                // Bitki bilgilerini al
                $stmt = $conn->prepare("SELECT id, name, image_path FROM plants WHERE id = ?");
                $stmt->execute([$plant_id]);
                $plant = $stmt->fetch();
                
                if (!$plant) {
                    $errors[] = "Bitki ID {$plant_id} bulunamadı.";
                    continue;
                }
                
                // Resmi sil
                if ($plant['image_path']) {
                    $image_file = UPLOAD_DIR . $plant['image_path'];
                    if (file_exists($image_file)) {
                        @unlink($image_file);
                    }
                }
                
                // Veritabanından sil
                $stmt = $conn->prepare("DELETE FROM plants WHERE id = ?");
                $stmt->execute([$plant_id]);
                
                $deleted_count++;
            } catch (PDOException $e) {
                $errors[] = "Bitki ID {$plant_id} silinirken hata: " . $e->getMessage();
            }
        }
        
        if ($deleted_count > 0) {
            $message = "✅ {$deleted_count} bitki başarıyla silindi.";
        }
        
        if (!empty($errors)) {
            $error = implode('<br>', $errors);
        }
    }
}

// Tüm bitkileri listele
$stmt = $conn->query("
    SELECT 
        p.id,
        p.name,
        p.image_path,
        p.created_at,
        c.name as country_name,
        u.name as user_name,
        u.email as user_email
    FROM plants p
    LEFT JOIN countries c ON p.country_id = c.id
    LEFT JOIN users u ON p.user_id = u.id
    ORDER BY p.created_at DESC
");
$plants = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bitki Silme Scripti</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 50%, #e0f2fe 100%);
            padding: 20px;
            min-height: 100vh;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            padding: 30px;
        }
        
        h1 {
            color: #059669;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .subtitle {
            color: #6b7280;
            margin-bottom: 30px;
        }
        
        .alert {
            padding: 16px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        
        .alert-success {
            background: #d1fae5;
            color: #065f46;
            border: 1px solid #6ee7b7;
        }
        
        .alert-error {
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #fca5a5;
        }
        
        .form-actions {
            margin-bottom: 20px;
            padding: 20px;
            background: #f9fafb;
            border-radius: 8px;
            display: flex;
            gap: 10px;
            align-items: center;
        }
        
        .btn {
            padding: 12px 24px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s;
        }
        
        .btn-danger {
            background: #ef4444;
            color: white;
        }
        
        .btn-danger:hover {
            background: #dc2626;
            transform: scale(1.05);
        }
        
        .btn-secondary {
            background: #6b7280;
            color: white;
        }
        
        .btn-secondary:hover {
            background: #4b5563;
        }
        
        .selected-count {
            font-weight: 600;
            color: #059669;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        
        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #e5e7eb;
        }
        
        th {
            background: #f9fafb;
            font-weight: 600;
            color: #374151;
        }
        
        tr:hover {
            background: #f9fafb;
        }
        
        .plant-image {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 8px;
        }
        
        .no-image {
            width: 60px;
            height: 60px;
            background: #e5e7eb;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #9ca3af;
            font-size: 12px;
        }
        
        input[type="checkbox"] {
            width: 20px;
            height: 20px;
            cursor: pointer;
        }
        
        .select-all {
            margin-right: 10px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <div>
                <h1>🗑️ Bitki Silme Scripti</h1>
                <p class="subtitle">Silmek istediğiniz bitkileri seçin ve sil butonuna tıklayın</p>
            </div>
            <a href="?logout=1" style="padding: 10px 20px; background: #6b7280; color: white; text-decoration: none; border-radius: 8px; font-weight: 600;">
                🔓 Çıkış
            </a>
        </div>
        
        <?php if ($message): ?>
            <div class="alert alert-success">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>
        
        <?php if ($error): ?>
            <div class="alert alert-error">
                <?php echo $error; ?>
            </div>
        <?php endif; ?>
        
        <form method="POST" id="deleteForm" onsubmit="return confirm('Seçili bitkileri silmek istediğinizden emin misiniz? Bu işlem geri alınamaz!');">
            <div class="form-actions">
                <button type="button" class="btn btn-secondary" onclick="selectAll()">Tümünü Seç</button>
                <button type="button" class="btn btn-secondary" onclick="deselectAll()">Seçimi Kaldır</button>
                <span class="selected-count" id="selectedCount">0 bitki seçildi</span>
                <button type="submit" name="delete_plants" class="btn btn-danger" style="margin-left: auto;">
                    🗑️ Seçili Bitkileri Sil
                </button>
            </div>
            
            <table>
                <thead>
                    <tr>
                        <th>
                            <input type="checkbox" class="select-all" id="selectAll" onchange="toggleAll(this)">
                        </th>
                        <th>Resim</th>
                        <th>Bitki Adı</th>
                        <th>Ülke</th>
                        <th>Kullanıcı</th>
                        <th>Eklenme Tarihi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($plants)): ?>
                        <tr>
                            <td colspan="6" style="text-align: center; padding: 40px; color: #6b7280;">
                                Veritabanında bitki bulunamadı.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($plants as $plant): ?>
                            <tr>
                                <td>
                                    <input type="checkbox" name="plant_ids[]" value="<?php echo $plant['id']; ?>" 
                                           class="plant-checkbox" onchange="updateCount()">
                                </td>
                                <td>
                                    <?php if ($plant['image_path']): ?>
                                        <img src="uploads/<?php echo htmlspecialchars($plant['image_path']); ?>" 
                                             alt="<?php echo htmlspecialchars($plant['name']); ?>" 
                                             class="plant-image">
                                    <?php else: ?>
                                        <div class="no-image">Resim Yok</div>
                                    <?php endif; ?>
                                </td>
                                <td><strong><?php echo htmlspecialchars($plant['name']); ?></strong></td>
                                <td><?php echo htmlspecialchars($plant['country_name'] ?? 'Bilinmiyor'); ?></td>
                                <td>
                                    <?php if ($plant['user_name']): ?>
                                        <?php echo htmlspecialchars($plant['user_name']); ?><br>
                                        <small style="color: #6b7280;"><?php echo htmlspecialchars($plant['user_email']); ?></small>
                                    <?php else: ?>
                                        <em style="color: #9ca3af;">Sahipsiz</em>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo date('d.m.Y H:i', strtotime($plant['created_at'])); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </form>
    </div>
    
    <script>
        function selectAll() {
            const checkboxes = document.querySelectorAll('.plant-checkbox');
            checkboxes.forEach(cb => cb.checked = true);
            document.getElementById('selectAll').checked = true;
            updateCount();
        }
        
        function deselectAll() {
            const checkboxes = document.querySelectorAll('.plant-checkbox');
            checkboxes.forEach(cb => cb.checked = false);
            document.getElementById('selectAll').checked = false;
            updateCount();
        }
        
        function toggleAll(checkbox) {
            const checkboxes = document.querySelectorAll('.plant-checkbox');
            checkboxes.forEach(cb => cb.checked = checkbox.checked);
            updateCount();
        }
        
        function updateCount() {
            const checked = document.querySelectorAll('.plant-checkbox:checked').length;
            document.getElementById('selectedCount').textContent = checked + ' bitki seçildi';
            
            // Select all checkbox'ı güncelle
            const total = document.querySelectorAll('.plant-checkbox').length;
            document.getElementById('selectAll').checked = (checked === total && total > 0);
        }
        
        // Sayfa yüklendiğinde sayacı güncelle
        document.addEventListener('DOMContentLoaded', updateCount);
    </script>
</body>
</html>

