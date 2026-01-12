<?php

include("config.php");

if (isset($_GET['id'])) {
    $proID = $_GET['id'];

    // Delete product from products table
    $query = "DELETE FROM products WHERE proID = $proID";
    if (mysqli_query($conn, $query)) {
        echo "Product deleted successfully.";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>
<a href="manage_products.php">Back to Products</a>
