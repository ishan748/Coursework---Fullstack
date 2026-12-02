<?php
require_once 'auth.php';
requireAuth();

$csrf = generateCsrfToken();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Add Game - My Games</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5" style="max-width: 750px;">

    <div class="card shadow-sm">

        <div class="card-header bg-success text-white">
            <h3 class="mb-0">Add a Video Game</h3>
        </div>

        <div class="card-body">

            <form action="add-game.php" method="post">

                <input type="hidden"
                       name="csrf_token"
                       value="<?= escape($csrf) ?>">

                <div class="mb-3">
                    <label for="GameName" class="form-label">
                        Game Name
                    </label>

                    <input type="text"
                           class="form-control"
                           id="GameName"
                           name="GameName"
                           maxlength="150"
                           required>
                </div>

                <div class="mb-3">
                    <label for="GameDescription" class="form-label">
                        Description
                    </label>

                    <textarea class="form-control"
                              id="GameDescription"
                              name="GameDescription"
                              rows="5"
                              maxlength="2000"
                              required></textarea>
                </div>

                <div class="mb-3">
                    <label for="DateReleased" class="form-label">
                        Release Date
                    </label>

                    <input type="date"
                           class="form-control"
                           id="DateReleased"
                           name="DateReleased"
                           required>
                </div>

                <div class="mb-3">
                    <label for="GameRating" class="form-label">
                        Rating (1–10)
                    </label>

                    <input type="number"
                           class="form-control"
                           id="GameRating"
                           name="GameRating"
                           min="1"
                           max="10"
                           required>
                </div>

                <button type="submit" class="btn btn-success">
                    Add Game
                </button>

                <a href="index.php" class="btn btn-secondary">
                    Cancel
                </a>

            </form>

        </div>
    </div>
</div>

</body>
</html>