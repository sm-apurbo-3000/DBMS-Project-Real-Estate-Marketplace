<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Password Changed</title>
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
        background-image: url("agent_dashboard_background.jpg");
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

    .title {
        color: white;
        text-align: center;
        font-size: x-large;
        text-shadow: #333;
        font-weight: bold;
        margin-bottom: 30px;
        padding: 10px;
        border-radius: 5px;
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

<div class="container">
    <div class="title">Password Changed Successfully.</div>
    <a href="agent_dashboard.php" class="btn">Return to Dashboard</a>
</div>

</body>
</html>