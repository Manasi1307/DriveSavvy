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
            <img src="../imgs/usedcar_Maruti Swift 2018.webp" alt="Maruti Swift 2018 Image">
        </div>
        <div class="car-info">
            <h2 class="car-title">2018 Maruti Swift</h2>
            <p class="car-price">₹5.00 - 7.50 Lakh</p><br>
            <h3>Specifications:</h3>
            <ul>
                <li>Make: Maruti Suzuki</li>
                <li>Model: Swift</li>
                <li>Year: 2018</li>
                <li>Mileage: 8,000 km</li>
                <li>Transmission: Manual</li>
                <li>Fuel Type: Petrol</li>
                <li>Color: Red</li>
            </ul><br>

            <h3>Features:</h3>
            <ul>
                <li>Touchscreen Infotainment</li>
                <li>Apple CarPlay and Android Auto</li>
                <li>ABS with EBD</li>
                <li>Reverse Parking Sensors</li>
                <li>Dual Airbags</li>
            </ul><br>
            <h3>Seller Information:</h3>
            <p>Name: David Brown</p>
            <p>Contact: (555) 123-4567</p><br>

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
