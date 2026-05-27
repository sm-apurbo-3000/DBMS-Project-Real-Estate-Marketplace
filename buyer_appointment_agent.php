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
    $agency_id=((int)end($array));
    $sql_agents = "SELECT agent.Agent_id, user.Name FROM (agent INNER JOIN user ON agent.Agent_id=user.User_id) where agent.Agency_id=$agency_id";
    $result_agents = $conn->query($sql_agents);
    if (isset($_POST['appointment'])) {
        
        $Agent_id = $_POST['agent_id'];

        //check if an appointment already pending
        $appointment_check="SELECT * FROM appointment where (Agent_id=$Agent_id and Status='Pending') and Buyer_id=$buyer_id";
        $appointment_check_exec=mysqli_query($conn,$appointment_check);
        if (mysqli_num_rows($appointment_check_exec) > 0){
            echo '<script language="javascript">';
            echo 'alert("Last appointment still pending")';
            echo '</script>';
        }
        else{
            $query_appointment="INSERT into appointment (Status,Agent_id,Buyer_id) values ('Pending',$Agent_id,$buyer_id)";
            $query_appointment_exec=mysqli_query($conn,$query_appointment);
            header("Location: buyer_appointment_success.php");
            exit(); // Make sure to exit to prevent further execution
            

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
        <div class="title">Select agent from your desired agency for appointment booking:</div>
        <div class="form">   
        
            <select name="agent_id">
                            <option value="" disabled selected>Select Agent</option>
                            <?php
                            if ($result_agents->num_rows > 0) {
                                while ($row = $result_agents->fetch_assoc()) {
                                    echo '<option value="' . $row['Agent_id'] . '">' . $row['Name'] . '</option>';
                                }
                            }
                            ?>
                        </select>

            <div class='check'>
                <input type="submit" value="Book Appointment" class="btn" name='appointment'>
            </div>    
            
        </div>
        </form>

    </div>
    
</body>
</html>

