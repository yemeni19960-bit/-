<?php
$host = "sql104.infinityfree.com";
$user = "if0_41690202";
$pass = "admin734117431";   
$db   = "if0_41690202_accounting";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("فشل الاتصال: " . $conn->connect_error);
}
?>