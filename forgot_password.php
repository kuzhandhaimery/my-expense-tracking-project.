<?php
include "db.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = $_POST["email"];
    $new_password = $_POST["new_password"];
    $confirm = $_POST["confirm_password"];

    if ($new_password != $confirm) {
        $message = "Passwords do not match!";
    } else {

        $password_hash = password_hash($new_password, PASSWORD_DEFAULT);

        $result = $conn->query("SELECT * FROM users WHERE email='$email'");

        if ($result->num_rows > 0) {

            $conn->query("UPDATE users SET password='$password_hash' WHERE email='$email'");
            $message = "Password Updated Successfully!";
        } else {
            $message = "Email not found!";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Forgot Password</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="center-box">
    <h2>Reset Password</h2>

    <form method="post">
        <input type="email" name="email" placeholder="Enter your registered Email" required>
        <input type="password" name="new_password" placeholder="New Password" required>
        <input type="password" name="confirm_password" placeholder="Confirm Password" required>
        <button type="submit">Reset Password</button>
    </form>

    <p><?php echo $message; ?></p>

    <a href="login.php">Back to Login</a>
</div>

</body>
</html>
