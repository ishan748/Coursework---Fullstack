<?php
require_once 'auth.php';
requireAuth();

// Only allow POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Invalid request method.');
}

// Validate CSRF token
$token = $_POST['csrf_token'] ?? '';

if (!is_string($token) || !validateCsrfToken($token)) {
    http_response_code(403);
    exit('Invalid security token.');
}

// Clear session data
$_SESSION = [];

// Remove session cookie
if (ini_get("session.use_cookies")) {

    $params = session_get_cookie_params();

    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params["path"],
        $params["domain"],
        $params["secure"],
        $params["httponly"]
    );
}

// Destroy session
session_destroy();

header('Cache-Control: no-store');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Logging out</title>
</head>
<body>

<script>
    sessionStorage.removeItem("tabLoggedIn");
    window.location.replace("login-form.php");
</script>

<a href="login-form.php">Return to Login</a>

</body>
</html>