<?php
  include("header.php");
  include("auth.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Drive Savy - Car Valuation</title>
  <style>
    /* Basic Reset */
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: Arial, sans-serif;
    }

    body {
      background: #f5f5f5;
      color: #333;
      display: flex;
      flex-direction: column;
      align-items: center;
      min-height: 100vh;
      padding: 20px;
    }

    h1, h2, h3 {
      margin-bottom: 16px;
      text-align: center;
    }

    /* Container for the entire form */
    .form-container {
      background: #fff;
      border-radius: 8px;
      width: 100%;
      max-width: 700px;
      padding: 30px;
      box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }

    .step-section {
      margin-bottom: 30px;
    }

    .step-section h2 {
      margin-bottom: 10px;
      font-size: 1.2rem;
      color: #673ab7;
    }

    /* Form controls */
    .options-grid {
      display: flex;
      flex-wrap: wrap;
      gap: 10px;
      margin-top: 20px;
    }

    .options-grid button,
    .options-grid div {
      padding: 12px 16px;
      border: 1px solid #ccc;
      border-radius: 6px;
      background: #fafafa;
      cursor: pointer;
      transition: background 0.2s;
    }
    .options-grid button:hover,
    .options-grid div:hover {
      background: #eee;
    }
    .options-grid button.selected,
    .options-grid div.selected {
      background: #673ab7;
      color: #fff;
      border-color: #673ab7;
    }

    /* Search bar style (for RTO) */
    .search-bar {
      margin-top: 10px;
    }
    .search-bar input {
      width: 100%;
      padding: 10px;
      border: 1px solid #ccc;
      border-radius: 6px;
    }

    /* Additional Details (textarea) */
    textarea {
      width: 100%;
      padding: 10px;
      border: 1px solid #ccc;
      border-radius: 6px;
    }

    /* Mobile input and submission */
    .mobile-input {
      display: flex;
      flex-direction: column;
      gap: 10px;
      margin-top: 10px;
    }
    .mobile-input input {
      padding: 12px;
      border: 1px solid #ccc;
      border-radius: 6px;
      width: 100%;
    }
    .checkbox-label {
      display: flex;
      align-items: center;
      gap: 8px;
      margin-bottom: 10px;
    }

    /* Submit button */
    .submit-container {
      text-align: center;
      margin-top: 20px;
    }
    .submit-container button {
      background: #9c27b0;
      color: #fff;
      border: none;
      padding: 14px 30px;
      border-radius: 6px;
      cursor: pointer;
      font-size: 1rem;
      transition: background 0.2s;
    }
    .submit-container button:hover {
      background: #7a1f8a;
    }

    /* Footer note */
    .footer-note {
      text-align: center;
      margin-top: 30px;
      color: #777;
      font-size: 0.9rem;
    }
    .footer-note a {
      color: #673ab7;
      text-decoration: none;
    }
    .footer-note a:hover {
      text-decoration: underline;
    }

  </style>
</head>
<body>

  <h1>Drive Savy - Car Valuation</h1>

  <div class="form-container">

    <!-- STEP 1: Select Car Brand -->
    <div class="step-section" id="step1">
      <h2>Step 1: Select your car brand</h2>
      <div class="options-grid" id="brandOptions">
        <button data-value="Maruti">Maruti</button>
        <button data-value="Hyundai">Hyundai</button>
        <button data-value="Tata">Tata</button>
        <button data-value="Honda">Honda</button>
        <button data-value="Toyota">Toyota</button>
        <button data-value="Ford">Ford</button>
        <!-- Add more if needed -->
      </div>
    </div>

    <!-- STEP 2: Select RTO Location -->
    <div class="step-section" id="step2">
      <h2>Step 2: Select RTO location of your car</h2>
      <div class="search-bar">
        <input type="text" placeholder="Search your city" />
      </div>
      <div class="options-grid" id="cityOptions">
        <button data-value="Delhi">Delhi</button>
        <button data-value="Bangalore">Bangalore</button>
        <button data-value="Mumbai">Mumbai</button>
        <button data-value="Pune">Pune</button>
        <button data-value="Hyderabad">Hyderabad</button>
        <button data-value="Gurgaon">Gurgaon</button>
        <button data-value="Noida">Noida</button>
        <button data-value="Ahmedabad">Ahmedabad</button>
        <button data-value="Chennai">Chennai</button>
        <button data-value="Kolkata">Kolkata</button>
        <button data-value="Lucknow">Lucknow</button>
        <button data-value="Jaipur">Jaipur</button>
      </div>
    </div>

    <!-- STEP 3: Select Manufacturing Year -->
    <div class="step-section" id="step3">
      <h2>Step 3: Select the car manufacturing year</h2>
      <div class="options-grid" id="yearOptions">
        <button data-value="2025">2025</button>
        <button data-value="2024">2024</button>
        <button data-value="2023">2023</button>
        <button data-value="2022">2022</button>
        <button data-value="2021">2021</button>
        <button data-value="2020">2020</button>
        <button data-value="2019">2019</button>
        <button data-value="2018">2018</button>
        <button data-value="2017">2017</button>
        <button data-value="2016">2016</button>
        <button data-value="2015">2015</button>
        <button data-value="2014">2014</button>
        <button data-value="2013">2013</button>
        <button data-value="2012">2012</button>
        <button data-value="2011">2011</button>
      </div>
    </div>

    <!-- STEP 4: Select the Model -->
    <div class="step-section" id="step4">
      <h2>Step 4: Select the model of your car</h2>
      <div class="options-grid" id="modelOptions">
        <!-- Example Hyundai Models -->
        <button data-value="Grand i10">Grand i10</button>
        <button data-value="Elite i20">Elite i20</button>
        <button data-value="Creta">Creta</button>
        <button data-value="Verna">Verna</button>
        <!-- Other models -->
        <button data-value="Elantra">Elantra</button>
        <button data-value="Eon">Eon</button>
        <button data-value="Fluidic Verna 4S">Fluidic Verna 4S</button>
        <button data-value="i20 Active">i20 Active</button>
        <button data-value="New Santro 1.1">New Santro 1.1</button>
        <button data-value="Tucson">Tucson</button>
        <button data-value="Xcent">Xcent</button>
      </div>
    </div>

    <!-- STEP 5: Select the Variant (Fuel type + Transmission) -->
    <div class="step-section" id="step5">
      <h2>Step 5: Select the variant of your car</h2>
      <h3>Select Fuel Type</h3>
      <div class="options-grid" id="fuelOptions">
        <button data-value="Petrol">Petrol</button>
        <button data-value="Diesel">Diesel</button>
        <button data-value="CNG">CNG</button>
      </div>

      <h3 style="margin-top: 20px;">Select Transmission</h3>
      <div class="options-grid" id="transmissionOptions">
        <button data-value="Manual">Manual</button>
        <button data-value="Automatic">Automatic</button>
      </div>
    </div>

    <!-- STEP 6: Ownership History -->
    <div class="step-section" id="step6">
      <h2>Step 6: Select the ownership history of your car</h2>
      <div class="options-grid" id="ownerOptions">
        <button data-value="1st owner">1st owner</button>
        <button data-value="2nd owner">2nd owner</button>
        <button data-value="3rd owner">3rd owner</button>
        <button data-value="4th owner">4th owner</button>
        <button data-value="Beyond 4th owner">Beyond 4th owner</button>
      </div>
    </div>

    <!-- STEP 7: Kilometers Driven -->
    <div class="step-section" id="step7">
      <h2>Step 7: Select the kilometers driven by your car</h2>
      <div class="options-grid" id="kmOptions">
        <button data-value="0 - 10,000 Km">0 - 10,000 Km</button>
        <button data-value="10,000 - 20,000 Km">10,000 - 20,000 Km</button>
        <button data-value="20,000 - 30,000 Km">20,000 - 30,000 Km</button>
        <button data-value="30,000 - 40,000 Km">30,000 - 40,000 Km</button>
        <button data-value="40,000 - 50,000 Km">40,000 - 50,000 Km</button>
        <button data-value="50,000 - 60,000 Km">50,000 - 60,000 Km</button>
        <button data-value="60,000 - 70,000 Km">60,000 - 70,000 Km</button>
        <button data-value="70,000 - 80,000 Km">70,000 - 80,000 Km</button>
        <button data-value="80,000 - 90,000 Km">80,000 - 90,000 Km</button>
        <button data-value="90,000 - 100,000 Km">90,000 - 100,000 Km</button>
        <button data-value="Above 100,000 Km">Above 100,000 Km</button>
      </div>
    </div>

    <!-- STEP 8: Additional Details -->
    <div class="step-section" id="step8">
      <h2>Step 8: Any additional details about your car?</h2>
      <p style="margin-bottom: 10px;">
        (e.g. accident history, modifications, color, insurance validity, etc.)
      </p>
      <textarea id="additionalDetails" rows="4" placeholder="Type here..."></textarea>
    </div>

    <!-- STEP 9: Enter Mobile Number -->
    <div class="step-section" id="step9">
      <h2>Step 9: Enter your mobile number to see your car valuation</h2>
      <div class="mobile-input">
        <input type="text" id="mobileNumber" placeholder="Enter your mobile number" />
        <label class="checkbox-label">
          <input type="checkbox" id="whatsappCheckbox" checked />
          Send updates on WhatsApp
        </label>
      </div>
      <p style="margin-top: 10px;">
        Don't worry we will not spam you. :)
      </p>
    </div>

    <!-- Submit button -->
    <div class="submit-container">
      <button onclick="submitForm()">Get Valuation</button>
    </div>
  </div>

  <p class="footer-note">
    By logging in, I agree to <a href="#">terms</a> and <a href="#">privacy policy</a>
  </p>

  <script>
    // Simple highlight logic for selection grids
    const allOptionButtons = document.querySelectorAll('.options-grid button, .options-grid div');
    allOptionButtons.forEach(btn => {
      btn.addEventListener('click', () => {
        // Remove 'selected' from siblings in the same grid
        const parent = btn.parentNode;
        parent.querySelectorAll('button, div').forEach(sibling => sibling.classList.remove('selected'));
        // Mark current as selected
        btn.classList.add('selected');
      });
    });

    function submitForm() {
      const mobile = document.getElementById('mobileNumber').value;
      alert('We will send your car valuation details to: ' + mobile);
      // Add your OTP / form submission logic here
    }
  </script>
</body>
</html>


