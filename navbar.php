<?php
// Ensure session is started once
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container-fluid">

    <!-- Brand -->
    <a class="navbar-brand fw-bold" href="index.php">List of ALL my games!!!</a>

    <!-- Mobile toggler -->
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
            data-bs-target="#mainNavbar" aria-controls="mainNavbar"
            aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <!-- Navbar Content -->
    <div class="collapse navbar-collapse" id="mainNavbar">
      <div class="ms-auto d-flex align-items-center">

        <!-- Search form -->
        <form class="d-flex me-3" action="search-games.php" method="post">
          <input class="form-control form-control-sm me-2"
                 type="text" name="keywords" placeholder="Search">
          <button class="btn btn-sm btn-outline-light" type="submit">Go!</button>
        </form>

        <!-- AJAX Features Menu -->
        <ul class="navbar-nav me-3">
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" id="ajaxDropdown"
               role="button" data-bs-toggle="dropdown" aria-expanded="false">
              AJAX Features
            </a>
            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="ajaxDropdown">
              <li><a class="dropdown-item" href="bootstrap-ajax-dropdown.html">Dropdown Example</a></li>
              <li><a class="dropdown-item" href="bootstrap-ajax-modal.html">Modal Example</a></li>
            </ul>
          </li>
        </ul>

        <!-- Login status -->
        <?php if (!empty($_SESSION['loggedin']) && $_SESSION['loggedin'] === true): ?>

          <span class="navbar-text text-white me-3">
            Logged in as: <strong><?= htmlspecialchars($_SESSION['username']) ?></strong>
          </span>

          <a class="btn btn-sm btn-outline-light me-2" href="games.php">
            My Games
          </a>

          <a class="btn btn-sm btn-danger" href="logout.php">
            Logout
          </a>

        <?php else: ?>

          <a class="btn btn-sm btn-outline-light" href="login-form.php">Login</a>

        <?php endif; ?>
      </div>
    </div>
  </div>
</nav>

<div class="container my-4">
