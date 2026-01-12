<?php
// Include database connection
include("config.php");

if (isset($_GET['id'])) {
    $orderID = $_GET['id'];

    // Update order status to "Accepted" using prepared statement to prevent SQL injection
    $query = "UPDATE orders SET status = 'Accepted' WHERE orderID = ?";
    if ($stmt = mysqli_prepare($conn, $query)) {
        // Bind the parameter
        mysqli_stmt_bind_param($stmt, "i", $orderID);

        // Execute the statement
        if (mysqli_stmt_execute($stmt)) {
            echo "Order accepted successfully";
        } else {
            echo "Error: " . mysqli_error($conn);
        }

        // Close the statement
        mysqli_stmt_close($stmt);
    } else {
        echo "Error preparing the query: " . mysqli_error($conn);
    }
}
?>

<!-- Back to Orders Button -->
<a href="manage_orders.php" class="btn">Back to Orders</a>

<!-- CSS for Button -->
<style>
/* Add this CSS to your style sheet */
.btn {
    display: inline-block;
    padding: 10px 20px;
    background-color: #4CAF50; /* Green background */
    color: white;
    text-align: center;
    text-decoration: none; /* Remove the underline */
    border-radius: 5px;
    font-size: 16px;
    transition: background-color 0.3s ease;
}

.btn:hover {
    background-color: #45a049; /* Darker green on hover */
}
</style>
