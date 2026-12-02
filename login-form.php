<?php
require_once 'auth.php';

$captcha = generateCaptcha();
$csrf = generateCsrfToken();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>My Games - Secure Login</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <style>
        body {
            background: #f0f2f5;
        }

        .login-box {
            max-width: 420px;
            margin: 80px auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        .captcha-box {
            background: #e9ecef;
            padding: 12px;
            text-align: center;
            font-size: 22px;
            font-weight: bold;
            border-radius: 6px;
        }
    </style>
</head>

<body>

<div class="login-box">

    <h2 class="text-center">My Games</h2>

    <p class="text-center text-muted">
        Secure Login
    </p>

    <?php if (!empty($_SESSION['login_error'])): ?>

        <div class="alert alert-danger">
            <?= escape($_SESSION['login_error']) ?>
        </div>

        <?php unset($_SESSION['login_error']); ?>

    <?php endif; ?>

    <form action="login.php" method="post">

        <input type="hidden"
               name="csrf_token"
               value="<?= escape($csrf) ?>">

        <div class="mb-3">
            <label class="form-label">Username</label>

            <input type="text"
                   name="username"
                   class="form-control"
                   autocomplete="username"
                   maxlength="100"
                   required>
        </div>

        <div class="mb-3">
            <label class="form-label">Password</label>

            <input type="password"
                   name="password"
                   class="form-control"
                   autocomplete="current-password"
                   required>
        </div>

        <div class="mb-3">

            <label class="form-label">
                Security CAPTCHA
            </label>

            <div class="captcha-box">
                <?= escape($captcha) ?> = ?
            </div>

            <input type="number"
                   name="captcha"
                   class="form-control mt-2"
                   placeholder="Enter your answer"
                   required>
        </div>

        <button type="submit"
                class="btn btn-success w-100">
            Login
        </button>

    </form>

    <p class="text-center text-muted mt-4 mb-0">
        My Games Management System
    </p>

</div>

</body>
</html>