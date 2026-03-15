<?php
require_once("db.php"); // Include the database connection

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve user input from the form
    $username = $_POST["username"];
    $email = $_POST["email"];
    $pass = $_POST["pass"];
    $confirmpassword = $_POST["confirmpassword"];

    // SQL query to insert user data into the database
    $sql = "INSERT INTO users (username, email, pass, confirmpassword) VALUES ('$username', '$email', '$pass', '$confirmpassword')";

    if ($conn->query($sql) === TRUE) {
        // Redirect to login page after successful registration
        header("Location: homepage.html");
        exit();
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
        $checkEmailQuery = "SELECT * FROM register WHERE Email='$email'";
        $result = $conn->query($checkEmailQuery);
        if ($result->num_rows > 0) {
            echo '<script>alert("Email is already registered. Please use a different email.");</script>';
            exit();
            
        }
    }
}

$conn->close();
?>