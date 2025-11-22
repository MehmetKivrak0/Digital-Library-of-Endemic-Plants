<?php
require_once 'config.php';
require_once 'auth/session.php';

// Require login to edit plants
requireLogin();

$current_user = getCurrentUser();

// Get plant ID from URL
$plant_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($plant_id <= 0) {
    header('Location: index.php');
    exit;
}

// Get plant details
$conn = getDBConnection();
$stmt = $conn->prepare("SELECT p.*, c.id as country_id, c.name as country_name FROM plants p JOIN countries c ON p.country_id = c.id WHERE p.id = ?");
$stmt->execute([$plant_id]);
$plant = $stmt->fetch();

if (!$plant) {
    header('Location: index.php');
    exit;
}

// Check ownership - only owner can edit (or if plant has no owner)
if (!userOwnsPlant($plant['user_id'])) {
    header('Location: country.php?id=' . $plant['country_id'] . '&error=not_owner');
    exit;
}

$country_id = $plant['country_id'];
$error = '';
$success = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $scientific_name = trim($_POST['scientific_name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $delete_image = isset($_POST['delete_image']);
    
    // Validate input
    if (empty($name)) {
        $error = 'Plant name is required!';
    } else {
        // Handle image upload
        $image_path = $plant['image_path'];
        
        // Delete old image if requested
        if ($delete_image && $image_path) {
            $old_image_file = UPLOAD_DIR . $image_path;
            if (file_exists($old_image_file)) {
                unlink($old_image_file);
            }
            $image_path = null;
        }
        
        // Upload new image if provided
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
            $file_type = $_FILES['image']['type'];
            
            if (in_array($file_type, $allowed_types)) {
                // Delete old image if exists
                if ($image_path) {
                    $old_image_file = UPLOAD_DIR . $image_path;
                    if (file_exists($old_image_file)) {
                        unlink($old_image_file);
                    }
                }
                
                $extension = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
                $filename = uniqid('plant_') . '.' . $extension;
                $upload_path = UPLOAD_DIR . $filename;
                
                if (move_uploaded_file($_FILES['image']['tmp_name'], $upload_path)) {
                    $image_path = $filename;
                } else {
                    $error = 'Failed to upload image!';
                }
            } else {
                $error = 'Invalid image type. Please upload JPG, PNG, GIF, or WebP.';
            }
        }
        
        // Update plant in database
        if (empty($error)) {
            try {
                $stmt = $conn->prepare("UPDATE plants SET name = ?, scientific_name = ?, description = ?, image_path = ? WHERE id = ?");
                $stmt->execute([$name, $scientific_name, $description, $image_path, $plant_id]);
                
                $success = 'Plant updated successfully!';
                // Refresh plant data
                $stmt = $conn->prepare("SELECT p.*, c.id as country_id, c.name as country_name FROM plants p JOIN countries c ON p.country_id = c.id WHERE p.id = ?");
                $stmt->execute([$plant_id]);
                $plant = $stmt->fetch();
                
                // Redirect after 2 seconds
                header("refresh:2;url=country.php?id=" . $country_id);
            } catch (PDOException $e) {
                $error = 'Database error: ' . $e->getMessage();
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Plant - <?php echo htmlspecialchars($plant['name']); ?></title>
    <link rel="stylesheet" href="assets/styles.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
</head>
<body>
    <div class="container">
        <header class="header">
            <a href="country.php?id=<?php echo $country_id; ?>" class="back-link">← Back to <?php echo htmlspecialchars($plant['country_name']); ?></a>
            <h1>Edit Plant</h1>
            <p class="subtitle">Update plant information</p>
        </header>

        <main class="main-content">
            <?php if ($error): ?>
                <div class="alert alert-error">
                    ❌ <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div class="alert alert-success">
                    ✅ <?php echo htmlspecialchars($success); ?>
                    <br><small>Redirecting to plant list...</small>
                </div>
            <?php endif; ?>

            <form method="POST" enctype="multipart/form-data" class="plant-form">
                <div class="form-group">
                    <label for="name">Plant Name <span class="required">*</span></label>
                    <input type="text" id="name" name="name" required value="<?php echo htmlspecialchars($plant['name']); ?>">
                </div>

                <div class="form-group">
                    <label for="scientific_name">Scientific Name (Optional)</label>
                    <input type="text" id="scientific_name" name="scientific_name" value="<?php echo htmlspecialchars($plant['scientific_name'] ?? ''); ?>">
                </div>

                <div class="form-group">
                    <label for="description">Description (Optional)</label>
                    <textarea id="description" name="description" rows="5"><?php echo htmlspecialchars($plant['description'] ?? ''); ?></textarea>
                </div>

                <div class="form-group">
                    <label>Current Image</label>
                    <?php if ($plant['image_path']): ?>
                        <div style="margin: 12px 0;">
                            <img src="<?php echo UPLOAD_URL . htmlspecialchars($plant['image_path']); ?>" 
                                 alt="<?php echo htmlspecialchars($plant['name']); ?>" 
                                 style="max-width: 300px; border-radius: var(--radius-md); box-shadow: var(--shadow-md);">
                        </div>
                        <label style="display: flex; align-items: center; gap: 8px; margin-top: 12px; font-weight: 400;">
                            <input type="checkbox" name="delete_image" value="1">
                            Delete current image
                        </label>
                    <?php else: ?>
                        <p style="color: var(--text-light); font-size: 0.9375rem;">No image uploaded</p>
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <label for="image">Upload New Image (Optional)</label>
                    <input type="file" id="image" name="image" accept="image/*">
                    <small class="form-help">Supported formats: JPG, PNG, GIF, WebP (Max 5MB)</small>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">💾 Update Plant</button>
                    <a href="country.php?id=<?php echo $country_id; ?>" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </main>

        <footer class="footer">
            <p>&copy; 2025 Digital Library Project | Erasmus+ Program</p>
        </footer>
    </div>

    <script>
        // Image preview for new upload
        document.getElementById('image').addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                if (file.size > 5 * 1024 * 1024) {
                    alert('File size must be less than 5MB!');
                    this.value = '';
                }
            }
        });
    </script>
</body>
</html>

