if ($_SERVER['REQUEST_METHOD'] == 'GET' && isset($_GET['action']) && $_GET['action'] == 'delete_payment' && isset($_GET['id'])) {
    $payment_id = $_GET['id'];

    $query = "DELETE FROM payments WHERE id = $payment_id";
    if (mysqli_query($conn, $query)) {
        echo 'Payment deleted successfully!';
    } else {
        echo 'Error: ' . mysqli_error($conn);
    }
}
