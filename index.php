<?php include 'db.php'; ?>
<?php
header("Location: dashboard.php");
exit;
?>
<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>نظام القيود المحاسبية</title>
    <link rel="stylesheet" href="style.css">
    
    <style>
        body {
            margin: 0;
            height: 100vh;
            display: flex;
            justify-content: center; /* توسيط أفقي */
            align-items: center;     /* توسيط عمودي */
            background-color: #f0f2f5;
        }

        .box {
            width: 300px;
            padding: 20px;
            background-color: #4CAF50; /* لون أخضر */
            color: white;
            text-align: center;
            border-radius: 10px; /* زوايا ناعمة */
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        table {
    border-collapse: collapse;
    width: 100%;
}
th {
    background: #4CAF50;
    color: white;
}
td, th {
    padding: 10px;
    text-align: center;
}
    </style>

</head>
<body>

<div class="container">
    <h2>إضافة قيد محاسبي</h2>

    <form action="" method="POST">
        <label>الوصف:</label>
        <input type="text" name="description" required>
</br>
        <label>الحساب:</label>
        <select name="account_id">
            <option value="1">الصندوق</option>
            <option value="2">المبيعات</option>
        </select>
</br>
        <label>مدين:</label>
        <input type="number" step="0.01" name="debit">
</br>
        <label>دائن:</label>
        <input type="number" step="0.01" name="credit">

        <button type="submit">حفظ القيد</button>
    </form>
    <div class="menu">
    <a href="add_account.php">Add Account</a></br>
    <a href="add_transaction.php">Add Transaction</a></br>
    <a href="view_entries.php">View Entries</a>
</div>
</div>

</body>
</html>
