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
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
        }

        .card {
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            padding: 20px;
            transition: transform 0.2s;
            cursor: pointer;
        }

        .card:hover {
            transform: scale(1.05);
        }

        .card h3 {
            color: #555;
            margin-bottom: 15px;
        }

        .card p {
            color: #777;
            line-height: 1.6;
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
            <a href="./adminfeedback.php">Go to payment details</a>
        </div>
    </div>
</body>
</html>