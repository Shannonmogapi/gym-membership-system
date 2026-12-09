<?php

require_once 'includes/auth.php';

require_login();

require_once 'includes/db.php';

date_default_timezone_set("Europe/Dublin");

$today = new DateTime("today");

$sql = "SELECT members.*,
               membership.membership_type,
               membership.duration_months
        FROM members
        LEFT JOIN membership
        ON members.membership_id = membership.membership_id";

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
        <th>Membership</th>
<th>Start Date</th>
<th>Expiry Date</th>
<th>Status</th>
    </tr>

    <?php while ($row = $result->fetch_assoc()) {

    $expiryDate = "-";
    $status = "Unassigned";

    if ($row["start_date"] != NULL &&
        $row["membership_type"] != NULL) {

        $startDate = new DateTime($row["start_date"]);

        $expiry = new DateTime($row["start_date"]);

        $duration = $row["duration_months"];

        $expiry->modify("+" . $duration . " months");

        
        if ($expiry->format("d") != $startDate->format("d")) {
            $expiry->modify("last day of previous month");
        }

        $expiryDate = $expiry->format("d/m/Y");

        if ($today < $startDate) {

            $status = "Scheduled";

        } elseif ($today >= $expiry) {

            $status = "Expired";

        } else {

            $status = "Active";
        }
    }

?>

        <tr>
            <td><?php echo $row["member_id"]; ?></td>

            <td><?php echo htmlspecialchars($row["first_name"]); ?></td>

            <td><?php echo htmlspecialchars($row["surname"]); ?></td>

            <td><?php echo htmlspecialchars($row["email"]); ?></td>

            <td><?php echo htmlspecialchars($row["phone_number"]); ?></td>
            <td>
    <?php echo htmlspecialchars(
        $row["membership_type"] ?? "Unassigned"
    ); ?>
</td>

<td>
    <?php echo htmlspecialchars(
        $row["start_date"] ?? "-"
    ); ?>
</td>

<td><?php echo $expiryDate; ?></td>

<td><?php echo $status; ?></td>
        </tr>

    <?php } ?>

</table>

<?php

$conn->close();

require 'includes/footer.php';

?>