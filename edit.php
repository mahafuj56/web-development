<?php
include "db.php";

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $expense = $conn->query("SELECT * FROM expenses WHERE id=$id")->fetch_assoc();
}

if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $amount = $_POST['amount'];
    $category = $_POST['category'];
    $note = $_POST['note'];
    $conn->query("UPDATE expenses SET amount='$amount', category='$category', note='$note' WHERE id=$id");
    header("Location: index.php");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Expense</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>Edit Expense</h2>
    <form method="POST">
        <input type="hidden" name="id" value="<?php echo $expense['id']; ?>">
        <input type="number" name="amount" value="<?php echo $expense['amount']; ?>" required>
        <input type="text" name="category" value="<?php echo $expense['category']; ?>" required>
        <input type="text" name="note" value="<?php echo $expense['note']; ?>">
        <button type="submit" name="update">Update</button>
    </form>
</body>
</html>
