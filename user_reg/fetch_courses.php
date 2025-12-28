<?php
include('db.php');

$query = "SELECT id, course_name, category, description FROM courses";
$result = mysqli_query($conn, $query);
$courses = [];

if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $courses[] = $row;
    }
}

echo json_encode($courses); 
?>
