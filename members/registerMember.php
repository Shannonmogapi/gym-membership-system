
<?php

include "dbcon.php";

// Get information from the form
$first_name = $_POST["first_name"];
$surname = $_POST["surname"];
$email = $_POST["email"];
$phone = $_POST["phone_number"];

// Insert member into database
$sql = "INSERT INTO members
(first_name, surname, email, phone_number)
VALUES (?, ?, ?, ?)";

$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param(
    $stmt,
    "ssss",
    $first_name,
    $surname,
    $email,
    $phone
);

if (mysqli_stmt_execute($stmt)) {

    header("Location: index.php?message=Member+registered+successfully");
    exit();

} else {

    echo "Error registering member: " . mysqli_error($conn);

}

mysqli_stmt_close($stmt);
mysqli_close($conn);

?>
