<?php
require_once '../config.php';
require_once '../auth/session.php';

// Simple password protection (change this!)
$admin_password = 'admin123';

// Check password
$authenticated = false;
if (isset($_POST['password'])) {
    if ($_POST['password'] === $admin_password) {
        $_SESSION['admin_authenticated'] = true;
        $authenticated = true;
    }
}

if (isset($_SESSION['admin_authenticated'])) {
    $authenticated = true;
}

// Logout
if (isset($_GET['logout'])) {
    unset($_SESSION['admin_authenticated']);
    header('Location: admin_users.php');
    exit;
}

// AJAX endpoint for deleting user
if (isset($_GET['action']) && $_GET['action'] === 'delete_user' && isset($_GET['user_id'])) {
    header('Content-Type: application/json');
    
    if (!isset($_SESSION['admin_authenticated']) || !$_SESSION['admin_authenticated']) {
        echo json_encode(['success' => false, 'message' => 'Yetkisiz erişim']);
        exit;
    }
    
    $user_id = (int)$_GET['user_id'];
    
    if ($user_id > 0) {
        try {
            $conn = getDBConnection();
            
            // Önce kullanıcının bitkilerini bul ve sil
            $stmt = $conn->prepare("SELECT id, image_path FROM plants WHERE user_id = ?");
            $stmt->execute([$user_id]);
            $plants = $stmt->fetchAll();
            
            $deleted_plants = 0;
            foreach ($plants as $plant) {
                // Bitki resmini sil
                if ($plant['image_path']) {
                    $image_file = __DIR__ . '/../uploads/' . $plant['image_path'];
                    if (file_exists($image_file)) {
                        @unlink($image_file);
                    }
                }
                
                // Bitkiyi veritabanından sil
                $stmt_delete = $conn->prepare("DELETE FROM plants WHERE id = ?");
                $stmt_delete->execute([$plant['id']]);
                $deleted_plants++;
            }
            
            // Kullanıcıyı sil
            $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
            $stmt->execute([$user_id]);
            
            $message = 'Kullanıcı başarıyla silindi';
            if ($deleted_plants > 0) {
                $message .= " ({$deleted_plants} bitki de silindi)";
            }
            
            echo json_encode(['success' => true, 'message' => $message, 'deleted_plants' => $deleted_plants]);
            exit;
        } catch (PDOException $e) {
            echo json_encode(['success' => false, 'message' => 'Kullanıcı silinirken hata oluştu: ' . $e->getMessage()]);
            exit;
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Geçersiz kullanıcı ID']);
        exit;
    }
}

// Delete user (legacy POST method)
if (isset($_POST['delete_user']) && isset($_POST['user_id'])) {
    $user_id = (int)$_POST['user_id'];
    
    if ($user_id > 0) {
        try {
            $conn = getDBConnection();
            
            // Önce kullanıcının bitkilerini bul ve sil
            $stmt = $conn->prepare("SELECT id, image_path FROM plants WHERE user_id = ?");
            $stmt->execute([$user_id]);
            $plants = $stmt->fetchAll();
            
            $deleted_plants = 0;
            foreach ($plants as $plant) {
                // Bitki resmini sil
                if ($plant['image_path']) {
                    $image_file = __DIR__ . '/../uploads/' . $plant['image_path'];
                    if (file_exists($image_file)) {
                        @unlink($image_file);
                    }
                }
                
                // Bitkiyi veritabanından sil
                $stmt_delete = $conn->prepare("DELETE FROM plants WHERE id = ?");
                $stmt_delete->execute([$plant['id']]);
                $deleted_plants++;
            }
            
            // Kullanıcıyı sil
            $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
            $stmt->execute([$user_id]);
            
            $redirect_msg = 'deleted=1';
            if ($deleted_plants > 0) {
                $redirect_msg .= '&plants=' . $deleted_plants;
            }
            
            header('Location: admin_users.php?' . $redirect_msg);
            exit;
        } catch (PDOException $e) {
            $delete_error = 'Kullanıcı silinirken hata oluştu: ' . $e->getMessage();
        }
    }
}

// Get all users
$conn = getDBConnection();
$stmt = $conn->query("
    SELECT 
        u.*,
        COUNT(p.id) as plant_count
    FROM users u
    LEFT JOIN plants p ON u.id = p.user_id
    GROUP BY u.id
    ORDER BY u.last_login DESC
");
$users = $stmt->fetchAll();

// Get statistics
$total_users = count($users);
$stmt = $conn->query("SELECT COUNT(*) FROM plants WHERE user_id IS NOT NULL");
$total_plants_with_owners = $stmt->fetchColumn();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Users List</title>
    <link rel="stylesheet" href="../assets/styles.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 50%, #e0f2fe 100%);
            min-height: 100vh;
        }
        
        .admin-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 40px 24px;
        }
        
        .admin-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 40px;
            background: var(--bg-primary);
            padding: 32px;
            border-radius: var(--radius-xl);
            box-shadow: var(--shadow-lg);
            animation: fadeInDown 0.6s ease-out;
        }
        
        @keyframes fadeInDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .admin-title {
            display: flex;
            align-items: center;
            gap: 16px;
            font-size: 2rem;
            font-weight: 600;
            color: var(--text-dark);
            letter-spacing: -0.5px;
        }
        
        .admin-title-icon {
            font-size: 2.5rem;
            animation: bounce 2s infinite;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 24px;
            margin: 40px 0;
        }
        
        .stat-card {
            background: linear-gradient(135deg, var(--bg-primary) 0%, #fefefe 100%);
            padding: 32px;
            border-radius: var(--radius-xl);
            border: 1px solid var(--border-color);
            text-align: center;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: var(--shadow-sm);
            animation: fadeInUp 0.6s ease-out;
            animation-fill-mode: both;
            position: relative;
            overflow: hidden;
        }
        
        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--primary-color), var(--secondary-color));
            transform: scaleX(0);
            transition: transform 0.3s ease;
        }
        
        .stat-card:hover::before {
            transform: scaleX(1);
        }
        
        .stat-card:nth-child(1) { animation-delay: 0.1s; }
        .stat-card:nth-child(2) { animation-delay: 0.2s; }
        .stat-card:nth-child(3) { animation-delay: 0.3s; }
        
        .stat-card:hover {
            transform: translateY(-8px);
            box-shadow: var(--shadow-xl);
            border-color: var(--primary-color);
        }
        
        .stat-icon {
            font-size: 3rem;
            margin-bottom: 16px;
            filter: drop-shadow(0 4px 8px rgba(0, 0, 0, 0.1));
        }
        
        .stat-number {
            font-size: 3rem;
            font-weight: 700;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 8px;
        }
        
        .stat-label {
            color: var(--text-medium);
            font-size: 1rem;
            font-weight: 500;
            letter-spacing: 0.3px;
        }
        
        .users-table-container {
            background: var(--bg-primary);
            border-radius: var(--radius-xl);
            box-shadow: var(--shadow-lg);
            overflow: hidden;
            animation: fadeInUp 0.6s ease-out 0.4s;
            animation-fill-mode: both;
        }
        
        .table-header {
            padding: 24px 32px;
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);
            color: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .table-title {
            font-size: 1.25rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        
        .table-count {
            background: rgba(255, 255, 255, 0.2);
            padding: 6px 16px;
            border-radius: 20px;
            font-size: 0.875rem;
            backdrop-filter: blur(10px);
        }
        
        .users-table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .users-table thead {
            background: var(--bg-secondary);
        }
        
        .users-table th {
            padding: 20px 24px;
            text-align: left;
            font-weight: 600;
            color: var(--text-dark);
            font-size: 0.875rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-bottom: 2px solid var(--border-color);
        }
        
        .users-table td {
            padding: 20px 24px;
            border-bottom: 1px solid var(--border-color);
            font-size: 0.9375rem;
        }
        
        .users-table tbody tr {
            transition: all 0.3s ease;
        }
        
        .users-table tbody tr:hover {
            background: var(--primary-light);
            transform: scale(1.01);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }
        
        .user-info {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        
        .user-avatar {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid var(--primary-light);
            transition: all 0.3s ease;
        }
        
        .user-avatar:hover {
            transform: scale(1.1);
            border-color: var(--primary-color);
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
        }
        
        .user-avatar-placeholder {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            color: white;
            font-size: 1.125rem;
            border: 3px solid var(--primary-light);
        }
        
        .user-name {
            font-weight: 600;
            color: var(--text-dark);
            margin-bottom: 4px;
        }
        
        .user-email {
            color: var(--text-light);
            font-size: 0.875rem;
        }
        
        .badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 0.875rem;
            font-weight: 600;
            background: var(--primary-light);
            color: var(--primary-dark);
            transition: all 0.3s ease;
        }
        
        .badge:hover {
            background: var(--primary-color);
            color: white;
            transform: scale(1.05);
        }
        
        .date-text {
            color: var(--text-medium);
            font-size: 0.875rem;
            font-weight: 500;
        }
        
        .login-form {
            max-width: 480px;
            margin: 100px auto;
            padding: 48px;
            background: var(--bg-primary);
            border-radius: var(--radius-xl);
            box-shadow: var(--shadow-xl);
            animation: fadeInUp 0.6s ease-out;
        }
        
        .login-header {
            text-align: center;
            margin-bottom: 32px;
        }
        
        .login-icon {
            font-size: 4rem;
            margin-bottom: 16px;
            animation: float 3s ease-in-out infinite;
        }
        
        .login-title {
            font-size: 1.875rem;
            font-weight: 600;
            color: var(--text-dark);
            margin-bottom: 8px;
        }
        
        .login-subtitle {
            color: var(--text-medium);
            font-size: 0.9375rem;
        }
        
        .empty-state {
            text-align: center;
            padding: 80px 20px;
            color: var(--text-light);
        }
        
        .empty-icon {
            font-size: 5rem;
            margin-bottom: 24px;
            opacity: 0.5;
        }
        
        .empty-state h3 {
            font-size: 1.5rem;
            font-weight: 600;
            color: var(--text-dark);
            margin-bottom: 12px;
        }
        
        .action-buttons {
            display: flex;
            gap: 12px;
        }
        
        .btn-danger {
            background: var(--error-color, #ef4444);
            color: white;
            border: none;
            cursor: pointer;
        }
        
        .btn-danger:hover {
            background: #dc2626;
            transform: scale(1.05);
        }
        
        .alert {
            padding: 16px 24px;
            border-radius: var(--radius-lg);
            margin-bottom: 24px;
            animation: fadeInDown 0.6s ease-out;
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
        
        @media (max-width: 768px) {
            .admin-header {
                flex-direction: column;
                gap: 20px;
                text-align: center;
            }
            
            .admin-title {
                font-size: 1.5rem;
            }
            
            .stats-grid {
                grid-template-columns: 1fr;
            }
            
            .users-table {
                font-size: 0.875rem;
            }
            
            .users-table th,
            .users-table td {
                padding: 12px;
            }
            
            .action-buttons {
                flex-direction: column;
                width: 100%;
            }
        }
    </style>
</head>
<body style="background: var(--bg-secondary);">
    <?php if (!$authenticated): ?>
        <!-- Login Form -->
        <div class="login-form">
            <div class="login-header">
                <div class="login-icon">🔐</div>
                <h1 class="login-title">Admin Access</h1>
                <p class="login-subtitle">Enter password to view user dashboard</p>
            </div>
            <form method="POST">
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required autofocus placeholder="Enter admin password">
                </div>
                <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 8px;">
                    🚀 Login to Dashboard
                </button>
            </form>
            <p style="text-align: center; margin-top: 24px; color: var(--text-light); font-size: 0.875rem;">
                Default password: <code style="background: var(--bg-secondary); padding: 4px 8px; border-radius: 6px; color: var(--primary-color); font-weight: 600;">admin123</code>
            </p>
        </div>
    <?php else: ?>
        <!-- Admin Dashboard -->
        <div class="admin-container">
            <?php if (isset($_GET['deleted']) && $_GET['deleted'] == '1'): ?>
                <div class="alert alert-success">
                    ✅ Kullanıcı başarıyla silindi. Kullanıcının bitkileri korundu ancak sahipliği kaldırıldı.
                </div>
            <?php endif; ?>
            <?php if (isset($delete_error)): ?>
                <div class="alert alert-error">
                    ❌ <?php echo htmlspecialchars($delete_error); ?>
                </div>
            <?php endif; ?>
            <div class="admin-header">
                <div class="admin-title">
                    <span class="admin-title-icon">👥</span>
                    <span>User Dashboard</span>
                </div>
                <div class="action-buttons">
                    <a href="../index.php" class="btn btn-secondary">← Back to Site</a>
                    <a href="?logout=1" class="btn btn-primary" style="background: var(--error-color);">🔓 Logout</a>
                </div>
            </div>

            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon">👤</div>
                    <div class="stat-number"><?php echo $total_users; ?></div>
                    <div class="stat-label">Total Users</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">🌿</div>
                    <div class="stat-number"><?php echo $total_plants_with_owners; ?></div>
                    <div class="stat-label">Plants Added by Users</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">📊</div>
                    <div class="stat-number"><?php echo $total_users > 0 ? round($total_plants_with_owners / $total_users, 1) : 0; ?></div>
                    <div class="stat-label">Avg Plants per User</div>
                </div>
            </div>

            <div class="users-table-container">
                <div class="table-header">
                    <div class="table-title">
                        📋 All Registered Users
                    </div>
                    <div class="table-count">
                        <?php echo $total_users; ?> user<?php echo $total_users != 1 ? 's' : ''; ?>
                    </div>
                </div>
                <table class="users-table">
                    <thead>
                        <tr>
                            <th>User</th>
                            <th>Email Address</th>
                            <th>Contributions</th>
                            <th>Registered Date</th>
                            <th>Last Active</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $user): ?>
                            <tr>
                                <td>
                                    <div class="user-info">
                                        <?php if ($user['picture']): ?>
                                            <img src="<?php echo htmlspecialchars($user['picture']); ?>" 
                                                 alt="<?php echo htmlspecialchars($user['name']); ?>" 
                                                 class="user-avatar">
                                        <?php else: ?>
                                            <div class="user-avatar-placeholder">
                                                <?php echo strtoupper(substr($user['name'], 0, 1)); ?>
                                            </div>
                                        <?php endif; ?>
                                        <div>
                                            <div class="user-name"><?php echo htmlspecialchars($user['name']); ?></div>
                                            <div class="user-email"><?php echo htmlspecialchars($user['email']); ?></div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span style="color: var(--text-medium);">
                                        <?php echo htmlspecialchars($user['email']); ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="badge">
                                        🌿 <?php echo $user['plant_count']; ?> plant<?php echo $user['plant_count'] != 1 ? 's' : ''; ?>
                                    </span>
                                </td>
                                <td class="date-text">
                                    📅 <?php echo date('M d, Y', strtotime($user['created_at'])); ?>
                                </td>
                                <td class="date-text">
                                    ⏰ <?php echo date('M d, Y H:i', strtotime($user['last_login'])); ?>
                                </td>
                                <td>
                                    <button type="button" 
                                            class="btn btn-danger delete-user-btn" 
                                            data-user-id="<?php echo $user['id']; ?>"
                                            data-user-name="<?php echo htmlspecialchars($user['name']); ?>"
                                            style="padding: 8px 16px; font-size: 0.875rem;">
                                        🗑️ Sil
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <?php if (empty($users)): ?>
                <div class="empty-state">
                    <div class="empty-icon">👥</div>
                    <h3>No Users Registered Yet</h3>
                    <p style="margin-bottom: 24px;">Users will appear here after they sign in with Google OAuth</p>
                    <a href="../auth/login.php" class="btn btn-primary">Go to Login Page</a>
                </div>
            <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>
    
    <script>
        // Kullanıcı silme işlemi
        document.addEventListener('DOMContentLoaded', function() {
            const deleteButtons = document.querySelectorAll('.delete-user-btn');
            
            deleteButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const userId = this.getAttribute('data-user-id');
                    const userName = this.getAttribute('data-user-name');
                    
                    // Onay mesajı
                    if (!confirm(`"${userName}" kullanıcısını silmek istediğinizden emin misiniz?\n\nKullanıcının bitkileri silinmeyecek, ancak sahipliği kaldırılacak.`)) {
                        return;
                    }
                    
                    // Butonu devre dışı bırak
                    this.disabled = true;
                    this.textContent = '⏳ Siliniyor...';
                    
                    // AJAX isteği
                    fetch(`admin_users.php?action=delete_user&user_id=${userId}`)
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                // Başarı mesajı göster
                                showAlert(data.message, 'success');
                                
                                // Satırı kaldır
                                const row = this.closest('tr');
                                row.style.transition = 'opacity 0.3s ease';
                                row.style.opacity = '0';
                                
                                setTimeout(() => {
                                    row.remove();
                                    
                                    // İstatistikleri güncelle
                                    updateStats();
                                }, 300);
                            } else {
                                // Hata mesajı göster
                                showAlert(data.message, 'error');
                                
                                // Butonu tekrar aktif et
                                this.disabled = false;
                                this.textContent = '🗑️ Sil';
                            }
                        })
                        .catch(error => {
                            console.error('Hata:', error);
                            showAlert('Bir hata oluştu. Lütfen sayfayı yenileyin.', 'error');
                            
                            // Butonu tekrar aktif et
                            this.disabled = false;
                            this.textContent = '🗑️ Sil';
                        });
                });
            });
        });
        
        // Alert mesajı gösterme fonksiyonu
        function showAlert(message, type) {
            // Mevcut alert'i kaldır
            const existingAlert = document.querySelector('.alert');
            if (existingAlert) {
                existingAlert.remove();
            }
            
            // Yeni alert oluştur
            const alert = document.createElement('div');
            alert.className = `alert alert-${type === 'success' ? 'success' : 'error'}`;
            alert.textContent = type === 'success' ? '✅ ' + message : '❌ ' + message;
            
            // Container'a ekle
            const container = document.querySelector('.admin-container');
            if (container) {
                container.insertBefore(alert, container.firstChild);
                
                // 5 saniye sonra kaldır
                setTimeout(() => {
                    alert.style.transition = 'opacity 0.3s ease';
                    alert.style.opacity = '0';
                    setTimeout(() => alert.remove(), 300);
                }, 5000);
            }
        }
        
        // İstatistikleri güncelle
        function updateStats() {
            // Sayfayı yenile (veya AJAX ile istatistikleri güncelleyebilirsiniz)
            setTimeout(() => {
                location.reload();
            }, 1000);
        }
    </script>
</body>
</html>

