<?php

require_once 'includes/auth.php';
require_once 'includes/helpers.php';

require_login();

require_once 'includes/db.php';

$message = "";

if (isset($_POST["assign"])) {

    $memberId = filter_var(
        $_POST["member_id"] ?? "",
        FILTER_VALIDATE_INT
    );

    $membershipId = filter_var(
        $_POST["membership_id"] ?? "",
        FILTER_VALIDATE_INT
    );

    $startDate = $_POST["start_date"] ?? "";

    $date = is_string($startDate)
        ? DateTime::createFromFormat("!Y-m-d", $startDate)
        : false;

    if (!has_valid_csrf_token($_POST["csrf_token"] ?? null) ||
        !$memberId || $memberId <= 0 ||
        !$membershipId || $membershipId <= 0 ||
        !$date ||
        $date->format("Y-m-d") != $startDate) {

        $message = "Invalid membership details.";

    } else {

        $sql = "UPDATE members
                SET membership_id = ?, start_date = ?
                WHERE member_id = ?";

        try {

            $stmt = $conn->prepare($sql);

            $stmt->bind_param(
                "isi",
                $membershipId,
                $startDate,
                $memberId
            );

            $stmt->execute();

            if ($stmt->affected_rows > 0) {
                $message = "Membership assigned successfully.";
            } else {
                $message = "No membership changes were made.";
            }

            $stmt->close();

        } catch (mysqli_sql_exception $e) {

            $message = "Unable to assign membership.";
        }
    }
}

$sql = "SELECT * FROM members";

$members = $conn->query($sql);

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
<p><?php echo htmlspecialchars($message); ?></p>

<?php

$conn->close();

require 'includes/footer.php';

?>