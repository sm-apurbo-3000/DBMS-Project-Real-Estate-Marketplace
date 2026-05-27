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
$sql_agencies = "SELECT Agency_id, Name FROM Agency";
$result_agencies = $conn->query($sql_agencies);
// Check if the "add property" button was clicked
if (isset($_POST['continue'])) {
    
    $agency_id= $_POST['agency_id'];
    

     // Redirect to select_agent.php with property_id as part of the URL
     header("Location: buyer_appointment_agent.php?agency_id=$agency_id");
     exit(); // Make sure to exit to prevent further execution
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
    max-width: 400px; 
    
   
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
<a href="buyer_dashboard.php" class="btn" style="position: fixed; top: 20px; left: 20px;">Return to Dashboard</a>
    
    <div class="container">
        <form action="" method='POST'>
        <div class="title">Select agency for appointment booking:</div>
        <div class="form">   
        
            <select name="agency_id">
                            <option value="" disabled selected>Select Agency</option>
                            <?php
                            if ($result_agencies->num_rows > 0) {
                                while ($row = $result_agencies->fetch_assoc()) {
                                    echo '<option value="' . $row['Agency_id'] . '">' . $row['Name'] . '</option>';
                                }
                            }
                            ?>
                        </select>

            <div class='check'>
                <input type="submit" value="Continue" class="btn" name='continue'>
            </div>    
            
        </div>
        </form>

    </div>
    
</body>
</html>

