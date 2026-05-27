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

$firstquery = "SELECT Property_id,Address,Size,Status,Agent_commission,Price,Property_type FROM property WHERE Owner_id=$owner_id AND (Status='Added' OR Status='Listed')";
$properties = mysqli_query($conn, $firstquery);
?>
<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1">
<style>
body {font-family: Arial, Helvetica, sans-serif;}
/* The Modal (background) */
.modal {
  display: none; /* Hidden by default */
  position: fixed; /* Stay in place */
  z-index: 1; /* Sit on top */
  padding-top: 100px; /* Location of the box */
  left: 0;
  top: 0;
  width: 100%; /* Full width */
  height: 100%; /* Full height */
  overflow: auto; /* Enable scroll if needed */
  background-color: rgba(0,0,0,0.4); /* Black w/ opacity */
}

/* Modal Content */
.modal-content {
  background-color: #fefefe;
  margin: auto;
  padding: 20px;
  border: 1px solid #888;
  width: 80%;
}

/* The Close Button */
.close {
  color: #aaaaaa;
  float: right;
  font-size: 28px;
  font-weight: bold;
}

.close:hover,
.close:focus {
  color: #000;
  text-decoration: none;
  cursor: pointer;
}
</style>
</head>
<body>

<h2>Modal Example</h2>
<?php foreach ($properties as $property) : ?>
    <!-- Trigger/Open The Modal -->
    <p><span class="bold">Property ID: </span><?= $property['Property_id'] ?></p>
    <p><span class="bold">Status: </span><span class="<?= strtolower($property['Status']) ?>"><?= $property['Status'] ?></span></p>
    <button class="myBtn" data-modal="myModal<?= $property['Property_id'] ?>">Open Modal</button>
    

    <!-- The Modal -->
    <div id="myModal<?= $property['Property_id'] ?>" class="modal">
        <!-- Modal content -->
        <div class="modal-content">
            <span class="close">&times;</span>
            
            <p><span class="bold">Address: </span><?= $property['Address'] ?></p>
            <p><span class="bold">Property Type: </span><?= $property['Property_type'] ?></p>
            <p><span class="bold">Size: </span><?= $property['Size'] ?></p>
            <p><span class="bold">Price: </span><?= $property['Price'] ?></p>
            <p><span class="bold">Agent Commission: </span><?= $property['Agent_commission'] ?></p>
            <?php if ($property['Status'] == 'Listed') : ?>
                <a href='offer_page.php?property_id=<?= $property['Property_id'] ?>' class="button">See Offers</a>
            <?php endif; ?>
        </div>
    </div>
<?php endforeach; ?>


</body>
</html>
<script>
// Get all the buttons that open modals
var btns = document.querySelectorAll(".myBtn");

// Loop through each button and attach a click event listener
btns.forEach(function(btn) {
    btn.onclick = function() {
        // Find the corresponding modal using the button's dataset
        var modalId = this.dataset.modal;
        var modal = document.getElementById(modalId);
        // Open the corresponding modal
        modal.style.display = "block";
    };
});

// Get all the close buttons
var closeBtns = document.querySelectorAll(".close");

// Loop through each close button and attach a click event listener
closeBtns.forEach(function(closeBtn) {
    closeBtn.onclick = function() {
        // Find the modal containing this close button
        var modal = this.parentElement.parentElement;
        // Close the modal
        modal.style.display = "none";
    };
});

// When the user clicks anywhere outside of the modal, close it
window.onclick = function(event) {
    if (event.target.classList.contains('modal')) {
        event.target.style.display = "none";
    }
};
</script>
