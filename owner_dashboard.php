<?php
session_start();
include 'db_connection.php';
// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: signin_process.php");
    exit();
}

// Fetch owner ID from session
$owner_id = $_SESSION['user_id'];

$query1 = "SELECT * FROM USER WHERE USER_ID='$owner_id'";
$query2="SELECT * FROM USER WHERE USER_ID='$owner_id'";
$data = mysqli_query($conn, $query1);
$result = mysqli_fetch_assoc($data);
$query3 = "SELECT * FROM property WHERE Owner_id=$owner_id and (Status='Added' or Status='Listed')";
$unsold = mysqli_query($conn, $query3);
$query4 = "SELECT * FROM property WHERE Owner_id=$owner_id and (Status='Sold')";
$sold = mysqli_query($conn, $query4);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Owner Dashboard</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
            background-image: url('owner_dash.jpeg'); /* Assuming you have 'home-bg.jpg' in the same directory as your HTML file */
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            height: 100vh;
        }

        .container {
            max-width: 720px;
            margin: 0 auto;
            padding: 20px;
            background-color: rgba(255, 255, 255, 0.473); 
            border-radius: 10px; 
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1); 
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
        }
        

        .user-info {
            float: left;
            width: auto; 
            padding: 20px;
            background-color: rgba(255, 255, 255, 0.473);
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            margin-top: 8%; 
            margin-left: 55%;
            position:absolute;
        }

        /* For devices smaller than 600px */
        @media only screen and (max-width: 600px) {
            .user-info {
                float: none;
                margin: auto;
                width: 80%; 
            }
        }
        @media only screen and (max-width: 600px) {
            .container {
                max-width: 500px;
            }
        }

        .user-info p {
            text-align: left;
            margin-top: 20px;
            font-size: 20px;
            color: #333;

        }

        .data-label {
            font-weight: bold;
            color: #007bff;
            
        }

        .data-value {
            color: white;
            text-shadow: 2px 2px #000000;
            
        }
        .heading {
            text-align: center;
            font-weight: bold;
            color: #000000;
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
            padding: 10px 40px;
            background-color: #007bff;
            color: #fff;
            text-decoration: none;
            border-radius: 5px;
            margin: 0 20px;
            transition: background-color 0.3s;
        }

        .btn:hover {
            background-color: #0056b3;

        }
        .btn2 {
            text-align: center;
            display: inline-block;
            padding: 5px 10px;
            background-color: #039614;
            color: #fff;
            text-decoration: none;
            border-radius: 5px;
            margin: 0 20px;
            transition: background-color 0.3s;
        }

        .btn2:hover {
            background-color: #06b81a;

        }
        .tooltip {
            visibility: hidden;
            width: 320px;
            background-color: #333;
            color: #fff;
            text-align: center;
            border-radius: 6px;
            padding: 5px 0;
            position: absolute;
            z-index: 1;
            bottom: 125%; 
            left: 50%;
            transform: translateX(-50%);
            opacity: 0;
            transition: opacity 0.3s;
        }
        .btn:hover .tooltip {
            visibility: visible;
            opacity: 1;
        }
        .btn3 {
            text-align: center;
            display: inline-block;
            padding: 6px 15px;
            background-color: #990202;
            color: #fff;
            text-decoration: none;
            border-radius: 5px;
            margin: 0 20px;
            transition: background-color 0.3s;
        }

        .btn3:hover {
            background-color: #cf0404;
        }
    </style>
</head>
<body>
<a href="logout.php" class="btn3" style="position: fixed; top: 20px; right: 20px;">Logout</a>
    <div class="container">
        <div class="header">
            <h1>Hello, <?php echo $result['Name']?>! Welcome to your Dashboard.</h1>
        </div>
        <div class="user-info">
            <p>
                <span class="heading">Owner Information</span><br><br>
                <span class="data-label">Owner ID:</span><br>
                <span class="data-value"><?php echo $owner_id; ?></span><br>

                <span class="data-label">Name:</span><br>
                <span class="data-value"><?php echo $result['Name']?></span><br>

                <span class="data-label">Email:</span><br>
                <span class="data-value"><?php echo $result['Email']?></span><br>

                <span class="data-label">Phone:</span><br>
                <span class="data-value"><?php echo $result['Phone']?></span><br>

                <span class="data-label">Address:</span><br>
                <span class="data-value"><?php echo $result['Address']?></span><br>
                <span class="data-label">Properties yet to sell:</span><br>
                <span class="data-value"><?php echo mysqli_num_rows($unsold)?></span><br>
                <span class="data-label">Properties sold:</span><br>
                <span class="data-value"><?php echo mysqli_num_rows($sold)?></span><br>

                <span class="data-label">Date of Birth:</span><br>
                <span class="data-value"><?php echo $result['Date_of_birth']?></span><br><br>
                <a href="UpdatePassword1.php" class='btn2'>Update Password</a><br>
            </p>
        </div>
        <div class="btn-container">
            <a href="AddProperty.php" class="btn">Add Property<span class="tooltip">Add property info and select your preferred Agency to handle the transactions for you</span></a>
            <a href="View_Offer.php" class="btn">View Properties<span class="tooltip">View a list of your Property where you can check status and accept/decline incoming offers</span></a>
            <a href="AgencyInfo.php" class="btn">Agency Info<span class="tooltip">View Agency information to assist you to find your preferred agency</span></a>
            <a href="PropertySold.php" class="btn">View Sold Property<span class="tooltip">Checkup on your sold properties</span></a>
            
        </div>
    </div>
</body>
</html>