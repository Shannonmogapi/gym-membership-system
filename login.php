<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/database.php';

if (isset($_SESSION['staff_id'])) {
    header('Location: dashboard.php');
    exit;
}

$error = '';
$username = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!has_valid_csrf_token($_POST['csrf_token'] ?? null)) {
        $error = 'Your session expired. Please try again.';
    } else {
        $usernameInput = $_POST['username'] ?? '';
        $password = $_POST['password'] ?? '';

        if (!is_string($usernameInput) || !is_string($password)) {
            $error = 'Enter a valid username and password.';
        } else {
            $username = trim($usernameInput);

            try {
                $pdo = database_connection_or_error_page();
                $statement = $pdo->prepare(
                    'SELECT id, username, password_hash FROM staff WHERE username = :username AND is_active = 1 LIMIT 1'
                );
                $statement->execute(['username' => $username]);
                $staff = $statement->fetch();
            } catch (PDOException $exception) {
                show_database_query_error($exception);
            }

            if ($staff && password_verify($password, $staff['password_hash'])) {
                session_regenerate_id(true);
                $_SESSION['staff_id'] = (int) $staff['id'];
                $_SESSION['staff_username'] = $staff['username'];
                header('Location: dashboard.php');
                exit;
            }

            $error = 'Invalid username or password.';
        }
    }
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Staff login | Gym Membership System</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="login-page">
    <main class="login-card">
        <h1>Staff login</h1>
        <p class="muted">Sign in to manage the gym.</p>
        <?php if ($error !== ''): ?>
            <p class="alert" role="alert"><?= h($error) ?></p>
        <?php endif; ?>
        <form method="post" action="login.php">
            <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
            <label for="username">Username</label>
            <input id="username" name="username" type="text" maxlength="100" autocomplete="username" required value="<?= h($username) ?>">

            <label for="password">Password</label>
            <input id="password" name="password" type="password" autocomplete="current-password" required>

            <button class="button" type="submit">Log in</button>
        </form>
    </main>
</body>
</html>