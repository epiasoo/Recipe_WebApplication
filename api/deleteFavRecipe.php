<?php
session_start();
if (isset($_POST['recipeId'])) {
    $recipeId = $_POST['recipeId'];
    $user_id = $_SESSION['user_id'];
    require_once 'dbinfo.php';

    $stmt = $conn->prepare("DELETE FROM favourite_recipe WHERE recipe_id = ? AND user_id = ?");
    $stmt->bind_param("ii", $recipeId, $user_id);

    if ($stmt->execute()) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to delete recipe']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Recipe ID not provided']);
}
