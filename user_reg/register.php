<?php
include('db.php');  

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    $confirmPassword = mysqli_real_escape_string($conn, $_POST['confirmPassword']);
    $dob = mysqli_real_escape_string($conn, $_POST['dob']);
    $bio = mysqli_real_escape_string($conn, $_POST['bio']);
    
    $fileDestination = '';
    if (isset($_FILES['photo'])) {
        $fileName = $_FILES['photo']['name'];
        $fileTmpName = $_FILES['photo']['tmp_name'];
        $fileDestination = 'uploads/' . $fileName;
        move_uploaded_file($fileTmpName, $fileDestination); }

    if ($password !== $confirmPassword) {
        echo 'Passwords do not match!';
        exit;
    }

    $hashedPassword = password_hash($password, PASSWORD_DEFAULT); 
    $query = "INSERT INTO users (username, password, dateOfBirth, bio, photo) VALUES ('$username', '$hashedPassword', '$dob', '$bio', '$fileDestination')";

    if (mysqli_query($conn, $query)) {
        echo 'User registered successfully!';
    } else {
        echo 'Error: ' . mysqli_error($conn);
    }
}
?>
