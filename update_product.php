<?php
// Include database connection
include("config.php");

// Check if 'id' is set in the URL (via query parameter)
if (isset($_GET['id'])) {
    $proID = $_GET['id'];

    // Fetch the product details based on the product ID
    $query = "SELECT * FROM products WHERE proID = '$proID'";
    $result = mysqli_query($conn, $query);

    // If the product is found, fetch the data
    if ($product = mysqli_fetch_assoc($result)) {
        // Initialize variables with product details
        $proname = $product['proname'];
        $description = $product['description'];
        $price = $product['price'];
        $stock = $product['stock'];
    } else {
        echo "Product not found!";
        exit();
    }
} else {
    echo "No product ID provided!";
    exit();
}

// Check if the form is submitted to update the product
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Collect the updated product data from the form
    $proname = $_POST['proname'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];

    // Update the product in the database
    $updateQuery = "UPDATE products SET proname='$proname', description='$description', price='$price', stock='$stock' WHERE proID='$proID'";
    if (mysqli_query($conn, $updateQuery)) {
        echo "Product updated successfully!";
        // Optionally, redirect back to the product list page
        header("Location: manage_products.php");
        exit();
    } else {
        echo "Error updating product: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Product</title>
</head>
<body>
    <h1>Update Product</h1>
    
    <form action="update_product.php?id=<?php echo $proID; ?>" method="POST">
        <label for="proname">Product Name:</label><br>
        <input type="text" id="proname" name="proname" value="<?php echo $proname; ?>" required><br><br>

        <label for="description">Description:</label><br>
        <textarea id="description" name="description" required><?php echo $description; ?></textarea><br><br>

        <label for="price">Price:</label><br>
        <input type="number" id="price" name="price" value="<?php echo $price; ?>" step="0.01" required><br><br>

        <label for="stock">Stock:</label><br>
        <input type="number" id="stock" name="stock" value="<?php echo $stock; ?>" required><br><br>

        <input type="submit" value="Update Product">
    </form>
    
    <br>
    <a href="manage_products.php">Back to Product List</a>
</body>
</html>
