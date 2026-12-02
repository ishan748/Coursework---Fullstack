<?php
require_once 'auth.php';
requireAuth();

require_once 'db.php';

// Read search inputs
$name = trim((string)($_GET['name'] ?? ''));
$description = trim((string)($_GET['description'] ?? ''));
$year = trim((string)($_GET['year'] ?? ''));
$rating = trim((string)($_GET['rating'] ?? ''));

// Validate search inputs
if (strlen($name) > 150 || strlen($description) > 200) {
    exit('Search input is too long.');
}

if ($year !== '' &&
    (!ctype_digit($year) || $year < 1950 || $year > 2100)) {
    exit('Invalid release year.');
}

if ($rating !== '' &&
    (!ctype_digit($rating) || $rating < 1 || $rating > 10)) {
    exit('Invalid rating.');
}

// Prepare search values
$nameSearch = '%' . $name . '%';
$descriptionSearch = '%' . $description . '%';

$yearValue = $year === '' ? 0 : (int)$year;
$ratingValue = $rating === '' ? 0 : (int)$rating;

// Secure multiple criteria search
$sql = "SELECT * FROM videogames
        WHERE game_name LIKE ?
        AND game_description LIKE ?
        AND (? = 0 OR YEAR(released_date) = ?)
        AND rating >= ?
        ORDER BY game_name ASC";

$stmt = $mysqli->prepare($sql);

$stmt->bind_param(
    "ssiii",
    $nameSearch,
    $descriptionSearch,
    $yearValue,
    $yearValue,
    $ratingValue
);

$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <title>Search Games - My Games</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="index.php">
            My Games
        </a>

        <a href="index.php" class="btn btn-secondary">
            Home
        </a>
    </div>
</nav>

<div class="container mt-5">

    <h2 class="mb-4">Search Video Games</h2>

    <div class="card shadow-sm mb-4">
        <div class="card-body">

            <form method="get" action="search-games.php">

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label class="form-label">
                            Game Name
                        </label>

                        <input type="text"
                               name="name"
                               class="form-control"
                               maxlength="150"
                               placeholder="Enter game name"
                               value="<?= escape($name) ?>">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">
                            Description
                        </label>

                        <input type="text"
                               name="description"
                               class="form-control"
                               maxlength="200"
                               placeholder="Enter keyword"
                               value="<?= escape($description) ?>">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">
                            Release Year
                        </label>

                        <input type="number"
                               name="year"
                               class="form-control"
                               min="1950"
                               max="2100"
                               placeholder="Example: 2024"
                               value="<?= escape($year) ?>">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">
                            Minimum Rating
                        </label>

                        <select name="rating"
                                class="form-select">

                            <option value="">Any rating</option>

                            <?php for ($i = 1; $i <= 10; $i++): ?>

                                <option value="<?= $i ?>"
                                    <?= $rating === (string)$i
                                        ? 'selected' : '' ?>>

                                    <?= $i ?>/10 or above

                                </option>

                            <?php endfor; ?>

                        </select>
                    </div>

                </div>

                <button type="submit" class="btn btn-primary">
                    Search Games
                </button>

                <a href="search-games.php"
                   class="btn btn-secondary">
                    Reset
                </a>

            </form>

        </div>
    </div>

    <h4>Search Results (<?= $result->num_rows ?>)</h4>

    <div class="table-responsive">

        <table class="table table-striped table-bordered">

            <thead class="table-dark">
                <tr>
                    <th>Game Name</th>
                    <th>Description</th>
                    <th>Release Date</th>
                    <th>Rating</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>

            <?php if ($result->num_rows > 0): ?>

                <?php while ($game = $result->fetch_assoc()): ?>

                    <tr>
                        <td>
                            <?= escape($game['game_name']) ?>
                        </td>

                        <td>
                            <?= escape($game['game_description']) ?>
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
                        </td>
                    </tr>

                <?php endwhile; ?>

            <?php else: ?>

                <tr>
                    <td colspan="5" class="text-center">
                        No matching games found.
                    </td>
                </tr>

            <?php endif; ?>

            </tbody>

        </table>

    </div>

</div>

</body>
</html>

<?php $stmt->close(); ?>