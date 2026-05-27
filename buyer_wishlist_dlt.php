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
$firstquery="SELECT * from (wishlists inner join property on wishlists.Property_id=property.Property_id) where wishlists.Buyer_id=$buyer_id and property.Status!='Sold'" ;
$wishlists=mysqli_query($conn,$firstquery);
if (isset($_POST['Delete'])) {
    $property_id = $_POST['Property_id'];
    
    $delete_query = "DELETE FROM wishlists where Buyer_id=$buyer_id and Property_id=$property_id";
    mysqli_query($conn, $delete_query);
     // Reloads page
     header('Location: buyer_wishlist.php');
     exit();
     
}
?>




?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wishlist</title>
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
            background-image: url("AddProperty.jpg");
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
        }

        .container {
            text-align: center;
        }

        .wishlist-container {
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
    .button {
            display: inline-block;
            padding: 9px 40px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s;
            text-decoration: none;
           margin: auto;
        }

        .accept-button {
            background-color: green;
            color: white;
        }

        .decline-button {
            background-color: red;
            color: white;
        }
    </style>
</head>
<body>
<a href="buyer_dashboard.php" class="btn" style="position: fixed; top: 20px; left: 20px;">Return to Dashboard</a>
    
<div class="container">
        <?php 
        // Check if there are wishlist items
        if (mysqli_num_rows($wishlists) > 0) {
            // Loop through wishlist items
            foreach ($wishlists as $wishlist) {
        ?>
                <div class="wishlist-container">
                    <p><span class="bold">Property Id: </span><?= $wishlist['Property_id'] ?></span></p>
                    <p><span class="bold">Address: </span><?= $wishlist['Address'] ?></p>
                    <p><span class="bold">Construction Year: </span><?= $wishlist['Construction_year'] ?></p>
                    <p><span class="bold">Price: </span><?= $wishlist['Price'] ?></p>
                    <form method='POST'> 
                    <input type="hidden" name="Property_id" value="<?= $wishlist['Property_id'] ?>">
                <button class="button decline-button" type="submit" name="Delete">Delete</button>
            </form>
                </div>
               
        <?php 
            } // End of foreach loop
        } else {
            // If no wishlist items found, display message
            echo "<h1 class='bold'>No property in wishlist</h1>";
        }
        ?>
    </div>
    
</body>
</html> 