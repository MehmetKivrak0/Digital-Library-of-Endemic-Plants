<?php
require_once 'config.php';

// Get Turkey's country ID
$conn = getDBConnection();
$stmt = $conn->prepare("SELECT id FROM countries WHERE code = 'TR' LIMIT 1");
$stmt->execute();
$turkey = $stmt->fetch();

if (!$turkey) {
    die("Error: Turkey not found in database!");
}

$turkey_id = $turkey['id'];

// Get all Turkish plants
$stmt = $conn->prepare("SELECT * FROM plants WHERE country_id = ? ORDER BY name ASC, created_at ASC");
$stmt->execute([$turkey_id]);
$plants = $stmt->fetchAll();

// Find duplicates
$plant_names = [];
$duplicates = [];
$keep_ids = [];
$delete_ids = [];

foreach ($plants as $plant) {
    $name = $plant['name'];
    if (!isset($plant_names[$name])) {
        $plant_names[$name] = [];
    }
    $plant_names[$name][] = $plant;
}

// Identify duplicates
foreach ($plant_names as $name => $items) {
    if (count($items) > 1) {
        $duplicates[$name] = $items;
        // Keep the first one (oldest), mark others for deletion
        $keep_ids[] = $items[0]['id'];
        for ($i = 1; $i < count($items); $i++) {
            $delete_ids[] = $items[$i]['id'];
        }
    }
}

// Handle deletion
$deleted_count = 0;
if (isset($_POST['confirm_delete']) && !empty($delete_ids)) {
    foreach ($delete_ids as $id) {
        // Get plant info
        $stmt = $conn->prepare("SELECT image_path FROM plants WHERE id = ?");
        $stmt->execute([$id]);
        $plant = $stmt->fetch();
        
        // Delete image if exists
        if ($plant && $plant['image_path']) {
            $image_file = UPLOAD_DIR . $plant['image_path'];
            if (file_exists($image_file)) {
                unlink($image_file);
            }
        }
        
        // Delete from database
        $stmt = $conn->prepare("DELETE FROM plants WHERE id = ?");
        $stmt->execute([$id]);
        $deleted_count++;
    }
    
    // Refresh page
    header("Location: check_duplicates.php?deleted=" . $deleted_count);
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Check Duplicate Plants</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <style>
        .duplicate-section {
            background: var(--bg-secondary);
            padding: 24px;
            border-radius: var(--radius-lg);
            margin: 24px 0;
            border: 2px solid #fef3c7;
        }
        .duplicate-items {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 20px;
            margin-top: 16px;
        }
        .duplicate-card {
            background: white;
            padding: 16px;
            border-radius: var(--radius-md);
            border: 2px solid var(--border-color);
        }
        .duplicate-card.keep {
            border-color: var(--success-color);
            background: #f0fdf4;
        }
        .duplicate-card.delete {
            border-color: var(--error-color);
            background: #fef2f2;
        }
        .badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 12px;
            font-size: 0.75rem;
            font-weight: 600;
            margin-bottom: 8px;
        }
        .badge-keep {
            background: var(--success-color);
            color: white;
        }
        .badge-delete {
            background: var(--error-color);
            color: white;
        }
        .plant-thumb {
            width: 100%;
            height: 120px;
            object-fit: cover;
            border-radius: var(--radius-sm);
            margin: 8px 0;
        }
        .plant-thumb-placeholder {
            width: 100%;
            height: 120px;
            background: var(--bg-tertiary);
            border-radius: var(--radius-sm);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            margin: 8px 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <header class="header">
            <a href="country.php?id=<?php echo $turkey_id; ?>" class="back-link">← Back to Turkey</a>
            <h1>🔍 Duplicate Plant Check</h1>
            <p class="subtitle">Find and remove duplicate entries</p>
        </header>

        <main class="main-content">
            <?php if (isset($_GET['deleted'])): ?>
                <div class="alert alert-success">
                    ✅ Successfully deleted <?php echo (int)$_GET['deleted']; ?> duplicate plant(s)!
                </div>
            <?php endif; ?>

            <?php if (empty($duplicates)): ?>
                <div class="empty-state">
                    <div class="empty-icon">✅</div>
                    <h3>No Duplicates Found!</h3>
                    <p>All plants are unique. Your database is clean.</p>
                    <a href="country.php?id=<?php echo $turkey_id; ?>" class="btn btn-primary">View Plants</a>
                </div>
            <?php else: ?>
                <div class="alert alert-error">
                    ⚠️ Found <strong><?php echo count($duplicates); ?></strong> duplicate plant name(s) with <strong><?php echo count($delete_ids); ?></strong> extra entries.
                </div>

                <?php foreach ($duplicates as $name => $items): ?>
                    <div class="duplicate-section">
                        <h3 style="margin-bottom: 8px;">🌿 <?php echo htmlspecialchars($name); ?></h3>
                        <p style="color: var(--text-medium); margin-bottom: 16px;">
                            Found <?php echo count($items); ?> entries - Will keep the oldest, delete the rest.
                        </p>
                        
                        <div class="duplicate-items">
                            <?php foreach ($items as $index => $item): ?>
                                <div class="duplicate-card <?php echo $index === 0 ? 'keep' : 'delete'; ?>">
                                    <span class="badge <?php echo $index === 0 ? 'badge-keep' : 'badge-delete'; ?>">
                                        <?php echo $index === 0 ? '✓ KEEP' : '✗ DELETE'; ?>
                                    </span>
                                    
                                    <?php if ($item['image_path']): ?>
                                        <img src="<?php echo UPLOAD_URL . htmlspecialchars($item['image_path']); ?>" 
                                             alt="<?php echo htmlspecialchars($item['name']); ?>" 
                                             class="plant-thumb">
                                    <?php else: ?>
                                        <div class="plant-thumb-placeholder">🌿</div>
                                    <?php endif; ?>
                                    
                                    <h4 style="margin: 8px 0 4px; font-size: 1rem;">
                                        <?php echo htmlspecialchars($item['name']); ?>
                                    </h4>
                                    <?php if ($item['scientific_name']): ?>
                                        <p style="font-size: 0.875rem; font-style: italic; color: var(--text-medium); margin-bottom: 8px;">
                                            <?php echo htmlspecialchars($item['scientific_name']); ?>
                                        </p>
                                    <?php endif; ?>
                                    <p style="font-size: 0.8125rem; color: var(--text-light);">
                                        ID: <?php echo $item['id']; ?><br>
                                        Added: <?php echo date('M d, Y H:i', strtotime($item['created_at'])); ?>
                                    </p>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endforeach; ?>

                <form method="POST" style="margin-top: 32px; text-align: center;">
                    <div class="alert alert-error" style="max-width: 600px; margin: 0 auto 24px;">
                        <strong>⚠️ Warning!</strong><br>
                        This will delete <strong><?php echo count($delete_ids); ?></strong> duplicate plant(s) and their images.<br>
                        This action cannot be undone.
                    </div>
                    
                    <button type="submit" name="confirm_delete" class="btn btn-primary" 
                            style="background: var(--error-color); box-shadow: 0 2px 8px rgba(239, 68, 68, 0.25);">
                        🗑️ Delete <?php echo count($delete_ids); ?> Duplicate(s)
                    </button>
                    <a href="country.php?id=<?php echo $turkey_id; ?>" class="btn btn-secondary">Cancel</a>
                </form>
            <?php endif; ?>
        </main>

        <footer class="footer">
            <p>&copy; 2025 Digital Library Project | Erasmus+ Program</p>
        </footer>
    </div>
</body>
</html>


