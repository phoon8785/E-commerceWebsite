
<?php
include('auth.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Completed</title>
    <link href="./css/checkout.css" rel="stylesheet"> <!-- Link to your CSS file -->
    <style>
        .container {
            text-align: center;
            margin-top: 50px; /* Adjust as needed */
        }

        .container img {
            width: 300px; /* Adjust the width as needed */
            height: auto; /* Maintain aspect ratio */
        }

        h1 {
            font-size: 24px;
        }

        p {
            font-size: 18px;
            margin-bottom: 20px; /* Adjust as needed */
        }

        .button {
            display: inline-block;
            padding: 10px 20px;
            background-color: #4CAF50;
            color: white;
            text-align: center;
            text-decoration: none;
            font-size: 18px;
            border-radius: 5px;
            transition: background-color 0.3s;
        }

        .button:hover {
            background-color: #45a049;
        }
    </style>
</head>
<body>


<div class="container">
    <img src="./completed.gif" alt="Payment Completed GIF">
    <h1>Payment Completed</h1>
    <p>Your payment has been successfully completed.</p>
    <a href="orderlist.php" class="button">Check Orders</a>
</div>


</body>
</html>
