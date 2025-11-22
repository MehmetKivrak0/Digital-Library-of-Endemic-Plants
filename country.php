<?php
require_once 'config.php';
require_once 'auth/session.php';

$current_user = getCurrentUser();

// Get country ID from URL
$country_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($country_id <= 0) {
    header('Location: index.php');
    exit;
}

// Get country details
$conn = getDBConnection();
$stmt = $conn->prepare("SELECT * FROM countries WHERE id = ?");
$stmt->execute([$country_id]);
$country = $stmt->fetch();

if (!$country) {
    header('Location: index.php');
    exit;
}

// Get plants for this country with user information
$stmt = $conn->prepare("
    SELECT p.*, u.name as user_name, u.email as user_email 
    FROM plants p 
    LEFT JOIN users u ON p.user_id = u.id 
    WHERE p.country_id = ? 
    ORDER BY p.created_at DESC
");
$stmt->execute([$country_id]);
$plants = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($country['name']); ?> - Endemic Plants</title>
    <link rel="stylesheet" href="assets/styles.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
</head>
<body>
    <div class="container">
        <header class="header">
            <a href="index.php" class="back-link">← Back to Countries</a>
            <div class="country-header">
                <span class="country-flag-large"><?php echo $country['flag_emoji']; ?></span>
                <h1><?php echo htmlspecialchars($country['name']); ?></h1>
            </div>
            <p class="subtitle">Endemic Plant Species</p>
        </header>

        <main class="main-content">
            <div class="action-bar">
                <a href="add_plant.php?country_id=<?php echo $country_id; ?>" class="btn btn-primary">
                    ➕ Add New Plant
                </a>
            </div>

            <?php if (isset($_GET['deleted'])): ?>
                <div class="alert alert-success">
                    ✅ Plant deleted successfully!
                </div>
            <?php endif; ?>
            
            <?php if (isset($_GET['error']) && $_GET['error'] === 'not_owner'): ?>
                <div class="alert alert-error">
                    ❌ You can only edit or delete plants that you created!
                </div>
            <?php endif; ?>

            <?php if (empty($plants)): ?>
                <div class="empty-state">
                    <div class="empty-icon">🌱</div>
                    <h3>No plants added yet</h3>
                    <p>Be the first to add an endemic plant species from <?php echo htmlspecialchars($country['name']); ?>!</p>
                    <a href="add_plant.php?country_id=<?php echo $country_id; ?>" class="btn btn-primary">Add Plant</a>
                </div>
            <?php else: ?>
                <div class="plants-grid">
                    <?php foreach ($plants as $plant): ?>
                        <div class="plant-card">
                            <?php if ($plant['image_path']): ?>
                                <img src="<?php echo UPLOAD_URL . htmlspecialchars($plant['image_path']); ?>" 
                                     alt="<?php echo htmlspecialchars($plant['name']); ?>" 
                                     class="plant-image">
                            <?php else: ?>
                                <div class="plant-image-placeholder">🌿</div>
                            <?php endif; ?>
                            
                            <div class="plant-info">
                                <h3><?php echo htmlspecialchars($plant['name']); ?></h3>
                                <?php if ($plant['scientific_name']): ?>
                                    <p class="scientific-name"><?php echo htmlspecialchars($plant['scientific_name']); ?></p>
                                <?php endif; ?>
                                <?php if ($plant['description']): ?>
                                    <p class="plant-description"><?php echo htmlspecialchars($plant['description']); ?></p>
                                <?php endif; ?>
                                
                                <div class="plant-meta">
                                    <p class="plant-date">
                                        📅 Added: <?php echo date('M d, Y', strtotime($plant['created_at'])); ?>
                                    </p>
                                    <?php if ($plant['user_name']): ?>
                                        <p class="plant-author">
                                            👤 By: <strong><?php echo htmlspecialchars($plant['user_name']); ?></strong>
                                            <?php if (isAdmin()): ?>
                                                <span class="user-email-small">(<?php echo htmlspecialchars($plant['user_email']); ?>)</span>
                                            <?php endif; ?>
                                        </p>
                                    <?php else: ?>
                                        <p class="plant-author">
                                            👤 By: <em>Unknown User</em>
                                        </p>
                                    <?php endif; ?>
                                </div>
                                
                                <?php if (isLoggedIn() && userOwnsPlant($plant['user_id'])): ?>
                                    <div class="plant-actions">
                                        <a href="edit_plant.php?id=<?php echo $plant['id']; ?>" class="btn-action btn-edit" title="Edit Plant">
                                            ✏️ Edit
                                        </a>
                                        <a href="delete_plant.php?id=<?php echo $plant['id']; ?>" class="btn-action btn-delete" title="Delete Plant" onclick="return confirm('Are you sure you want to delete this plant?');">
                                            🗑️ Delete
                                        </a>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </main>

        <footer class="footer">
            <p>&copy; 2025 Digital Library Project | Erasmus+ Program</p>
        </footer>
    </div>
</body>
</html>

