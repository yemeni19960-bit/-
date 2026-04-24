<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

// منع المستخدم العادي
if ($_SESSION['role'] != 'admin') {
    die("❌ ليس لديك صلاحية");
}
?>
<?php include 'db.php'; ?>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $type = $_POST['type'];

    $sql = "INSERT INTO Accounts (AccountName, AccountType) VALUES ('$name', '$type')";
    $conn->query($sql);
    echo "Account added successfully!";
}
?>

<form method="post">
    <h3>Add Account</h3>
    Account Name: <input type="text" name="name"><br><br>
    Type:
    <select name="type">
        <option>Assets</option>
        <option>Liabilities</option>
        <option>Revenue</option>
        <option>Expenses</option>
    </select><br><br>
    <button type="submit">Save</button>
</form>