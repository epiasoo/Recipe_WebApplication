<?php

if (isset($_GET['type'])) {
    require_once 'dbinfo.php';

    $recipeType = $_GET['type'];
    $sql = "SELECT * FROM recipe_info WHERE recipe_category = '$recipeType'";
    $result = $conn->query($sql);
    $response = [];

    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $response[] = $row;
        }
        header('Content-Type: application/json');
        echo json_encode($response);
    } else {
        header('Content-Type: application/json');
        echo json_encode($response);
    }

    $conn->close();
} else {
    echo "Invalid request or category.";
}
