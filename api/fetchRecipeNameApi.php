<?php
require_once 'dbinfo.php';

$sql = "SELECT recipe_name FROM recipe_info";

$result = $conn->query($sql);

if ($result) {
    $recipeNames = [];
    while ($row = $result->fetch_assoc()) {
        $recipeNames[] = $row['recipe_name'];
    }

    header('Content-Type: application/json');
    echo json_encode($recipeNames);
} else {
    echo "Error executing query: " . $conn->error;
}

$conn->close();
