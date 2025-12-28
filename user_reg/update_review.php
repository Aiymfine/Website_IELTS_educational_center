<?php
include('db.php');

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $query = "SELECT * FROM user_reviews WHERE id = $id";
    $result = mysqli_query($conn, $query);
    $review = mysqli_fetch_assoc($result);
} else {
    echo "Review not found.";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['review']) && isset($_POST['rating'])) {
    $review_text = mysqli_real_escape_string($conn, $_POST['review']);
    $rating = $_POST['rating'];

    $update_query = "UPDATE user_reviews SET review = '$review_text', rating = $rating WHERE id = $id";
    if (mysqli_query($conn, $update_query)) {
        echo "Review updated successfully!";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>
