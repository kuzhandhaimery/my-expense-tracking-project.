<?php
session_start();
include "db.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION["user_id"];
$username = $_SESSION['username'] ?? 'User';
$email = $_SESSION['email'] ?? '';
// Fetch expenses
$sql = "SELECT * FROM expenses WHERE user_id = ? ORDER BY date DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$expenses = $result->fetch_all(MYSQLI_ASSOC);

// Function to get day name
function getDayName($date) {
    return date('D', strtotime($date)); // Mon, Tue etc.
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Manage Expenses | Expense Tracker</title>
<style>
body {
    margin: 0;
    font-family: Arial, Helvetica, sans-serif;
    background: #f4f6f9;
    min-height: 100vh;
}

.container {
    max-width: 1000px;
    margin: 50px auto;
    background: #ffffff;
    border-radius: 12px;
    padding: 30px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.15);
}

.container h2 {
    text-align: center;
    margin-bottom: 25px;
    color: #1e272e;
}

.top-info {
    display: flex;
    justify-content: space-between;
    margin-bottom: 20px;
    flex-wrap: wrap;
}

.top-info p {
    margin: 0;
    font-weight: bold;
    color: #1e272e;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 20px;
}

table th, table td {
    padding: 12px 15px;
    border-bottom: 1px solid #ccc;
    text-align: left;
}

table th {
    background: #28a745;
    color: white;
    text-transform: uppercase;
}

table tr:hover {
    background: #f1f1f1;
}

/* Buttons */
button.action-btn {
    padding: 8px 12px;
    margin: 2px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    color: white;
    font-size: 14px;
    transition: 0.3s;
}

/* Delete button Red */
button.delete-btn {
    background: #dc3545;
}

button.delete-btn:hover {
    background: #c82333;
}

/* Back button Green */
button.back-btn {
    background: #28a745;
}

button.back-btn:hover {
    background: #218838;
}

a {
    text-decoration: none;
    display: inline-block;
    margin-top: 10px;
}

/* Responsive */
@media(max-width: 768px){
    .top-info {
        flex-direction: column;
        gap: 10px;
    }

    table th, table td {
        font-size: 14px;
    }

    button.action-btn {
        font-size: 12px;
        padding: 6px 10px;
    }
}
</style>
</head>
<body>

<div class="container">
    <div class="top-info">
        <p>User: <?php echo htmlspecialchars($username); ?></p>
        <p>Email: <?php echo htmlspecialchars($email); ?></p>
    </div>

    <h2>Manage Expenses</h2>

    <?php if(count($expenses) == 0): ?>
        <p style="text-align:center;">No expenses found.</p>
    <?php else: ?>
    <table>
        <thead>
            <tr>
                <th>Date</th>
                <th>Day</th>
                <th>Category</th>
                <th>Amount (₹)</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($expenses as $exp): ?>
                <tr>
                    <td><?php echo htmlspecialchars($exp['date']); ?></td>
                    <td><?php echo getDayName($exp['date']); ?></td>
                    <td><?php echo htmlspecialchars($exp['category']); ?></td>
                    <td><?php echo htmlspecialchars($exp['amount']); ?></td>
                    <td>
                        <a href="delete_expense.php?id=<?php echo $exp['id']; ?>" onclick="return confirm('Are you sure?');">
                            <button class="action-btn delete-btn">Delete</button>
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php endif; ?>

    <div style="text-align:center; margin-top:20px;">
        <a href="dashboard.php">
            <button class="action-btn back-btn">Back to Dashboard</button>
        </a>
    </div>
</div>

</body>
</html>