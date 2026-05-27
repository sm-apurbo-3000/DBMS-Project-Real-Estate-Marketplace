<?php
session_start();

// Check if user is logged in as agent
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Agent') {
    // Redirect to login page if not logged in as agent
    header("Location: signin_process.php");
    exit();
}

// Fetch user details from session
$user_id = $_SESSION['user_id'];

// Include database connection
include 'db_connection.php';

// Query to fetch user details along with agency information
$query = "SELECT u.*, a.Agency_id, ag.Name AS Agency_Name, ag.Address AS Agency_Address, ag.License_no AS Agency_License FROM User u INNER JOIN Agent a ON u.User_id = a.Agent_id LEFT JOIN Agency ag ON a.Agency_id = ag.Agency_id WHERE u.User_id = '$user_id'";
$result = mysqli_query($conn, $query);

// Fetch user data along with agency information
$user_data = mysqli_fetch_assoc($result);

// Query to fetch total number of active ads associated with the agent
$query_active_ads = "SELECT COUNT(*) AS active_ads_count FROM Advertisement WHERE Status = 'Up' AND Property_id IN (SELECT Property_id FROM Property WHERE Agent_id = '$user_id')";
$result_active_ads = mysqli_query($conn, $query_active_ads);
$row_active_ads = mysqli_fetch_assoc($result_active_ads);
$active_ads_count = $row_active_ads['active_ads_count'];

// Query to fetch total number of listed properties by the logged-in agent
$query_listed_properties = "SELECT COUNT(*) AS listed_properties_count FROM Property WHERE Agent_id = '$user_id' AND Status = 'Listed'";
$result_listed_properties = mysqli_query($conn, $query_listed_properties);
$row_listed_properties = mysqli_fetch_assoc($result_listed_properties);
$listed_properties_count = $row_listed_properties['listed_properties_count'];

// Query to fetch total number of pending appointments for the logged-in agent
$query_pending_appointments = "SELECT COUNT(*) AS pending_appointments_count FROM Appointment WHERE Status = 'Pending' AND Agent_id = '$user_id'";
$result_pending_appointments = mysqli_query($conn, $query_pending_appointments);
$row_pending_appointments = mysqli_fetch_assoc($result_pending_appointments);
$pending_appointments_count = $row_pending_appointments['pending_appointments_count'];

// Query to fetch total number of sold properties by the agent
$query_sold_properties = "SELECT COUNT(*) AS sold_properties_count FROM Property WHERE Status = 'Sold' AND Agent_id = '$user_id'";
$result_sold_properties = mysqli_query($conn, $query_sold_properties);
$row_sold_properties = mysqli_fetch_assoc($result_sold_properties);
$sold_properties_count = $row_sold_properties['sold_properties_count'];


// Close database connection
mysqli_close($conn);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agent Dashboard</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-image: url('agent_dashboard_background.jpg'); /* Path to your image */
            background-size: cover;
            background-position: center;
            height: 100vh;
            display: flex;
            justify-content: flex-start; /* Align dashboard container to the left */
            align-items: center;
            flex-direction: column;
            color: white;
        }

        .dashboard-container {
            background-color: rgba(0, 0, 0, 0.5); /* Semi-transparent black background */
            padding: 20px;
            border-radius: 10px;
            text-align: center;
            max-width: 400px; /* Added maximum width for better readability */
            margin-left: -1250px; /* Added margin to create space between the container and the edge of the screen */
        }

        h1 {
            margin-bottom: 10px;
        }

        .user-details {
            margin-bottom: 20px;
            text-align: left; /* Adjusted for left alignment */
            color:aliceblue
        }

        .button-container {
            margin-top: 20px;
        }

        button {
            padding: 10px 20px;
            background-color: #007bff; /* Blue button color */
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        button:hover {
            background-color: #0056b3; /* Darker blue color on hover */
        }

        .btn2 {
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 10px 20px;
            background-color: #c82333; /* Red color */
            color: white;
            text-decoration: none;
            border-radius: 5px;
            transition: background-color 0.3s;
        }

        .btn2:hover {
            background-color: #0056b3; /* Darker red color on hover */
        }

        .btn3 {
            position: fixed;
            top: 80px;
            right: 20px;
            padding: 10px 20px;
            background-color: #c82333; /* Red color */
            color: white;
            text-decoration: none;
            border-radius: 5px;
            transition: background-color 0.3s;
        }

        .btn3:hover {
            background-color: #0056b3;

        }

        .btn4 {
            position: fixed;
            top: 140px;
            right: 20px;
            padding: 10px 20px;
            background-color: #c82333; /* Red color */
            color: white;
            text-decoration: none;
            border-radius: 5px;
            transition: background-color 0.3s;
        }

        .btn4:hover {
            background-color: #0056b3;

        }

        .btn5 {
            position: fixed;
            top: 440px;
            right: 20px;
            padding: 10px 20px;
            background-color: #c82333; /* Red color */
            color: white;
            text-decoration: none;
            border-radius: 5px;
            transition: background-color 0.3s;
        }

        .btn5:hover {
            background-color: #0056b3;

        }

        .btn6 {
            position: fixed;
            top: 260px;
            right: 20px;
            padding: 10px 20px;
            background-color: #c82333; /* Red color */
            color: white;
            text-decoration: none;
            border-radius: 5px;
            transition: background-color 0.3s;
        }

        .btn6:hover {
            background-color: #0056b3;

        }

        .btn7 {
            position: fixed;
            top: 200px;
            right: 20px;
            padding: 10px 20px;
            background-color: #c82333; /* Red color */
            color: white;
            text-decoration: none;
            border-radius: 5px;
            transition: background-color 0.3s;
        }

        .btn7:hover {
            background-color: #0056b3;

        }

        .btn8 {
            position: fixed;
            top: 380px;
            right: 20px;
            padding: 10px 20px;
            background-color: #c82333; /* Red color */
            color: white;
            text-decoration: none;
            border-radius: 5px;
            transition: background-color 0.3s;
        }

        .btn8:hover {
            background-color: #0056b3;

        }

        .btn9 {
            position: fixed;
            top: 320px;
            right: 20px;
            padding: 10px 20px;
            background-color: #c82333; /* Red color */
            color: white;
            text-decoration: none;
            border-radius: 5px;
            transition: background-color 0.3s;
        }

        .btn9:hover {
            background-color: #0056b3;

        }

        footer {
            position: absolute;
            bottom: 0;
            width: 30%;
            height: 60px; /* Set the fixed height of the footer here */
            background-color: rgba(245, 245, 245, 0.25); /* Semi-transparent white */
            text-align: center;
            padding: 20px 0; /* Adjust padding to your preference */
            box-shadow: 0 -2px 5px rgba(0,0,0,0.1); /* Subtle shadow for a lifted effect */
            color:black; /* Adjust text color for better readability */
        }

        p {
            margin: 100; /* Remove default margin */
            line-height: 30px; /* Center text vertically */
        }


    </style>
</head>
<body>
<a href="logout.php" class="btn2">Logout</a>
<a href="agent_update_password1.php" class='btn3'>Update Password</a>
<a href="agent_added_properties.php" class='btn4'>Recently Added Properties</a>
<a href="agent_pending_appointments.php" class='btn5'>Pending Appointments</a>
<a href="agent_active_ads.php" class='btn6'>Active Ads</a>
<a href="agent_listed_properties.php" class='btn7'>Listed Properties</a>
<a href="agent_sold_properties.php" class='btn8'>Sold Properties</a>
<a href="agent_view_payments.php" class='btn9'>View Payments</a>

    <div class="dashboard-container">
        <h1>Welcome to Agent Dashboard</h1> <!-- Added welcome note-->
        <div class="user-details">
            <p><strong>Name:</strong> <?php echo $user_data['Name']; ?></p>
            <p><strong>User ID:</strong> <?php echo $user_data['User_id']; ?></p>
            <p><strong>Role:</strong> <?php echo $user_data['Role']; ?></p>
            <p><strong>Phone:</strong> <?php echo $user_data['Phone']; ?></p>
            <p><strong>Email:</strong> <?php echo $user_data['Email']; ?></p>
            <p><strong>Address:</strong> <?php echo $user_data['Address']; ?></p>
            <p><strong>Date of Birth:</strong> <?php echo $user_data['Date_of_birth']; ?></p>
            <p><strong>Agency ID:</strong> <?php echo $user_data['Agency_id']; ?></p> <!-- Added Agency ID -->
            <p><strong>Agency Name:</strong> <?php echo $user_data['Agency_Name']; ?></p> <!-- Added Agency Name -->
            <p><strong>Agency Address:</strong> <?php echo $user_data['Agency_Address']; ?></p> <!-- Added Agency Address -->
            <p><strong>Agency License No:</strong> <?php echo $user_data['Agency_License']; ?></p> <!-- Added Agency License No -->
            <p><strong>Total Active Ads:</strong> <?php echo $active_ads_count; ?></p>
            <p><strong>Total Listed Properties:</strong> <?php echo $listed_properties_count; ?></p>
            <p><strong>Total Pending Appointments:</strong> <?php echo $pending_appointments_count; ?></p>
            <p><strong>Total Sold Properties:</strong> <?php echo $sold_properties_count; ?></p>
        </div>
        
    </div>
    <footer>
        <p>&copy; 2024 Real Estate Marketplace. All rights reserved.</p>
    </footer>
</body>
</html>
