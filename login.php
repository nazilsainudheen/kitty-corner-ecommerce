<?php
// Start the session
session_start();

// Database connection
$host = 'localhost';
$db = 'kittycorner';
$user = 'root';  // Your database username
$pass = '';      // Your database password

$conn = new mysqli($host, $user, $pass, $db);

// Check for connection error
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}



// Check if the form is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get user input from POST data
    $email = $_POST['email'];   // User email
    $password = $_POST['password']; // User password

    // Prepare SQL statement to fetch user by email
    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        // User found
        $user = $result->fetch_assoc();
        $stmt->close();  // Close the statement

        // Check if password matches (NOTE: use password_hash and password_verify in production)
        if ($password == $user['password']) {
            // Set session variables for the user
            $_SESSION['user_email'] = $email;
            $_SESSION['user_name'] = $user['name']; // Store name (or other user details)

            // Check user role and redirect accordingly
            if ($user['role'] == 'admin') {
                // Redirect to admin dashboard if user is an admin
                header("Location: admin_dashboard.php");
                exit();
            } else {
                // Redirect to user dashboard if user is a regular user
                header("Location: user_index.php");
                exit();
            }
        } else {
            // Incorrect password
            echo "Invalid password!";
        }
    } else {
        // User not found
        echo "User not found!";
    }


	



    // Close the connection
    $conn->close();
}
?>
