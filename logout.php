<?php
session_start();
session_unset();
session_destroy();

session_start();
$_SESSION['logout_msg'] = "Successfully Logged Out!";
header("Location: login.php");
exit();
