<?php
require_once 'dbinfo.php';

if (isset($_POST['recipe_id'])) {
    $recipeId = $_POST['recipe_id'];

    $stmt = $conn->prepare("SELECT * FROM recipe_info WHERE recipe_id = ?");
    $stmt->bind_param("i", $recipeId);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();

        $recipeDetails = array(
            'recipe_name' => $row['recipe_name'],
            'recipe_desc' => $row['recipe_desc'],
            'recipe_category' => $row['recipe_category'],
            'cookingTime' => $row['cooking_time'],
            'recipe_country' => $row['recipe_country'],
            'overall_rating' => $row['overall_rating'],
            'difficulty' => $row['difficulty'],
            'recipe_image' => $row['recipe_image']
        );

        echo json_encode($recipeDetails);
    } else {
        http_response_code(404);
        echo json_encode(array("error" => "Recipe not found"));
    }
} else {
    http_response_code(400);
    echo json_encode(array("error" => "Missing recipe_id"));
}

$stmt->close();
$conn->close();
