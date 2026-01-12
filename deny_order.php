<?php

include("config.php");

if (isset($_GET['id'])) {
    $orderID = $_GET['id'];

    // Update order status to "Denied"
    $query = "UPDATE orders SET status = 'Denied' WHERE orderID = $orderID";
    if (mysqli_query($conn, $query)) {
        echo "Order denied successfully.";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>
<a href="manage_orders.php">Back to Orders</a>
