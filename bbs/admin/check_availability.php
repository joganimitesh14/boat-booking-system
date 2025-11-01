<?php
require_once("includes/config.php");

// Check if the username is posted and not empty.
if (!empty($_POST["username"])) {
    $uname = $_POST["username"];

    // ✅ FIX: Use a prepared statement to prevent SQL injection. This is a critical security fix.
    
    // Prepare the SQL query with a placeholder (?)
    $stmt = $con->prepare("SELECT AdminuserName FROM tbladmin WHERE AdminuserName = ?");
    
    // Bind the username variable to the placeholder. 's' means the variable is a string.
    $stmt->bind_param("s", $uname);
    
    // Execute the prepared statement.
    $stmt->execute();
    
    // Store the result so we can check the number of rows.
    $stmt->store_result();
    
    // Get the number of rows found.
    $row_count = $stmt->num_rows;
    
    // Close the statement to free up resources.
    $stmt->close();

    // Check if any rows were found.
    if ($row_count > 0) {
        // If rows > 0, the username already exists.
        echo "<span style='color:red;'> Username already exists. Try with another username</span>";
        echo "<script>$('#submit').prop('disabled',true);</script>";
    } else {
        // If rows == 0, the username is available.
        echo "<span style='color:green;'> Username available for Registration.</span>";
        echo "<script>$('#submit').prop('disabled',false);</script>";
    }
}
?>