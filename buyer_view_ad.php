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
$firstquery="SELECT advertisement.*,property.*, agency.Name, agency.Agency_rating,user.Name as agent_name FROM (((advertisement INNER JOIN PROPERTY ON advertisement.Property_id=property.Property_id)inner join agency on property.Agency_id=agency.Agency_id)inner join user on user.User_id=property.Agent_id) where advertisement.Status='Up'";
$advertisements=mysqli_query($conn,$firstquery);
if (isset($_POST['wishlist'])) {
    $Property_id_check = $_POST['Property_id'];
    //check if wishlist already has the property
    $wishlist_check="SELECT * FROM wishlists where Property_id=$Property_id_check and Buyer_id=$buyer_id";
    $wishlist_check_exec=mysqli_query($conn,$wishlist_check);
    if (mysqli_num_rows($wishlist_check_exec) > 0){
        echo '<script language="javascript">';
        echo 'alert("Property already in wishlist")';
        echo '</script>';
    }
    else {
        $wishlist_entry="INSERT INTO wishlists values ($buyer_id,$Property_id_check)";
        mysqli_query($conn,$wishlist_entry);
        echo '<script language="javascript">';
        echo 'alert("Property added to wishlist")';
        echo '</script>';
    }
    } 

if (isset($_POST['place_offer'])){
    $Property_id_check = $_POST['Property_id'];
    //check if a offer has pending status
    $pending_check="SELECT * FROM OFFER WHERE (Property_id=$Property_id_check and Buyer_id=$buyer_id) and Status IS NULL";
    $pending_check_exec=mysqli_query($conn,$pending_check);
    if (mysqli_num_rows($pending_check_exec) > 0){
        echo '<script language="javascript">';
        echo 'alert("Cannot place more offers when an offer is already pending ")';
        echo '</script>';
    }
    else {
        $redirectUrl = "buyer_offer_form.php?property_id=" . $Property_id_check;
        echo "<script>";
        echo "window.location.href = '" . $redirectUrl . "';";
        echo "</script>";

        
        


}  
}     




?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Advertisements</title>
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
        .myBtn {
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

        .myBtn:hover {
            background-color: #0056b3;
        }
        .bold {
        font-weight: bold;

    }
    .modal {
  display: none; /* Hidden by default */
  position: fixed; /* Stay in place */
  z-index: 1; /* Sit on top */
  padding-top: 100px; /* Location of the box */
  left: 0;
  top: 0;
  width: 100%; /* Full width */
  height: 100%; /* Full height */
  overflow: auto; /* Enable scroll if needed */
  background-color: rgba(0,0,0,0.4); /* Black w/ opacity */
}

/* Modal Content */
.modal-content {
  background-color: #fefefe;
  margin: auto;
  padding: 20px;
  border: 1px solid #888;
  width: 80%;
}

/* The Close Button */
.close {
  color: #aaaaaa;
  float: right;
  font-size: 28px;
  font-weight: bold;
}

.close:hover,
.close:focus {
  color: #000;
  text-decoration: none;
  cursor: pointer;
}
.wishlist-button {
    margin-top: auto;
            background-color: blue;
            color: white;
        }

        .placeoffer-button {
            background-color: red;
            color: white;
        }
    </style>
</head>
<body>
<a href="buyer_dashboard.php" class="btn" style="position: fixed; top: 20px; left: 20px;">Return to Dashboard</a>
    <div class="title-container2">
        <h1 class="title"></h1>
    </div>    
        
    <div class="title-container">
        <h1 class="title">View Advertisement and Place Offer</h1>
        <h3>View some key information regarding your properties, their status and most importantly checking placed offers</h3>
    </div>
    <div class="container">
        <?php foreach ($advertisements as $advertisement) : ?>
            
                <div class="property-container">
                    <p><span class="bold">Advertisement ID: </span><?= $advertisement['Ad_id'] ?></p>
    
                    <p><span class="bold">Start Date: </span><?= $advertisement['Start_date'] ?></p>
                    <p><span class="bold">End Date: </span><?= $advertisement['End_date'] ?></p>
                    <p><span class="bold">Agent Name: </span><?= $advertisement['agent_name'] ?></p>
                    <p><span class="bold">Agency Name: </span><?= $advertisement['Name'] ?></p>
                    <p><span class="bold">Agency Rating: </span><?= $advertisement['Agency_rating'] ?></p>
                    <p><span class="bold">Property Address: </span><?= $advertisement['Address'] ?></p>
                    <p><span class="bold">Property type: </span><?= $advertisement['Property_type'] ?></p>
                    <p><span class="bold">Price: </span><?= $advertisement['Price'] ?></p>
                    <button class="myBtn" data-modal="myModal<?= $advertisement['Property_id'] ?>">View More</button>
    

            <!-- The Modal -->
            <div id="myModal<?= $advertisement['Property_id'] ?>" class="modal">
                <!-- Modal content -->
                <div class="modal-content">
                    <span class="close">&times;</span>
                    <p><span class="bold">Property ID: </span><?= $advertisement['Property_id'] ?></p>
                    <p><span class="bold">Construction Year: </span><?= $advertisement['Construction_year'] ?></p>
                    <p><span class="bold">Bedroom count: </span><?= $advertisement['Bedroom_count'] ?></p>
                    <p><span class="bold">Bathroom count: </span><?= $advertisement['Bathroom_count'] ?></p>
                    <p><span class="bold">Crime Rate: </span><?= $advertisement['Crime_rate'] ?></p>
                    <p><span class="bold">Population Density: </span><?= $advertisement['Population_density'] ?></p>
                    <p><span class="bold">Average Income: </span><?= $advertisement['Avg_income'] ?></p>
                    
                    
                    
                </div>
                   
                </div>
                
                <form method="POST">
                <input type="hidden" name="Property_id" value="<?= $advertisement['Property_id'] ?>">
                <br>
                <button class="button wishlist-button" type="submit" name="wishlist">Add to Wishlist</button><br><br>
                        
                        <button class="button placeoffer-button" type="submit" name="place_offer">Place Offer</button>
                </form> 
                </div>   
                
           
        <?php endforeach; ?>
    </div>
    </body>
</html>     
<script>
// Get all the buttons that open modals
var btns = document.querySelectorAll(".myBtn");

// Loop through each button and attach a click event listener
btns.forEach(function(btn) {
    btn.onclick = function() {
        // Find the corresponding modal using the button's dataset
        var modalId = this.dataset.modal;
        var modal = document.getElementById(modalId);
        // Open the corresponding modal
        modal.style.display = "block";
    };
});

// Get all the close buttons
var closeBtns = document.querySelectorAll(".close");

// Loop through each close button and attach a click event listener
closeBtns.forEach(function(closeBtn) {
    closeBtn.onclick = function() {
        // Find the modal containing this close button
        var modal = this.parentElement.parentElement;
        // Close the modal
        modal.style.display = "none";
    };
});

// When the user clicks anywhere outside of the modal, close it
window.onclick = function(event) {
    if (event.target.classList.contains('modal')) {
        event.target.style.display = "none";
    }
};
</script>