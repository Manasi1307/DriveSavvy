<?php
include("auth.php");
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>DriveSavvy Navbar</title>
    <link rel="stylesheet" href="./css/homePage.css" />
  </head>
  <body>

  <?php
  include("header.html");
?>
    <br><br>
    <div class="carousel-body">
    <div class="carousel-container">
      <div class="carousel">
          <img src="./imgs/homeimagehd1.png" alt="Car 1">
          <img src="./imgs/homeimagehd2.jpeg" alt="Car 2">
          <img src="./imgs/homeimagehd4.jpg" alt="Car 3">
          <img src="./imgs/homeimagehd3.jpg" alt="Car 4">
      </div>
    </div>
      <!-- Navigation Arrows -->
      <button class="prev" onclick="moveSlide(-1)">&#10094;</button>
      <button class="next" onclick="moveSlide(1)">&#10095;</button>
  </div>

  <br><br><br>
    <div class="container">
      <h2>The Most Popular Cars</h2>
      <div class="car-section">
        <div class="car-card">
          <img src="Car_images/kia-syros.webp" alt="Kia Syros" />
          <p><strong>Kia Syros</strong></p>
          <p class="price">₹9 - 17.80 Lakh</p>
          <p class="rating">★★★★★</p>
          <a href="carInfo/kiaSyros.php" class="btn">View Details</a>
        </div>
        <div class="car-card">
          <img src="Car_images/Mahindra_thar.jpg"alt="Mahindra Thar"/>
          <p><strong>Mahindra Thar</strong></p>
          <p class="price">₹11.50 - 17.60 Lakh</p>
          <p class="rating">★★★★☆</p>
          <a href="carInfo/mahindraThar.php" class="btn">View Details</a>
        </div>
        <div class="car-card">
          <img src="Car_images/hyundaiCreta.jpg" alt="Hyundai Creta" />
          <p><strong>Hyundai Creta</strong></p>
          <p class="price">₹11.11 - 20.42 Lakh</p>
          <p class="rating">★★★★☆</p>
          <a href="carInfo/hyundaicreta.php" class="btn">View Details</a>
        </div>
        <div class="car-card">
          <img src="Car_images/toyotaFortuner.jpg" alt="Toyota Fortuner" />
          <p><strong>Toyota Fortuner Hybrid</strong></p>
          <p class="price">₹33.78 - 51.94 Lakh</p>
          <p class="rating">★★★★★</p>
          <a href="carInfo/toyotaFortuner.php" class="btn">View Details</a>
        </div>
        <div class="car-card">
          <img src="Car_images/Honda-City-e_-HEV-jpg.webp" alt="Honda City" />
          <p><strong>Honda City</strong></p>
          <p class="price">₹12.08 - 16.00 Lakh</p>
          <p class="rating">★★★★☆</p>
          <a href="carInfo/hondaCity.php" class="btn">View Details</a>
        </div>
      </div>
      <br><br>

      
<br><br>
      <h2>Upcoming Cars</h2>
      <div class="car-section">
        <div class="car-card">
          <img src="Car_images/Audi RS Q8.webp" alt="Audi RS Q8 2025" />
          <p><strong>Audi RS Q8 2025</strong></p>
          <p class="price">₹2.30 Cr Estimated Price</p>
          <p class="rating">★★★★★</p>
          <a href="carInfo/AudiRS.php" class="btn">View Details</a>
        </div>
        <div class="car-card">
          <img src="Car_images/MGcyberster.jpeg" alt="MG Cyberster" />
          <p><strong>MG Cyberster</strong></p>
          <p class="price">₹60.00 - 70.00 lakh</p>
          <p class="rating">★★★★★</p>
          <a href="carInfo/MGCyberster.php" class="btn">View Details</a>
        </div>
        <div class="car-card">
          <img src="Car_images/1 Volvo XC90.webp" alt="Volvo XC90 2025" />
          <p><strong>Volvo XC90 2025</strong></p>
          <p class="price">₹1.05 Cr Estimated Price</p>
          <p class="rating">★★★★★</p>
          <a href="carInfo/volvoXC.php" class="btn">View Details</a>
        </div>
        <div class="car-card">
          <img src="Car_images/2024-KIA-EV6-1.jpg" alt="Kia EV6 Facelift" />
          <p><strong>Kia EV6 Facelift</strong></p>
          <p class="price">₹65.00 - 75.00 lakh</p>
          <p class="rating">★★★★★</p>
          <a href="carInfo/kiaEV6.php" class="btn">View Details</a>
        </div>
        <div class="car-card">
          <img
            src="Car_images/maybach.jpg"
            alt="Mercedes-Benz Maybach SL 680 Monogram Series"
          />
          <p><strong>Mercedes-Benz Maybach SL 680 Monogram Series</strong></p>
          <p class="price">₹1.05 Cr Estimated Price</p>
          <p class="rating">★★★★★</p>
          <a href="carInfo/Mercedes-Benz.html" class="btn">View Details</a>
        </div>
      </div>
    </div>
    <br>
    <br>
  </body>

  <script>
      let currentIndex = 0;
      const carousel = document.querySelector('.carousel');
      const totalImages = document.querySelectorAll('.carousel img').length;

      function moveSlide(direction) {
          currentIndex += direction;
          if (currentIndex < 0) {
              currentIndex = totalImages - 1;
          } else if (currentIndex >= totalImages) {
              currentIndex = 0;
          }
          carousel.style.transform = `translateX(-${currentIndex * 100}%)`;
      }
  </script>
 
</html>


  <?php
  include("footer.html");
?>
 
