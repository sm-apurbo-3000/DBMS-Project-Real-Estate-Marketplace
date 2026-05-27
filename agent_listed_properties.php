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

// Fetch listed properties by the logged-in agent
$query_listed_properties = "SELECT * FROM Property WHERE Agent_id = '$user_id' AND Status = 'Listed'";
$result_listed_properties = mysqli_query($conn, $query_listed_properties);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listed Properties</title>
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

        .property-status {
            font-weight: bold;
            color: #007bff;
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

        button[type="submit"] {
            background-color: #4CAF50; /* Green background */
            border: none; /* Remove border */
            color: white; /* White text color */
            padding: 15px 32px; /* Padding */
            text-align: center; /* Center text */
            text-decoration: none; /* Remove underline */
            display: inline-block; /* Display as block */
            font-size: 16px; /* Font size */
            border-radius: 10px; /* Rounded corners */
            cursor: pointer; /* Cursor style */
            box-shadow: 0px 2px 4px rgba(0, 0, 0, 0.2); /* Add shadow */
        }

    </style>
</head>
<body>
<a href="agent_dashboard.php" class="btn">Return to Dashboard</a>
<div class="container">
    <h1>Listed Properties</h1>
    <ul>
        <?php while ($row = mysqli_fetch_assoc($result_listed_properties)) { ?>
            <li>
                <div class="property-info">
                    <div>
                        <p><strong>Property ID:</strong> <?php echo $row['Property_id']; ?></p>
                        <p><strong>Address:</strong> <?php echo $row['Address']; ?></p>
                        <p><strong>Price:</strong> <?php echo $row['Price']; ?></p>
                        <p><strong>Type:</strong> <?php echo $row['Property_type']; ?></p>
                        <p><strong>Size:</strong> <?php echo $row['Size']; ?></p>
                        <p><strong>Status:</strong> <?php echo $row['Status']; ?></p>
                        <p><strong>Construction Year:</strong> <?php echo $row['Construction_year']; ?></p>
                        <p><strong>Bed:</strong> <?php echo $row['Bedroom_count']; ?></p>
                        <p><strong>Bath:</strong> <?php echo $row['Bathroom_count']; ?></p>
                    </div>
                    
                    <!-- Sell button and form -->
                    <?php 
                    // Check if the property can be sold
                    $property_id = $row['Property_id'];
                    $query_offer_status = "SELECT * FROM offer WHERE Property_id = '$property_id' AND Agent_id = '$user_id' and Status='Accepted'";
                    $result_offer_status = mysqli_query($conn, $query_offer_status);
                    $offer_status_row = mysqli_fetch_assoc($result_offer_status);
                   

                    
                    if ($offer_status_row) { ?>
                        <form action="agent_sell_property.php" method="post">
                            <input type="hidden" name="property_id" value="<?php echo $row['Property_id']; ?>">
                            <input type="hidden" name="contract_price" value="<?php echo $offer_status_row['Amount']; ?>">
                            <input type="hidden" name="offer_id" value="<?php echo $offer_status_row['Offer_id']; ?>">
                            <input type="hidden" name="buyer_id" value="<?php echo $offer_status_row['Buyer_id']; ?>">
                            <input type="hidden" name="agent_id" value="<?php echo $offer_status_row['Agent_id']; ?>">
                            <button type="submit">Sell</button>
                        </form>
                    
                    
                    
                    
                    <?php }
                    else{
                        echo '<div class="error">No offer has been accepted yet!</div>';
                    }
                    
                        
                        
                        
                     ?>

                </div>
            </li>
        <?php } ?>
    </ul>
    
</div>
</body>
</html>
