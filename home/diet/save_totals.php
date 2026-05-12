<?php

// Set the content type to JSON for the response
header('Content-Type: application/json');

// Check if the request method is POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    // Return an error message if the request is not POST
    echo json_encode(["error" => "Please use POST method"]);
    exit; // Exit to prevent further code execution
}

// Retrieve JSON data from the frontend
$input = json_decode(file_get_contents("php://input"), true);

// Validate the JSON input data
if (!isset($input['username'], $input['calories'], $input['proteins'], $input['fats'], $input['carbs'])) {
    echo json_encode(["error" => "Invalid input data"]);
    exit; // Exit to prevent further code execution
}

// Database connection settings
$servername = "localhost"; // Use localhost if you're running on the default port
$username = "root"; // Your database username
$password = ""; // Your database password
$dbname = "calorie_tracker"; // Your database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    echo json_encode(["error" => "Connection failed: " . $conn->connect_error]);
    exit; // Exit to prevent further code execution
}

// Function to get user ID by username
function getUserIdByUsername($username) {
    global $conn;

    // Prepare and execute SQL statement
    $stmt = $conn->prepare("SELECT user_id FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    
    if ($stmt->execute()) {
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            return $row['user_id']; // Return user ID
        } else {
            return null; // User not found
        }
    } else {
        return null; // Query execution failed
    }

    $stmt->close();
}

// Get user ID
$user_id = getUserIdByUsername($input['username']);

if ($user_id === null) {
    echo json_encode(["error" => "User not found"]);
    exit; // Exit if user not found
}

// Prepare and bind SQL statement for insertion
$stmt = $conn->prepare("INSERT INTO totals (user_id, calories, proteins, fats, carbs) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("idddd", $user_id, $input['calories'], $input['proteins'], $input['fats'], $input['carbs']);

// Execute statement and check for success
if ($stmt->execute()) {
    echo json_encode(["message" => "Data saved successfully"]);
} else {
    echo json_encode(["error" => "Failed to save data: " . $stmt->error]);
}

// Close statement and connection
$stmt->close();
$conn->close();

?>
