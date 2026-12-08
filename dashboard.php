<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/helpers.php';

require_login();

$pageTitle = 'Dashboard';
$activePage = 'dashboard';
require __DIR__ . '/includes/header.php';
?>
<h1>Dashboard</h1>
<p class="muted">Welcome, <?= h((string) ($_SESSION['staff_username'] ?? 'Staff')) ?>.</p>
<p>Use the navigation to open the Members or Memberships page.</p>

<?php require __DIR__ . '/includes/footer.php'; ?>