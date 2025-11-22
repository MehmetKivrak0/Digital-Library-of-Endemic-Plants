<?php
require_once 'config.php';
header('Content-Type: application/json');

// Get search query
$query = isset($_GET['q']) ? trim($_GET['q']) : '';

if (strlen($query) < 1) {
    echo json_encode(['countries' => [], 'plants' => []]);
    exit;
}

$conn = getDBConnection();

// Search countries
$stmt = $conn->prepare("
    SELECT id, name, code, flag_emoji 
    FROM countries 
    WHERE name LIKE ? OR code LIKE ?
    ORDER BY name ASC
    LIMIT 5
");
$searchTerm = '%' . $query . '%';
$stmt->execute([$searchTerm, $searchTerm]);
$countries = $stmt->fetchAll();

// Search plants
$stmt = $conn->prepare("
    SELECT p.id, p.name, p.scientific_name, p.image_path, 
           c.id as country_id, c.name as country_name, c.flag_emoji
    FROM plants p
    JOIN countries c ON p.country_id = c.id
    WHERE p.name LIKE ? OR p.scientific_name LIKE ?
    ORDER BY p.name ASC
    LIMIT 10
");
$stmt->execute([$searchTerm, $searchTerm]);
$plants = $stmt->fetchAll();

// Return results
echo json_encode([
    'countries' => $countries,
    'plants' => $plants,
    'query' => $query
]);

