<?php
require_once 'auth.php';
requireAuth();

// Only allow POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: add-game-form.php');
    exit;
}

// Validate CSRF token
$token = $_POST['csrf_token'] ?? '';

if (!is_string($token) || !validateCsrfToken($token)) {
    http_response_code(403);
    exit('Invalid security token.');
}

// Read and filter input
$game_name = trim((string)($_POST['GameName'] ?? ''));
$game_description = trim((string)($_POST['GameDescription'] ?? ''));
$released_date = trim((string)($_POST['DateReleased'] ?? ''));

$rating = filter_var(
    $_POST['GameRating'] ?? '',
    FILTER_VALIDATE_INT
);

// Validate required fields
if ($game_name === '' || $game_description === '') {
    exit('Please complete all required fields.');
}

// Validate input length
if (strlen($game_name) > 150 ||
    strlen($game_description) > 2000) {
    exit('Input exceeds the maximum allowed length.');
}

// Validate rating
if ($rating === false || $rating < 1 || $rating > 10) {
    exit('Rating must be between 1 and 10.');
}

// Validate release date
$date = DateTime::createFromFormat('!Y-m-d', $released_date);

if (!$date || $date->format('Y-m-d') !== $released_date) {
    exit('Invalid release date.');
}

// Connect to database
require_once 'db.php';

// Prepared statement prevents SQL injection
$sql = "INSERT INTO videogames
        (game_name, game_description, released_date, rating)
        VALUES (?, ?, ?, ?)";

try {
    $stmt = $mysqli->prepare($sql);

    $stmt->bind_param(
        "sssi",
        $game_name,
        $game_description,
        $released_date,
        $rating
    );

    if (!$stmt->execute()) {
        throw new RuntimeException('Insert failed.');
    }

    $stmt->close();

} catch (Throwable $e) {
    error_log($e->getMessage());
    http_response_code(500);
    exit('Unable to save the game. Please try again.');
}

// Return to homepage
header('Location: index.php');
exit;