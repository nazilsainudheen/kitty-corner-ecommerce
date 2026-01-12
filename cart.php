<?php
// Database connection
$servername = "localhost";
$username = "root"; // Update with your DB username
$password = ""; // Update with your DB password
$dbname = "kittycorner"; // Update with your DB name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get user email from session or other means (for example, login session)
session_start();
$email = isset($_SESSION['email']) ? $_SESSION['email'] : ''; // Update with the logged-in user's email

// Remove item from cart if 'remove' is set in the URL
if (isset($_GET['remove'])) {
    $remove_id = $_GET['remove']; // Get the product ID to remove
    $sql_remove = "DELETE FROM cart WHERE proID = $remove_id AND email = '$email'";
    $conn->query($sql_remove);
    header("Location: cart.php"); // Redirect to the cart page to update the cart
    exit();
}

// Remove all items from the cart when the checkout button is clicked
if (isset($_POST['checkout'])) {
    // Remove all items for the logged-in user from the cart
    $sql_remove_all = "DELETE FROM cart WHERE email = '$email'";
    $conn->query($sql_remove_all);

    // Redirect to the payment page or order confirmation page
    header("Location: payment.html"); // Redirect to payment page
    exit();
}

// Fetch products from the cart for the current user
$sql = "SELECT c.quantity, p.proID, p.proname, p.price, p.image 
        FROM cart c 
        JOIN products p ON c.proID = p.proID 
        WHERE c.email = '$email'";

$result = $conn->query($sql);

// Calculate the total price
$total_price = 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KITTY CORNER - Cart</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f9f9f9;
            color: #333;
        }
        .container {
            width: 80%;
            margin: 0 auto;
            padding: 20px;
        }
        .cart-header {
            text-align: center;
            padding: 20px;
            font-size: 2em;
            background-color: rgba(255, 255, 255, 0.8);
            border-radius: 10px;
        }
        .cart-items {
            margin-top: 30px;
            background-color: rgba(255, 255, 255, 0.8);
            padding: 20px;
            border-radius: 10px;
        }
        .cart-items table {
            width: 100%;
            border-collapse: collapse;
        }
        .cart-items th, .cart-items td {
            padding: 10px;
            text-align: left;
        }
        .cart-items th {
            background-color: #f1f1f1;
        }
        .cart-items td {
            background-color: #fafafa;
        }
        .total {
            margin-top: 20px;
            font-size: 1.2em;
            text-align: right;
        }
        .checkout-btn {
            display: block;
            width: 200px;
            margin: 30px auto;
            padding: 15px;
            background-color: #ff6600;
            color: white;
            text-align: center;
            font-size: 1.2em;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        .checkout-btn:hover {
            background-color: #e65c00;
        }
        .cancel-btn {
            background-color: #ff0000;
            color: white;
            padding: 5px 10px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        .cancel-btn:hover {
            background-color: #e60000;
        }
    </style>
</head>
<body>

<div class="container">
    <!-- Cart Header -->
    <div class="cart-header">
        <h1>Your Cart</h1>
    </div>

    <!-- Cart Items -->
    <div class="cart-items">
        <table>
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Total</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if ($result->num_rows > 0) {
                    while($row = $result->fetch_assoc()) {
                        $product_name = $row['proname'];
                        $product_price = $row['price'];
                        $quantity = $row['quantity'];
                        $product_total = $product_price * $quantity;
                        $total_price += $product_total;
                        $product_image = $row['image'];
                        $product_id = $row['proID'];

                        echo "<tr>";
                        echo "<td><img src='images/$product_image' alt='$product_name' style='width:50px; height:auto;'> $product_name</td>";
                        echo "<td>$" . number_format($product_price, 2) . "</td>";
                        echo "<td>$quantity</td>";
                        echo "<td>$" . number_format($product_total, 2) . "</td>";
                        echo "<td><a href='?remove=$product_id' class='cancel-btn'>Cancel</a></td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='5'>Your cart is empty.</td></tr>";
                }
                ?>
            </tbody>
        </table>

        <div class="total">
            <strong>Total: $<?php echo number_format($total_price, 2); ?></strong>
        </div>
    </div>

    <!-- Checkout Button -->
    <form method="POST">
        <button type="submit" name="checkout" class="checkout-btn">CHECKOUT</button>
    </form>
</div>

</body>
</html>

<?php
// Close connection
$conn->close();
?>
