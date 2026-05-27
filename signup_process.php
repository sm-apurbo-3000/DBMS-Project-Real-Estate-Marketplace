<?php
//db connection
include 'db_connection.php';

// Fetch available agencies
$sql_agencies = "SELECT Agency_id, Name FROM Agency";
$result_agencies = $conn->query($sql_agencies);

// Process form data
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $dob = $_POST['dob'];
    $national_id = $_POST['national_id'];
    $role = $_POST['role'];
    $social = $_POST['socials'];

    // Insert user data into User table
    $sql = "INSERT INTO User (Password, Role, Phone, Email, Address, Date_of_birth, Name, National_id)
            VALUES ('$password', '$role', '$phone', '$email', '$address', '$dob', '$name', '$national_id')";
    //check for duplicate mail
    $dupmail_query="SELECT * from user where Email='$email'"; 
    $dupmail_check_exec=mysqli_query($conn,$dupmail_query);  
    if (mysqli_num_rows($dupmail_check_exec)==0){   
        if ($conn->query($sql) === TRUE) {
            $user_id = $conn->insert_id;

            // Insert social link
            $conn->query("INSERT INTO User_social_links (Social_links, User_id) VALUES ('$social', '$user_id')");

            // Insert additional data based on role
            if ($role === 'Buyer') {
                $pre_approved_loan_amount = $_POST['pre_approved_loan_amount'];
                $employment_status = $_POST['employment_status'];
                $sql_buyer = "INSERT INTO Buyer (Buyer_id, Pre_approved_loan_amount, Employement_status)
                            VALUES ('$user_id', '$pre_approved_loan_amount', '$employment_status')";
                $conn->query($sql_buyer);
            } elseif ($role === 'Agent') {
                $experience = $_POST['experience'];
                $specialization = $_POST['specialization'];
                $agency_id = $_POST['agency_id'];
                $sql_agent = "INSERT INTO Agent (Agent_id, Experience, Specialization, Agency_id)
                            VALUES ('$user_id', '$experience', '$specialization', '$agency_id')";
                $conn->query($sql_agent);
            } elseif ($role === 'Owner') {
                $sql_owner = "INSERT INTO Owner (Owner_id) VALUES ('$user_id')";
                $conn->query($sql_owner);
            }

            // Redirect to signup complete page
            header('Location: signup_complete.php');
            exit();
        } else {
            echo "Error: " . $sql . "<br>" . $conn->error;
        }
    }
   else{
    echo '<script language="javascript">';
        echo 'alert("An account already exists with that email. Please enter another one")';
        echo '</script>';
   } 
}

// Close connection
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Sign Up - Land & Home Real Estate Group</title>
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
                text-align: center;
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
            input[type="password"],
            input[type="text"],
            input[type="tel"],
            input[type="date"],
            input[type="number"] {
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
            <main>
                <form action="signup_process.php" method="post">
                    <div class="form-group">
                        <h1>Sign Up</h1>
                    </div>
                    <div class="form-group">
                        <input type="text" name="name" placeholder="Full Name" required>
                    </div>
                    <div class="form-group">
                        <input type="email" name="email" placeholder="Email Address" required>
                    </div>
                    <div class="form-group">
                        <input type="password" name="password" placeholder="Password" required>
                    </div>
                    <div class="form-group">
                        <input type="tel" name="phone" placeholder="Phone Number" required>
                    </div>
                    <div class="form-group">
                        <input type="text" name="address" placeholder="Address" required>
                    </div>
                    <div class="form-group">
                        <input type="date" name="dob" placeholder="Date of Birth" required>
                    </div>
                    <div class="form-group">
                        <input type="text" name="national_id" placeholder="National ID" required>
                    </div>
                    <div class="form-group">
                        <input type='text' name="socials" placeholder="Social Link" required>
                    </div>
                    <div class="form-group">
                        <select name="role" id="role" required>
                            <option value="" disabled selected>Select Role</option>
                            <option value="Owner">Owner</option>
                            <option value="Buyer">Buyer</option>
                            <option value="Agent">Agent</option>
                        </select>
                    </div>
                    
                    <div class="form-group" id="buyerFields" style="display: none;">
                        <input type="number" name="pre_approved_loan_amount" placeholder="Pre-approved Loan Amount">
                        <select name="employment_status">
                            <option value="" disabled selected>Employment Status</option>
                            <option value="Full-time">Full-time</option>
                            <option value="Part-time">Part-time</option>
                            <option value="Contract">Contract</option>
                            <option value="Freelance">Freelance</option>
                            <option value="Internship">Internship</option>
                            <option value="Unemployed">Unemployed</option>
                        </select>
                    </div>
                    <div class="form-group" id="agentFields" style="display: none;">
                        <input type="number" name="experience" placeholder="Experience">
                        <input type="text" name="specialization" placeholder="Specialization">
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
                    </div>
                    <button type="submit" class="btn">Sign Up</button>
                </form>
            </main>
            <footer>
                <p>&copy; 2024 Real Estate Marketplace. All rights reserved.</p>
            </footer>
        </div>

        <script>
            document.getElementById('role').addEventListener('change', function() {
                var role = this.value;
                var buyerFields = document.getElementById('buyerFields');
                var agentFields = document.getElementById('agentFields');
                if (role === 'Buyer') {
                    buyerFields.style.display = 'block';
                    agentFields.style.display = 'none';
                } else if (role === 'Agent') {
                    buyerFields.style.display = 'none';
                    agentFields.style.display = 'block';
                } else {
                    buyerFields.style.display = 'none';
                    agentFields.style.display = 'none';
                }
            });
        </script>
    </body>
    </html>