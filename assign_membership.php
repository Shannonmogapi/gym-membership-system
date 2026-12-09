<?php

require_once 'includes/auth.php';
require_once 'includes/helpers.php';

require_login();

require_once 'includes/db.php';

// Retrieve registered members

$sql = "SELECT * FROM members";

$members = $conn->query($sql);

// Retrieve available membership plans

$sql = "SELECT * FROM membership";

$membershipPlans = $conn->query($sql);

$pageTitle = "Assign Membership";
$activePage = "assign_membership";

require 'includes/header.php';

?>

<h1>Assign Membership</h1>

<form method="POST" action="assign_membership.php">

    <label>Select Member:</label>

    <select name="member_id" required>

        <option value="">Select Member</option>

        <?php while ($row = $members->fetch_assoc()) { ?>

            <option value="<?php echo $row["member_id"]; ?>">

                <?php
                echo htmlspecialchars($row["first_name"]);
                echo " ";
                echo htmlspecialchars($row["surname"]);
                ?>

            </option>

        <?php } ?>

    </select>

    <br><br>

    <label>Select Membership:</label>

    <select name="membership_id" required>

        <option value="">Select Membership</option>

        <?php while ($row = $membershipPlans->fetch_assoc()) { ?>

            <option value="<?php echo $row["membership_id"]; ?>">

                <?php
                echo htmlspecialchars($row["membership_type"]);
                echo " - ";
                echo $row["duration_months"] . " Months";
                echo " - €" . $row["price"];
                ?>

            </option>

        <?php } ?>

    </select>

    <br><br>

    <label>Membership Start Date:</label>

    <input type="date" name="start_date" required>

    <br><br>

    <input type="hidden" name="csrf_token"
           value="<?php echo csrf_token(); ?>">

    <input type="submit"
           name="assign"
           value="Assign Membership">

</form>

<?php

$conn->close();

require 'includes/footer.php';

?>