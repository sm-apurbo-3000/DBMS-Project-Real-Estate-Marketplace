<?php
session_start();

// Include database connection
include 'db_connection.php';

// Initialize error message variable
$error_message = "";

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve form data
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Query to check if email and password match
    $query = "SELECT * FROM User WHERE Email = '$email' AND Password = '$password'";
    $result = mysqli_query($conn, $query);

    // If match found
    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        // Set session variables
        $_SESSION['user_id'] = $row['User_id'];
        $_SESSION['role'] = $row['Role'];

        // Redirect based on role
        switch ($row['Role']) {
            case 'Owner':
                header("Location: owner_dashboard.php");
                break;
            case 'Buyer':
                header("Location: buyer_dashboard.php");
                break;
            case 'Agent':
                header("Location: agent_dashboard.php");
                break;
            default:
                // Redirect to a default page
                header("Location: default_dashboard.php");
                break;
        }
        exit();
    } else {
        // If no match found, set error message
        $error_message = "Invalid email or password. Please try again.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In - Land & Home Real Estate Group</title>
    <link rel="stylesheet" href="styles.css">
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
        }

        .container {
            background-color: #fff;
            padding: 40px;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        .container h2 {
            text-align: center;
            margin-bottom: 30px;
            color: #333;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 5px;
            color: #555;
        }

        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        button {
            display: block;
            width: 100%;
            padding: 10px;
            background-color: #007bff;
            color: #fff;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        button:hover {
            background-color: #0056b3;
        }

        .error {
            color: #dc3545;
            margin-top: 10px;
        }

        footer {
            margin-top: 20px;
            text-align: center;
            color: #777;
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <img src="logo.png" alt="Real Estate Marketplace Logo" class="logo">
            <h1>Land & Home Real Estate Group</h1>
        </header>
        <form action="signin_process.php" method="post">
            <h2>Sign In</h2>
            <?php if (!empty($error_message)) { ?>
                <p class="error"><?php echo $error_message; ?></p>
            <?php } ?>
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" required>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
            </div>
            <button type="submit">Sign In</button>
        </form>
        <p class="signup-link">Don't have an account? <a href="signup_process.php">Sign Up</a></p>
        <footer>
            <p>&copy; 2024 Real Estate Marketplace. All rights reserved.</p>
        </footer>
    </div>
</body>
</html>

