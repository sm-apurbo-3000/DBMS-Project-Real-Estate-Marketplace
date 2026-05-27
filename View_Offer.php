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
$firstquery="SELECT Property_id,Address,Size,Status,Agent_commission,Price,Property_type from property where Owner_id=$owner_id and (Status='Added' or Status='Listed')";
$properties=mysqli_query($conn,$firstquery);




?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Property Information and Offers</title>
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

        .property-container {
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
        .title-container {
            background-color: rgba(255, 255, 255, 0.7);
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            max-width: 700px;
            max-height: 150px;
            margin-bottom: 20px;
            margin-left: auto;
            margin-right: auto;
            position:fixed;
            text-align: center;
           
            
        }
        .title-container2 {
            background-color: rgba(255, 255, 255, 0.0);
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            max-width: 700px;
            max-height: 150px;
            margin-bottom: 20px;
            margin-left: auto;
            margin-right: auto;
            position:relative;
            text-align: center;
           
            
        }

        .title {
            font-size: 40px;
            font-weight: bold;
            color: #333;
            margin-bottom: 10px;
        }

        .form {   
            margin-top: 20px;
            text-align: left;
        }

        .input_field {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 5px;
            color: #555;
        }

        .button {
            display: inline-block;
            padding: 10px 40px;
            background-color: #007bff;
            color: #fff;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s;
            text-decoration: none;
        }

        .button:hover {
            background-color: #0056b3;
        }

        .sold {
            color: red;
            font-weight: bold;
        }
        .added{
            color: blueviolet;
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
<a href="owner_dashboard.php" class="btn" style="position: fixed; top: 20px; left: 20px;">Return to Dashboard</a>
    <div class="title-container2">
        <h1 class="title"></h1>
    </div>    
        
    <div class="title-container">
        <h1 class="title">Property Information and Offers</h1>
        <h3>View some key information regarding your properties, their status and most importantly checking placed offers</h3>
    </div>
    <div class="container">
        <?php foreach ($properties as $property) : ?>
            
                <div class="property-container">
                    <p><span class="bold">Property ID: </span><?= $property['Property_id'] ?></p>
                    <p><span class="bold">Status: </span><span class="<?= strtolower($property['Status']) ?>"><?= $property['Status'] ?></span></p>
                    <p><span class="bold">Address: </span><?= $property['Address'] ?></p>
                    <p><span class="bold">Property Type: </span><?= $property['Property_type'] ?></p>
                    <p><span class="bold">Size: </span><?= $property['Size'] ?></p>
                    <p><span class="bold">Price: </span><?= $property['Price'] ?></p>
                    <p><span class="bold">Agent Commission: </span><?= $property['Agent_commission'] ?></p>
                    <?php if ($property['Status'] == 'Listed') : ?>
                        <a href='offer_page.php?property_id=<?= $property['Property_id'] ?>' class="button">See Offers</a>
                    <?php endif; ?>
                </div>
           
        <?php endforeach; ?>
    </div>
    
</body>
</html> 