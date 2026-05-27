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
// Retrieve the property_id from the URL parameter
$current_url = $_SERVER['REQUEST_URI'];
$array = explode("=", $current_url);
$property_id=((int)end($array));
$currentDate= date('Y-m-d');
if (isset($_POST['place_offer'])) {
    $Amount=$_POST['Amount'];
    $retrive_owner_id="SELECT Owner_id,Agent_id from property where Property_id=$property_id";
    $owner_id_exec=mysqli_query($conn,$retrive_owner_id);
    $owner_id_data=mysqli_fetch_assoc($owner_id_exec);
    $owner_id=$owner_id_data['Owner_id'];
    $agent_id=$owner_id_data['Agent_id'];
    
    $query="INSERT into offer (Amount,Offer_date,Buyer_id,Property_id,Owner_id,Agent_id) values($Amount,'$currentDate',$buyer_id,$property_id,$owner_id,$agent_id)";
    $exec=mysqli_query($conn,$query);
    
    if ($exec){
    header('Location: buyer_offer_success_msg.php');
    exit();
    }
   

}



?>
<!DOCTYPE html>
<html lang="en">
<head>

    <link rel='stylesheet' type='text/css' href="style.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add property</title>
    <style>
    body {
    font-family: Arial, sans-serif;
    background-color: #f4f4f4;
    margin: 0;
    padding: 0;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
    background-image: url('AddProperty.jpg');
    background-size: cover;
    background-position: center;
    background-attachment: fixed;
}

.container {
     
    text-align: center;
    background-color: rgba(255, 255, 255, 0.7);
    padding: 30px;
    border-radius: 5px;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    max-width: 300px; 
    
    width: 80%; 
    
}

.title {
    font-size: 24px;
    text-shadow: #333;
    text-align: left;
    font-weight: bold;
    margin-bottom: 30px; 
    color: #333;
    padding: 10px; 
    border-radius: 5px; 
}

.form {   
    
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

.input,
.textarea,
select {
    width: calc(100% - 22px); 
    padding: 10px;
    border: 1px solid #ccc;
    border-radius: 5px;
    background-color: rgba(255, 255, 255, 0.9); 
}
.btn {
    display: inline-block;
    padding: 10px 40px;
    background-color: #007bff;
    color: #fff;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    transition: background-color 0.3s;
}

.btn:hover {
    background-color: #0056b3;
}

.check {
    text-align: center;
    margin-top: 20px;
}


@media screen and (max-width: 768px) {
    .container {
        margin-top: 20%; 
        max-width: 90%; 
    }
}

    </style>
    
</head>
<body>
    
    <div class="container">
        <form action="" method='POST'>
        <div class="title">Place Offer:</div>
        <div class="form">   
        <div class="input_field">
            
            
            <div class="input_field">
            <label>Amount: </label>
            <input type='number' class='input' name='Amount'>
            </div>
            
            <div class='check'>
                <input type="submit" value="Place Offer" class="btn" name='place_offer'>
            </div>    
            
        </div>
        </form>

    </div>
    
</body>
</html>
