<?php
include 'db.php';
$category_id = $_POST['category_id'];
$amount = $_POST['amount'];
$expense_date = $_POST['expense_date'];
$note = $_POST['note'];
$sql = "INSERT INTO expenses (category_id, amount, expense_date, note) 
        VALUES ('$category_id', '$amount', '$expense_date', '$note')";
$conn->query($sql);
$conn->close();
?>
