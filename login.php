<?php
require_once("db.php"); // Include the database connection

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve user input from the form
    $email = $_POST["email"];
    $pass = $_POST["pass"];

    // SQL query to check user credentials
    $sql = "SELECT * FROM users WHERE email = '$email' AND pass = '$pass'";
    $result = $conn->query($sql);

    if (!$result) {
        // Display error message if the query fails
        $response = array("status" => "error", "message" => $conn->error);
        echo json_encode($response);
    } else {
        // Check the number of rows in the result set
        if ($result->num_rows > 0) {
            // Return success message
            $response = array("status" => "success", "message" => "Login successful!");
            echo json_encode($response);
        } else {
            // Return error message
            $response = array("status" => "error", "message" => "Invalid username or password");
            echo json_encode($response);
        }
    }
}

$conn->close();
?>
