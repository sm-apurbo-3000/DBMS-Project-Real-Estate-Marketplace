<?php
session_start();

// Check if user is logged in as agent
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Agent') {
    // Redirect to login page if not logged in as agent
    header("Location: signin_process.php");
    exit();
}

// Fetch user ID from session
$user_id = $_SESSION['user_id'];

// Include database connection
include 'db_connection.php';

// Query to fetch payments made to the logged-in agent with buyer information
$query = "SELECT pt.*, u.* FROM pays_to pt INNER JOIN User u ON pt.Buyer_id = u.User_id WHERE pt.Agent_id = '$user_id'";
$result = mysqli_query($conn, $query);

// Close database connection
mysqli_close($conn);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agent Payments</title>
    <style>
        /* Add your CSS styles here */
        body {
            background-image: url('agent_dashboard_background.jpg'); /* Path to your image */
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f2f2f2;
        }
        
        a {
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

        a:hover {
            background-color: #0056b3; /* Darker red color on hover */
        }
        
        h1 {
            color: white;
            text-align: center;
            margin-top: 30px;
        }
        
        table {
            width: 80%;
            margin: 0 auto;
            border-collapse: collapse;
            background-color: #fff;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        
        th, td {
            padding: 10px;
            border-bottom: 1px solid #ddd;
            text-align: left;
        }
        
        th {
            background-color: #007bff;
            color: #fff;
        }
        
        tr:hover {
            background-color: #f2f2f2;
        }
    </style>
</head>
<body>
<a href="agent_dashboard.php">Back to Dashboard</a><br><br>    
    <h1>Agent Payments</h1>
    <table border="1">
        <tr>
            <th>Transaction ID</th>
            <th>Contract ID</th>
            <th>Payment Method</th>
            <th>Sale Price</th>
            <th>Payment Date</th>
            <th>Buyer ID</th>
            <th>Buyer Name</th>
            <th>Buyer Email</th>
            <th>Buyer Address</th>
        </tr>
        <?php
        // Fetch and display payment details
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>";
            echo "<td>" . $row['Transaction_id'] . "</td>";
            echo "<td>" . $row['Contract_id'] . "</td>";
            echo "<td>" . $row['Method'] . "</td>";
            echo "<td>" . $row['Sale_price'] . "</td>";
            echo "<td>" . $row['Payment_date'] . "</td>";
            echo "<td>" . $row['Buyer_id'] . "</td>";
            echo "<td>" . $row['Name'] . "</td>";
            echo "<td>" . $row['Email'] . "</td>";
            echo "<td>" . $row['Address'] . "</td>";
            echo "</tr>";
        }
        ?>
    </table>
    
</body>
</html>
