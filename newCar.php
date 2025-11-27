<?php
  include("header.php");
  include("auth.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Car</title>
    <link rel="stylesheet" href="./css/homePage.css"> 
    <link rel="stylesheet" href="./css/newUsed.css">


</head>

 
<body>

    <div class="parent_div">
    <div class="div1">
    <div class="filter-section">
        <div class="filter-title">Year</div>
        <ul>
            <li class="year-filter" data-year="2024">2024 & Above</li>
            <li class="year-filter" data-year="2022">2022 & Above</li>
            <li class="year-filter" data-year="2020">2020 & Above</li>
            <li class="year-filter" data-year="2018">2018 & Above</li>
            <li class="year-filter" data-year="2016">2016 & Above</li>
        </ul>
    </div>
    <br><br>

    <div class="filter-section">
        <div class="filter-title">Fuel Type</div>
        <ul>
            <li class="fuel-filter" data-fuel="Petrol">Petrol</li>
            <li class="fuel-filter" data-fuel="Diesel">Diesel</li>
            <li class="fuel-filter" data-fuel="CNG">CNG</li>
            <li class="fuel-filter" data-fuel="Electric">Electric</li>
        </ul>
    </div>
    <br><br>

</div>

<div class="div2">

    <div class="container">
        <h2>The Most Popular Cars </h2>
        <div class="car-section">
           
            <div class="car-card" data-year="2022" data-fuel="Petrol">
                <img src="./imgs/mahindra thar.avif" alt="Mahindra Thar">
                <p><strong>Mahindra Thar</strong></p>
                <p class="price">₹11.50 - 17.60 Lakh</p>
                <p class="rating">★★★★☆</p>
                <a href="carInfo/mahindraThar.php" class="btn">View Details</a>
            </div>
            
            <div class="car-card" data-year="2020" data-fuel="Diesel">
                <img src="./imgs/kia seltos.jpg" alt="Kia Seltos">
                <p><strong>Kia Seltos</strong></p>
                <p class="price">₹10.90 - 20.30 Lakh</p>
                <p class="rating">★★★★☆</p>
                <a href="#" class="btn">View Details</a>
            </div>
            
            <div class="car-card" data-year="2018" data-fuel="Petrol">
                <img src="./imgs/hyundai creta.jpg" alt="Hyundai Creta">
                <p><strong>Hyundai Creta</strong></p>
                <p class="price">₹11.11 - 20.42 Lakh</p>
                <p class="rating">★★★★☆</p>
                <a href="carInfo/hyundaicreta.php" class="btn">View Details</a>
            </div>
                        
            
            <div class="car-card" data-year="2018" data-fuel="CNG">
                <img src="./imgs/mg hector.jpg" alt="MG Hector">
                <p><strong>MG Hector</strong></p>
                <p class="price">₹14.73 - 22.50 Lakh</p>
                <p class="rating">★★★★☆</p>
                <a href="#" class="btn">View Details</a>
            </div>
            
            <div class="car-card" data-year="2016" data-fuel="CNG">
                <img src="./imgs/honda city.jpg" alt="Honda City">
                <p><strong>Honda City</strong></p>
                <p class="price">₹12.08 - 16.00 Lakh</p>
                <p class="rating">★★★★☆</p>
                <a href="carInfo/hondaCity.php" class="btn">View Details</a>
            </div>
                      
        </div>
        <br><br><br>
        
        <h2>New Launched Cars</h2>
        <div class="car-section">
            <div class="car-card" data-year="2024" data-fuel="Petrol">
                <img src="./imgs/n_kia sonet.jpg" alt="Kia Sonet 2024">
                <p><strong>Kia Sonet 2024</strong></p>
                <p class="price">₹7.99 - 15.69 Lakh</p>
                <p class="rating">★★★★☆</p>
                <a href="#" class="btn">View Details</a>
            </div>
            
            <div class="car-card" data-year="2022" data-fuel="Electric">
                <img src="./imgs/n_mahindra xuv400.avif" alt="Mahindra XUV400 EV">
                <p><strong>Mahindra XUV400 EV</strong></p>
                <p class="price">₹15.99 - 19.39 Lakh</p>
                <p class="rating">★★★★☆</p>
                <a href="#" class="btn">View Details</a>
            </div>
            
            <div class="car-card" data-year="2022" data-fuel="Diesel">
                <img src="./imgs/n_Hyundai Verna 2024.png" alt="Hyundai Verna 2024">
                <p><strong>Hyundai Verna 2024</strong></p>
                <p class="price">₹11.00 - 17.42 Lakh</p>
                <p class="rating">★★★★☆</p>
                <a href="#" class="btn">View Details</a>
            </div>
            
          
            <div class="car-card" data-year="2022" data-fuel="Petrol">
                <img src="./imgs/n_Toyota Innova Hycross.png" alt="Toyota Innova Hycross">
                <p><strong>Toyota Innova Hycross</strong></p>
                <p class="price">₹18.82 - 30.26 Lakh</p>
                <p class="rating">★★★★★</p>
                <a href="#" class="btn">View Details</a>
            </div>
                      
            <div class="car-card" data-year="2020" data-fuel="CNG">
                <img src="./imgs/n_Honda Elevate.jpeg" alt="Honda Elevate">
                <p><strong>Honda Elevate</strong></p>
                <p class="price">₹11.04 - 16.24 Lakh</p>
                <p class="rating">★★★★☆</p>
                <a href="#" class="btn">View Details</a>
            </div>
               
        </div>

        <br><br><br>
        
     
        <h2>Electric Cars</h2>
      <div class="car-section">
        <div class="car-card" data-year="2022" data-fuel="Electric">
          <img src="Car_images/mahindra BE6.jpeg" alt="Mahindra BE 6" />
          <p><strong>Mahindra BE 6</strong></p>
          <p class="price">₹18.90 - 26.90 Lakh</p>
          <p class="rating">★★★★☆</p>
          <a href="carInfo/mahindraBE6.php" class="btn">View Details</a>
        </div>
        <div class="car-card" data-year="2024" data-fuel="Electric">
          <img src="Car_images/kia nero.jpeg" alt="Kia Nero EV " />
          <p><strong>Kia Niro EV</strong></p>
          <p class="price">₹15.00 - 20.00 Lakh</p>
          <p class="rating">★★★★☆</p>
          <a href="carInfo/kianero.php" class="btn">View Details</a>
        </div>
        <div class="car-card" data-year="2020" data-fuel="Electric">
          <img src="Car_images/MGwindsor.webp" alt="MG Windsor EV" />
          <p><strong>MG Windsor EV</strong></p>
          <p class="price">₹14 - 16 Lakh</p>
          <p class="rating">★★★★☆</p>
          <a href="carInfo/MGwinder.php" class="btn">View Details</a>
        </div>

        <div class="car-card" data-year="2024" data-fuel="Electric">
          <img src="Car_images/audiEtron.avif" alt="Audi E-tron GT" />
          <p><strong>Audi E-tron GT</strong></p>
          <p class="price">₹1.72-1.95 Crore</p>
          <p class="rating">★★★★☆</p>
          <a href="carInfo/audietron.php" class="btn">View Details</a>
        </div>

        <br><br><br>
         

</div>
</div>

        

<script>
   
   document.addEventListener("DOMContentLoaded", function () {
    const carCards = document.querySelectorAll(".car-card");
    const yearFilters = document.querySelectorAll(".year-filter");  // Selecting <li> elements
    const fuelFilters = document.querySelectorAll(".fuel-filter");

    let selectedYear = null;
    let selectedFuel = null;

    // Function to filter cars
    function filterCars() {
        carCards.forEach(card => {
            const carYear = parseInt(card.getAttribute("data-year"));
            const carFuel = card.getAttribute("data-fuel");

            // Ensure the year filter logic works correctly
            let yearMatch = selectedYear === null || carYear >= selectedYear;
            let fuelMatch = selectedFuel === null || carFuel === selectedFuel;

            if (yearMatch && fuelMatch) {
                card.style.display = "block";
            } else {
                card.style.display = "none";
            }
        });
    }

    // Event Listeners for Year Filters (Using <li>)
    yearFilters.forEach(li => {
        li.addEventListener("click", function () {
            selectedYear = parseInt(this.getAttribute("data-year")) || null;
            filterCars();
        });
    });

    // Event Listeners for Fuel Type Filters
    fuelFilters.forEach(li => {
        li.addEventListener("click", function () {
            selectedFuel = this.getAttribute("data-fuel") || null;
            filterCars();
        });
    });
});

</script>
</body>
</html>




   