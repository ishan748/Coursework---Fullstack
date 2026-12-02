<?php
require_once 'auth.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password = $_POST['password'] ?? '';

    if (is_string($password) && strlen($password) >= 12) {
        echo '<p>Copy your password hash:</p>';
        echo '<textarea rows="4" cols="80" readonly>';
        echo escape(password_hash($password, PASSWORD_DEFAULT));
        echo '</textarea>';
    } else {
        echo 'Password must contain at least 12 characters.';
    }
}
?>

<h2>Generate Password Hash</h2>

<form method="post">
    <input type="password" name="password"
           placeholder="Enter new password"
           minlength="12" required>

    <button type="submit">Generate Password</button>
</form>