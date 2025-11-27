<?php
  include("header.php");
  include("auth.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Used Car</title>
    <link rel="stylesheet" href="./css/homePage.css">
    <link rel="stylesheet" href="./css/newUsed.css">
   
</head>
<body>

    <div class="parent_div">
    <div class="div1">
    <div class="filter-section">
        <div class="filter-title">Year</div>
        <ul id="year-filter" class="filter-list">
            <li data-value="2010">2010 & above</li>
            <li data-value="2012">2012 & above</li>
            <li data-value="2015">2015 & above</li>
            <li data-value="2018">2018 & above</li>
            <li data-value="2020">2020 & above</li>
        </ul>
    </div>

    <div class="filter-section">
        <div class="filter-title">Kms Driven</div>
        <ul  id="km-filter" class="filter-list">
            <li data-value="10000">Less than 10,000 km</li>
            <li data-value="20000">Less than 20,000 km</li>
            <li data-value="30000">Less than 30,000 km</li>
            <li data-value="50000">Less than 50,000 km</li>
        </ul>
    </div>

    <div class="filter-section">
        <div class="filter-title">Fuel Type</div>
        <ul id="fuel-filter" class="filter-list">
            <li data-value="Petrol">Petrol</li>
            <li data-value="Diesel">Diesel</li>
            <li data-value="CNG">CNG</li>
            <li data-value="Electric">Electric</li>
        </ul>
    </div>


</div>


    <div class="div2">

        <div class="container">
           
            <div class="container">
                <h2>Used Cars for Sale</h2>
                <div class="car-section">
                   
                    <div class="car-card" data-year="2015" data-fuel="Petrol" data-km="22000">
                        <img src="./imgs/usedcar_Honda City 2015.jpg" alt="Honda City 2015">
                        <p><strong>Honda City 2015</strong></p>
                        <p class="price">₹4.50 - 7.00 Lakh</p>
                        <p class="rating">★★★☆☆</p>
                        <p class="km-driven">22,000 km driven</p>
                        <a href="./carInfo/usedhondacity.php" class="btn">View Details</a>
                    </div>
            
                    <div class="car-card" data-year="2018" data-fuel="Diesel" data-km="8000">
                        <img src="./imgs/usedcar_Maruti Swift 2018.webp" alt="Maruti Swift 2018">
                        <p><strong>Maruti Swift 2018</strong></p>
                        <p class="price">₹5.00 - 7.50 Lakh</p>
                        <p class="rating">★★★★☆</p>
                        <p class="km-driven">8,000 km driven</p>
                        <a href="./carInfo/usedmarutiSwift.php" class="btn">View Details</a>
                    </div>
            

            
                    <div class="car-card" data-year="2020" data-fuel="Petrol"  data-km="18000">
                        <img src="./imgs/n_Toyota Innova Hycross.png" alt="Toyota Fortuner 2020">
                        <p><strong>Toyota Fortuner 2020</strong></p>
                        <p class="price">₹28.00 - 35.00 Lakh</p>
                        <p class="rating">★★★★★</p>
                        <p class="km-driven">18,000 km driven</p>
                        <a href="#" class="btn">View Details</a>
                    </div>
            
                    <div class="car-card" data-year="2016" data-fuel="Diesel" data-km="40000">
                        <img src="./imgs/usedcar_Mahindra XUV500 2016.jpeg" alt="Mahindra XUV500 2016">
                        <p><strong>Mahindra XUV500 2016</strong></p>
                        <p class="price">₹8.50 - 12.00 Lakh</p>
                        <p class="rating">★★★★☆</p>
                        <p class="km-driven">40,000 km driven</p>
                        <a href="#" class="btn">View Details</a>
                    </div>
            
                    <div class="car-card" data-year="2022" data-fuel="Electric"  data-km="27000">
                        <img src="./imgs/usedcar_Tata Nexon EV 2022.webp" alt="Tata Nexon EV 2022">
                        <p><strong>Tata Nexon EV 2022</strong></p>
                        <p class="price">₹12.50 - 17.00 Lakh</p>
                        <p class="rating">★★★★★</p>
                        <p class="km-driven">27,000 km driven</p>
                        <a href="#" class="btn">View Details</a>
                    </div>
            
            
                    <div class="car-card" data-year="2015" data-fuel="Diesel" data-km="15000">
                        <img src="./imgs/usedcar_Hyundai Verna 2015.webp" alt="Hyundai Verna 2015">
                        <p><strong>Hyundai Verna 2015</strong></p>
                        <p class="price">₹5.00 - 8.50 Lakh</p>
                        <p class="rating">★★★★☆</p>
                        <p class="km-driven">15,000 km driven</p>
                        <a href="#" class="btn">View Details</a>
                    </div>
    
                </div> <br><br>

                <h2>Electric Cars</h2>
      <div class="car-section">
        <div class="car-card">
          <img src="Car_images/mahindra BE6.jpeg" alt="Mahindra BE 6" />
          <p><strong>Mahindra BE 6</strong></p>
          <p class="price">₹18.90 - 26.90 Lakh</p>
          <p class="rating">★★★★☆</p>
          <a href="carInfo/mahindraBE6.php" class="btn">View Details</a>
        </div>
        <div class="car-card">
          <img src="Car_images/kia nero.jpeg" alt="Kia Nero EV " />
          <p><strong>Kia Niro EV</strong></p>
          <p class="price">₹15.00 - 20.00 Lakh</p>
          <p class="rating">★★★★☆</p>
          <a href="carInfo/kianero.php" class="btn">View Details</a>
        </div>
        <div class="car-card">
          <img src="Car_images/MGwindsor.webp" alt="MG Windsor EV" />
          <p><strong>MG Windsor EV</strong></p>
          <p class="price">₹14 - 16 Lakh</p>
          <p class="rating">★★★★☆</p>
          <a href="carInfo/MGwinder.php" class="btn">View Details</a>
        </div>

        <div class="car-card">
          <img src="Car_images/audiEtron.avif" alt="Audi E-tron GT" />
          <p><strong>Audi E-tron GT</strong></p>
          <p class="price">₹1.72-1.95 Crore</p>
          <p class="rating">★★★★☆</p>
          <a href="carInfo/audietron.php" class="btn">View Details</a>
        </div>
        <div class="car-card">
          <img src="Car_images/TataTiago.webp" alt="Tata Tiago EV" />
          <p><strong>Tata Tiago EV</strong></p>
          <p class="price">₹7.99 - 11.14 Lakh</p>
          <p class="rating">★★★★☆</p>
          <a href="carInfo/tataTiago.php" class="btn">View Details</a>
        </div>
      </div>
            </div>
            
        </div>
    </div>
 </div>
<br><br><br>

 <script>
function filterCars() {
    let selectedYear = document.querySelector("#year-filter .selected");
    let selectedKm = document.querySelector("#km-filter .selected");
    let selectedFuel = document.querySelector("#fuel-filter .selected");

    let yearValue = selectedYear ? parseInt(selectedYear.getAttribute("data-value")) : 0;
    let kmValue = selectedKm ? parseInt(selectedKm.getAttribute("data-value")) : Infinity;
    let fuelValue = selectedFuel ? selectedFuel.getAttribute("data-value") : null;

    document.querySelectorAll(".car-card").forEach(car => {
        let carYear = parseInt(car.getAttribute("data-year"));
        let carKm = parseInt(car.getAttribute("data-km"));
        let carFuel = car.getAttribute("data-fuel");

        if (carYear >= yearValue && carKm <= kmValue && (!fuelValue || carFuel === fuelValue)) {
            car.style.display = "block";
        } else {
            car.style.display = "none";
        }
    });
}

document.querySelectorAll(".filter-list li").forEach(item => {
    item.addEventListener("click", function() {
        this.parentNode.querySelectorAll("li").forEach(li => li.classList.remove("selected"));
        this.classList.add("selected");
        filterCars();
    });
});
</script>

</body>
</html>


<?php
  include("footer.html");
?>
 
