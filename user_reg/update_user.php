<?php
include('db.php');

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    $sql = "SELECT * FROM users WHERE id = $id";
    $result = $conn->query($sql);
    $user = $result->fetch_assoc();
    
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $username = $_POST['username'];
        $password = $_POST['password'];
        $dateOfBirth = $_POST['dateOfBirth'];
        $bio = $_POST['bio'];
        $photo = $_FILES['photo']['name'];
        
        $target_dir = "uploads/";
        $target_file = $target_dir . basename($_FILES["photo"]["name"]);
        move_uploaded_file($_FILES["photo"]["tmp_name"], $target_file);

        $sql = "UPDATE users SET username='$username', password='$password', dateOfBirth='$dateOfBirth', bio='$bio', photo='$photo' WHERE id=$id";

        if ($conn->query($sql) === TRUE) {
            echo "Record updated successfully!";
        } else {
            echo "Error: " . $sql . "<br>" . $conn->error;
        }
    }
} else {
    echo "User not found!";
}

$conn->close();
?>

<form action="update_user.php?id=<?php echo $user['id']; ?>" method="POST" enctype="multipart/form-data">
    <label for="username">Username:</label>
    <input type="text" name="username" value="<?php echo $user['username']; ?>" required><br><br>

    <label for="password">Password:</label>
    <input type="password" name="password" value="<?php echo $user['password']; ?>" required><br><br>

    <label for="dateOfBirth">Date of Birth:</label>
    <input type="date" name="dateOfBirth" value="<?php echo $user['dateOfBirth']; ?>" required><br><br>

    <label for="bio">Bio:</label>
    <textarea name="bio" required><?php echo $user['bio']; ?></textarea><br><br>

    <label for="photo">Upload Photo:</label>
    <input type="file" name="photo"><br><br>

    <button type="submit">Update</button>
</form>
