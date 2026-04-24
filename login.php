<?php
session_start();
include 'db.php';

error_reporting(E_ALL);
ini_set('display_errors', 1);

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM Users WHERE username='$username'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {

        $user = $result->fetch_assoc();

        if (password_verify($password, $user['password'])) {
$_SESSION['user'] = $username;
$_SESSION['role'] = $user['role'];            header("Location: dashboard.php");
            exit;
        } else {
            echo "❌ كلمة المرور غير صحيحة";
        }

    } else {
        echo "❌ المستخدم غير موجود";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>

    <style>
        body {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background: #f4f6f9;
        }

        .login-box {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.2);
            text-align: center;
        }

        input {
            display: block;
            margin: 10px 0;
            padding: 10px;
            width: 200px;
        }

        button {
            padding: 10px;
            width: 100%;
            background: #2c3e50;
            color: white;
            border: none;
        }
    </style>
</head>

<body>

<div class="login-box">
    <h2>Login</h2>

    <form method="post">
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Login</button>
    </form>
</div>

</body>
</html>