<?php
// Database connection
$host = 'localhost';
$db = 'kittycorner';
$user = 'root';  // Your database username
$pass = '';      // Your database password

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get user input
    $name = $_POST['name'];            // User's name
    $email = $_POST['email'];          // User's email
    $password = $_POST['password'];    // User's password
    $confirm_password = $_POST['confirm_password']; // Confirm password
    $place = $_POST['place'];          // User's place (address)
    $mobile = $_POST['mobile'];        // User's mobile number

    // Validate password and confirm password match
    if ($password !== $confirm_password) {
        echo "Passwords do not match!";
        exit();
    }

    // Check if user already exists based on email or name
    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ? OR name = ?");
    $stmt->bind_param("ss", $email, $name);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        echo "Email or Username already taken!";
    } else {
        
        // Insert new user into database
        $stmt = $conn->prepare("INSERT INTO users (name, email, password, place, mobile) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $name, $email, $password, $place, $mobile);
        
        if ($stmt->execute()) {
            echo "Sign up successful!";
	    header("Location: user_index.php");
        } else {
            echo "Error: " . $stmt->error;
        }
    }

    $stmt->close();
}

$conn->close();
?>
