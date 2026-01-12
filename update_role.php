<?php


include("config.php");

if (isset($_GET['id'])) {
    $userID = $_GET['id'];

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $role = $_POST['role'];
        // Update user role
        $query = "UPDATE users SET role = '$role' WHERE userID = $userID";
        if (mysqli_query($conn, $query)) {
            echo "Role updated successfully.";
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    }

    // Fetch current user data
    $query = "SELECT * FROM users WHERE userID = $userID";
    $result = mysqli_query($conn, $query);
    $user = mysqli_fetch_assoc($result);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update User Role</title>
</head>
<body>
    <h1>Update Role for <?php echo $user['name']; ?></h1>
    <form method="POST">
        <label for="role">Role:</label>
        <select name="role" id="role">
            <option value="user" <?php echo $user['role'] == 'user' ? 'selected' : ''; ?>>User</option>
            <option value="admin" <?php echo $user['role'] == 'admin' ? 'selected' : ''; ?>>Admin</option>
        </select>
        <button type="submit">Update</button>
    </form>
    <a href="manage_users.php">Back to Users</a>
</body>
</html>
