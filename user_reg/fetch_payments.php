<?php
include('db.php');

$query = "SELECT p.id, u.username, p.amount, p.payment_date
          FROM payments p
          JOIN users u ON p.user_id = u.id";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr>
                <td>" . $row['username'] . "</td>
                <td>" . $row['amount'] . "</td>
                <td>" . $row['payment_date'] . "</td>
                <td>
                    <a href='update_payment.php?id=" . $row['id'] . "'>Update</a> |
                    <a href='delete_payment.php?id=" . $row['id'] . "' onclick='return confirm(\"Are you sure?\")'>Delete</a>
                </td>
            </tr>";
    }
} else {
    echo "<tr><td colspan='4'>No payments found</td></tr>";
}

mysqli_close($conn);
?>
