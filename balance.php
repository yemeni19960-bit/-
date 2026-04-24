<?php
include 'db.php';
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Balance Report</title>

    <style>
        body {
            font-family: Arial;
            background: #f4f6f9;
            padding: 20px;
        }

        h2 {
            text-align: center;
        }

        table {
            width: 80%;
            margin: auto;
            border-collapse: collapse;
            background: white;
        }

        th {
            background: #2c3e50;
            color: white;
        }

        td, th {
            padding: 10px;
            text-align: center;
            border-bottom: 1px solid #ddd;
        }

        .total {
            font-weight: bold;
            background: #eee;
        }
    </style>
</head>

<body>

<h2>Balance Report</h2>

<table>
    <tr>
        <th>Account</th>
        <th>Total Debit</th>
        <th>Total Credit</th>
        <th>Balance</th>
    </tr>

<?php
$sql = "SELECT a.AccountName,
               SUM(j.Debit) as total_debit,
               SUM(j.Credit) as total_credit
        FROM Accounts a
        LEFT JOIN JournalEntries j ON a.AccountID = j.AccountID
        GROUP BY a.AccountID";

$result = $conn->query($sql);

while($row = $result->fetch_assoc()) {

    $debit = $row['total_debit'] ?? 0;
    $credit = $row['total_credit'] ?? 0;
    $balance = $debit - $credit;

    echo "<tr>
        <td>{$row['AccountName']}</td>
        <td>$debit</td>
        <td>$credit</td>
        <td>$balance</td>
    </tr>";
}
?>

</table>

</body>
</html>