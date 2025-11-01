<?php
// Set the default timezone to Asia/Kolkata
date_default_timezone_set('Asia/Kolkata');

// Database credentials
$servername = "localhost";
$username = "root";
$password = ""; // Your database password, if any
$dbname = "bbsdb"; // Your database name

// Create database connection
$con = mysqli_connect($servername, $username, $password, $dbname);

// Check if the connection was successful
if (mysqli_connect_errno()) {
    echo "Failed to connect to MySQL: " . mysqli_connect_error();
    // You might want to log this error instead of echoing it in a production environment
    // error_log("Database connection failed: " . mysqli_connect_error(), 0);
    // You could also redirect to an error page: header('Location: error.php'); exit();
} else {
    // Optionally, you can display a success message during development
    // echo "Successfully connected to the database.";
}

?>