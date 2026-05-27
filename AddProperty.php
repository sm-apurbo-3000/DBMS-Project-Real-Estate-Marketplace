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
if (isset($_POST['add_property'])) {
    $property_type = $_POST['property_type'];
    $address = $_POST['address'];
    $price = $_POST['price'];
    $amenities = $_POST['amenities']; 
    $size = $_POST['size'];
    $const_year = $_POST['const_year'];
    $bedroom = $_POST['bedroom'];
    $bathroom = $_POST['bathroom'];
    $crime = $_POST['crime'];
    $avg_income = $_POST['avg_income'];
    $pop_density = $_POST['pop_density'];
    $ownership_type = $_POST['ownership_type'];
    $agency_id= $_POST['agency_id'];
    $agent_commision= $_POST['agent_commission'];

    // SQL query to insert data into Property table
    $sql_property = "INSERT INTO Property (Address, Price, Property_type, Size, Status, Construction_year, Bedroom_count, Bathroom_count, Crime_rate, Avg_income, Population_density, Ownership_type,Agent_commission,Owner_id,Agency_id) 
    VALUES ('$address', $price, '$property_type', $size,'Added', $const_year, $bedroom, $bathroom, $crime, $avg_income, $pop_density, '$ownership_type',$agent_commision,$owner_id,$agency_id)";
    $exec1 = mysqli_query($conn, $sql_property);

    // Check if the property insertion was successful
    if ($exec1) {
        // Get the last inserted property id
        $property_id = mysqli_insert_id($conn);

        // SQL query to insert amenities and owns
        $sql_amenity = "INSERT INTO Property_amenities (Amenities, Property_id) VALUES ('$amenities', $property_id)";
        $sql_owns="INSERT INTO owns (Owner_id, Property_id) VALUES ('$owner_id', $property_id)";
        $exec2 = mysqli_query($conn, $sql_amenity);
        $exec3=mysqli_query($conn, $sql_owns);

        // Check if property,owns and amenities insertion were successful
        if ($exec2 and $exec3) {
            
        } else {
            echo "Error: " . $sql_amenity . "<br>" . mysqli_error($conn);
        }
    } else {
        echo "Error: " . $sql_property . "<br>" . mysqli_error($conn);
    }
     
      header('Location: property_add_complete.php');
      exit();

  
   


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
    margin-top: 20%; 
    text-align: center;
    background-color: rgba(255, 255, 255, 0.7);
    padding: 30px;
    border-radius: 5px;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    max-width: 400px; 
    
    width: 80%; 
    margin-left: auto; 
    margin-right: auto;
    margin-top: auto;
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
<a href="owner_dashboard.php" class="btn" style="position: fixed; top: 20px; left: 20px;">Return to Dashboard</a>
    <div class="container">
        <form action="" method='POST'>
        <div class="title">Add your property:</div>
        <div class="form">   
        <div class="input_field">
            <label for="property_type">Property type:</label>
            <select class="input" name='property_type'>
            <option value="House">House</option>
            <option value="Apartment">Apartment</option>
            <option value="Condo">Condo</option>
            <option value="Townhouse">Townhouse</option>
            <option value="Land">Land</option>
            <option value="Commercial">Commercial</option>
            <option value="Other">Other</option>
            </select><br>
            
            <div class="input_field">
            <label>Address: </label>
            <input type='text' class='input' name='address'>
            </div>
            <div class="input_field">
            <label>Price: </label>
            <input type='number' class='input' name='price'>
            
            </div>
            <div class="input_field">
            <label>Amenities: </label>
            <input type='text' class='input' name='amenities'>
            </div>
            <div class="input_field">
            <label>Property Size: (in sqr ft)</label>
            <input type='number'class='input' name='size'>
            
            </div>
            
            <div class="input_field">
            <label>Construction Year: </label>
            <input type='number' class='input' name='const_year'>
            
            </div>
            <div class="input_field">
            <label>Bedroom no.: </label>
            <input type='number' class='input'name='bedroom'>
            
            </div>

            <div class="input_field">
            <label>Bathroom no.: </label>
            <input type='number' class='input' name='bathroom'>
            
            </div>
            <div class="input_field">
            <label>Crime Rate: </label>
            <input type='number' class='input' name='crime'>
            
            </div>
            <div class="input_field">
            <label>Average Income(Neighbourhood): </label>
            <input type='number' class='input' name='avg_income'>
            
            
            </div>
            <div class="input_field">
            <label>Population density: </label>
            <input type='number' class='input' name='pop_density'>
            </div>
            <div class="input_field">
            <label>Agent Commission: </label>
            <input type='number' class='input' name='agent_commission'>
            </div>
            <label for="ownership_type">Ownership Type:</label>
            <select class="input" name='ownership_type'>
            <option value="Owned">Owned</option>
            <option value="Leased">Leased</option>
            <option value="Jointly Owned">Jointly Owned</option>
            <option value="Other">Other</option>
            </select>
            </div>
            <label for="agency_id">Select Agency:</label>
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
                <input type="submit" value="Add property" class="btn" name='add_property'>
            </div>    
            
        </div>
        </form>

    </div>
    
</body>
</html>

