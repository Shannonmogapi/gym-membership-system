<?php

require_once 'includes/auth.php';

require_login();

require_once 'includes/db.php';

$message = "";

$prices = array(
    "Standard Day" => array(
        1 => 20,
        6 => 100,
        12 => 180
    ),
    "Standard Full" => array(
        1 => 30,
        6 => 150,
        12 => 280
    ),
    "Standard Plus Swimming" => array(
        1 => 40,
        6 => 200,
        12 => 360
    )
);


if (isset($_POST["submit"])) {

    $membershipType = $_POST["membership_type"] ?? "";
    $duration = $_POST["duration_months"] ?? "";

   
    if (is_string($membershipType) &&
        is_string($duration) &&
        isset($prices[$membershipType][$duration])) {

        $price = $prices[$membershipType][$duration];

        $sql = "INSERT INTO membership
                (membership_type, price, duration_months)
                VALUES (?, ?, ?)";

        $stmt = $conn->prepare($sql);

        $stmt->bind_param("sdi",
            $membershipType, $price, $duration);

        $stmt->execute();

        $message = "Membership added successfully.";

        $stmt->close();

    } else {
        $message = "Please select a valid membership.";
    }
}


$sql = "SELECT * FROM membership";

$result = $conn->query($sql);

?>

<?php

$pageTitle = "Memberships";
$activePage = "memberships";

require 'includes/header.php';

?>

    <h1>Add Membership Plan</h1>

    <form method="POST" action="memberships.php">

        <label>Membership Type:</label>

        <select name="membership_type"
                id="membershipType"
                onchange="updatePrice()"
                required>

            <option value="">Select Membership</option>

            <?php foreach ($prices as $type => $planPrices) { ?>

                <option value="<?php echo $type; ?>">
                    <?php echo $type; ?>
                </option>

            <?php } ?>

        </select>

        <br><br>

        <label>Duration:</label>

        <input type="radio"
               name="duration_months"
               value="1"
               onchange="updatePrice()"
               required> 1 Month

        <input type="radio"
               name="duration_months"
               value="6"
               onchange="updatePrice()"> 6 Months

        <input type="radio"
               name="duration_months"
               value="12"
               onchange="updatePrice()"> 12 Months

        <br><br>

        <label>Price (€):</label>

        <input type="text"
               id="price"
               value="0.00"
               readonly>

        <br><br>

        <input type="submit"
               name="submit"
               value="Add Membership">

    </form>

    <p><?php echo $message; ?></p>
    <h2>Available Membership Plans</h2>

<table border="1">

    <tr>
        <th>Membership ID</th>
        <th>Membership Type</th>
        <th>Duration (Months)</th>
        <th>Price (€)</th>
    </tr>

    <?php while ($row = $result->fetch_assoc()) { ?>

        <tr>
            <td><?php echo $row["membership_id"]; ?></td>

            <td><?php echo htmlspecialchars($row["membership_type"]); ?></td>

            <td><?php echo $row["duration_months"]; ?></td>

            <td><?php echo $row["price"]; ?></td>
        </tr>

    <?php } ?>

</table>

<?php $conn->close(); ?>

    <script>

        var prices = <?php echo json_encode($prices); ?>;

        function updatePrice()
        {
            var membershipType =
                document.getElementById("membershipType").value;

            var duration =
                document.querySelector(
                    'input[name="duration_months"]:checked'
                );

            var price = 0;

            if (membershipType != "" && duration != null) {
                price = prices[membershipType][duration.value];
            }

            document.getElementById("price").value =
                price.toFixed(2);
        }

    </script>

<?php require 'includes/footer.php'; ?>