<?php
session_start();
include "db.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION["user_id"];
$type = $_GET["type"] ?? '';

$currentMonth = date("m");
$currentYear = date("Y");

$sql = "SELECT * FROM expenses 
        WHERE user_id='$user_id' 
        AND MONTH(date)='$currentMonth'
        AND YEAR(date)='$currentYear'";

$result = $conn->query($sql);

if ($type == "excel") {

    header("Content-Type: application/vnd.ms-excel");
    header("Content-Disposition: attachment; filename=monthly_report.xls");

    echo "Date\tCategory\tAmount\n";

    while($row = $result->fetch_assoc()) {
        echo $row["date"] . "\t" . $row["category"] . "\t" . $row["amount"] . "\n";
    }

}
elseif ($type == "word") {

    header("Content-Type: application/vnd.ms-word");
    header("Content-Disposition: attachment; filename=monthly_report.doc");

    echo "<h2>Monthly Expense Report</h2>";

    while($row = $result->fetch_assoc()) {
        echo "Date: ".$row["date"]."<br>";
        echo "Category: ".$row["category"]."<br>";
        echo "Amount: ₹".$row["amount"]."<br><br>";
    }

}
elseif ($type == "pdf") {

    require('fpdf.php'); // FPDF library needed

    $pdf = new FPDF();
    $pdf->AddPage();
    $pdf->SetFont("Arial","B",16);
    $pdf->Cell(0,10,"Monthly Expense Report",0,1,"C");
    $pdf->Ln(10);

    $pdf->SetFont("Arial","",12);

    while($row = $result->fetch_assoc()) {
        $pdf->Cell(0,10,"Date: ".$row["date"],0,1);
        $pdf->Cell(0,10,"Category: ".$row["category"],0,1);
        $pdf->Cell(0,10,"Amount: Rs ".$row["amount"],0,1);
        $pdf->Ln(5);
    }

    $pdf->Output();
}
else {
    echo "Invalid format!";
}
?>
