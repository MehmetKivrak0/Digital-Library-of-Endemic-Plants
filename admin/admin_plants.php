<?php
require_once '../config.php';
require_once '../auth/session.php';

// Only admin can access this page
if (!isAdmin()) {
    header('Location: ../index.php');
    exit;
}

$current_user = getCurrentUser();

// Get all plants with user and country information
$conn = getDBConnection();
$stmt = $conn->prepare("
    SELECT p.*, 
           u.name as user_name, 
           u.email as user_email,
           c.name as country_name,
           c.flag_emoji as country_flag
    FROM plants p 
    LEFT JOIN users u ON p.user_id = u.id 
    LEFT JOIN countries c ON p.country_id = c.id
    ORDER BY p.created_at DESC
");
$stmt->execute();
$plants = $stmt->fetchAll();

// Get statistics
$stmt = $conn->query("SELECT COUNT(*) as total FROM plants");
$total_plants = $stmt->fetch()['total'];

$stmt = $conn->query("SELECT COUNT(DISTINCT user_id) as total FROM plants WHERE user_id IS NOT NULL");
$total_contributors = $stmt->fetch()['total'];

$stmt = $conn->query("SELECT COUNT(DISTINCT country_id) as total FROM plants");
$total_countries = $stmt->fetch()['total'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Plants - Admin Dashboard</title>
    <link rel="stylesheet" href="../assets/styles.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <style>
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 32px;
        }
        
        .stat-card {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);
            color: white;
            padding: 24px;
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-md);
            text-align: center;
        }
        
        .stat-card.secondary {
            background: linear-gradient(135deg, var(--secondary-color) 0%, #4f46e5 100%);
        }
        
        .stat-card.accent {
            background: linear-gradient(135deg, var(--accent-color) 0%, #d97706 100%);
        }
        
        .stat-number {
            font-size: 3rem;
            font-weight: 700;
            margin: 8px 0;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
        }
        
        .stat-label {
            font-size: 0.9375rem;
            opacity: 0.95;
            font-weight: 400;
        }
        
        .admin-table {
            width: 100%;
            background: white;
            border-radius: var(--radius-lg);
            overflow: hidden;
            box-shadow: var(--shadow-md);
        }
        
        .admin-table table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .admin-table thead {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);
            color: white;
        }
        
        .admin-table th {
            padding: 16px;
            text-align: left;
            font-weight: 600;
            font-size: 0.875rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .admin-table td {
            padding: 16px;
            border-bottom: 1px solid var(--border-color);
            font-size: 0.9375rem;
        }
        
        .admin-table tr:hover {
            background: var(--bg-secondary);
        }
        
        .plant-thumb {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: var(--radius-sm);
        }
        
        .plant-thumb-placeholder {
            width: 60px;
            height: 60px;
            background: var(--bg-secondary);
            border-radius: var(--radius-sm);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
        }
        
        .user-info {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }
        
        .user-name {
            font-weight: 600;
            color: var(--text-dark);
        }
        
        .user-email {
            color: var(--text-light);
            font-size: 0.8125rem;
        }
        
        .country-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: var(--bg-secondary);
            padding: 6px 12px;
            border-radius: 16px;
            font-size: 0.875rem;
        }
        
        .admin-actions {
            display: flex;
            gap: 8px;
        }
        
        .admin-actions a {
            padding: 6px 12px;
            border-radius: var(--radius-sm);
            font-size: 0.8125rem;
            text-decoration: none;
            transition: all 0.2s;
        }
        
        .admin-actions .edit {
            background: var(--primary-light);
            color: var(--primary-dark);
        }
        
        .admin-actions .edit:hover {
            background: var(--primary-color);
            color: white;
        }
        
        .admin-actions .delete {
            background: #fee2e2;
            color: #dc2626;
        }
        
        .admin-actions .delete:hover {
            background: #dc2626;
            color: white;
        }
        
        .page-title {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 24px;
        }
        
        .crown-icon {
            font-size: 2rem;
        }
    </style>
</head>
<body>
    <div class="container">
        <header class="header">
            <a href="../index.php" class="back-link">← Back to Home</a>
            <div class="page-title">
                <span class="crown-icon">👑</span>
                <h1>Admin Dashboard - All Plants</h1>
            </div>
            <p class="subtitle">Manage all plants across all countries</p>
        </header>

        <main class="main-content">
            <!-- Statistics -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-label">Total Plants</div>
                    <div class="stat-number"><?php echo $total_plants; ?></div>
                </div>
                <div class="stat-card secondary">
                    <div class="stat-label">Contributors</div>
                    <div class="stat-number"><?php echo $total_contributors; ?></div>
                </div>
                <div class="stat-card accent">
                    <div class="stat-label">Countries</div>
                    <div class="stat-number"><?php echo $total_countries; ?></div>
                </div>
            </div>

            <!-- Plants Table -->
            <div class="admin-table">
                <table>
                    <thead>
                        <tr>
                            <th>Image</th>
                            <th>Plant Name</th>
                            <th>Country</th>
                            <th>Added By</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($plants)): ?>
                            <tr>
                                <td colspan="6" style="text-align: center; padding: 40px; color: var(--text-light);">
                                    No plants found in the database.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($plants as $plant): ?>
                                <tr>
                                    <td>
                                        <?php if ($plant['image_path']): ?>
                                            <img src="<?php echo UPLOAD_URL . htmlspecialchars($plant['image_path']); ?>" 
                                                 alt="<?php echo htmlspecialchars($plant['name']); ?>" 
                                                 class="plant-thumb">
                                        <?php else: ?>
                                            <div class="plant-thumb-placeholder">🌿</div>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <strong><?php echo htmlspecialchars($plant['name']); ?></strong>
                                        <?php if ($plant['scientific_name']): ?>
                                            <br><em style="color: var(--text-light); font-size: 0.8125rem;">
                                                <?php echo htmlspecialchars($plant['scientific_name']); ?>
                                            </em>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <span class="country-badge">
                                            <?php echo $plant['country_flag']; ?>
                                            <?php echo htmlspecialchars($plant['country_name']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php if ($plant['user_name']): ?>
                                            <div class="user-info">
                                                <span class="user-name"><?php echo htmlspecialchars($plant['user_name']); ?></span>
                                                <span class="user-email"><?php echo htmlspecialchars($plant['user_email']); ?></span>
                                            </div>
                                        <?php else: ?>
                                            <em style="color: var(--text-light);">Unknown User</em>
                                        <?php endif; ?>
                                    </td>
                                    <td style="white-space: nowrap;">
                                        <?php echo date('M d, Y', strtotime($plant['created_at'])); ?>
                                    </td>
                                    <td>
                                        <div class="admin-actions">
                                            <a href="../edit_plant.php?id=<?php echo $plant['id']; ?>" class="edit">
                                                ✏️ Edit
                                            </a>
                                            <a href="../delete_plant.php?id=<?php echo $plant['id']; ?>" class="delete"
                                               onclick="return confirm('Are you sure you want to delete this plant?');">
                                                🗑️ Delete
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </main>

        <footer class="footer">
            <p>&copy; 2025 Digital Library Project | Admin Dashboard</p>
        </footer>
    </div>
</body>
</html>

