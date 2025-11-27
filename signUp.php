<?php 
// Include your connection file
include "dbconnect.php";  // <-- Change name if needed

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name    = $_POST['name'];
    $email   = $_POST['email'];
    $country = $_POST['country'];
    $phone   = $_POST['phone'];
    $password = $_POST['password'];

    // Hash password
    $hashedPassword = password_hash($password, PASSWORD_BCRYPT);

    // Insert into DB
    $sql = "INSERT INTO users (name, email, country, phone, password_hash) VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssss", $name, $email, $country, $phone, $hashedPassword);

    if ($stmt->execute()) {
        echo "<script>alert('Signup Successful!'); window.location='login.php';</script>";
    } else {
        echo "Error: " . $stmt->error;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up</title>
    <link rel="stylesheet" href="./css/signUp.css">
</head>
<body class="signup">
    <div class="wrapper">
        <form action="signUp.php" method="POST" autocomplete="off">
            <h1>Create your account</h1>
            <div class="inputBox2">
                <input type="text" name="name" placeholder="Username" required minlength="3" maxlength="30"/>
            </div>
            <div class="inputBox2">
                <input type="email" name="email" placeholder="Email address" required />
            </div>
            <div class="inputBox2">
                <input type="text" name="country" placeholder="Country" required />
            </div>
            <div class="inputBox2">
                <input type="text" name="phone" placeholder="Phone" required pattern="[0-9]{10}" />
            </div>
            <div class="inputBox2">
           <input type="password" name="password" placeholder="Password" required 
           pattern="^(?=.*[A-Z])(?=.*[a-z])(?=.*\d).{8,}$" 
           title="Password must be at least 8 characters long, include one uppercase letter, one lowercase letter, and one number." />
           </div>
            <button type="submit" class="sign_button">Sign Up</button>
            <div class="login">
                <p>Already have an account? <a href="./login.php" id="log">Login</a></p>
            </div>
        </form>
    </div>
</body>
</html>
