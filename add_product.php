<?php

include("config.php");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $proname = $_POST['proname'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];
    $image = $_POST['image'];

    $query = "INSERT INTO products (proname, description, price, stock, image) VALUES ('$proname', '$description', '$price', '$stock', '$image')";
    if (mysqli_query($conn, $query)) {
        echo "Product added successfully.";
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
    <title>Add Product</title>
</head>
<body>
    <h1>Add New Product</h1>
    <form method="POST">
        <label for="proname">Product Name:</label>
        <input type="text" name="proname" required><br>

        <label for="description">Description:</label>
        <textarea name="description" required></textarea><br>

        <label for="price">Price:</label>
        <input type="number" name="price" step="0.01" required><br>

        <label for="stock">Stock:</label>
        <input type="number" name="stock" required><br>

        <label for="image">Image URL:</label>
        <input type="text" name="image" required><br>

        <button type="submit">Add Product</button>
    </form>
</body>
</html>
