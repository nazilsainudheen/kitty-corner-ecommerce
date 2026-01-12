<?php

include("config.php");

if (isset($_GET['id'])) {
    $userID = $_GET['id'];

    // Delete user from users table
    $query = "DELETE FROM users WHERE userID = $userID";
    if (mysqli_query($conn, $query)) {
        echo "User deleted successfully.";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>
<a href="manage_users.php">Back to Users</a>
