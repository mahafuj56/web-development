<?php
error_reporting(E_ALL); ini_set('display_errors',1);
$conn = new mysqli("localhost","root","","expense_tracker") or die("DB Error");

// Add/Edit
if(isset($_POST['save'])){
    $id = $_POST['id'] ?? '';
    $q = $id ? "UPDATE expenses SET amount='{$_POST['amount']}',category='{$_POST['category']}',note='{$_POST['note']}' WHERE id=$id"
             : "INSERT INTO expenses(amount,category,note,created_at) VALUES('{$_POST['amount']}','{$_POST['category']}','{$_POST['note']}',NOW())";
    $conn->query($q); header("Location:index.php"); exit;
}

// Delete
if(isset($_GET['del'])){ $conn->query("DELETE FROM expenses WHERE id=".$_GET['del']); header("Location:index.php"); exit; }

// Fetch Edit
$edit = isset($_GET['edit']) ? $conn->query("SELECT * FROM expenses WHERE id=".$_GET['edit'])->fetch_assoc() : null;

// Data
$expenses = $conn->query("SELECT * FROM expenses ORDER BY created_at DESC");
$cat_tot = $conn->query("SELECT category,SUM(amount) t FROM expenses GROUP BY category");
$categories=[];$values=[];$cat_sum=[];
while($r=$cat_tot->fetch_assoc()){ $categories[]=$r['category']; $values[]=$r['t']; $cat_sum[$r['category']]=$r['t']; }
$sum=array_sum($values);
?>
<!DOCTYPE html>
<html>
<head>
<title>Expense Tracker</title>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<style>
body{font-family:Arial;margin:20px;text-align:center}
table{width:80%;margin:auto;border-collapse:collapse}
th,td{border:1px solid #ddd;padding:6px;text-align:center}
th{background:#3498db;color:#fff} input,button{padding:5px;margin:2px} .chart{width:90%;max-width:600px;height:350px;margin:20px auto}
a{margin:0 5px;text-decoration:none}
</style>
</head>
<body>

<h2> Expense Tracker</h2>

<form method="POST">
<input type="number" name="amount" placeholder="Amount" required value="<?= $edit['amount']??'' ?>">
<input type="text" name="category" placeholder="Category" required value="<?= $edit['category']??'' ?>">
<input type="text" name="note" placeholder="Note" value="<?= $edit['note']??'' ?>">
<input type="hidden" name="id" value="<?= $edit['id']??'' ?>">
<button name="save"><?= $edit?"Update":"Add" ?></button>
<?php if($edit): ?><a href="index.php">Cancel</a><?php endif; ?>
</form>

<h3>Expense List</h3>
<table>
<tr><th>Amount</th><th>Category</th><th>Note</th><th>Date</th><th>Action</th></tr>
<?php while($r=$expenses->fetch_assoc()): ?>
<tr>
<td>$<?=number_format($r['amount'],2)?></td>
<td><?=$r['category']?></td>
<td><?=$r['note']?></td>
<td><?=$r['created_at']?></td>
<td><a href="?edit=<?=$r['id']?>">✏️Edit</a><a href="?del=<?=$r['id']?>" onclick="return confirm('Delete?')">❌Delete</a></td>
</tr>
<?php endwhile; ?>
<tr><td colspan="5"><b>Total: $<?=number_format($sum,2)?></b></td></tr>
</table>

<h3>📋 Category-wise Total</h3>
<table>
<tr><th>Category</th><th>Total</th></tr>
<?php foreach($cat_sum as $c=>$v): ?><tr><td><?=$c?></td><td>$<?=number_format($v,2)?></td></tr><?php endforeach; ?>
</table>

<h3>📊 Charts</h3>
<div class="chart"><canvas id="pie"></canvas></div>
<div class="chart"><canvas id="bar"></canvas></div>

<script>
let data={labels:<?=json_encode($categories)?>,datasets:[{label:'Amount',data:<?=json_encode($values)?>,
backgroundColor:['#e74c3c','#3498db','#f39c12','#2ecc71','#9b59b6','#1abc9c']}]};
new Chart(document.getElementById('pie'),{type:'pie',data:data,options:{responsive:true,maintainAspectRatio:false}});
new Chart(document.getElementById('bar'),{type:'bar',data:data,options:{responsive:true,maintainAspectRatio:false}});
</script>
</body>
</html>

