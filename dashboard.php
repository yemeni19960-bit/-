<?php
session_start();
include 'db.php';

//if (!isset($_SESSION['user'])) {
  //  header("Location: login.php");
 //   exit;
//}

// إحصائيات
$totalTransactions = $conn->query("SELECT COUNT(*) as total FROM Transactions")->fetch_assoc()['total'];
$totalAccounts = $conn->query("SELECT COUNT(*) as total FROM Accounts")->fetch_assoc()['total'];
$totalDebit = $conn->query("SELECT SUM(Debit) as total FROM JournalEntries")->fetch_assoc()['total'] ?? 0;
$totalCredit = $conn->query("SELECT SUM(Credit) as total FROM JournalEntries")->fetch_assoc()['total'] ?? 0;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f4f6f9;
        }
        .sidebar {
            height: 100vh;
            background: #2c3e50;
            color: white;
            padding: 20px;
        }
        .sidebar a {
            display: block;
            color: white;
            padding: 10px;
            margin: 5px 0;
            text-decoration: none;
            border-radius: 5px;
        }
        .sidebar a:hover {
            background: #1abc9c;
        }
        .card {
            border: none;
            border-radius: 10px;
        }
    </style>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
</head>

<body>

<div class="container-fluid">
    <div class="row">

        <!-- Sidebar -->
        <div class="col-md-2 sidebar">
            <h4>Accounting</h4>
            <a href="dashboard.php">Dashboard</a>
           <?php if ($_SESSION['role'] == 'admin') { ?>
    <a href="add_account.php">Add Account</a>
    <a href="add_transaction.php">Add Transaction</a>
<?php } ?>

<?php if ($_SESSION['role'] == 'admin') { ?>
    <a href="users.php">Users</a>
<?php } ?>

            <a href="view_entries.php">View Entries</a>
            <a href="balance.php">Balance Report</a>

            <a href="logout.php">Logout</a>
        </div>

        <!-- Content -->
        <div class="col-md-10 p-4">

            <h3>Dashboard</h3>

            <div class="row mt-4">

                <div class="col-md-3">
                    <div class="card bg-primary text-white p-3">
                        <h5>Transactions</h5>
                        <h2><?= $totalTransactions ?></h2>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card bg-success text-white p-3">
                        <h5>Accounts</h5>
                        <h2><?= $totalAccounts ?></h2>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card bg-warning text-dark p-3">
                        <h5>Total Debit</h5>
                        <h2><?= $totalDebit ?></h2>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card bg-danger text-white p-3">
                        <h5>Total Credit</h5>
                        <h2><?= $totalCredit ?></h2>
                    </div>
                </div>

            </div>
            <div class="mt-5">
    <h4>Financial Overview</h4>
    <canvas id="myChart"></canvas>
</div>

            <!-- Latest Entries -->
            <div class="mt-5">
                <h4>Latest Entries</h4>

                <table class="table table-striped table-bordered mt-3">
                    <tr>
                        <th>Date</th>
                        <th>Description</th>
                        <th>Account</th>
                        <th>Debit</th>
                        <th>Credit</th>
                    </tr>

                    <?php
                    $sql = "SELECT t.TransactionDate, t.Description, a.AccountName, j.Debit, j.Credit
                            FROM JournalEntries j
                            JOIN Transactions t ON j.TransactionID = t.TransactionID
                            JOIN Accounts a ON j.AccountID = a.AccountID
                            ORDER BY j.EntryID DESC LIMIT 5";

                    $result = $conn->query($sql);

                    while($row = $result->fetch_assoc()) {
                        echo "<tr>
                            <td>{$row['TransactionDate']}</td>
                            <td>{$row['Description']}</td>
                            <td>{$row['AccountName']}</td>
                            <td>{$row['Debit']}</td>
                            <td>{$row['Credit']}</td>
                        </tr>";
                    }
                    ?>
                </table>
            </div>

        </div>

    </div>
</div>
<script>
const ctx = document.getElementById('myChart');

new Chart(ctx, {
    type: 'bar',
    data: {
        labels: ['Debit', 'Credit'],
        datasets: [{
            label: 'Amount',
            data: [<?= $totalDebit ?>, <?= $totalCredit ?>],
        }]
    }
});
</script>
</body>
</html>html>