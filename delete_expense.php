<?php
include 'db.php';

$id = $_GET['id'];

$sql = "DELETE FROM expenses WHERE id = $id";
$conn->query($sql);

$conn->close();
?>
