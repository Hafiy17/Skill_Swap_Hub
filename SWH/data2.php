<?php
header('Content-Type: application/json');

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "swh";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode(["error" => "Database connection failed"]);
    exit;
}

$sql = "SELECT Your_name, Email, Skill_You_Can_Offer, Your_Skill_Level, Skill_You_Want_To_Learn, Location, Availability FROM skills";
$result = $conn->query($sql);

$skills = [];

if ($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $skills[] = [
            "name" => $row["Your_name"],
            "email" => $row["Email"],
            "skillOffer" => $row["Skill_You_Can_Offer"],
            "skillLevel" => $row["Your_Skill_Level"],
            "skillWant" => $row["Skill_You_Want_To_Learn"],
            "location" => $row["Location"],
            "availability" => $row["Availability"],
            "timestamp" => "" // Optional
        ];
    }
}

$conn->close();

echo json_encode($skills);
