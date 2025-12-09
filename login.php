<?php
session_start();
require 'db.php';
$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $pass  = $_POST['password'] ?? '';

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($pass, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['name']    = $user['name'];
        header('Location: home.php');
        exit;
    } else {
        $msg = 'Wrong email or password.';
    }
}
?>
<form method="post">
  <p><?= $msg ?></p>
  Email: <input name="email" type="email"><br>
  Password: <input name="password" type="password"><br>
  <button type="submit">Login</button>
</form>
<a href="register.php">Create account</a>
