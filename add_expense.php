<?php
session_start();
include "db.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $amount = $_POST["amount"];
    $date = $_POST["date"];
    $category = $_POST["category"];

    if ($category == "Others") {
        $category = $_POST["other_category"];
    }

    $user_id = $_SESSION["user_id"];

    $sql = "INSERT INTO expenses (user_id, amount, category, date)
            VALUES ('$user_id', '$amount', '$category', '$date')";

    $conn->query($sql);

    header("Location: dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Expense</title>
    <style>
           body {
            font-family: Arial;
            background: url("assets/bg.jpg") no-repeat center center fixed;
            background-size: cover;
            margin: 0;
        } 

        .box {
            width: 350px;
            margin: 100px auto;
            background: rgba(255,255,255,0.95);
            padding: 30px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        }

        /* SAME SIZE FOR ALL FIELDS */
        .input-field {
            width: 100%;
            height: 45px;
            padding: 10px;
            margin: 12px 0;
            font-size: 16px;
            box-sizing: border-box;
        }

        button {
            width: 100%;
            height: 45px;
            background: green;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
        }

        button:hover {
            background: darkgreen;
        }
    </style>

    <script>
        function showOther() {
            var category = document.getElementById("category").value;
            var otherBox = document.getElementById("otherBox");

            if (category === "Others") {
                otherBox.style.display = "block";
            } else {
                otherBox.style.display = "none";
            }
        }
    </script>
</head>
<body>

<div class="box">
    <h2>Add Your Daily Expense</h2>

    <form method="post">

        <input class="input-field" 
               type="number" 
               name="amount" 
               placeholder="Enter your amount" required>

        <input class="input-field" 
               type="date" 
               name="date" required>

        <select class="input-field" 
                name="category" 
                id="category" 
                onchange="showOther()" required>
            <option value="">Select Category</option>
            <option>Medicine</option>
            <option>Food</option>
            <option>Bills & Recharge</option>
            <option>Entertainment</option>
            <option>Shopping</option>
            <option>Rent</option>
            <option>Household Items</option>
            <option>Others</option>
        </select>

        <input class="input-field"
               type="text" 
               name="other_category" 
               id="otherBox"
               placeholder="Enter category"
               style="display:none;">

        <button type="submit">Add Expense</button>

    </form>
</div>

</body>
</html>