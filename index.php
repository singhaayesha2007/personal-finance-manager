<?php
include 'db.php';

// Create table if not exists
$conn->query("CREATE TABLE IF NOT EXISTS transactions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    type VARCHAR(20),
    category VARCHAR(100),
    amount DECIMAL(10,2),
    note VARCHAR(255),
    t_date DATE
)");

// Add transaction
if(isset($_POST['add'])){
    $type = $_POST['type'];
    $category = $_POST['category'];
    $amount = $_POST['amount'];
    $note = $_POST['note'];
    $t_date = $_POST['date'];
    $conn->query("INSERT INTO transactions (type, category, amount, note, t_date) VALUES ('$type','$category','$amount','$note','$t_date')");
}

// Delete
if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    $conn->query("DELETE FROM transactions WHERE id=$id");
}

$result = $conn->query("SELECT * FROM transactions ORDER BY t_date DESC");
$income = $conn->query("SELECT SUM(amount) as total FROM transactions WHERE type='income'")->fetch_assoc()['total'] ?? 0;
$expense = $conn->query("SELECT SUM(amount) as total FROM transactions WHERE type='expense'")->fetch_assoc()['total'] ?? 0;
$balance = $income - $expense;
?>
<!DOCTYPE html>
<html>
<head><title>My Finance Manager</title>
<style>
body{font-family:Arial; max-width:700px; margin:20px auto; padding:20px}
.box{display:flex; gap:10px} .card{flex:1; padding:15px; border-radius:10px; background:#f0f0f0; text-align:center}
input,select{padding:8px; margin:5px 0; width:100%} button{padding:10px 20px; background:green; color:white; border:0; border-radius:5px}
table{width:100%; border-collapse:collapse; margin-top:20px} td,th{border:1px solid #ddd; padding:8px}
</style>
</head>
<body>
<h2>💰 My Finance Manager</h2>
<div class="box">
<div class="card"><h3>Income</h3><b>₹<?php echo $income; ?></b></div>
<div class="card"><h3>Expense</h3><b>₹<?php echo $expense; ?></b></div>
<div class="card"><h3>Balance</h3><b>₹<?php echo $balance; ?></b></div>
</div>

<h3>Add New</h3>
<form method="POST">
<select name="type"><option value="income">Income</option><option value="expense">Expense</option></select>
<input name="category" placeholder="Category - Salary, Food, Rent" required>
<input type="number" name="amount" placeholder="Amount" required>
<input name="note" placeholder="Note">
<input type="date" name="date" required>
<button name="add">Add</button>
</form>

<table><tr><th>Date</th><th>Type</th><th>Category</th><th>Amount</th><th>Note</th><th>X</th></tr>
<?php while($row=$result->fetch_assoc()){ ?>
<tr><td><?php echo $row['t_date']; ?></td><td><?php echo $row['type']; ?></td><td><?php echo $row['category']; ?></td><td>₹<?php echo $row['amount']; ?></td><td><?php echo $row['note']; ?></td><td><a href="?delete=<?php echo $row['id']; ?>">Delete</a></td></tr>
<?php } ?>
</table>
</body>
</html>