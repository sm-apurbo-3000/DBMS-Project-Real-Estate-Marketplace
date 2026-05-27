<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Success Message</title>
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
        max-width: 300px;
        width: 80%;
        margin-left: auto;
        margin-right: auto;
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

    .btn {
        display: inline-block;
        padding: 10px 40px;
        background-color: #007bff;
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

<div class="container">
    <div class="title">Your property has been added successfully.</div>
    <a href="owner_dashboard.php" class="btn">Return to Owner Dashboard</a>
</div>

</body>
</html>