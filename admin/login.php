<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/auth.php';

startSession();

if (isLoggedIn()) {
    redirect(adminUrl('dashboard.php'));
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrfCheck()) {
        $error = 'Invalid security token. Please try again.';
    } else {
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        if (login($username, $password)) {
            redirect(adminUrl('dashboard.php'));
        }

        $error = 'Invalid username or password.';
    }
}

$token = csrfToken();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login — Atiqa Admin</title>
  <link rel="stylesheet" href="assets/admin.css">
</head>
<body>
  <div class="login-page">
    <div class="login-card">
      <h1>Atiqa Admin</h1>
      <p class="subtitle">Sign in to manage your portfolio</p>

      <?php if ($error !== ''): ?>
        <div class="alert alert-danger" role="alert"><?= e($error) ?></div>
      <?php endif; ?>

      <form method="post" action="login.php" autocomplete="off" novalidate>
        <input type="hidden" name="_csrf" value="<?= e($token) ?>">

        <label for="username">Username</label>
        <input type="text" id="username" name="username" required autofocus
               value="<?= e($_POST['username'] ?? '') ?>">

        <label for="password">Password</label>
        <input type="password" id="password" name="password" required>

        <button type="submit" class="btn btn-primary">Sign in</button>
      </form>
    </div>
  </div>
</body>
</html>
