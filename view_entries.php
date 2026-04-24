<?php include 'db.php'; ?>

<?php
$sql = "SELECT t.TransactionDate, t.Description, a.AccountName, j.Debit, j.Credit
        FROM JournalEntries j
        JOIN Transactions t ON j.TransactionID = t.TransactionID
        JOIN Accounts a ON j.AccountID = a.AccountID";

$result = $conn->query($sql);
?>

<h3>Journal Entries</h3>
<table border="1" cellpadding="10">
<tr>
    <th>Date</th>
    <th>Description</th>
    <th>Account</th>
    <th>Debit</th>
    <th>Credit</th>
</tr>

<?php while($row = $result->fetch_assoc()) { ?>
<tr>
    <td><?= $row['TransactionDate'] ?></td>
    <td><?= $row['Description'] ?></td>
    <td><?= $row['AccountName'] ?></td>
    <td><?= $row['Debit'] ?></td>
    <td><?= $row['Credit'] ?></td>
</tr>
<?php } ?>
</table>