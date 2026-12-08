<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/helpers.php';

require_login();

$pageTitle = 'Memberships';
$activePage = 'memberships';
require __DIR__ . '/includes/header.php';
?>
<h1>Memberships</h1>
<p class="empty-state">Membership plans will be managed here in a later step.</p>

<?php require __DIR__ . '/includes/footer.php'; ?>
