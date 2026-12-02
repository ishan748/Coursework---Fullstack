<?php
require_once 'auth.php';

// Only accept POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login-form.php');
    exit;
}

// Login error function
function loginError($message) {
    $_SESSION['login_error'] = $message;
    header('Location: login-form.php');
    exit;
}

// Validate CSRF token
$token = $_POST['csrf_token'] ?? '';

if (!is_string($token) || !validateCsrfToken($token)) {
    loginError('Invalid security token. Please try again.');
}

// Limit failed login attempts
if (($_SESSION['blocked_until'] ?? 0) > time()) {
    loginError('Too many attempts. Please wait 60 seconds.');
}

// Read form inputs
$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';
$captcha = $_POST['captcha'] ?? '';

// Validate CAPTCHA
$expected = $_SESSION['captcha_answer'] ?? null;
unset($_SESSION['captcha_answer']);

if ($expected === null ||
    filter_var($captcha, FILTER_VALIDATE_INT) !== $expected) {
    loginError('Incorrect CAPTCHA. Please try again.');
}

// Validate username and password
if ($username === '' || $password === '' ||
    strlen($username) > 100) {
    loginError('Please enter valid login details.');
}

// Connect to database
require_once 'db.php';

// Prevent SQL injection
$sql = "SELECT id, username, password_hash
        FROM users WHERE username = ?";

$stmt = $mysqli->prepare($sql);
$stmt->bind_param("s", $username);
$stmt->execute();

$result = $stmt->get_result();
$user = $result->fetch_assoc();

// Verify hashed password
if (!$user || !password_verify($password, $user['password_hash'])) {

    $_SESSION['login_attempts'] =
        ($_SESSION['login_attempts'] ?? 0) + 1;

    if ($_SESSION['login_attempts'] >= 5) {
        $_SESSION['blocked_until'] = time() + 60;
        $_SESSION['login_attempts'] = 0;
    }

    loginError('Invalid username or password.');
}

// Prevent session fixation
session_regenerate_id(true);

// Store authenticated user details
$_SESSION['loggedin'] = true;
$_SESSION['username'] = $user['username'];
$_SESSION['user_id'] = $user['id'];
$_SESSION['agent'] = $_SERVER['HTTP_USER_AGENT'] ?? '';

$_SESSION['login_attempts'] = 0;

unset($_SESSION['blocked_until']);
unset($_SESSION['csrf_token']);

generateCsrfToken();

$stmt->close();

// Redirect to homepage
echo "<script>
    sessionStorage.setItem('tabLoggedIn', 'true');
    window.location.replace('index.php');
</script>";

exit;