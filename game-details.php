<?php
require_once 'auth.php';
requireAuth();

// Validate game ID
$id = filter_var(
    $_GET['id'] ?? '',
    FILTER_VALIDATE_INT
);

if ($id === false || $id < 1) {
    http_response_code(400);
    exit('Invalid game ID.');
}

// Connect to database
require_once 'db.php';

// Secure SQL query
$stmt = $mysqli->prepare(
    "SELECT * FROM videogames WHERE game_id = ?"
);

$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();
$game = $result->fetch_assoc();

$stmt->close();

// Check whether game exists
if (!$game) {
    http_response_code(404);
    exit('Game not found.');
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <title><?= escape($game['game_name']) ?> - My Games</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5" style="max-width: 800px;">

    <div class="card shadow-sm">

        <div class="card-header bg-success text-white">

            <h2 class="mb-0">
                <?= escape($game['game_name']) ?>
            </h2>

        </div>

        <div class="card-body">

            <h5>Description</h5>

            <p>
                <?= nl2br(escape($game['game_description'])) ?>
            </p>

            <hr>

            <p>
                <strong>Release Date:</strong>
                <?= escape($game['released_date']) ?>
            </p>

            <p>
                <strong>Rating:</strong>
                <?= escape($game['rating']) ?> / 10
            </p>

            <hr>

            <a href="edit-game-form.php?id=<?= (int)$game['game_id'] ?>"
               class="btn btn-warning">
                Edit Game
            </a>

            <a href="index.php"
               class="btn btn-secondary">
                Back to Games
            </a>

        </div>
    </div>
</div>

</body>
</html>