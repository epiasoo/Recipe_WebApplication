<?php
require_once 'dbinfo.php';

session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['recipeId'])) {
    if (isset($_SESSION['user_id'])) {
        $userId = $_SESSION['user_id'];
        $recipeId = $_POST['recipeId'];

        $stmt = $conn->prepare("INSERT INTO favourite_recipe (user_id, recipe_id) VALUES (?, ?)");
        $stmt->bind_param("ii", $userId, $recipeId);
        $stmt->execute();

        echo json_encode(['success' => true]);
    } else {
        http_response_code(401);
        echo json_encode(['error' => 'User not logged in']);
    }
} else {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid request']);
}
