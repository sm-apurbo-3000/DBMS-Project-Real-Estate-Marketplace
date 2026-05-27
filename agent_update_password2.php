<?php
session_start();
include 'db_connection.php';
// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: signin_process.php");
    exit();
}

// Fetch agent ID from session
$agent_id = $_SESSION['user_id'];


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Password</title>
    <style>
       
        </style>
</head>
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
            background-image: url('agent_dashboard_background.jpg');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
        }

        .container {
            background-color: rgba(0, 0, 0, 0.5); /* Semi-transparent black background */
            padding: 20px;
            border-radius: 10px;
            text-align: center;
            max-width: 400px; /* Added maximum width for better readability */
            margin-left: 0px; /* Added margin to create space between the container and the edge of the screen */
        }
        


        .form-group {
            margin-bottom: 20px;
            text-align: left;
        }

        label {
            display: block;
            margin-bottom: 5px;
            color: white;
            text-align: center;
            font-size: x-large;
        }

        input[type="password"] {
            width: calc(100% - 22px);
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            background-color: rgba(255, 255, 255, 0.9);
        }

        button {
            display: inline-block;
            padding: 10px 40px;
            background-color: #c82333;
            color: #fff;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        button:hover {
            background-color: #0056b3;
        }
        
        .btn {
            position:fixed;
            top:20px;
            right:20px;
            display: inline-block;
            padding: 10px 40px;
            background-color: #c82333;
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

     
        
    </style>
</head>
<body>
<a href="agent_dashboard.php" class="btn">Return to Dashboard</a>
    <div class="container">
        <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
            <div class="form-group">
                <label for="password">Enter New Password</label>
                <input type="password" id="password" name="password" required>
            </div>
            <div class="form-group">
                <label for="password">Confirm New Password</label>
                <input type="password" id="password" name="password2" required>
            </div>
            <button type="submit">Submit</button>
        </form>
</div>
</body>
</html>
<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve form data
   
    $password = $_POST['password'];
    $confirm_password = $_POST['password2'];
    
   
    
    if ($password != $confirm_password) {
        echo '<script language="javascript">';
        echo 'alert("Password mismatch. Enter it again")';
        echo '</script>';

    }
    else {
        $sql = "UPDATE user set Password=$password where User_id=$agent_id";
        $exec=mysqli_query($conn, $sql);
        header('Location: agent_update_password_complete.php');
      exit();
        
        
    }

}

?>