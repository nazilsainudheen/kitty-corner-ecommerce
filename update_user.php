<?php
session_start();
include 'config.php';

if (!isset($_SESSION['username'])) {
    header('Location: login.html');
    exit;
}

$name = $_SESSION['username'];

$name = $_POST['name'];
$password = $_POST['password'];
$place = $_POST['place'];
$mobile = $_POST['mobile'];

$query = "UPDATE users SET name = '$name', password = '$password', place = '$place', mobile = '$mobile' WHERE username = '$name'";

if (mysqli_query($conn, $query)) {
    header('Location: user_info.php');
    exit;
} else {
    echo "Error updating user info: " . mysqli_error($conn);
}
?>

