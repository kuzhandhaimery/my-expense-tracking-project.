<?php
include "db.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $first = $_POST["first_name"];
    $last = $_POST["last_name"];
    $email = $_POST["email"];
    $pass = $_POST["password"];
    $confirm = $_POST["confirm_password"];

    if ($pass !== $confirm) {
        $error = "Passwords do not match.";
    } else {

        $check = $conn->query("SELECT * FROM users WHERE email='$email'");
        if ($check->num_rows > 0) {
            $error = "Email already exists.";
        } else {

            $hashed = password_hash($pass, PASSWORD_DEFAULT);

            $conn->query("INSERT INTO users (first_name,last_name,email,password)
                          VALUES ('$first','$last','$email','$hashed')");

            header("Location: login.php");
            exit();
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Create Account</title>
<style>
body{
    margin:0;
    font-family:Arial;
    background:url('assets/bg.jpg') no-repeat center center fixed;
    background-size:cover;
}
.box{
    width:400px;
    margin:80px auto;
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
<h2>Create Account</h2>

<?php if($error!=""){ echo "<div class='error'>$error</div>"; } ?>

<form method="post">
<input type="text" name="first_name" placeholder="First Name" required>
<input type="text" name="last_name" placeholder="Last Name" required>
<input type="email" name="email" placeholder="Email" required>
<input type="password" name="password" placeholder="Password" required>
<input type="password" name="confirm_password" placeholder="Confirm Password" required>
<button type="submit">Register</button>
</form>

<p>Already have an account? <a href="login.php">Login here</a></p>

</div>
</body>
</html>