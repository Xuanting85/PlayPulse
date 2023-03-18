<?php
    session_start();

    $fname = $lname = $email = $contact = $errorMsg = "";
    $success = true;

    // First name
    if (!empty($_POST["fname"])) {
        $fname = sanitize_input($_POST["fname"]);
    }

    // Validate last name
    if (empty($_POST["lname"])) {
        $errorMsg .= "Last name is required.<br>";
        $success = false;
    } else {
        $lname = sanitize_input($_POST["lname"]);
    }

    //Validate email
    if (empty($_POST["email"])) {
        $errorMsg .= "Email is required.<br>";
        $success = false;
    } else {
        $email = sanitize_input($_POST["email"]);
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errorMsg .= "Invalid email format.<br>";
            $success = false;
        }
    }

    // Validate contact
    if (empty($_POST["contact"])) {
        $errorMsg .= "Contact is required.<br>";
        $success = false;
    } else {
        $contact = $_POST["contact"];
    }

    // Create database connection.
    $config = parse_ini_file('../../private/db-config.ini');
    $conn = new mysqli($config['servername'], $config['username'],
            $config['password'], $config['dbname']);

    // Check connection
    if ($conn->connect_error) {
        echo "Connection failed";
    } else {
        // Prepare the statement:
        $stmt = $conn->prepare("UPDATE playpulse.playpulse_members SET fname=?, lname=?, email=?, contact_no=? WHERE member_id=?;");
        
        // Bind & execute the query statement:
        $stmt->bind_param("sssss", $fname, $lname, $email, $contact, $_SESSION['user_id']);
        $stmt->execute();
        
        $stmt->close();
    }
    $conn->close();
    
    header("Location: ./profile.php");
    exit;

    function sanitize_input($data) {
        $data = trim($data);
        $data = stripslashes($data);
        $data = htmlspecialchars($data);
        return $data;
    }
?>