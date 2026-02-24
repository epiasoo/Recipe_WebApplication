<?php
require_once 'dbinfo.php';

if (isset($_POST['recipe_id'])) {
    $recipeId = $_POST['recipe_id'];

    $stmt = $conn->prepare("SELECT ingredient_info FROM ingredients WHERE recipe_id = ?");
    $stmt->bind_param("i", $recipeId);
    $stmt->execute();
    $result = $stmt->get_result();

    $ingredients = array();
    while ($row = $result->fetch_assoc()) {
        $ingredients[] = $row['ingredient_info'];
    }

    echo json_encode($ingredients);
} else {
    http_response_code(400);
    echo json_encode(array("error" => "Missing recipe_id"));
}

$stmt->close();
$conn->close();
