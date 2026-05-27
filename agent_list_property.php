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

// Fetch user details from session
$user_id = $_SESSION['user_id'];

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve property ID from form
    $property_id = $_POST['property_id'];
    $Price=$_POST['Price'];
    $currentDate = date('Y-m-d');
    $randDays = rand(5, 10);
    $endDate=date('Y-m-d', strtotime($currentDate. ' + '.$randDays.'days'));
    
    // Retrieve advertisement data from form
    $start_date = $currentDate;
    $end_date = $endDate;
    $budget = $Price;

    // Insert data into advertisement table
    $query_insert_ad = "INSERT INTO Advertisement (Start_date, End_date, Budget, Status, Property_id) VALUES ('$start_date', '$end_date', '$budget', 'Up', '$property_id')";
    $result_insert_ad = mysqli_query($conn, $query_insert_ad);

    // Check if insertion was successful
    if ($result_insert_ad) {
        // Update property status to "Listed"
        $query_update_property_status = "UPDATE Property SET Status = 'Listed', Agent_id = '$user_id' WHERE Property_id = '$property_id'";
        $result_update_property_status = mysqli_query($conn, $query_update_property_status);

        // Check if property status was updated successfully
        if ($result_update_property_status) {
            // Redirect to a success page or display a success message
            header("Location: agent_added_properties.php");
            exit();
        } else {
            // Handle property status update failure
            echo "Error updating property status: " . mysqli_error($conn);
        }
    } else {
        // Handle advertisement insertion failure
        echo "Error inserting advertisement: " . mysqli_error($conn);
    }
}

// Close database connection
mysqli_close($conn);
?>
