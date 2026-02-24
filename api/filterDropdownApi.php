<?php
require_once 'dbinfo.php';

$category = $_GET['category'] ?? null;
$cookingTime = $_GET['cooking-time'] ?? null;
$country = $_GET['country'] ?? null;
$difficulty = $_GET['difficulty'] ?? null;
$sortBy = $_GET['sortBy'] ?? 'default';


$sql = "SELECT * FROM recipe_info WHERE 1 = 1";

if ($category !== null && $category !== 'all') {
    $sql .= " AND recipe_category = '$category'";
}

if ($cookingTime !== null && $cookingTime !== 'all') {
    $sql .= " AND cooking_time = '$cookingTime'";
}

if ($country !== null && $country !== 'all') {
    $sql .= " AND recipe_country = '$country'";
}

if ($difficulty !== null && $difficulty !== 'all') {
    $sql .= " AND difficulty = '$difficulty'";
}

// Add sorting conditions based on the selected option
switch ($sortBy) {
    case 'name-asc':
        $sql .= " ORDER BY SUBSTRING(recipe_name, 1, 1) ASC";
        break;
    case 'name-desc':
        $sql .= " ORDER BY SUBSTRING(recipe_name, 1, 1) DESC";
        break;
    case 'rating-asc':
        $sql .= " ORDER BY overall_rating ASC";
        break;

    default:

        break;
}

$result = $conn->query($sql);

if ($result) {
    $recipes = [];
    while ($row = $result->fetch_assoc()) {
        $recipes[] = $row;
    }

    header('Content-Type: application/json');
    echo json_encode($recipes);
} else {
    echo "Error executing query: " . $conn->error;
}

$conn->close();
