<?php
require "db.php";

$id = $_GET['id'];

$conn->query("UPDATE items SET deleted = 1 WHERE id = $id");

echo "<script>alert('Item soft deleted!'); window.location='items.php';</script>";
?>
