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
$contract_id=((int)end($array));
$currentDate = date('Y-m-d');



// Check if the "add property" button was clicked
if (isset($_POST['payment'])) {
    $Transaction_id = $_POST['TRX_id'];
    $Sale_price = $_POST['sale_price'];
    $method = $_POST['method'];
    
    // CHECK PRICE
    $firstquery = "SELECT * FROM buys_from where Contract_id=$contract_id and Buyer_id=$buyer_id";
    $exec1 = mysqli_query($conn, $firstquery);
    $price=mysqli_fetch_assoc($exec1);
    $agent_id=$price['Agent_id'];
    if ($Sale_price!=$price['Contract_price']){
        echo '<script language="javascript">';
        echo 'alert("Payment value and contract price are different. Please enter correct amount")';
        echo '</script>';
       
        
    }
    else{
        //start inserting into pays_to
        $insertion="INSERT into pays_to (Transaction_id,Contract_id,Method, Sale_price,Payment_date,Buyer_id,Agent_id)  values('$Transaction_id',$contract_id,'$method',$Sale_price,'$currentDate',$buyer_id,$agent_id)";
        $entry_pays_to=mysqli_query($conn,$insertion);
        //change contract to accepted
        $update_query="UPDATE buys_from SET Status='Accepted' where (Contract_id=$contract_id and Buyer_id=$buyer_id)";
        $exec_update=mysqli_query($conn,$update_query);
        header('Location: buyer_payment_success.php');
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
    <title>Pay to agent</title>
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
<a href="buyer_view_contract.php" class="btn" style="position: fixed; top: 20px; left: 20px;">Return to Contracts</a>  
    
    <div class="container">
        <form action="" method='POST'>
        <div class="title">Pay to your agent:</div>
        <div class="form">   
        
            
            <div class="input_field">
            <label>Enter Transaction ID: </label>
            <input type='text' class='input' name='TRX_id'>
            </div>
            <div class="input_field">
            <label>Enter price: </label>
            <input type='number' class='input' name='sale_price'>
            
            
            <label for="ownership_type">Method:</label>
            <select class="input" name='method'>
            <option value="Cash">Cash</option>                               
            <option value="Bank Transfer">Bank Transfer</option>
            <option value="Credit Card">Credit Card</option>
            <option value="Mobile Banking">Mobile Banking</option>
            <option value="Other">Other</option>
            </select>
            </div>
            
            

            <div class='check'>
                <input type="submit" value="Pay to Agent" class="btn" name='payment'>
            </div>    
            
        </div>
        </form>

    </div>
    
</body>
</html>

