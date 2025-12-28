<?php
include('db.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['course_name'])) {
    $course_name = mysqli_real_escape_string($conn, $_POST['course_name']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $course_id = $_POST['course_id'];

    $query = "UPDATE courses SET course_name = '$course_name', category = '$category', description = '$description' WHERE id = $course_id";
    if (mysqli_query($conn, $query)) {
        echo 'Course updated successfully!';
    } else {
        echo 'Error: ' . mysqli_error($conn);
    }
}

mysqli_close($conn);
?>
