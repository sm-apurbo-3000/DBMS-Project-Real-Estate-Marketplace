<?php
session_start();
include 'db_connection.php';
// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: signin_process.php");
    exit();
}

// Fetch owner ID from session
$buyer_id = $_SESSION['user_id'];
$firstquery="SELECT * from (buys_from inner join property on buys_from.Property_id=property.Property_id) where buys_from.Status='Accepted' and buys_from.Buyer_id=$buyer_id";
$owns=mysqli_query($conn,$firstquery);




?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agency Information</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: right;
            height: 100vh;
            background-image: url("View_Offer.png");
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
        }

        .container {
            text-align: center;
        }

        .agency-container {
            margin-top: 20px;
            text-align: left;
            background-color: rgba(255, 255, 255, 0.7);
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            max-width: 800px;
            margin-bottom: 20px;
            margin-left: auto;
            margin-right: auto;
            position: relative;
            
           
        }
        
        
        

        label {
            display: block;
            margin-bottom: 5px;
            color: #555;
        }

        
        

        .sold {
            color: red;
            font-weight: bold;
        }

        .listed {
            color: green;
            font-weight: bold;
        }
        .btn {
            display: inline-block;
            padding: 10px 40px;
            background-color: #000000;
            color: #fff;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s;
            text-decoration: none;
        }

        .btn:hover {
            background-color: #0056b3;
        }
        .bold {
        font-weight: bold;
    }
    </style>
</head>
<body>
<a href="buyer_dashboard.php" class="btn" style="position: fixed; top: 20px; left: 20px;">Return to Dashboard</a>
    
    <div class="container">
        <?php foreach ($owns as $own) : ?>
            
                <div class="agency-container">
                    
                    <p><span class="bold">Contract ID: </span><?= $own['Contract_id'] ?></span></p>
                    <p><span class="bold">Property ID: </span><?= $own['Property_id'] ?></span></p>
                    <p><span class="bold">Address: </span><?= $own['Address'] ?></p>
                    <p><span class="bold">Property ID: </span><?= $own['Property_type'] ?></span></p>
                   
                    
                    
                    <p><span class="bold">Paid amount: </span><?= $own['Contract_price'] ?></p>
                    
                </div>
           
        <?php endforeach; ?>
    </div>
    
</body>
</html> 