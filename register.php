<?php
include 'includes/db_connection.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Sanitize user input
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $contact = trim($_POST['contact']);
    $occupation = trim($_POST['occupation']);
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);

    // Prepare and execute insert
    $stmt = $conn->prepare("INSERT INTO users (name, email, contact, occupation, password) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $name, $email, $contact, $occupation, $password);

    if ($stmt->execute()) {
        echo "✅ Registration successful. <a href='login.php'>Login here</a>";
    } else {
        echo "❌ Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>
<link rel="stylesheet" type="text/css" href="style.css">

<form method="POST">
    <label>Name:</label><input type="text" name="name" required><br>
    <label>Email:</label><input type="email" name="email" required><br>
    <label>Contact Number:</label><input type="text" name="contact" required><br>
    <label>Occupation:</label><input type="text" name="occupation" required><br>
    <label>Password:</label><input type="password" name="password" required><br>
    <button type="submit">Register</button>
</form>
