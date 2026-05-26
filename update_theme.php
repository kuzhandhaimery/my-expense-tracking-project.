<?php
session_start();
include "db.php";

$user_id = $_SESSION['user_id'];
$theme = $_POST['theme'];

mysqli_query($conn, "UPDATE users SET theme='$theme' WHERE id='$user_id'");

header("Location: settings.php");
?>