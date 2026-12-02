<?php

if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.use_strict_mode', '1');

    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => true,
        'httponly' => true,
        'samesite' => 'Lax'
    ]);

    session_start();
}

// Check login status
function isLoggedIn(): bool {
    return isset($_SESSION['loggedin']) &&
           $_SESSION['loggedin'] === true;
}

// Protect sensitive pages
function requireAuth(): void {
    if (!isLoggedIn()) {
        header('Location: login-form.php');
        exit;
    }
}

// Prevent XSS attacks
function escape($value): string {
    return htmlspecialchars(
        (string)$value,
        ENT_QUOTES | ENT_SUBSTITUTE,
        'UTF-8'
    );
}

// Generate CSRF token
function generateCsrfToken(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] =
            bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

// Validate CSRF token
function validateCsrfToken(?string $token): bool {
    return isset($_SESSION['csrf_token']) &&
           $token !== null &&
           hash_equals($_SESSION['csrf_token'], $token);
}

// Generate CAPTCHA
function generateCaptcha(): string {
    $number1 = random_int(1, 10);
    $number2 = random_int(1, 10);

    $_SESSION['captcha_answer'] =
        $number1 + $number2;

    return "$number1 + $number2";
}