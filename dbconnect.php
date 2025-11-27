<?php
$db_server = "localhost:3306"; // Database server
$db_user   = "root";           // Database username
$db_pass   = "";               // Database password
$db_name   = "carMgmt";       // Database name
$conn      = null;            // Initialize connection variable

try {
    // Establish database connection
    $conn = mysqli_connect($db_server, $db_user, $db_pass, $db_name);

    if (!$conn) {
        throw new Exception("Could not connect!"); // Throw an exception if connection fails
    } else {
        // Connection successful
        // Log the success message instead of echoing it to the output
        error_log("Connected successfully to the database.");
    }
} catch (Exception $e) {
    // Catch and display connection error
    echo "Error: " . $e->getMessage();
}

// Don't redirect to login page
?>
