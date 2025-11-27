<?php
  include("header.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Audi e-tron GT Info Page</title>
    
    <link rel="stylesheet" href="./carinfo.css">

</head>
<body>

<div class="info">
    <div class="container1">
        <div class="car-image">
            <img src="../imgs/usedcar_Honda City 2015.jpg" alt="Audi e-tron GT Image">
        </div>
        <div class="car-info">
            <h2 class="car-title">2015 Honda City</h2><br>
            <p class="car-price">₹4.50 - 7.00 Lakh</p><br>
            <h3>Specifications:</h3>
            <ul>
                <li>Make: Honda</li>
                <li>Model: City</li>
                <li>Year: 2015</li>
                <li>Mileage: 22,000 km</li>
                <li>Transmission: Manual</li>
                <li>Fuel Type: Petrol</li>
                <li>Color: Silver</li>
            </ul><br>

            <h3>Features:</h3>
            <ul>
                <li>Automatic Climate Control</li>
                <li>ABS with EBD</li>
                <li>Alloy Wheels</li>
                <li>Touchscreen Infotainment</li>
                <li>Rear Parking Camera</li>
            </ul><br><br>
            <h3>Seller Information:</h3>
            <p>Name: Jane Smith</p>
            <p>Contact: (987) 654-3210</p><br>

            <button class="buy-now-btn">Contact Seller</button>
            <a href="../payment.php" class="buy-now-btn">Buy Now</a>
        
        </div>
    </div>
</div>

</body>
</html>

<?php
  include("footer.html");
?>
