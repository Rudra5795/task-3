<?php
require 'db.php';
$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name  = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $pass  = $_POST['password'] ?? '';

    if ($name && $email && $pass) {
        $hash = password_hash($pass, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
        $stmt->execute([$name, $email, $hash]);
        $msg = 'Registered! Now you can login.';
    } else {
        $msg = 'Fill all fields.';
    }
}
?>
<form method="post">
  <p><?= $msg ?></p>
  Name: <input name="name"><br>
  Email: <input name="email" type="email"><br>
  Password: <input name="password" type="password"><br>
  <button type="submit">Register</button>
</form>
<a href="login.php">Go to login</a>
