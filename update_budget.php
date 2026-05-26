<?php
session_start();
include("db.php");

$email = $_SESSION['email'];
$budget = $_POST['budget'];

$query = "UPDATE users SET monthly_budget='$budget' WHERE email='$email'";
mysqli_query($conn, $query);

header("Location: settings.php");
?>
