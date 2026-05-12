<?php
// Database connection
$host = "localhost";
$dbname = "calorie_tracker";
$username = "root";
$password = "";

$conn = new mysqli($host, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get JSON data from the request
$data = json_decode(file_get_contents("php://input"), true);

$response = ["success" => false]; // Default response

// Check if username and exercises data exist
if (isset($data["username"]) && isset($data["exercises"])) {
    $username = $data["username"];

    // Retrieve user_id based on the username
    $userQuery = $conn->prepare("SELECT user_id FROM users WHERE username = ?");
    $userQuery->bind_param("s", $username);
    $userQuery->execute();
    $userResult = $userQuery->get_result();

    if ($userResult->num_rows > 0) {
        // Fetch user_id
        $user = $userResult->fetch_assoc();
        $user_id = $user["user_id"];

        // Prepare SQL statement for inserting exercises
        $stmt = $conn->prepare("INSERT INTO exercises (user_id, exercise_number, exercise_name, sets, reps) VALUES (?, ?, ?, ?, ?)");

        foreach ($data["exercises"] as $exercise) {
            $number = $exercise["number"];
            $name = $exercise["name"];
            $sets = $exercise["sets"];
            $reps = $exercise["reps"];

            // Bind parameters and execute the insert statement
            $stmt->bind_param("issii", $user_id, $number, $name, $sets, $reps);

            if ($stmt->execute()) {
                $response["success"] = true;
            } else {
                $response["error"] = $stmt->error;
                break;
            }
        }
        
        $stmt->close();
    } else {
        $response["error"] = "User not found.";
    }

    $userQuery->close();
}

$conn->close();
echo json_encode($response);
?>
