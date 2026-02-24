<?php

session_start();


require_once 'dbinfo.php';

if (isset($_POST["rating_data"]) && isset($_POST["recipe_id"])) {

    $user_id = $_SESSION['user_id'];
    $recipe_id = $_POST["recipe_id"];
    $user_rating = $_POST["rating_data"];

    $check_query = "SELECT * FROM review_info WHERE user_id = ? AND recipe_id = ?";
    $check_statement = $conn->prepare($check_query);
    $check_statement->bind_param('ii', $user_id, $recipe_id);
    $check_statement->execute();
    $existing_review = $check_statement->get_result()->fetch_assoc();

    if ($existing_review) {
        $update_query = "UPDATE review_info SET user_rating = ? WHERE user_id = ? AND recipe_id = ?";
        $update_statement = $conn->prepare($update_query);
        $update_statement->bind_param('iii', $user_rating, $user_id, $recipe_id);

        if ($update_statement->execute()) {
            echo "Your Review & Rating Successfully Updated";
        } else {
            echo "Error updating review: " . $conn->error;
        }
    } else {
        $insert_query = "INSERT INTO review_info (user_id, recipe_id, user_rating) VALUES (?, ?, ?)";
        $insert_statement = $conn->prepare($insert_query);
        $insert_statement->bind_param('iii', $user_id, $recipe_id, $user_rating);

        if ($insert_statement->execute()) {
            echo "Your Review & Rating Successfully Submitted";
        } else {
            echo "Error inserting review: " . $conn->error;
        }
    }
}


if (isset($_POST["action"]) && $_POST["action"] === 'load_data' && isset($_POST["recipe_id"])) {
    $recipe_id = $_POST["recipe_id"];
    $average_rating = 0;
    $total_review = 0;
    $five_star_review = 0;
    $four_star_review = 0;
    $three_star_review = 0;
    $two_star_review = 0;
    $one_star_review = 0;
    $total_user_rating = 0;

    if (isset($_SESSION['user_id'])) {
        $user_id = $_SESSION['user_id'];
        $user_rating_query = "SELECT user_rating FROM review_info WHERE user_id = ? AND recipe_id = ?";
        $user_rating_statement = $conn->prepare($user_rating_query);
        $user_rating_statement->bind_param('ii', $user_id, $recipe_id);
        $user_rating_statement->execute();
        $user_rating_result = $user_rating_statement->get_result();

        if ($user_rating_result->num_rows > 0) {
            $user_rating_row = $user_rating_result->fetch_assoc();
            $user_rating = $user_rating_row['user_rating'];
        }
    } else {
        $user_rating = null;
    }


    $query = "SELECT * FROM review_info WHERE recipe_id = ?";
    $statement = $conn->prepare($query);
    $statement->bind_param('i', $recipe_id);
    $statement->execute();
    $result = $statement->get_result();


    if ($result) {

        while ($row = $result->fetch_assoc()) {


            if ($row["user_rating"] == '5') {
                $five_star_review++;
            } elseif ($row["user_rating"] == '4') {
                $four_star_review++;
            } elseif ($row["user_rating"] == '3') {
                $three_star_review++;
            } elseif ($row["user_rating"] == '2') {
                $two_star_review++;
            } elseif ($row["user_rating"] == '1') {
                $one_star_review++;
            }

            $total_review++;
            $total_user_rating += $row["user_rating"];
        }

        $average_rating = $total_review > 0 ? number_format($total_user_rating / $total_review, 1) : 0;

        $output = [
            'average_rating' => $average_rating,
            'total_review' => $total_review,
            'five_star_review' => $five_star_review,
            'four_star_review' => $four_star_review,
            'three_star_review' => $three_star_review,
            'two_star_review' => $two_star_review,
            'one_star_review' => $one_star_review,
            'user_rating' => isset($user_rating) ? $user_rating : null
        ];

        $updateQuery = "UPDATE recipe_info SET overall_rating = ? WHERE recipe_id = ?";
        $updateStatement = $conn->prepare($updateQuery);
        $updateStatement->bind_param('di', $average_rating, $recipe_id);

        if ($updateStatement->execute()) {
            $output['update_status'] = "Overall Rating Updated Successfully";
        } else {
            $output['update_status'] = "Error updating overall rating: " . $conn->error;
        }
        $output['recipe_id'] = $_POST["recipe_id"];
        echo json_encode($output);
    } else {
        echo "No results found";
    }
}
