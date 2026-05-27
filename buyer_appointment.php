

<form method='post' action='index.php'>
    <input type='hidden' name='agent_id' id='agent_id' value=''>
    <button type='submit'>Book Appointment</button>
</form>



<?php
session_start(); // Start the session

// Establish database connection
include 'db_connection.php';
// Get the list of agencies from the database
$sql_agencies = "SELECT * FROM agency";
$result_agencies = $conn->query($sql_agencies);

// Display the list of agencies
echo "<h2>Select an Agency</h2>";
echo "<ul>";
while ($row_agency = $result_agencies->fetch_assoc()) {
    echo "<li><a href='#' onclick='getAgentList(" . $row_agency['Agency_id'] . ");'>" . $row_agency['Name'] . "</a></li>";
}
echo "</ul>";

// Display the list of agents based on the selected agency
echo "<h2>Select an Agent</h2>";
echo "<div id='agent-list'></div>";

// Handle the appointment booking
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_SESSION['buyer_id'])) {
    $agent_id = $_POST['agent_id'];
    $buyer_id = $_SESSION['buyer_id'];

    // Insert the appointment into the database using prepared statement
    $stmt = $conn->prepare("INSERT INTO appointment (Date, Time, Status, Agent_id, Buyer_id) VALUES (CURDATE(), CURTIME(), 'Pending', ?, ?)");
    $stmt->bind_param("ii", $agent_id, $buyer_id);

    if ($stmt->execute()) {
        echo "Appointment booked successfully!";
    } else {
        echo "Error booking appointment: " . $conn->error;
    }

    $stmt->close();
}

$conn->close();
?>
