<?php
session_start();

// Check if user is logged in as agent
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Agent') {
    // Redirect to login page if not logged in as agent
    header("Location: signin_process.php");
    exit();
}

// Include database connection
include 'db_connection.php';

// Fetch user details from session
$user_id = $_SESSION['user_id'];

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Validate appointment ID
    if (isset($_POST['appointment_id'])) {
        $appointment_id = $_POST['appointment_id'];
        
        // Check if action is decline
        if (isset($_POST['action']) && $_POST['action'] === 'decline') {
            // Update appointment status to "Declined"
            $query_update_appointment = "UPDATE Appointment SET Status = 'Declined' WHERE Appointment_id = '$appointment_id'";
            mysqli_query($conn, $query_update_appointment);
        } elseif (isset($_POST['action']) && $_POST['action'] === 'approve') {
            // Validate appointment date and time
            if (isset($_POST['appointment_date']) && isset($_POST['appointment_time'])) {
                $appointment_date = $_POST['appointment_date'];
                $appointment_time = $_POST['appointment_time'];

                // Update appointment status to "Approved" and set date and time
                $query_update_appointment = "UPDATE Appointment SET Status = 'Approved', Date = '$appointment_date', Time = '$appointment_time', Agent_id = '$user_id' WHERE Appointment_id = '$appointment_id'";
                mysqli_query($conn, $query_update_appointment);
            }
        }
    }
}

// Fetch user details from session
$user_id = $_SESSION['user_id'];

// Query to fetch pending appointments for the logged-in agent
$query_pending_appointments = "SELECT * FROM Appointment WHERE Status = 'Pending' AND Agent_id = '$user_id'";
$result_pending_appointments = mysqli_query($conn, $query_pending_appointments);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pending Appointments</title>
    <style>
        body {
            background-image: url('agent_dashboard_background.jpg'); /* Path to your image */
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
        }

        .container {
            max-width: 800px;
            margin: 20px auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        h1 {
            text-align: center;
        }

        ul {
            list-style-type: none;
            padding: 0;
        }

        li {
            border-bottom: 1px solid #ddd;
            padding: 10px 0;
        }

        li:last-child {
            border-bottom: none;
        }

        .appointment-info {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .schedule-btn,
        .decline-btn {
            background-color: #007bff;
            color: #fff;
            padding: 10px 20px;
            border: none;
            border-radius: 0px;
            cursor: pointer;
        }

        .schedule-btn:hover,
        .decline-btn:hover {
            background-color: #0056b3;
        }

        .schedule-form {
            display: none;
            margin-top: 10px;
        }

        .schedule-form input[type="date"],
        .schedule-form input[type="time"] {
            padding: 5px;
            margin-right: 10px;
        }

        .schedule-form input[type="submit"] {
            padding: 5px 10px;
            background-color: #007bff;
            color: #fff;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .btn {
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 10px 20px;
            background-color: #c82333; /* Red color */
            color: white;
            text-decoration: none;
            border-radius: 5px;
            transition: background-color 0.3s;
        }

        .btn:hover {
            background-color: #0056b3; /* Darker red color on hover */
        }
    </style>
</head>
<body>
<a href="agent_dashboard.php" class="btn">Return to Dashboard</a>
<div class="container">
    <h1>Pending Appointments</h1>
    <ul>
        <?php while ($row = mysqli_fetch_assoc($result_pending_appointments)) { ?>
            <li>
                <div class="appointment-info">
                    <div>
                        <p><strong>Appointment ID:</strong> <?php echo $row['Appointment_id']; ?></p>
                        <p><strong>Date:</strong> <?php echo $row['Date']; ?></p>
                        <p><strong>Time:</strong> <?php echo $row['Time']; ?></p>
                        <p><strong>Status:</strong> <?php echo $row['Status']; ?></p>
                        <p><strong>Agent ID:</strong> <?php echo $row['Agent_id']; ?></p>
                        <p><strong>Buyer ID:</strong> <?php echo $row['Buyer_id']; ?></p>
                    </div>
                    <div>
                        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
                            <input type="hidden" name="appointment_id" value="<?php echo $row['Appointment_id']; ?>">
                            <input type="hidden" name="action" value="approve">
                            <button class="schedule-btn">Schedule</button>
                            <div class="schedule-form">
                                <input type="date" name="appointment_date" required>
                                <input type="time" name="appointment_time" required>
                                <input type="submit" value="Submit">
                            </div>
                        </form>
                        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
                            <input type="hidden" name="appointment_id" value="<?php echo $row['Appointment_id']; ?>">
                            <input type="hidden" name="action" value="decline">
                            <button class="decline-btn">Decline</button>
                        </form>
                    </div>
                </div>
            </li>
        <?php } ?>
    </ul>
    
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        var scheduleBtns = document.querySelectorAll('.schedule-btn');
        var declineBtns = document.querySelectorAll('.decline-btn');

        scheduleBtns.forEach(function (btn) {
            btn.addEventListener('click', function () {
                var form = this.nextElementSibling;
                form.style.display = (form.style.display === 'none') ? 'block' : 'none';
            });
        });

        declineBtns.forEach(function (btn) {
            btn.addEventListener('click', function () {
                this.parentNode.submit();
            });
        });
    });
</script>

</body>
</html>
