<?php
include('db.php'); 

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $dateOfBirth = $_POST['dateOfBirth'];
    $bio = $_POST['bio'];

    $photo = '';
    if (isset($_FILES['photo'])) {
        $photo = 'uploads/' . $_FILES['photo']['name'];
        move_uploaded_file($_FILES['photo']['tmp_name'], $photo);
    }

    $query = "INSERT INTO users (username, password, dateOfBirth, bio, photo) 
              VALUES ('$username', '$password', '$dateOfBirth', '$bio', '$photo')";
    
    if (mysqli_query($conn, $query)) {
        echo "New record created successfully!";
    } else {
        echo "Error: " . $query . "<br>" . mysqli_error($conn);
    }
}

?>
