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

// Secure database query
$stmt = $mysqli->prepare(
    "SELECT * FROM videogames WHERE game_id = ?"
);

$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();
$game = $result->fetch_assoc();

$stmt->close();

if (!$game) {
    http_response_code(404);
    exit('Game not found.');
}

$csrf = generateCsrfToken();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <title>Edit Game - My Games</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5" style="max-width: 750px;">

    <div class="card shadow-sm">

        <div class="card-header bg-success text-white">
            <h3 class="mb-0">Edit Video Game</h3>
        </div>

        <div class="card-body">

            <form action="update-game.php" method="post">

                <input type="hidden"
                       name="csrf_token"
                       value="<?= escape($csrf) ?>">

                <input type="hidden"
                       name="game_id"
                       value="<?= (int)$game['game_id'] ?>">

                <div class="mb-3">
                    <label class="form-label">Game Name</label>

                    <input type="text"
                           name="game_name"
                           class="form-control"
                           value="<?= escape($game['game_name']) ?>"
                           maxlength="150"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Description</label>

                    <textarea name="game_description"
                              class="form-control"
                              rows="5"
                              maxlength="2000"
                              required><?= escape($game['game_description']) ?></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Release Date</label>

                    <input type="date"
                           name="released_date"
                           class="form-control"
                           value="<?= escape($game['released_date']) ?>"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Rating (1–10)</label>

                    <input type="number"
                           name="rating"
                           class="form-control"
                           value="<?= escape($game['rating']) ?>"
                           min="1"
                           max="10"
                           required>
                </div>

                <button type="submit"
                        class="btn btn-success">
                    Update Game
                </button>

                <a href="index.php"
                   class="btn btn-secondary">
                    Cancel
                </a>

            </form>

        </div>
    </div>
</div>

</body>
</html>