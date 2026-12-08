<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/helpers.php';

require_login();

$pageTitle = 'Members';
$activePage = 'members';
require __DIR__ . '/includes/header.php';
?>
<h1>Members</h1>
<p class="empty-state">Member management will be added in a later step.</p>

<?php require __DIR__ . '/includes/footer.php'; ?>