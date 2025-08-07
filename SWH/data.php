<?php
    $servername = "localhost";
    $username = "root";
    $password = "";
    $database = "swh";

    $conn = new mysqli($servername, $username, $password, $database);

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $Your_name = $_POST['name'];
    $Email = $_POST['email'];
    $Skill_You_Can_Offer = $_POST['skill-offer'];
    $Your_Skill_Level = $_POST['skill-level'];
    $Skill_You_Want_To_Learn = $_POST['skill-want'];
    $Location = $_POST['location'];
    $Availability = $_POST['availability'];

    // Insert data into database
    $sql = "INSERT INTO skills (Your_name, Email, Skill_You_Can_Offer, Your_Skill_Level, Skill_You_Want_To_Learn, Location, Availability)
    VALUES ('$Your_name', '$Email', '$Skill_You_Can_Offer', '$Your_Skill_Level', '$Skill_You_Want_To_Learn', '$Location', '$Availability')";

    if ($conn->query($sql) === TRUE) {

        echo "<script>alert('skills complete');</script>";

        echo "<script>window.setTimeout(function(){ window.location.href = 'index.html'; }, 1000);</script>";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
?>