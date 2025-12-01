<?php
     include("auth.php");;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background-color: #f4f4f9;
            padding: 20px;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
        }

        .header h1 {
            color: #333;
        }

        .container {
            display: grid;
            grid-template-columns: 1fr; /* Stack cards one by one */
            gap: 30px;
            justify-items: center; /* Center the cards horizontally */
            align-items: center;  /* Center the cards vertically */
        }

        .card {
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            padding: 40px;  /* Increase padding for bigger cards */
            transition: transform 0.2s;
            cursor: pointer;
            width: 100%;
            max-width: 500px; /* Limit the max width of the card */
        }

        .card:hover {
            transform: scale(1.05);
        }

        .card h3 {
            color: #555;
            margin-bottom: 20px;
        }

        .card p {
            color: #777;
            line-height: 1.6;
            margin-bottom: 20px;
        }

        .card a {
            display: inline-block;
            margin-top: 10px;
            text-decoration: none;
            color: #007bff;
        }

        .card a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Admin Panel</h1>
    </div>
    <div class="container">
        <div class="card">
            <h3>Signup</h3>
            <p>Manage user accounts, view profiles, and update details.</p>
            <a href="./adminSignup.php">Go to Users details</a>
        </div>
        <div class="card">
            <h3>Payment Summary</h3>
            <p>Check and manage payment details</p>
            <a href="./adminpayment.php">Go to payment details</a>
        </div>
        <div class="card">
            <h3>Feedback</h3>
            <p>Feedback Details</p>
            <a href="./adminfeedback.php">Go to feedback details</a>
        </div>
    </div>
</body>
</html>
