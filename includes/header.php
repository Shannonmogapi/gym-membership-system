<?php

declare(strict_types=1);

require_once __DIR__ . '/helpers.php';

$pageTitle = $pageTitle ?? 'Gym Membership System';
$activePage = $activePage ?? '';
$staffUsername = $_SESSION['staff_username'] ?? 'Staff';
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= h($pageTitle) ?> | Gym Membership System</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header class="site-header">
        <a class="brand" href="dashboard.php">Gym Membership System</a>
        <nav class="main-nav" aria-label="Main navigation">
            <a href="dashboard.php"<?= $activePage === 'dashboard' ? ' aria-current="page"' : '' ?>>Dashboard</a>
            <a href="members.php"<?= $activePage === 'members' ? ' aria-current="page"' : '' ?>>Members</a>
            <a href="memberships.php"<?= $activePage === 'memberships' ? ' aria-current="page"' : '' ?>>Memberships</a>
            <a href="assign_membership.php"
<?php if ($activePage == "assign_membership") {
    echo 'aria-current="page"';
} ?>>
    Assign Membership
</a>
        </nav>
        <div class="account">
            <span><?= h((string) $staffUsername) ?></span>
        </div>
        <form method="POST" action="logout.php">
    <input type="hidden" name="csrf_token"
           value="<?php echo csrf_token(); ?>">
    <button type="submit">Logout</button>
</form>
    </header>
    <main class="container">