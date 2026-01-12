<?php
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

session_start();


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

// Add product to cart logic
if (isset($_GET['proID']) && isset($_POST['quantity'])) {
    $product_id = $_GET['proID'];
    $quantity = $_POST['quantity'];

    // Check if the product already exists in the cart for the user
    $check_cart_sql = "SELECT * FROM cart WHERE proID = $product_id AND email = '$user_email'";
    $check_result = $conn->query($check_cart_sql);

    if ($check_result->num_rows > 0) {
        // If product is already in cart, update the quantity
        $update_sql = "UPDATE cart SET quantity = quantity + $quantity WHERE proID = $product_id AND email = '$user_email'";
        $conn->query($update_sql);
    } else {
        // If product is not in cart, insert it
        $insert_sql = "INSERT INTO cart (proID, email, quantity) VALUES ($product_id, '$user_email', $quantity)";
        $conn->query($insert_sql);
    }

    // Set a session variable to trigger the popup
    $_SESSION['cart_success'] = "Product successfully added to the cart!";

    // Redirect to the same page to show the popup
    header("Location: user_products.php");
    exit();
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
    <link rel="stylesheet" href="css/user_products.css"> <!-- Link to your CSS file -->
    <link rel="stylesheet" href="css/search.css">
    <link rel="stylesheet" href="css/userinfo_cart.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

    <style>
        /* Popup Styles */
        .popup {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            justify-content: center;
            align-items: center;
            z-index: 9999;
        }
        .popup-content {
            background-color: white;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
        }
        .popup button {
            background-color: #4CAF50;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        .popup button:hover {
            background-color: #45a049;
        }
    </style>
</head>
<body>
    <!-- Header Section -->
    <header>
        <h1>Welcome to KITTY CORNER</h1>
        <nav>
            <a href="user_index.php">Home</a> | <a href="user_about.php">About Us</a>  
        </nav>
    </header>

    <form method="POST" action="">
        <input type="text" name="search" placeholder="Search for products..." required>
        <button type="submit">Search</button>
    </form>

    <!-- Display User Info and Cart Icons placed in the rightmost corner -->
    <div class="header-icons">
        <a href="user_info.php"><img src="images/assets/userinfo.jpg" alt="User Info" class="icon" id="userInfoIcon"></a>
        <a href="cart.php"><img src="images/assets/cart.jpg" alt="Cart" class="icon" id="cartIcon"></a>
    </div>

    <!-- Display User's Name if logged in -->
    <div class="user-info">
        <?php if (!empty($name)): ?>
            <p>Welcome, <?php echo htmlspecialchars($name); ?>!</p>
        <?php endif; ?>
    </div>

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

                    <!-- Button to add product to cart -->
                    <form action="user_products.php?proID=<?php echo $row['proID']; ?>" method="POST">
                        <input type="number" name="quantity" min="1" value="1" required>
                        <button type="submit" class="buy-btn">Add to Cart</button>
                    </form>
                </div>
            <?php 
                }
            } else {
                echo "<p>No products found.</p>";
            }
            ?>
        </div>
    </section>

    <!-- Success Popup Message -->
    <?php if (isset($_SESSION['cart_success'])): ?>
    <div class="popup" id="cartSuccessPopup">
        <div class="popup-content">
            <p><?php echo $_SESSION['cart_success']; ?></p>
            <button onclick="closePopup()">Close</button>
        </div>
    </div>

    <script>
        // Show the success popup
        document.getElementById('cartSuccessPopup').style.display = 'flex';

        // Close the popup
        function closePopup() {
            document.getElementById('cartSuccessPopup').style.display = 'none';
            // Remove the session variable after closing the popup
            <?php unset($_SESSION['cart_success']); ?>
        }
    </script>
    <?php endif; ?>

</body>
</html>    

<?php
// Close the database connection
$conn->close();
?>
