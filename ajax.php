<?php
require_once 'auth.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

// Check authentication
if (!isLoggedIn()) {
    http_response_code(401);

    echo json_encode([
        'error' => 'Please log in first.'
    ]);

    exit;
}

// Only allow GET requests
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);

    echo json_encode([
        'error' => 'Invalid request method.'
    ]);

    exit;
}

// Validate search input
$search = $_GET['search'] ?? '';

if (!is_string($search) || strlen($search) > 150) {
    http_response_code(400);

    echo json_encode([
        'error' => 'Invalid search input.'
    ]);

    exit;
}

$search = trim($search);
$keyword = '%' . $search . '%';

// Connect to database
require_once 'db.php';

try {

    // Secure search using prepared statements
    $sql = "SELECT game_id,
                   game_name,
                   game_description,
                   released_date,
                   rating
            FROM videogames
            WHERE game_name LIKE ?
               OR game_description LIKE ?
            ORDER BY game_name ASC
            LIMIT 50";

    $stmt = $mysqli->prepare($sql);

    $stmt->bind_param(
        "ss",
        $keyword,
        $keyword
    );

    $stmt->execute();

    $result = $stmt->get_result();

    $games = [];

    while ($game = $result->fetch_assoc()) {
        $games[] = $game;
    }

    $stmt->close();

    echo json_encode(
        $games,
        JSON_INVALID_UTF8_SUBSTITUTE
    );

} catch (Throwable $e) {

    error_log($e->getMessage());

    http_response_code(500);

    echo json_encode([
        'error' => 'Unable to search games.'
    ]);
}