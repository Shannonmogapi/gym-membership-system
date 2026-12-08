<?php

declare(strict_types=1);

require_once __DIR__ . '/session.php';

function require_login(): void
{
    if (!isset($_SESSION['staff_id'])) {
        header('Location: login.php');
        exit;
    }
}