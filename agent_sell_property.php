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

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Validate input data
    $property_id = isset($_POST['property_id']) ? $_POST['property_id'] : null;
    $contract_price = isset($_POST['contract_price']) ? $_POST['contract_price'] : null;
    $offer_id = isset($_POST['offer_id']) ? $_POST['offer_id'] : null;
    $buyer_id = isset($_POST['buyer_id']) ? $_POST['buyer_id'] : null;
    $agent_id = isset($_POST['agent_id']) ? $_POST['agent_id'] : null;
    $effective_date = isset($_POST['effective_date']) ? $_POST['effective_date'] : null;
    $agreement_type = isset($_POST['agreement_type']) ? $_POST['agreement_type'] : null;
    $expiry_date = isset($_POST['expiry_date']) ? $_POST['expiry_date'] : null;



    // Perform SQL insertion into Buys_from table
    $query_insert_buyer = "INSERT INTO Buys_from (Property_id, Contract_price, Offer_id, Buyer_id, Agent_id, Effective_date, Agreement_type, Expiry_date,Status) 
                            VALUES ('$property_id', '$contract_price', '$offer_id', '$buyer_id', '$agent_id', '$effective_date', '$agreement_type', '$expiry_date','Pending')";
    
    if (mysqli_query($conn, $query_insert_buyer)) {
        // Update Property status to "Sold"
        $query_update_property_status = "UPDATE Property SET Status = 'Sold' WHERE Property_id = '$property_id'";
        mysqli_query($conn, $query_update_property_status);

        
        
        // Redirect to success page or dashboard
        header("Location: agent_listed_properties.php");
        exit();
    } else {
        // Handle error
        echo "Error: " . mysqli_error($conn);
    }
}
?>
