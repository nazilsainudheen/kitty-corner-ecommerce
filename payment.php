<?php
session_start();

// Check if the user is logged in
if (!isset($_SESSION['user_email'])) {
    die("Please login first.");
}

// Get POST data
$proID = isset($_POST['proID']) ? $_POST['proID'] : null;
$quantity = isset($_POST['quantity']) ? $_POST['quantity'] : null;
$email = isset($_SESSION['user_email']) ? $_SESSION['user_email'] : null;
$address = isset($_POST['address']) ? $_POST['address'] : null;
$phone = isset($_POST['phone']) ? $_POST['phone'] : null;
$payment_method = isset($_POST['payment_method']) ? $_POST['payment_method'] : null;
$acno = isset($_POST['acno']) ? $_POST['acno'] : null;
$amount = isset($_POST['amount']) ? $_POST['amount'] : null;

// Check for missing fields
if (!$proID || !$quantity || !$email || !$address || !$phone || !$payment_method || !$acno || !$amount) {
    die("Some required fields are missing.");
}

// Debug: Check the variables
var_dump($proID, $quantity, $email, $address, $phone, $payment_method, $acno, $amount);

// Database connection
$conn = new mysqli("localhost", "root", "", "kittycorner");

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get user ID from email
$sql_user_id = "SELECT userID FROM users WHERE email = ?";
$stmt_user = $conn->prepare($sql_user_id);
$stmt_user->bind_param("s", $email);
$stmt_user->execute();
$result_user = $stmt_user->get_result();

if ($result_user->num_rows > 0) {
    $row = $result_user->fetch_assoc();
    $cid = $row['userID']; // Set the customer ID (userID from the users table)
} else {
    die("User not found.");
}

// Start transaction to ensure both operations succeed or fail together
$conn->begin_transaction();

try {
    // Insert order into the orders table (with correct columns)
    $order_date = date('Y-m-d H:i:s'); // Store the current date and time in a variable
    $status = 'Completed'; // Set order status to 'Completed'

    // Insert email into orders table (optional step)
    $sql_order = "INSERT INTO orders (proID, quantity, cid, email, address, phone, order_date, payment_type, status) 
                  VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt_order = $conn->prepare($sql_order);
    $stmt_order->bind_param("iiissssss", $proID, $quantity, $cid, $email, $address, $phone, $order_date, $payment_method, $status);
    if (!$stmt_order->execute()) {
        throw new Exception("Error placing order: " . $stmt_order->error);
    }

    // Insert payment details into the payment table (with correct columns)
    $payment_status = 'Completed'; // Set payment status to 'Completed'
    $payment_date = date('Y-m-d H:i:s'); // Current timestamp

    // Corrected query to use 'cid' (customer ID)
    $sql_payment = "INSERT INTO payment (cid, amount, payment_method, acno, payment_status, payment_date) 
                    VALUES (?, ?, ?, ?, ?, ?)";
    $stmt_payment = $conn->prepare($sql_payment);
    $stmt_payment->bind_param("idssss", $cid, $amount, $payment_method, $acno, $payment_status, $payment_date);
    if (!$stmt_payment->execute()) {
        throw new Exception("Error processing payment: " . $stmt_payment->error);
    }

    // Commit the transaction
    $conn->commit();

    // Redirect to order confirmation page
    echo "Order placed successfully!";
    header("Location: orderPlaced.html");
    exit;

} catch (Exception $e) {
    // Rollback the transaction in case of error
    $conn->rollback();
    echo "Error: " . $e->getMessage();
}

// Close the connection
$conn->close();
?>
