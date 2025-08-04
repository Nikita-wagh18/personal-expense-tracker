<?php
function loginUser($email, $password) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    if ($user && password_verify($password, $user['password'])) {
        return $user;
    }
    return false;
}

function registerUser($name, $email, $password) {
    global $pdo;
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
    $stmt->execute([$name, $email, $hash]);
}

function addExpense($user_id, $data) {
    global $pdo;
    $stmt = $pdo->prepare("INSERT INTO expenses (user_id, category_id, amount, date, note) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$user_id, $data['category_id'], $data['amount'], $data['date'], $data['note']]);
}

function getUserExpenses($user_id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM expenses WHERE user_id = ?");
    $stmt->execute([$user_id]);
    return $stmt->fetchAll();
}

function addCategory($user_id, $category) {
    global $pdo;
    $stmt = $pdo->prepare("INSERT INTO categories (user_id, category_name) VALUES (?, ?)");
    $stmt->execute([$user_id, $category]);
}

function getCategories($user_id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM categories WHERE user_id = ?");
    $stmt->execute([$user_id]);
    return $stmt->fetchAll();
}

function getDashboardSummary($user_id) {
    // Return total expenses, category summary
}

function getChartData($user_id) {
    // Return category-wise total for chart
}

function getExpenseReports($user_id) {
    // Export functions
}
?>