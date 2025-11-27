<?php
include 'dbconnect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['Username'] ?? '');
    $description = trim($_POST['Description'] ?? '');

    if ($name && $description) {
        // Prepare the SQL statement
        $sql = "INSERT INTO feedbacks (Username, Description) VALUES (?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ss", $name, $description);

        if ($stmt->execute()) {
            
            echo "<script>alert('Submitted Successfully!');</script>";
            header("Location: homePage.php");
        } else {
            echo "Error: " . $stmt->error;
        }

        $stmt->close();
    } else {
        echo "All fields are required!";
    }
}
$conn->close();
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Feedback Form</title>
    <link rel="stylesheet" href="./css/feedback.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
</head>
<body>
    <div class="container">
        <div class="star-widget">
            <input type="radio" name="rate" id="rate-5">
            <label for="rate-5" class="fa-solid fa-star"></label>
            <input type="radio" name="rate" id="rate-4">
            <label for="rate-4" class="fa-solid fa-star"></label>
            <input type="radio" name="rate" id="rate-3">
            <label for="rate-3" class="fa-solid fa-star"></label>
            <input type="radio" name="rate" id="rate-2">
            <label for="rate-2" class="fa-solid fa-star"></label>
            <input type="radio" name="rate" id="rate-1">
            <label for="rate-1" class="fa-solid fa-star"></label>
        </div>
        <form action="feedback.php" method="POST">
            <div class="inputBox">
                <input type="text" placeholder="Username" name="Username" required />
            </div>
            <div class="inputBox">
                <input type="text" placeholder="Describe your experience..." name="Description" required />
            </div>
            <button type="submit" class="button">Submit</button>
        </form>
    </div>
</body>
</html>
