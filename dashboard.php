<?php
session_start();
include "db.php";

// ----------------- User Login Check -----------------
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

// ----------------- Session Variables with Safety -----------------
$user_id = $_SESSION["user_id"];
$username = isset($_SESSION["username"]) ? $_SESSION["username"] : "Guest User";
$email = isset($_SESSION["email"]) ? $_SESSION["email"] : "No Email Provided";
$budget = 25000; // Monthly Budget

// ✅ NEW ADDITIONS (Currency + Profile + Theme Safe)
$currency = isset($_SESSION["currency"]) ? $_SESSION["currency"] : "₹";
$theme = isset($_SESSION["theme"]) ? $_SESSION["theme"] : "light";
$profile_photo = !empty($_SESSION["profile_photo"]) 
    ? "uploads/" . $_SESSION["profile_photo"] 
    : "https://cdn-icons-png.flaticon.com/512/149/149071.png";


// 🔥 GET BUDGET FROM DATABASE (Override fixed value)
$budgetQuery = $conn->query("SELECT budget FROM users WHERE id='$user_id'");
if($budgetQuery && $budgetQuery->num_rows > 0){
    $budgetData = $budgetQuery->fetch_assoc();
    if(!empty($budgetData['budget'])){
        $budget = $budgetData['budget'];
    }
}

// ----------------- Monthly Expense Calculation -----------------
$monthlyQuery = "SELECT SUM(amount) AS total 
                 FROM expenses 
                 WHERE user_id = '$user_id' 
                 AND MONTH(date) = MONTH(CURRENT_DATE()) 
                 AND YEAR(date) = YEAR(CURRENT_DATE())";

$monthlyResult = $conn->query($monthlyQuery);
$monthlyData = $monthlyResult->fetch_assoc();
$monthlySpent = $monthlyData['total'] ?? 0;

// ----------------- Yearly Expense Calculation -----------------
$yearlyQuery = "SELECT MONTH(date) AS month, SUM(amount) AS total 
                FROM expenses 
                WHERE user_id = '$user_id' 
                AND YEAR(date) = YEAR(CURRENT_DATE())
                GROUP BY MONTH(date)";

$yearlyResult = $conn->query($yearlyQuery);
$months = [];
$yearlyTotals = [];
while ($row = $yearlyResult->fetch_assoc()) {
    $months[] = "Month " . $row['month'];
    $yearlyTotals[] = $row['total'];
}

// ----------------- Category Expense Calculation -----------------
$categoryQuery = "SELECT category, SUM(amount) AS total 
                  FROM expenses 
                  WHERE user_id = '$user_id' 
                  GROUP BY category";

$categoryResult = $conn->query($categoryQuery);
$categories = [];
$totals = [];
$colors = [];
$maxAmount = 0;
$data = [];

while ($row = $categoryResult->fetch_assoc()) {
    $data[] = $row;
    if ($row['total'] > $maxAmount) {
        $maxAmount = $row['total'];
    }
}

foreach ($data as $row) {
    $categories[] = $row['category'];
    $totals[] = $row['total'];
    $colors[] = ($row['total'] == $maxAmount) ? "red" : "blue";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Expense Dashboard</title>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>

/* ✅ THEME SUPPORT ADDED */
body.light { background: #f4f6f9; color:#000; }
body.dark { background: #1e1e2f; color:white; }

body.dark .top-card,
body.dark .chart-box {
    background:#2c2c3c;
    color:white;
}

/* ---------------- Existing Styles (Unchanged) ---------------- */
.layout { display: flex; min-height: 100vh; }
.sidebar { width: 250px; background: #1e272e; color: white; padding: 20px; box-sizing: border-box; }
.sidebar .profile { text-align: center; margin-bottom: 30px; }
.sidebar .profile img { width: 80px; height: 80px; border-radius: 50%; margin-bottom: 10px; }
.sidebar .profile h3 { margin: 5px 0; }
.sidebar .profile p { font-size: 13px; color: #dcdde1; margin: 0; }
.sidebar a { display: block; padding: 12px; color: white; text-decoration: none; margin-top: 10px; border-radius: 5px; transition: 0.3s; }
.sidebar a:hover { background: #485460; }

.main { flex: 1; padding: 30px; box-sizing: border-box; }
.top-card { background: white; padding: 20px; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
.top-card h2 { margin: 0 0 10px 0; }
.top-card h3, .top-card h4 { margin: 5px 0; }
.warning { margin-top: 10px; color: red; font-weight: bold; }

.charts { display: flex; gap: 20px; margin-top: 30px; flex-wrap: wrap; }
.chart-box { background: white; padding: 20px; border-radius: 10px; height: 350px; flex: 1; min-width: 300px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }

</style>
</head>

<!-- ✅ Theme Applied -->
<body class="<?php echo $theme; ?>">

<div class="layout">

<div class="sidebar">
    <div class="profile">
        <!-- ✅ Profile Photo Dynamic -->
        <img src="<?php echo $profile_photo; ?>" alt="Profile">
        <h3><?php echo htmlspecialchars($username); ?></h3>
        <p><?php echo htmlspecialchars($email); ?></p>
    </div>

    <a href="dashboard.php">Dashboard</a>
    <a href="add_expense.php">Add Expense</a> 
    <a href="manage_expense.php">Manage Expense</a> 
    <a href="add_income.php">Add Income</a> 
    <a href="manage_income.php">Manage Income</a>
    <a href="export_pdf.php">Download PDF</a>
    <a href="settings.php">Settings</a>
    <a href="logout.php">Logout</a>
</div>

<div class="main">

<div class="top-card">
<h2>Monthly Expense Summary</h2>

<!-- ✅ Currency Dynamic -->
<h3>Spent: <?php echo $currency . $monthlySpent; ?></h3>
<h4>Budget: <?php echo $currency . $budget; ?></h4>

<?php if ($monthlySpent > $budget) { ?>
<div class='warning'>⚠ Budget Exceeded!</div>
<?php } ?>
</div>

<div class="charts">
<div class="chart-box">
<h3>Yearly Expense</h3>
<canvas id="yearlyChart"></canvas>
</div>

<div class="chart-box">
<h3>Category Expense</h3>
<canvas id="categoryChart"></canvas>
</div>
</div>

</div>
</div>

<script>
new Chart(document.getElementById('yearlyChart'), {
type: 'bar',
data: {
labels: <?php echo json_encode($months); ?>,
datasets: [{
label: 'Yearly Expense',
data: <?php echo json_encode($yearlyTotals); ?>,
backgroundColor: 'green'
}]
},
options: { responsive: true, maintainAspectRatio: false }
});

new Chart(document.getElementById('categoryChart'), {
type: 'bar',
data: {
labels: <?php echo json_encode($categories); ?>,
datasets: [{
label: 'Category Expense',
data: <?php echo json_encode($totals); ?>,
backgroundColor: <?php echo json_encode($colors); ?>
}]
},
options: { responsive: true, maintainAspectRatio: false }
});
</script>

</body>
</html>