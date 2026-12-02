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

// Validate game ID
$game_id = filter_var(
    $_POST['game_id'] ?? '',
    FILTER_VALIDATE_INT
);

if ($game_id === false || $game_id < 1) {
    http_response_code(400);
    exit('Invalid game ID.');
}

// Connect to database
require_once 'db.php';

// Secure deletion using prepared statements
try {
    $stmt = $mysqli->prepare(
        "DELETE FROM videogames WHERE game_id = ?"
    );

    $stmt->bind_param("i", $game_id);

    if (!$stmt->execute()) {
        throw new RuntimeException('Delete failed.');
    }

    if ($stmt->affected_rows === 0) {
        $stmt->close();
        http_response_code(404);
        exit('Game not found.');
    }

    $stmt->close();

} catch (Throwable $e) {
    error_log($e->getMessage());
    http_response_code(500);
    exit('Unable to delete game. Please try again.');
}

// Redirect to homepage
header('Location: index.php');
exit;