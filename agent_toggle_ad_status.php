<?php
session_start();

// Check if user is logged in as agent
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Agent') {
    // Redirect to login page if not logged in as agent
    header("Location: signin_process.php");
    exit();
}

// Include database connection
include 'db_connection.php';

// Get ad ID from the form submission
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['ad_id'])) {
    $ad_id = $_POST['ad_id'];

    // Fetch the current status of the ad
    $query_fetch_status = "SELECT Status FROM Advertisement WHERE Ad_id = '$ad_id'";
    $result = mysqli_query($conn, $query_fetch_status);

    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $current_status = $row['Status'];

        // Toggle the status between "Up" and "Down"
        $new_status = ($current_status === 'Up') ? 'Down' : 'Up';

        // Update the status of the ad
        $query_update_status = "UPDATE Advertisement SET Status = '$new_status' WHERE Ad_id = '$ad_id'";
        mysqli_query($conn, $query_update_status);
    }
}

// Redirect back to the active ads page
header("Location: agent_active_ads.php");
exit();
?>
