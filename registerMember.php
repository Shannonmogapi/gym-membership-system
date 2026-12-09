<?php

require_once 'includes/auth.php';
require_once 'includes/helpers.php';

require_login();

require_once 'includes/db.php';

if ($_SERVER["REQUEST_METHOD"] != "POST" ||
    !has_valid_csrf_token($_POST["csrf_token"] ?? null)) {
    exit("Invalid request.");
}

$firstName = $_POST["first_name"] ?? "";
$surname = $_POST["surname"] ?? "";
$email = $_POST["email"] ?? "";
$phone = $_POST["phone_number"] ?? "";

if (!is_string($firstName) ||
    !is_string($surname) ||
    !is_string($email) ||
    !is_string($phone) ||
    trim($firstName) == "" ||
    trim($surname) == "" ||
    trim($phone) == "" ||
    !filter_var($email, FILTER_VALIDATE_EMAIL)) {

    header("Location: members.php?message=Invalid+member+details");
    exit();
}

$sql = "INSERT INTO members
        (first_name, surname, email, phone_number)
        VALUES (?, ?, ?, ?)";

try {

    $stmt = $conn->prepare($sql);

    $stmt->bind_param(
        "ssss",
        $firstName,
        $surname,
        $email,
        $phone
    );

    $stmt->execute();

    $stmt->close();
    $conn->close();

    header("Location: members.php?message=Member+registered+successfully");
    exit();

} catch (mysqli_sql_exception $e) {

    error_log($e->getMessage());

    header("Location: members.php?message=Unable+to+register+member");
    exit();
}