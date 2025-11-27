<?php
include "dbconnect.php";
session_start();


if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = $_POST['email'];       
    $password = $_POST['password']; 

    $sql = "SELECT id, name, password_hash FROM users WHERE email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if($stmt->num_rows == 1){
        $stmt->bind_result($id, $name, $stored_hash);
        $stmt->fetch();

        if(password_verify($password, $stored_hash)){
            $_SESSION["userid"] = $id;
            $_SESSION["username"] = $name;

       echo "<script>alert('Login Successful!'); window.location='homePage.php';</script>";
            exit;
       
        } else {
            $error = "Incorrect password!";
        }
    } else {
        $error = "Email not found!";
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Form</title>
    <link rel="stylesheet" href="css/login.css">
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
</head>
<body>
    <div class="container">
        <form action="login.php" method="POST" autocomplete="off">
            <h1>Login</h1>
            <div class="inputBox">
              <input type="email" name="email" placeholder="Email address" required />
            </div>
            <div class="inputBox">
                <input type="password" name="password" placeholder="Password" required />
            </div>
            <button type="submit" class="button">Login</button>
            <div class="login">
                <p>Don't have an account? <a href="./signUp.php" id="signup">SignUp</a></p><br>
                <p>Login as admin <a href="./admin_login.php" id="admin">Admin Login</a></p>
         </div>
        </form>
    </div>
    <?php

if(isset($_SESSION['logout_msg'])){
    echo "<script>alert('" . $_SESSION['logout_msg'] . "')</script>";
    unset($_SESSION['logout_msg']);
}
?>
</body>
</html>
