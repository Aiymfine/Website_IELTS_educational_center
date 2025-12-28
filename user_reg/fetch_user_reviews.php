<?php
include('db.php');

$query = "SELECT ur.id, u.username, c.course_name, ur.review, ur.rating
          FROM user_reviews ur
          JOIN users u ON ur.user_id = u.id
          JOIN courses c ON ur.course_id = c.id";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr>
                <td>" . $row['username'] . "</td>
                <td>" . $row['course_name'] . "</td>
                <td>" . $row['review'] . "</td>
                <td>" . $row['rating'] . "</td>
                <td>
                    <a href='update_review.php?id=" . $row['id'] . "'>Update</a> |
                    <a href='delete_review.php?id=" . $row['id'] . "' onclick='return confirm(\"Are you sure?\")'>Delete</a>
                </td>
            </tr>";
    }
} else {
    echo "<tr><td colspan='5'>No reviews found</td></tr>";
}

mysqli_close($conn);
?>
