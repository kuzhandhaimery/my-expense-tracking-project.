<?php
session_start();
include("db.php");

$email = $_SESSION['email'];
$new_password = $_POST['new_password'];

$query = "UPDATE users SET password='$new_password' WHERE email='$email'";
mysqli_query($conn, $query);

header("Location: settings.php");
?>
