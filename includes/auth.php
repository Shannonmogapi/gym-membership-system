<?php

require_once __DIR__ . '/session.php';

function require_login()
{
    if (isset($_SESSION["lastAccessed"]) &&
        time() - $_SESSION["lastAccessed"] >= 600) {

        $_SESSION = array();
        session_destroy();
    }

    if (!isset($_SESSION["staff_id"])) {
        header("Location: login.php");
        exit();
    }

    $_SESSION["lastAccessed"] = time();
}