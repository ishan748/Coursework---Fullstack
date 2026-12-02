<?php
require_once 'auth.php';
requireAuth();

require_once 'db.php';

$csrf = generateCsrfToken();

$result = $mysqli->query(
    "SELECT * FROM videogames ORDER BY game_id DESC"
);

if (!$result) {
    http_response_code(500);
    exit('Unable to load games.');
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <title>My Games Management System</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <script src="app.js" defer></script>
</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-dark">
    <div class="container">

        <a class="navbar-brand" href="index.php">
            My Games
        </a>

        <div>
            <span class="text-white me-3">
                Welcome, <?= escape($_SESSION['username'] ?? 'User') ?>
            </span>

            <form action="logout.php"
      method="post"
      class="d-inline">

    <input type="hidden"
           name="csrf_token"
           value="<?= escape($csrf) ?>">

    <button type="submit"
            class="btn btn-danger">
        Logout
    </button>

</form>
        </div>

    </div>
</nav>

<div class="container mt-5">

    <div class="d-flex justify-content-between
                align-items-center mb-4">

        <h2>Video Games Collection</h2>

        <a href="add-game-form.php"
           class="btn btn-success">
            + Add Game
        </a>

    </div>

    <!-- AJAX Live Search -->

    <div class="card shadow-sm mb-4">

        <div class="card-body">

            <h4>Live Game Search</h4>

            <p class="text-muted">
                Search for games without refreshing the page.
            </p>

            <input type="search"
                   id="searchBox"
                   class="form-control"
                   maxlength="150"
                   autocomplete="off"
                   placeholder="Search game name or description...">

            <div id="spinner"
                 class="mt-3"
                 style="display: none;">

                <div class="spinner-border text-primary"
                     role="status">

                    <span class="visually-hidden">
                        Loading...
                    </span>

                </div>

                Searching...

            </div>

            <div id="results"
                 class="mt-3"
                 aria-live="polite"></div>

        </div>

    </div>

    <!-- Advanced Search -->

    <a href="search-games.php"
       class="btn btn-primary mb-3">
        Advanced Search
    </a>

    <!-- Games Table -->

    <div class="card shadow-sm">

        <div class="table-responsive">

            <table class="table table-striped
                          table-hover align-middle mb-0">

                <thead class="table-dark">

                    <tr>
                        <th>ID</th>
                        <th>Game Name</th>
                        <th>Release Date</th>
                        <th>Rating</th>
                        <th>Actions</th>
                    </tr>

                </thead>

                <tbody>

                <?php if ($result->num_rows > 0): ?>

                    <?php while ($game = $result->fetch_assoc()): ?>

                    <tr>

                        <td>
                            <?= (int)$game['game_id'] ?>
                        </td>

                        <td>
                            <a href="game-details.php?id=<?= (int)$game['game_id'] ?>">
                                <?= escape($game['game_name']) ?>
                            </a>
                        </td>

                        <td>
                            <?= escape($game['released_date']) ?>
                        </td>

                        <td>
                            <?= escape($game['rating']) ?>/10
                        </td>

                        <td>

                            <a href="game-details.php?id=<?= (int)$game['game_id'] ?>"
                               class="btn btn-info btn-sm">
                                View
                            </a>

                            <a href="edit-game-form.php?id=<?= (int)$game['game_id'] ?>"
                               class="btn btn-warning btn-sm">
                                Edit
                            </a>

                            <form action="delete-games.php"
                                  method="post"
                                  class="d-inline"
                                  onsubmit="return confirm('Are you sure you want to delete this game?');">

                                <input type="hidden"
                                       name="game_id"
                                       value="<?= (int)$game['game_id'] ?>">

                                <input type="hidden"
                                       name="csrf_token"
                                       value="<?= escape($csrf) ?>">

                                <button type="submit"
                                        class="btn btn-danger btn-sm">
                                    Delete
                                </button>

                            </form>

                        </td>

                    </tr>

                    <?php endwhile; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="5" class="text-center">
                            No games found.
                        </td>
                    </tr>

                <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>

    <p class="text-muted mt-3">
        Total Games: <?= $result->num_rows ?>
    </p>

</div>

<footer class="text-center text-muted mt-5 mb-3">
    My Games Management System
</footer>

</body>
</html>