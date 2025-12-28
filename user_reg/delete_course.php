<?php
include('db.php');

if (isset($_GET['id'])) {
    $course_id = $_GET['id'];

    $query = "DELETE FROM courses WHERE id = $course_id";
    if (mysqli_query($conn, $query)) {
        echo 'Course deleted successfully!';
    } else {
        echo 'Error: ' . mysqli_error($conn);
    }
}

mysqli_close($conn);
?>
