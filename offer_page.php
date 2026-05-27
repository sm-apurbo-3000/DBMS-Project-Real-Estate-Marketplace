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
// Retrieve the property_id from the URL parameter
$current_url = $_SERVER['REQUEST_URI'];
$array = explode("=", $current_url);
$property_id=((int)end($array));
$query_offertable="SELECT offer.Offer_id, offer.Offer_date, offer.Amount,user.Name, buyer.Employement_status  from ((offer inner join user on offer.Buyer_id=user.User_id) inner join buyer on offer.Buyer_id=buyer.Buyer_id)  where Property_id=$property_id and Status is NULL" ;
$offers = mysqli_query($conn,$query_offertable);

//form submission
if (isset($_POST['accept_offer'])) {
    $offer_id = $_POST['offer_id'];
    //offer accepted
    $accept_query = "UPDATE Offer SET Status = 'Accepted' WHERE Offer_id = $offer_id";
    mysqli_query($conn, $accept_query);
    //decline all other offers
    $decline_other_query = "UPDATE Offer SET Status = 'Declined' WHERE Offer_id != $offer_id AND Property_id = $property_id";
    //remove ad to help buyer side not place another offer ie they also wont see that ad to begin with
    $remove_ad = "UPDATE advertisement SET Status = 'Down' WHERE Property_id = $property_id";

    mysqli_query($conn, $decline_other_query);
    mysqli_query($conn,$remove_ad);
     // Redirect to offer accepted page
     header('Location: offer_accepted.php');
     exit();
}

if (isset($_POST['decline_offer'])) {
    $offer_id = $_POST['offer_id'];
    //offer declined
    $decline_query = "UPDATE Offer SET Status = 'Declined' WHERE Offer_id = $offer_id";
    mysqli_query($conn, $decline_query);
     // Redirect to signup complete page
     header('Location: offer_rejected.php');
     exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Offer for Property <?php echo $property_id?> </title>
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

        .offer-container {
            margin-top: 20px;
            text-align: left;
            background-color: rgba(255, 255, 255, 0.7);
            padding: 30px;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            max-width: 800px;
            margin-bottom: 20px;
            margin-left: auto;
            margin-right: auto;
            position: relative;
        }

        .button {
            display: inline-block;
            padding: 9px 40px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s;
            text-decoration: none;
            margin-right: 10px;
        }

        .accept-button {
            background-color: green;
            color: white;
        }

        .decline-button {
            background-color: red;
            color: white;
        }
        .title {
            font-size: 40px;
            font-weight: bold;
            color: #333;
            margin-bottom: 10px;
        }
        .title-container {
            background-color: rgba(255, 255, 255, 0.0);
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            max-width: 1000px;
            max-height: 150px;
            margin-bottom: 20px;
            margin-left: auto;
            margin-right: auto;
            position:relative;
            text-align: center;
           
            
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
<a href="owner_dashboard.php" class="btn" style="position: fixed; top: 20px; left: 20px;">Return to Dashboard</a><br>
<a href="View_Offer.php" class="btn"style="position: fixed; top: 90px; left: 20px;">Return to Offers</a>
<div class="title-container">
        <?php 
        if (mysqli_num_rows($offers) == 0) {
            echo "<h1>No current offers</h1>";
            

        } else {
            foreach ($offers as $offer) : ?>
                
                <div class="offer-container">
                    <form method="POST">
                        <input type="hidden" name="offer_id" value="<?= $offer['Offer_id'] ?>">
                        <p><span class="bold">Offer ID: </span><?= $offer['Offer_id'] ?></p>
                        <p><span class="bold">Buyer's Name: </span><?= $offer['Name'] ?></p>
                        <p><span class="bold">Buyer's Employement Status: </span><?= $offer['Employement_status'] ?></p>
                        <p><span class="bold">Offer Date: </span><?= $offer['Offer_date'] ?></p>
                        <p><span class="bold">Amount Offered: </span><?= $offer['Amount'] ?></p>

                        
                        
                        <button class="button accept-button" type="submit" name="accept_offer">Accept</button>
                        
                        <button class="button decline-button" type="submit" name="decline_offer">Decline</button>
                    </form>
                </div>
            <?php endforeach; 
        }
        ?>
    </div>
    </div>   

</body>
</html>
