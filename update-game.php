<?php
require_once 'auth.php';
requireAuth();

// Only allow POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

// Validate CSRF token
$token = $_POST['csrf_token'] ?? '';

if (!is_string($token) || !validateCsrfToken($token)) {
    http_response_code(403);
    exit('Invalid security token.');
}

// Validate game ID
$game_id = filter_var(
    $_POST['game_id'] ?? '',
    FILTER_VALIDATE_INT
);

if ($game_id === false || $game_id < 1) {
    exit('Invalid game ID.');
}

// Read and filter inputs
$game_name = trim((string)($_POST['game_name'] ?? ''));
$game_description = trim((string)($_POST['game_description'] ?? ''));
$released_date = trim((string)($_POST['released_date'] ?? ''));

$rating = filter_var(
    $_POST['rating'] ?? '',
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

// Secure update using prepared statements
$sql = "UPDATE videogames
        SET game_name = ?,
            game_description = ?,
            released_date = ?,
            rating = ?
        WHERE game_id = ?";

try {
    $stmt = $mysqli->prepare($sql);

    $stmt->bind_param(
        "sssii",
        $game_name,
        $game_description,
        $released_date,
        $rating,
        $game_id
    );

    if (!$stmt->execute()) {
        throw new RuntimeException('Update failed.');
    }

    $stmt->close();

} catch (Throwable $e) {
    error_log($e->getMessage());
    http_response_code(500);
    exit('Unable to update game. Please try again.');
}

// Redirect to homepage
header('Location: index.php');
exit;