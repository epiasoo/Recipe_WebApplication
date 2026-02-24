<?php
session_start();

if (isset($_SESSION['user_id'])) {
    $userId = $_SESSION['user_id'];

    require_once 'dbinfo.php';

    $stmt = $conn->prepare("
        SELECT r.* 
        FROM favourite_recipe AS fr
        JOIN recipe_info AS r ON fr.recipe_id = r.recipe_id
        WHERE fr.user_id = ?
    ");
    $stmt->bind_param("i", $userId);
    $stmt->execute();

    $result = $stmt->get_result();
    $favoriteRecipes = [];
    while ($row = $result->fetch_assoc()) {
        $favoriteRecipes[] = $row;
    }

    header('Content-Type: application/json');
    echo json_encode($favoriteRecipes);
} else {
    $favoriteRecipes = [];
    header('Content-Type: application/json');
    echo json_encode($favoriteRecipes);
}
