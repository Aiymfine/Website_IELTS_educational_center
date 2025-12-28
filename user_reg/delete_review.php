<?php
include('db.php');

if (isset($_GET['id'])) {
    $review_id = $_GET['id'];
    $query = "DELETE FROM user_reviews WHERE id = $review_id";

    if (mysqli_query($conn, $query)) {
        echo 'Review deleted successfully!';
    } else {
        echo 'Error: ' . mysqli_error($conn);
    }
}

mysqli_close($conn);
?>
