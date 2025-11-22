<?php
require_once 'config.php';
require_once 'auth/session.php';

// Require login to add plants
requireLogin();

$current_user = getCurrentUser();

// Get country ID from URL
$country_id = isset($_GET['country_id']) ? (int)$_GET['country_id'] : 0;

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

$error = '';
$success = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $scientific_name = trim($_POST['scientific_name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    
    // Validate input
    if (empty($name)) {
        $error = 'Plant name is required!';
    } else {
        // Handle image upload
        $image_path = null;
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
            $file_type = $_FILES['image']['type'];
            
            if (in_array($file_type, $allowed_types)) {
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
        
        // Insert plant into database
        if (empty($error)) {
            try {
                $stmt = $conn->prepare("INSERT INTO plants (country_id, user_id, name, scientific_name, description, image_path) VALUES (?, ?, ?, ?, ?, ?)");
                $stmt->execute([$country_id, $current_user['id'], $name, $scientific_name, $description, $image_path]);
                
                $success = 'Plant added successfully!';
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
    <title>Add Plant - <?php echo htmlspecialchars($country['name']); ?></title>
    <link rel="stylesheet" href="assets/styles.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
</head>
<body>
    <div class="container">
        <header class="header">
            <a href="country.php?id=<?php echo $country_id; ?>" class="back-link">← Back to <?php echo htmlspecialchars($country['name']); ?></a>
            <h1>Add Endemic Plant</h1>
            <p class="subtitle">Add a new plant species to <?php echo $country['flag_emoji']; ?> <?php echo htmlspecialchars($country['name']); ?></p>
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
                    <input type="text" id="name" name="name" required placeholder="e.g., Turkish Tulip">
                </div>

                <div class="form-group">
                    <label for="scientific_name">Scientific Name (Optional)</label>
                    <input type="text" id="scientific_name" name="scientific_name" placeholder="e.g., Tulipa armena">
                </div>

                <div class="form-group">
                    <label for="description">Description (Optional)</label>
                    <textarea id="description" name="description" rows="5" placeholder="Add detailed information about this plant species..."></textarea>
                </div>

                <div class="form-group">
                    <label for="image">Plant Image (Optional)</label>
                    <input type="file" id="image" name="image" accept="image/*">
                    <small class="form-help">Supported formats: JPG, PNG, GIF, WebP (Max 5MB)</small>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">💾 Save Plant</button>
                    <a href="country.php?id=<?php echo $country_id; ?>" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </main>

        <footer class="footer">
            <p>&copy; 2025 Digital Library Project | Erasmus+ Program</p>
        </footer>
    </div>

    <script>
        // Image preview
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

