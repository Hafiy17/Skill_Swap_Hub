
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Skills Management</title>
    <link rel="stylesheet" href="admin.css">
</head>
<body>
    <h2>skills</h2>
    <table>
        <tr>
            <th>No.</th>
            <th>Your name</th>
            <th>Email</th>
            <th>Skill You Can Offer</th>
            <th>Your Skill Level</th>
            <th>Skill You Want To Learn</th>
            <th>Location</th>
            <th>Availability</th>
        </tr>
        <?php
    
    $servername = "localhost";
    $username = "root"; // Change to your MySQL username
    $password = ""; // Change to your MySQL password
    $dbname = "swh";

    $conn = new mysqli($servername, $username, $password, $dbname);

    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Query skills table
    $sql = "SELECT Your_name, Email, Skill_You_Can_Offer, Your_Skill_Level, Skill_You_Want_To_Learn, Location, Availability FROM skills";
    $result = $conn->query($sql);

    // Check for errors
    if (!$result) {
        die("Query failed: " . $conn->error);
    }
    // Counter for serial numbers
    $serialNumber = 1;

    // Check if there are any rows returned
    if ($result->num_rows > 0) {
        // Output data of each row
        while($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>".$serialNumber."</td>";
            echo "<td>".$row["Your_name"]."</td>";
            echo "<td>".$row["Email"]."</td>";
            echo "<td>".$row["Skill_You_Can_Offer"]."</td>";
            echo "<td>".$row["Your_Skill_Level"]."</td>";
            echo "<td>".$row["Skill_You_Want_To_Learn"]."</td>";
            echo "<td>".$row["Location"]."</td>";
            echo "<td>".$row["Availability"]."</td>";
            echo "</tr>";
            $serialNumber++; // Increment serial number for next row
        }
    } else {
    }
    $conn->close();
?>

    </table>
</body>
</html>