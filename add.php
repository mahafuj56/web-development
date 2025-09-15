<?php
include "db.php";

if (isset($_POST['add'])) {
    $amount = $_POST['amount'];
    $category = $_POST['category'];
    $note = $_POST['note'];

    $sql = "INSERT INTO expenses (amount, category, note) VALUES ('$amount', '$category', '$note')";
    $conn->query($sql);
    header("Location: index.php");
}
?>