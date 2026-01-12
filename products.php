<?php
// Start session to check if the user is logged in
session_start();

// Database connection (replace with your own connection details)
$servername = "localhost"; // Your DB server
$username = "root"; // Your DB username
$password = ""; // Your DB password
$dbname = "kittycorner"; // Your DB name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if the search form is submitted
if (isset($_POST['search'])) {
    $search_query = $_POST['search'];

    // SQL to search products by name or description
    $sql = "SELECT * FROM products WHERE proname LIKE '%$search_query%' OR description LIKE '%$search_query%'";
    $result = $conn->query($sql);
    
    if ($result->num_rows > 0) {
        // Display products that match the search query
        while ($row = $result->fetch_assoc()) {
            echo "<div class='product'>";
            echo "<h3>" . $row['proname'] . "</h3>";
            echo "<p>" . $row['description'] . "</p>";
            echo "<p>Price: $" . $row['price'] . "</p>";
            echo "</div>";
        }
    } else {
        echo "<p>No products found matching your search.</p>";
    }
}

// Fetch products from the database
$sql = "SELECT * FROM products";
$result = $conn->query($sql);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product List</title>
    <link rel="stylesheet" href="css/products.css"> <!-- Link to your CSS file -->
    <link rel="stylesheet" href="css/search.css">
    <link rel="stylesheet" href="css/StyleForLoginLink.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <!-- Header Section -->
    <header>
        <h1>Welcome to KITTY CORNER</h1>
        <nav>
            <a href="index.php">Home</a> | <a href="about.php">About Us</a>  
        </nav>
    </header>

    <form method="POST" action="">
        <input type="text" name="search" placeholder="Search for products..." required>
        <button type="submit">Search</button>
    </form>

    <!-- Product Listings Section -->
    <section class="product-section">
        <h2>Our Products</h2>
        <div class="product-list">
            <?php 
            // Check if products exist and display them
            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
            ?>
                <div class="product">
                    <img src="images/<?php echo $row['image']; ?>" alt="<?php echo $row['proname']; ?>" class="product-img">
                    <h3><?php echo $row['proname']; ?></h3>
                    <p><?php echo $row['description']; ?></p>
                    <p>Price: $<?php echo $row['price']; ?></p>

                    <!-- Button to add product to cart, check if user is logged in -->
                    <?php
                    if (isset($_SESSION['user_id'])) {
                        // User is logged in, allow adding to cart
                    ?>
                        <form action="products.php?proID=<?php echo $row['proID']; ?>" method="POST">
                            <input type="number" name="quantity" min="1" value="1" required>
                            <button type="submit" class="buy-btn">Add to Cart</button>
                        </form>
                    <?php
                    } else {
                        // User is not logged in, redirect to login page
                        echo "<p><a href='login.html'>Login to Buy</a></p>";
                    }
                    ?>
                </div>
            <?php 
                }
            } else {
                echo "<p>No products found.</p>";
            }
            ?>
        </div>
    </section>
</body>
</html>

<?php
// Close the database connection
$conn->close();
?>
