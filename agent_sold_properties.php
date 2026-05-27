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

// Query to fetch sold properties by the agent
$query_sold_properties = "SELECT * FROM Property WHERE Status = 'Sold' AND Agent_id = '$user_id'";
$result_sold_properties = mysqli_query($conn, $query_sold_properties);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sold Properties</title>
    <style>
        body {
            background-image: url('agent_dashboard_background.jpg'); /* Path to your image */
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
        }

        .container {
            max-width: 800px;
            margin: 20px auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        h1 {
            text-align: center;
        }

        ul {
            list-style-type: none;
            padding: 0;
        }

        li {
            border-bottom: 1px solid #ddd;
            padding: 10px 0;
        }

        li:last-child {
            border-bottom: none;
        }

        .property-info {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .error {
            color: red;
            font-weight: bold;
            text-align: center;
            margin-top: 10px;
        }

        .btn {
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

        .btn:hover {
            background-color: #0056b3; /* Darker red color on hover */
        }
    </style>
</head>
<body>
<a href="agent_dashboard.php" class="btn">Return to Dashboard</a>
<div class="container">
    <h1>Sold Properties</h1>
    <ul>
        <?php 
        // Check if there are sold properties
        if (mysqli_num_rows($result_sold_properties) > 0) {
            // Loop through each sold property
            while ($row = mysqli_fetch_assoc($result_sold_properties)) { 
        ?>
                <li>
                    <div class="property-info">
                        <div>
                            <p><strong>Property ID:</strong> <?php echo $row['Property_id']; ?></p>
                            <p><strong>Address:</strong> <?php echo $row['Address']; ?></p>
                            <p><strong>Price:</strong> <?php echo $row['Price']; ?></p>
                            <p><strong>Type:</strong> <?php echo $row['Property_type']; ?></p>
                            <p><strong>Status:</strong> <?php echo $row['Status']; ?></p>
                            <p><strong>Commission:</strong> <?php echo $row['Agent_commission']; ?></p>
                        </div>
                    </div>
                </li>
        <?php 
            } // End of while loop
        } else {
            // Display error message if no sold properties found
            echo "<div class='error'>No sold properties found.</div>";
        }
        ?>
    </ul>
    
</div>
</body>
</html>
