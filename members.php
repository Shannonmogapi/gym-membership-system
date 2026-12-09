<?php

require_once 'includes/auth.php';

require_login();

require_once 'includes/db.php';

$sql = "SELECT * FROM members";

$result = $conn->query($sql);

$pageTitle = "Members";
$activePage = "members";

require 'includes/header.php';

?>

<h1>Gym Member Registration</h1>

<form action="registerMember.php" method="POST">

    <label>First Name:</label>
    <input type="text" name="first_name" required>

    <br><br>

    <label>Surname:</label>
    <input type="text" name="surname" required>

    <br><br>

    <label>Email:</label>
    <input type="email" name="email" required>

    <br><br>

    <label>Phone Number:</label>
    <input type="text" name="phone_number" required>

    <br><br>

    <input type="hidden" name="csrf_token"
           value="<?php echo csrf_token(); ?>">

    <input type="submit" value="Register Member">

</form>

<?php

if (isset($_GET["message"]) && is_string($_GET["message"])) {
    echo "<p>" . htmlspecialchars($_GET["message"]) . "</p>";
}

?>

<h2>Registered Members</h2>

<table border="1">

    <tr>
        <th>ID</th>
        <th>First Name</th>
        <th>Surname</th>
        <th>Email</th>
        <th>Phone Number</th>
    </tr>

    <?php while ($row = $result->fetch_assoc()) { ?>

        <tr>
            <td><?php echo $row["member_id"]; ?></td>

            <td><?php echo htmlspecialchars($row["first_name"]); ?></td>

            <td><?php echo htmlspecialchars($row["surname"]); ?></td>

            <td><?php echo htmlspecialchars($row["email"]); ?></td>

            <td><?php echo htmlspecialchars($row["phone_number"]); ?></td>
        </tr>

    <?php } ?>

</table>

<?php

$conn->close();

require 'includes/footer.php';

?>