<?php
// Database connection settings
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "calorie_tracker"; // Use the database name you created

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Retrieve JSON data from the frontend
$input = json_decode(file_get_contents("php://input"), true);

// Prepare and bind SQL statement
$stmt = $conn->prepare("INSERT INTO totals (calories, proteins, fats, carbs) VALUES (?, ?, ?, ?)");
$stmt->bind_param("dddd", $input['calories'], $input['proteins'], $input['fats'], $input['carbs']);

// Execute statement and check for success
if ($stmt->execute()) {
    echo json_encode(["message" => "Data saved successfully"]);
} else {
    echo json_encode(["error" => "Failed to save data"]);
}

$stmt->close();
$conn->close();
?>
