<?php

require_once 'includes/db.php';

$message = "";

// Membership prices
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

// Check if the form has been submitted
if (isset($_POST["submit"])) {

    $membershipType = $_POST["membership_type"] ?? "";
    $duration = $_POST["duration_months"] ?? "";

    // Check that the selected membership exists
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

$conn->close();

?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Gym Memberships</title>
</head>
<body>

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

</body>
</html>