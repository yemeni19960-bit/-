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
    $description = $_POST['description'];
    $debitAccount = $_POST['debit_account'];
    $creditAccount = $_POST['credit_account'];
    $amount = $_POST['amount'];

    $conn->query("INSERT INTO Transactions (TransactionDate, Description) VALUES (CURDATE(), '$description')");
    $transactionId = $conn->insert_id;

    $conn->query("INSERT INTO JournalEntries (TransactionID, AccountID, Debit, Credit)
                  VALUES ($transactionId, $debitAccount, $amount, 0)");

    $conn->query("INSERT INTO JournalEntries (TransactionID, AccountID, Debit, Credit)
                  VALUES ($transactionId, $creditAccount, 0, $amount)");

    echo "Transaction saved!";
}

$accounts = $conn->query("SELECT * FROM Accounts");
?>

<form method="post" action="">

    Description:
    <input type="text" name="description"><br><br>

    Debit Account:
    <select name="debit_account">
        <?php
        $accounts = $conn->query("SELECT * FROM Accounts");
        while($row = $accounts->fetch_assoc()) {
            echo "<option value='{$row['AccountID']}'>{$row['AccountName']}</option>";
        }
        ?>
    </select><br><br>

    Credit Account:
    <select name="credit_account">
        <?php
        $accounts = $conn->query("SELECT * FROM Accounts");
        while($row = $accounts->fetch_assoc()) {
            echo "<option value='{$row['AccountID']}'>{$row['AccountName']}</option>";
        }
        ?>
    </select><br><br>

    Amount:
    <input type="number" name="amount"><br><br>

    <button type="submit">Save</button>

</form>
  <div>
        <a href="view_entries.php">View Entries</a>
    
  </div>
    