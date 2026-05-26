<?php
session_start();
include "db.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION["user_id"];

/* FETCH USER DATA */
$user = $conn->query("SELECT * FROM users WHERE id='$user_id'")->fetch_assoc();

/* ============================= */
/* UPDATE GENERAL SETTINGS */
/* ============================= */
if(isset($_POST['update_general'])){

    $budget   = $_POST['budget'];
    $currency = $_POST['currency'];
    $theme    = $_POST['theme'];
    $language = $_POST['language'];

    $stmt = $conn->prepare("UPDATE users SET budget=?, currency=?, theme=?, language=? WHERE id=?");
    $stmt->bind_param("dsssi", $budget, $currency, $theme, $language, $user_id);
    $stmt->execute();

    $_SESSION['currency'] = $currency;
    $_SESSION['theme']    = $theme;
    $_SESSION['language'] = $language;
    $_SESSION['budget']   = $budget;

    header("Location: settings.php");
    exit();
}

/* ============================= */
/* CHANGE PASSWORD */
/* ============================= */
if(isset($_POST['change_password'])){

    $old     = $_POST['old_password'];
    $new     = $_POST['new_password'];
    $confirm = $_POST['confirm_password'];

    $res = $conn->query("SELECT password FROM users WHERE id='$user_id'");
    $row = $res->fetch_assoc();

    if(password_verify($old, $row['password']) && $new === $confirm){
        $new_hash = password_hash($new, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("UPDATE users SET password=? WHERE id=?");
        $stmt->bind_param("si", $new_hash, $user_id);
        $stmt->execute();
        $pass_success = "Password Updated Successfully!";
    } else {
        $pass_error = "Password Error!";
    }
}

/* ============================= */
/* RESET MONTH */
/* ============================= */
if(isset($_POST['reset_month'])){
    $month = date('m');
    $year  = date('Y');
    $conn->query("DELETE FROM expenses WHERE user_id='$user_id' AND MONTH(date)='$month' AND YEAR(date)='$year'");
}

/* ============================= */
/* BACKUP CSV */
/* ============================= */
if(isset($_POST['backup'])){
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="expense_backup.csv"');
    $output = fopen("php://output", "w");
    fputcsv($output, ['Amount','Category','Description','Date']);
    $res = $conn->query("SELECT amount, category, description, date FROM expenses WHERE user_id='$user_id'");
    while($row = $res->fetch_assoc()){
        fputcsv($output, $row);
    }
    fclose($output);
    exit();
}

/* ============================= */
/* DELETE ACCOUNT */
/* ============================= */
if(isset($_POST['delete_account'])){
    $conn->query("DELETE FROM expenses WHERE user_id='$user_id'");
    $conn->query("DELETE FROM income WHERE user_id='$user_id'");
    $conn->query("DELETE FROM users WHERE id='$user_id'");
    session_destroy();
    header("Location: register.php");
    exit();
}

/* ============================= */
/* LANGUAGE SYSTEM */
/* ============================= */
$lang = $user['language'];

$text = [
    "English" => [
        "title"=>"Account Settings",
        "general"=>"General Preferences",
        "budget"=>"Monthly Budget",
        "currency"=>"Currency",
        "language"=>"Language",
        "theme"=>"Theme",
        "save"=>"Save Changes",
        "security"=>"Security",
        "data"=>"Data Management",
        "back"=>"← Back to Dashboard"
    ],
    "Tamil" => [
        "title"=>"கணக்கு அமைப்புகள்",
        "general"=>"பொது அமைப்புகள்",
        "budget"=>"மாத வரவு செலவு",
        "currency"=>"நாணயம்",
        "language"=>"மொழி",
        "theme"=>"தீம்",
        "save"=>"சேமிக்கவும்",
        "security"=>"பாதுகாப்பு",
        "data"=>"தரவு மேலாண்மை",
        "back"=>"← டாஷ்போர்டுக்கு திரும்ப"
    ],
    "Hindi" => [
        "title"=>"खाता सेटिंग्स",
        "general"=>"सामान्य सेटिंग्स",
        "budget"=>"मासिक बजट",
        "currency"=>"मुद्रा",
        "language"=>"भाषा",
        "theme"=>"थीम",
        "save"=>"सहेजें",
        "security"=>"सुरक्षा",
        "data"=>"डेटा प्रबंधन",
        "back"=>"← डैशबोर्ड पर वापस जाएं"
    ]
];

$t = $text[$lang] ?? $text["English"];
?>
<!DOCTYPE html>
<html>
<head>
<title>Settings</title>
<style>

/* ===== BODY ===== */
body{
    font-family:'Segoe UI',sans-serif;
    margin:0;
    padding:40px 0;
    background:#fff5f5;
}

/* Dark Mode */
body.dark{
    background:#2b0000;
    color:#fff;
}

/* ===== CONTAINER ===== */
.container{
    width:100%;
    max-width:750px;
    margin:0 auto;   /* center alignment */
}

/* ===== TITLE ===== */
h1{
    text-align:center;
    margin-bottom:40px;
}

/* ===== CARD ===== */
.card{
    width:100%;
    background:#ffcccc;
    padding:30px;
    border-radius:12px;
    margin-bottom:30px;   /* equal gap between boxes */
    box-sizing:border-box;
}

/* Dark Card */
body.dark .card{
    background:#660000;
}

/* ===== FORM ELEMENTS ===== */
input, select{
    width:100%;
    padding:12px;
    margin-bottom:15px;
    border-radius:8px;
    border:1px solid #ddd;
    box-sizing:border-box;
}

/* ===== BUTTON ===== */
button{
    width:100%;
    padding:12px;
    border:none;
    border-radius:8px;
    cursor:pointer;
    font-weight:bold;
    margin-bottom:10px;
}

.primary{
    background:#b30000;
    color:white;
}

.danger{
    background:#4d0000;
    color:white;
}

/* ===== BACK LINK ===== */
.back-link{
    display:block;
    text-align:center;
    margin-top:20px;
    font-weight:bold;
    text-decoration:none;
}
</style>
</head>

<body class="<?php echo $user['theme']; ?>">

<div class="container">

<h1><?php echo $t['title']; ?></h1>

<div class="card">
<h2><?php echo $t['general']; ?></h2>
<form method="POST">
<label><?php echo $t['budget']; ?></label>
<input type="number" step="0.01" name="budget" value="<?php echo $user['budget']; ?>" required>

<label><?php echo $t['currency']; ?></label>
<select name="currency">
<option value="₹" <?php if($user['currency']=="₹") echo "selected"; ?>>₹</option>
<option value="$" <?php if($user['currency']=="$") echo "selected"; ?>>$</option>
<option value="€" <?php if($user['currency']=="€") echo "selected"; ?>>€</option>
</select>

<label><?php echo $t['language']; ?></label>
<select name="language">
<option value="English">English</option>
<option value="Tamil">Tamil</option>
<option value="Hindi">Hindi</option>
</select>

<label><?php echo $t['theme']; ?></label>
<select name="theme">
<option value="light">Light Mode</option>
<option value="dark">Dark Mode</option>
</select>

<button type="submit" name="update_general" class="primary">
<?php echo $t['save']; ?>
</button>
</form>
</div>

<div class="card">
<h2><?php echo $t['security']; ?></h2>
<form method="POST">
<input type="password" name="old_password" placeholder="Old Password" required>
<input type="password" name="new_password" placeholder="New Password" required>
<input type="password" name="confirm_password" placeholder="Confirm Password" required>
<button type="submit" name="change_password" class="primary">Update Password</button>
</form>
</div>

<div class="card">
<h2><?php echo $t['data']; ?></h2>
<form method="POST">
<button name="backup" class="primary">Download Backup</button>
<button name="reset_month" class="primary">Reset This Month</button>
<button name="delete_account" class="danger"
onclick="return confirm('Delete Account Permanently?')">Delete Account</button>
</form>
</div>

<a href="dashboard.php" class="back-link"><?php echo $t['back']; ?></a>

</div>
</body>
</html>