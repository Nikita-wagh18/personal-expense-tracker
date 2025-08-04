<?php
include '../includes/db_connection.php';
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$user_id = $_SESSION['user_id'];
$month = $_GET['month'] ?? date('m');
$year = $_GET['year'] ?? date('Y');
$start_date = "$year-$month-01";
$end_date = date("Y-m-t", strtotime($start_date));

$stmt = $conn->prepare("SELECT id, date, amount, particulars FROM expenses WHERE user_id = ? AND date BETWEEN ? AND ? ORDER BY date DESC");
$stmt->bind_param("iss", $user_id, $start_date, $end_date);
$stmt->execute();
$result = $stmt->get_result();
?>
<form method="GET">
    <label>Month:</label>
    <input type="number" name="month" min="1" max="12" value="<?php echo $month; ?>">
    <label>Year:</label>
    <input type="number" name="year" min="2000" value="<?php echo $year; ?>">
    <button type="submit">Filter</button>
</form>
<table border="1">
    <tr><th>Date</th><th>Amount</th><th>Particulars</th><th>Action</th></tr>
    <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $row['date'] ?></td>
            <td><?= $row['amount'] ?></td>
            <td><?= $row['particulars'] ?></td>
            <td><a href="view_detail.php?id=<?= $row['id'] ?>">View</a></td>
        </tr>
    <?php endwhile; ?>
</table>
