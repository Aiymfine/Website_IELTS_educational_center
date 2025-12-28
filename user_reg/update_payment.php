<?php
include('db.php');

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $query = "SELECT * FROM payments WHERE id = $id";
    $result = mysqli_query($conn, $query);
    $payment = mysqli_fetch_assoc($result);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $amount = $_POST['amount'];
    $payment_date = $_POST['payment_date'];

    $update_query = "UPDATE payments SET amount = '$amount', payment_date = '$payment_date' WHERE id = $id";
    
    if (mysqli_query($conn, $update_query)) {
        echo "Payment updated successfully!";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Payment</title>
</head>
<body>
    <h1>Update Payment</h1>
    <form method="POST">
        <label for="amount">Amount:</label>
        <input type="number" name="amount" value="<?php echo $payment['amount']; ?>" required>
        <br>

        <label for="payment_date">Payment Date:</label>
        <input type="datetime-local" name="payment_date" value="<?php echo $payment['payment_date']; ?>" required>
        <br>

        <button type="submit">Update Payment</button>
    </form>
</body>
</html>
