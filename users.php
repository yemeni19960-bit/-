<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Users</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="p-4">

<h3>Users</h3>

<a href="add_user.php" class="btn btn-success mb-3">+ Add User</a>

<table class="table table-bordered">
<tr>
    <th>ID</th>
    <th>Username</th>
    <th>Role</th>
    <th>Actions</th>
</tr>

<?php
$result = $conn->query("SELECT * FROM Users");

while($row = $result->fetch_assoc()) {
    echo "<tr>
        <td>{$row['id']}</td>
        <td>{$row['username']}</td>
        <td>{$row['role']}</td>
        <td>
            <a href='edit_user.php?id={$row['id']}' class='btn btn-warning btn-sm'>Edit</a>
            <a href='delete_user.php?id={$row['id']}' class='btn btn-danger btn-sm'
               onclick=\"return confirm('Delete?')\">Delete</a>
        </td>
    </tr>";
}
?>

</table>

</body>
</html>