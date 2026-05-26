<?php
include "db.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = $_POST["email"];

    $result = $conn->query("SELECT username FROM users WHERE email='$email'");

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $message = "Your Username is: <b>" . $row["username"] . "</b>";
    } else {
        $message = "Email not found!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Forgot Username</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="center-box">
    <h2>Forgot Username</h2>

    <form method="post">
        <input type="email" name="email" placeholder="Enter your registered Email" required>
        <button type="submit">Get Username</button>
    </form>

    <p><?php echo $message; ?></p>

    <a href="login.php">Back to Login</a>
</div>

</body>
</html>
