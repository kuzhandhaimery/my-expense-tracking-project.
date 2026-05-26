<?php
session_start();
include "db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$result = mysqli_query($conn, "SELECT * FROM income WHERE user_id='$user_id' ORDER BY date DESC");
$total = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(amount) as total_income FROM income WHERE user_id='$user_id'"));
?>

<!DOCTYPE html>
<html>
<head>
<title>Manage Income</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container-card">
    <h2>Your Income</h2>

    <div class="total-box">
        Total Income: ₹<?php echo number_format($total['total_income'],2); ?>
    </div>

    <a href="add_income.php" class="btn-primary">+ Add Income</a>

    <table class="modern-table">
        <tr>
            <th>Amount</th>
            <th>Note</th>
            <th>Date</th>
            <th>Action</th>
        </tr>

        <?php while($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td>₹<?php echo $row['amount']; ?></td>
            <td><?php echo htmlspecialchars($row['note']); ?></td>
            <td><?php echo $row['date']; ?></td>
            <td>
                <a href="delete_income.php?id=<?php echo $row['id']; ?>" class="btn-danger">Delete</a>
            </td>
        </tr>
        <?php } ?>
    </table>

</div>

</body>
</html>