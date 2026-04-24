<?php
session_start();
include 'db.php';

$id = $_GET['id'];
$result = $conn->query("SELECT * FROM Users WHERE id=$id");
$user = $result->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = $_POST['username'];
    $role = $_POST['role'];

    if (!empty($_POST['password'])) {
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $conn->query("UPDATE Users SET username='$username', password='$password', role='$role' WHERE id=$id");
    } else {
        $conn->query("UPDATE Users SET username='$username', role='$role' WHERE id=$id");
    }

    header("Location: users.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit User</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="p-4">

<h3>Edit User</h3>

<form method="post">
    <input type="text" name="username" value="<?= $user['username'] ?>" class="form-control mb-2">

    <input type="password" name="password" class="form-control mb-2" placeholder="New password (optional)">

    <select name="role" class="form-control mb-2">
        <option value="user" <?= $user['role']=='user'?'selected':'' ?>>User</option>
        <option value="admin" <?= $user['role']=='admin'?'selected':'' ?>>Admin</option>
    </select>

    <button class="btn btn-primary">Update</button>
</form>

</body>
</html>