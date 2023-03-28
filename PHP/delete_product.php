<?php

if (isset($_POST['deleteData'])) {
    // Retrieve the product ID to be deleted
    $delId = $_POST['deleteId'];

    // Create database connection
    $config = parse_ini_file('../../private/db-config.ini');
    $conn = new mysqli($config['servername'], $config['username'],
            $config['password'], $config['dbname']);

    // Check connection
    if ($conn->connect_error) {
        $errorMsg = "Connection failed: " . $conn->connect_error;
        $success = false;
    } else {
        // Prepare the statement
        $stmt = $conn->prepare("DELETE FROM playpulse.products WHERE product_id=?");
        // Bind & execute the query statement
        $stmt->bind_param("s", $delId);
        if (!$stmt->execute()) {
            $errorMsg = "Execute failed: (" . $stmt->errno . ") " . $stmt->error;
            $success = false;
        }
        $stmt->close();

        // Set a session variable to display the alert message on products table page
        session_start();
        $_SESSION['success_msg'] = "Product ID $delId successfully deleted";

        // redirect back to the products table page
        header("Location: admin.php");
        exit();
    }
}
$conn->close();
?> 