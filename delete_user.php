<?php
session_start();
include 'db.php';

if ($_SESSION['role'] != 'admin') {
    die("❌ Access denied");
}

$id = $_GET['id'];

$conn->query("DELETE FROM Users WHERE id=$id");

header("Location: users.php");
?>