<?php
session_start();
include "db.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = $_POST["email"];
    $pass = $_POST["password"];

    $result = $conn->query("SELECT * FROM users WHERE email='$email'");

    if ($result->num_rows > 0) {

        $user = $result->fetch_assoc();

        if (password_verify($pass, $user["password"])) {

            $_SESSION["user_id"] = $user["id"];
            header("Location: dashboard.php");
            exit();

        } else {
            $error = "Invalid password.";
        }

    } else {
        $error = "Email not found.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login</title>
<style>
body{
    margin:0;
    font-family:Arial;
    background:url('assets/bg.jpg') no-repeat center center fixed;
    background-size:cover;
}
.box{
    width:400px;
    margin:100px auto;
    background:rgba(255,255,255,0.95);
    padding:30px;
    border-radius:15px;
    text-align:center;
}
h2{color:#b30000;}
input{
    width:100%;
    padding:12px;
    margin:10px 0;
    border-radius:8px;
    border:1px solid #ccc;
}
button{
    width:100%;
    padding:12px;
    background:#b30000;
    color:white;
    border:none;
    border-radius:8px;
    font-size:16px;
    cursor:pointer;
}
button:hover{background:#800000;}
.error{
    background:#b30000;
    color:white;
    padding:8px;
    border-radius:6px;
    margin-bottom:10px;
}
a{color:#b30000;text-decoration:none;}
</style>
</head>
<body>

<div class="box">
<h2>Login</h2>

<?php if($error!=""){ echo "<div class='error'>$error</div>"; } ?>

<form method="post">
<input type="email" name="email" placeholder="Email" required>
<input type="password" name="password" placeholder="Password" required>
<button type="submit">Login</button>
</form>

<p>Don't have an account? <a href="register.php">Register here</a></p>

</div>
</body>
</html>