<?php

require_once 'includes/helpers.php';

if ($_SERVER["REQUEST_METHOD"] != "POST" ||
    !has_valid_csrf_token($_POST["csrf_token"] ?? null)) {
    exit("Invalid request.");
}

$_SESSION = array();
session_destroy();

header("Location: login.php");
exit();