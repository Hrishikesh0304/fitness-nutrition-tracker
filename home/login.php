<?php
// Allow CORS (add these lines before any other code)
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type");
 
// Database connection settings
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "calorie_tracker"; // Use the database name you created

// Create a connection
$conn = new mysqli($servername, $username, $password, $dbname);


// Check the connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get data from the POST request
$data = json_decode(file_get_contents('php://input'), true);
var_dump($data);
// Check if the data is valid
if (!$data) {
    echo "Error: Invalid or empty data received.";
    exit;
}

// Extract user data from the request
$user_name = $data['username'];  // username key
$email = $data['email'];  // email key
$password = password_hash($data['password'], PASSWORD_DEFAULT);  // password key
$goal = $data['goal'];  // goal key
$results = $data['results'];  // results key
$activity = $data['activity'];  // activity key
$gender = $data['gender'];  // gender key
$dob = $data['dob'];  // dob key
$height = $data['height'];  // height key
$weight = $data['weight'];  // weight key
$goalWeight = $data['goalWeight'];  // goalWeight key
$dailyCalories = $data['dailyCalories'];  // dailyCalories key
$bmi = $data['bmi'];  // bmi key

// Insert user data into the users table
$userInsertQuery = "INSERT INTO users (username, email, password) VALUES (?, ?, ?)";
$stmt = $conn->prepare($userInsertQuery);
$stmt->bind_param("sss", $user_name, $email, $password);

// Execute the user insert and check if it was successful
if ($stmt->execute()) {
    // Get the last inserted user ID
    $userId = $stmt->insert_id;

    // Now, insert additional user details into the user_details table
    $detailsInsertQuery = "INSERT INTO user_details (user_id, goal, results, activity, gender, dob, height, weight, goal_weight, daily_calories, bmi) 
                           VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($detailsInsertQuery);
    $stmt->bind_param("issssssddds", $userId, $goal, $results, $activity, $gender, $dob, $height, $weight, $goalWeight, $dailyCalories, $bmi);

    // Execute the details insert and check if it was successful
    if ($stmt->execute()) {
        echo "User and details inserted successfully!";
    } else {
        echo "Error inserting user details: " . $stmt->error;
    }

} else {
    echo "Error inserting user: " . $stmt->error;
}

// Close the statement and connection
$stmt->close();
$conn->close();
?>
