<?php
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
    $password = $_POST['password'] ?? '';

    if (!$email || empty($password) || strlen($password) < 6) {
        die("Invalid input");
    }

    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $pdo->prepare("INSERT INTO users (email, password) VALUES (:email, :password)");
    $stmt->execute([
        ':email' => $email,
        ':password' => $hashedPassword
    ]);

    echo "Signup successful";
}
?>

<form method="post">
    <input type="email" name="email" required>
    <input type="password" name="password" required minlength="6">
    <button type="submit">Sign Up</button>
</form>
