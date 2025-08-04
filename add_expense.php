<?php
include '../includes/db_connection.php';
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $date = $_POST['date'];
    $amount = $_POST['amount'];
    $particulars = $_POST['particulars'];
    $user_id = $_SESSION['user_id'];

    $stmt = $conn->prepare("INSERT INTO expenses (user_id, date, amount, particulars) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("isds", $user_id, $date, $amount, $particulars);
    $stmt->execute();
    echo "Expense added successfully.";
}
?>
<form method="POST">
    <label>Date:</label><input type="date" name="date" required><br>
    <label>Amount:</label><input type="number" step="0.01" name="amount" required><br>
    <label>Particulars:</label><input type="text" name="particulars" required><br>
    <button type="submit">Add Expense</button>
</form>
