<?php
include('db.php');

$sql = "SELECT * FROM users";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr>
                <td>" . $row['username'] . "</td>
                <td>" . $row['dateOfBirth'] . "</td>
                <td><button>Edit</button> <button>Delete</button></td>
              </tr>";
    }
} else {
    echo "<tr><td colspan='3'>No users found</td></tr>";
}
?>
