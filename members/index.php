<?php>
include "dbcon.php";

$sql = "SELECT * FROM members";
$result = mysqli_query($conn,$sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gym Member Registration</title>
    <link rel="stylesheet">
</head>
<body>
    <div class="container">

    <h2 align="center">Gym Member Registration</h2>
    <br>
    <form action="registerMember.php" method="POST">

    <div class="form-group">
        <label>First Name:</label>
        <input type="text" class="form-control"
        name="first_name" required>
    </div>
    
     <div class="form-group">
        <label>Surname:</label>
        <input type="text" class="form-control"
        name="surname" required>
    </div>

     <div class="form-group">
        <label>Email:</label>
        <input type="text" class="form-control"
        name="email" required>
    </div>

     <div class="form-group">
        <label>Phone Number:</label>
        <input type="text" class="form-control"
        name="phone_number" required>
    </div>

    <button type="submit" class="btn btn-success"
    Register Member>
    </button>

    </form>    

    <br>

    <?php
    if (isset($_GET["message"])) {
        echo "<p>" . htmlspecialchars($_GET["message"]) . "</p>";
    }
    ?>

    <h2>Registered Members</h2>
    <table class="table table-bordered">
        <tr>
            <th>ID</th>
            <th>First Name</th>
            <th>Surname</th>
            <th>Email</th>
            <th>Phone Number</th>
        </tr>

        <?php
        while ($row = mysqli_fetch_assoc($result)) {
        ?>

        <tr>
            <td><?php echo htmlspecialchars($row["member_id"]); ?></td>
            <td><?php echo htmlspecialchars($row["first_name"]); ?></td>
            <td><?php echo htmlspecialchars($row["surname"]); ?></td>
            <td><?php echo htmlspecialchars($row["email"]); ?></td>
            <td><?php echo htmlspecialchars($row["phone_number"]); ?></td>
        </tr>   
        
        <?php
        }
        ?>

</table>
</div>


    
</body>
</html>

<?php
mysqli_close($conn);
?>