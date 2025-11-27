<?php
include 'dbconnect.php';
include("auth.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $model = trim($_POST['car_model'] ?? '');
    $amt = trim($_POST['amount'] ?? '');
    $method = $_POST['method'] ?? '';

    if ($name && $email && $model && $amt && $method) {
        // Prepare the SQL statement
        $sql = "INSERT INTO payments (name, email, car_model, amount, method) VALUES (?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssss", $name, $email, $model, $amt, $method);

        if ($stmt->execute()) {
            echo "<script>alert('Payment successful!');</script>";
        } else {
            echo "Error: " . $stmt->error;
        }

        $stmt->close();
    } else {
        echo "All fields are required!";
    }
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Page</title>
    <link rel="stylesheet" href="css/payment.css">
</head>
<body>
    <div class="payment-container">
        <h2>Car Payment</h2>
        <form action="" method="POST">
            <label for="fullName">Full Name</label>
            <input type="text" id="fullName" name="name" required>

            <label for="email">Email</label>
            <input type="email" id="email" name="email" required>

            <label for="carModel">Car Model</label>
            <input type="text" id="carModel" name="car_model" required>

            <label for="amount">Amount</label>
            <input type="number" id="amount" name="amount" required>

            <h3>Payment Method</h3>
            <label for="paymentMethod">Select Payment Method:</label>
            <select id="paymentMethod" name="method" required>
                <option value="creditCard">Credit/Debit Card</option>
                <option value="paypal">PayPal</option>
                <option value="bankTransfer">Bank Transfer</option>
            </select>

            <div id="cardInfo">
                <h3>Credit/Debit Card Information</h3>
                <label for="cardNumber">Card Number</label>
                <input type="text" id="cardNumber" name="cardNumber">

                <label for="expiryDate">Expiry Date</label>
                <input type="text" id="expiryDate" name="expiryDate" placeholder="MM/YY">

                <label for="cvv">CVV</label>
                <input type="text" id="cvv" name="cvv">
            </div>

            <button type="submit">Submit Payment</button>
        </form>
    </div>

    <script>
        const paymentMethodSelect = document.getElementById('paymentMethod');
        const cardInfo = document.getElementById('cardInfo');

        paymentMethodSelect.addEventListener('change', function () {
            if (this.value === 'creditCard') {
                cardInfo.style.display = 'block';
            } else {
                cardInfo.style.display = 'none';
            }
        });

        window.addEventListener('load', function () {
            if (paymentMethodSelect.value !== 'creditCard') {
                cardInfo.style.display = 'none';
            }
        });
    </script>
</body>
</html>