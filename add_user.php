<?php
session_start();
include 'db.php';

if ($_SESSION['role'] != 'admin') {
    die("❌ Access denied");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'];

    $conn->query("INSERT INTO Users (username, password, role)
                  VALUES ('$username', '$password', '$role')");

    header("Location: users.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add User</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="p-4">

<h3>Add User</h3>

<form method="post">
    <input type="text" name="username" class="form-control mb-2" placeholder="Username" required>
    <input type="password" name="password" class="form-control mb-2" placeholder="Password" required>

    <select name="role" class="form-control mb-2">
        <option value="user">User</option>
        <option value="admin">Admin</option>
    </select>

    <button class="btn btn-primary">Save</button>
</form>

</body>
</html>