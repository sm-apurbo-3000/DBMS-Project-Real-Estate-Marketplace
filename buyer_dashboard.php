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
    <title>Buyer Dashboard - Land & Home Real Estate Group</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        /* Add your CSS styles here */
        body {
            background-image: url('owner_dash.jpeg');
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .container {
            background-color:rgba(255, 255, 255, 0.274); /* Adding a semi-transparent white background */;
            padding: 40px;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            width: 80%;
            max-width: 800px;
        }

        header {
            text-align: center;
            margin-bottom: 30px;
        }

        .logo {
            width: 100px;
            height: auto;
        }
        
        h1 {
            color: white;
        }

        h3 {
            color: black;
            text-align: center;
        }

        h2 {
            color: black;
            
        }

        section {
            margin-bottom: 30px;
        }

        .user-info, .buyer-info {
            border: 1px solid #ccc;
            padding: 20px;
            border-radius: 5px;
            background-color:white;
        }

        footer {
            margin-top: 20px;
            text-align: center;
            color: white;
        }
        .btn-container {
            text-align: center; 
            position: absolute;
            bottom: 40px; 
            left: 50%;
            transform: translateX(-50%);
        }

        .btn {
            display: inline-block;
            padding: 5px 10px;
            background-color: #007bff;
            color: #fff;
            text-decoration: none;
            border-radius: 5px;
            margin: 0 8px;
            transition: background-color 0.3s;
        }

        .btn:hover {
            background-color: #0056b3;
        }
        .btn2 {
            position: fixed;
            top: 20px;
            right: 20px;
            text-align: right;
            display: inline-block;
            padding: 5px 10px;
            background-color: #007bff;
            color: #fff;
            text-decoration: none;
            border-radius: 5px;
            margin: 0 20px;
            transition: background-color 0.3s;
        }

        .btn2:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>
<a href="logout.php" class="btn2" style="position: fixed; top: 60px; right: 20px;">Logout</a>
    <div class="container">
        <header>
            <img src="logo.png" alt="Real Estate Marketplace Logo" class="logo">
            <h1>Welcome, <?php echo $user_row['Name']; ?></h1>
            <h1>Buyer Dashboard</h1>
        </header>
        <section class="user-info">
            <h3>Buyer Information</h3>
            <p><strong>Name:</strong> <?php echo $user_row['Name']; ?></p>
            <p><strong>Email:</strong> <?php echo $user_row['Email']; ?></p>
            <p><strong>Phone:</strong> <?php echo $user_row['Phone']; ?></p>
            <p><strong>Address:</strong> <?php echo $user_row['Address']; ?></p>
            <p><strong>Date of Birth:</strong> <?php echo $user_row['Date_of_birth']; ?></p>
            <p><strong>National ID:</strong> <?php echo $user_row['National_id']; ?></p>
            <a href="buyer_UpdatePassword1.php" class='btn2'>Update Password</a>
            <p><strong>Pre-approved Loan Amount:</strong> <?php echo $buyer_row['Pre_approved_loan_amount']; ?></p>
            <p><strong>Employment Status:</strong> <?php echo $buyer_row['Employement_status']; ?></p>
            <!-- Add more user information if needed -->
        </section>
        <section class="buyer-info">
            <h3>Buyer Operations</h3>
            
            <!-- Add more buyer information if needed -->
            <a href="buyer_view_ad.php" class="btn">Check Advertisements</a>
            <a href="buyer_wishlist.php" class="btn">Your Wishlist</a>
            <a href="buyer_appointment_agency.php" class="btn">Book An Appointment</a>
            <a href="buyer_booked_appointment.php" class="btn">View Booked Appointments</a><br><br>
            <a href="buyer_view_contract.php" class="btn">View contracts</a>
            <a href="buyer_AgencyInfo.php" class="btn">Agency Info</a>
            <a href="buyer_bought.php" class="btn">Bought Properties</a>
        </section>
        

        <footer>
            <p>&copy; 2024 Real Estate Marketplace. All rights reserved.</p>
        </footer>
    </div>
</body>
</html>
