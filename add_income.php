<?php
session_start();
include "db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$success = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $amount = trim($_POST['amount']);
    $note   = trim($_POST['note']);
    $date   = trim($_POST['date']);

    if (empty($amount) || empty($date)) {
        $error = "Please fill all required fields.";
    } else {

        $stmt = $conn->prepare("INSERT INTO income (user_id, amount, note, date) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("idss", $user_id, $amount, $note, $date);

        if ($stmt->execute()) {
            $success = "Income added successfully!";
        } else {
            $error = "Something went wrong. Try again.";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Income | Expense Tracker</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
    

<div class="page-center">

    <div class="card-box">
        <h2>Add Income</h2>

        <?php if($success): ?>
            <div class="alert-success"><?php echo $success; ?></div>
        <?php endif; ?>

        <?php if($error): ?>
            <div class="alert-error"><?php echo $error; ?></div>
        <?php endif; ?>

        <form method="POST">

            <div class="input-group">
                <label>Amount (₹)</label>
                <input type="number" step="0.01" name="amount" required>
            </div>

            <div class="input-group">
                <label>Note</label>
                <input type="text" name="note" placeholder="Salary / Business / Other">
            </div>

            <div class="input-group">
                <label>Date</label>
                <input type="date" name="date" required>
            </div>

            <button type="submit" class="btn-main">Add Income</button>

        </form>

        <div class="card-footer">
            <a href="manage_income.php">View Income</a> |
            <a href="dashboard.php">Back to Dashboard</a>
        </div>

    </div>

</div>

</body>
</html>