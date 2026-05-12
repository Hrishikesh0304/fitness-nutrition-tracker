<?php
include 'db_connect.php';  // Include your database connection

// Get the username from the URL parameter
$username = isset($_GET['username']) ? $_GET['username'] : '';

// Check if the username is provided
if ($username) {
    // Fetch the user ID based on the username
    $userQuery = "SELECT user_id, email FROM users WHERE username = ?";
    $stmt = $conn->prepare($userQuery);
    $stmt->bind_param('s', $username);
    $stmt->execute();
    $userResult = $stmt->get_result();

    if ($userResult->num_rows > 0) {
        $user = $userResult->fetch_assoc();
        $user_id = $user['user_id'];

        // Initialize an array to hold the user profile data
        $userData = [];

        // User basic information
        $userData['username'] = $username;
        $userData['email'] = $user['email'];


        // Fetch user details from `user_details`
        $detailsQuery = "SELECT gender, dob, height, weight, goal_weight, daily_calories, bmi, activity, goal FROM user_details WHERE user_id = ?";
        $stmt = $conn->prepare($detailsQuery);
        $stmt->bind_param('i', $user_id);
        $stmt->execute();
        $detailsResult = $stmt->get_result();
        if ($detailsResult->num_rows > 0) {
            $details = $detailsResult->fetch_assoc();
            $userData['gender'] = $details['gender'];
            $userData['dob'] = $details['dob'];
            $userData['height'] = $details['height'];
            $userData['weight'] = $details['weight'];
            $userData['goal_weight'] = $details['goal_weight'];
            $userData['daily_calories'] = $details['daily_calories'];
            $userData['bmi'] = $details['bmi'];
            $userData['activity'] = $details['activity'];
            $userData['goal'] = $details['goal'];
        }

        // Return the user data as JSON
        echo json_encode($userData);
    } else {
        // Return an error if no user is found with the provided username
        echo json_encode(['error' => 'No user found with the provided username']);
    }
} else {
    // Return an error if username is not provided
    echo json_encode(['error' => 'Username is required']);
}

// Close the connection
$conn->close();
?>
