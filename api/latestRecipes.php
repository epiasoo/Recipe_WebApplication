<?php
require_once 'dbinfo.php';

header('Content-Type: application/json');

$query = "SELECT * FROM recipe_info ORDER BY recipe_id DESC LIMIT 9";
$result = $conn->query($query);

if ($result && $result->num_rows > 0) {
    $all_rows = $result->fetch_all(MYSQLI_ASSOC);
    echo json_encode($all_rows, JSON_UNESCAPED_UNICODE);
} else {
    echo json_encode([]);
}

$conn->close();
