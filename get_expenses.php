<?php
include 'db.php';

$sql = "SELECT expenses.id, categories.name AS category_name, amount, expense_date, note 
        FROM expenses 
        JOIN categories ON expenses.category_id = categories.category_id 
        ORDER BY expenses.id DESC";

$result = $conn->query($sql);

$expenses = [];

while ($row = $result->fetch_assoc()) {
  $expenses[] = $row;
}

echo json_encode($expenses);

$conn->close();
?>
