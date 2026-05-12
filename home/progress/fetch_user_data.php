<?php
include 'db_connect.php';  // Include your database connection

// Get the username from the URL parameter
$username = isset($_GET['username']) ? $_GET['username'] : '';

// Check if the username is provided
if ($username) {
    // Fetch the user ID based on the username
    $userQuery = "SELECT user_id FROM users WHERE username = ?";
    $stmt = $conn->prepare($userQuery);
    $stmt->bind_param('s', $username);
    $stmt->execute();
    $userResult = $stmt->get_result();

    if ($userResult->num_rows > 0) {
        $user = $userResult->fetch_assoc();
        $user_id = $user['user_id'];

        // Fetch the user data from different tables (users, profiles, details, totals, exercises)
        $userData = [];

        // User information
        $userData['username'] = $username;

        // Fetch profile information
        $profileQuery = "SELECT * FROM user_profiles WHERE user_id = ?";
        $stmt = $conn->prepare($profileQuery);
        $stmt->bind_param('i', $user_id);
        $stmt->execute();
        $profileResult = $stmt->get_result();
        if ($profileResult->num_rows > 0) {
            $profile = $profileResult->fetch_assoc();
            $userData['bio'] = $profile['bio'];
            $userData['profile_picture'] = $profile['profile_picture'];
        }

        // Fetch user details information
        $detailsQuery = "SELECT * FROM user_details WHERE user_id = ?";
        $stmt = $conn->prepare($detailsQuery);
        $stmt->bind_param('i', $user_id);
        $stmt->execute();
        $detailsResult = $stmt->get_result();
        if ($detailsResult->num_rows > 0) {
            $details = $detailsResult->fetch_assoc();
            $userData['goal'] = $details['goal'];
            $userData['activity'] = $details['activity'];
            $userData['gender'] = $details['gender'];
            $userData['dob'] = $details['dob'];
            $userData['height'] = $details['height'];
            $userData['weight'] = $details['weight'];
            $userData['goal_weight'] = $details['goal_weight'];
            $userData['daily_calories'] = $details['daily_calories'];
            $userData['bmi'] = $details['bmi'];
        }

        // Fetch calorie totals information
        $totalsQuery = "SELECT * FROM totals WHERE user_id = ?";
        $stmt = $conn->prepare($totalsQuery);
        $stmt->bind_param('i', $user_id);
        $stmt->execute();
        $totalsResult = $stmt->get_result();
        if ($totalsResult->num_rows > 0) {
            $totals = $totalsResult->fetch_assoc();
            $userData['calories'] = $totals['calories'];
            $userData['proteins'] = $totals['proteins'];
            $userData['fats'] = $totals['fats'];
            $userData['carbs'] = $totals['carbs'];
        }

        // Fetch exercise data
        $exercisesQuery = "SELECT * FROM exercises WHERE user_id = ?";
        $stmt = $conn->prepare($exercisesQuery);
        $stmt->bind_param('i', $user_id);
        $stmt->execute();
        $exercisesResult = $stmt->get_result();
        $exercises = [];
        while ($exercise = $exercisesResult->fetch_assoc()) {
            $exercises[] = $exercise;
        }
        $userData['exercises'] = $exercises;

        // Return the user data as JSON
        echo json_encode($userData);
    } else {
        echo json_encode(['error' => 'No user found with the provided username']);
    }
} else {
    echo json_encode(['error' => 'Username is required']);
}

// Close connection
$conn->close();
?>
