<?php
session_start();

// Include database connection
include 'db_connection.php';

// Check if user is logged in as a buyer
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Buyer') {
    header("Location: signin.php");
    exit();
}

// Retrieve user information
$user_id = $_SESSION['user_id'];
$sql_user = "SELECT * FROM User WHERE User_id = '$user_id'";
$result_user = $conn->query($sql_user);

// Retrieve buyer-specific information
$sql_buyer = "SELECT * FROM Buyer WHERE Buyer_id = '$user_id'";
$result_buyer = $conn->query($sql_buyer);

// Retrieve booked appointments for the buyer
$sql_appointments = "SELECT * FROM (appointment inner join user on appointment.Agent_id=user.User_id) WHERE appointment.Buyer_id = '$user_id' and appointment.Status!='Pending'";
$result_appointments = $conn->query($sql_appointments);

// Check if both queries were successful
if ($result_user->num_rows > 0 && $result_buyer->num_rows > 0) {
    $user_row = $result_user->fetch_assoc();
    $buyer_row = $result_buyer->fetch_assoc();
} else {
    echo "Error: Unable to fetch user or buyer information.";
    exit();
}

// Close connection
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booked Appointments - Buyer Dashboard</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        /* Add your CSS styles here */
        /* CSS styles for the appointments list */
        .appointments-container {
            margin-top: 20px;
        }

        .appointment-item {
            border: 1px solid #ccc;
            padding: 10px;
            margin-bottom: 10px;
            border-radius: 5px;
            background-color: #f9f9f9;
        }

        .appointment-info {
            margin-bottom: 5px;
        }

        /* CSS styles for the button */
        .btn-back {
            display: block;
            width: 150px;
            margin: 20px auto;
            padding: 10px 20px;
            background-color: #007bff;
            color: #fff;
            text-decoration: none;
            border-radius: 5px;
            text-align: center;
        }

        .btn-back:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>
<a href="logout.php" class="btn2" style="position: fixed; top: 20px; right: 20px;">Logout</a>
<div class="container">
    <header>
        <h1>Booked Appointments</h1>
        <p>Here are your booked appointments:</p>
    </header>

    <div class="appointments-container">
        <?php
        if ($result_appointments->num_rows > 0) {
            // Output data of each row
            while ($appointment = $result_appointments->fetch_assoc()) {
                echo "<div class='appointment-item'>";
                echo "<div class='appointment-info'><strong>Appointment ID:</strong> " . $appointment['Appointment_id'] . "</div>";
                echo "<div class='appointment-info'><strong>Agent name:</strong> " . $appointment['Name'] . "</div>";
                echo "<div class='appointment-info'><strong>Date:</strong> " . $appointment['Date'] . "</div>";
                echo "<div class='appointment-info'><strong>Time:</strong> " . $appointment['Time'] . "</div>";
                echo "<div class='appointment-info'><strong>Status:</strong> " . $appointment['Status'] . "</div>";
                
                // Add more appointment information if needed
                echo "</div>";
            }
        } else {
            echo "No appointments found.";
        }
        ?>
    </div>

    <a href="buyer_dashboard.php" class="btn-back">Back to Dashboard</a>

    <footer>
        <p>&copy; 2024 Real Estate Marketplace. All rights reserved.</p>
    </footer>
</div>
</body>
</html>
