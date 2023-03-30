<?php
    $OTPInput = $actualOTP = "";
    session_start();

    // Create database connection.
    $config = parse_ini_file('../../private/db-config.ini');
    $conn = new mysqli($config['servername'], $config['username'],
            $config['password'], $config['dbname']);

    // Check connection
    if ($conn->connect_error) {
        echo "Connection failed";
    } else {
        // Prepare the statement:
        $stmt = $conn->prepare("SELECT otp_number "
                             . "FROM playpulse.email_otp "
                             . "WHERE email = ? "
                             . "ORDER BY date_created DESC "
                             . "LIMIT 1;");

        // Bind & execute the query statement:
        $stmt->bind_param("s", $_SESSION["temp_email"]);
        if (!$stmt->execute()) {
            $errorMsg = "Execute failed: (" . $stmt->errno . ") " . $stmt->error;
            $success = false;
        } else {
            $result = $stmt->get_result();
            if ($result->num_rows > 0) {
                $row = $result->fetch_assoc();
                $actualOTP = $row["otp_number"];
            }
        }
        $stmt->close();
    }
    $conn->close();
    
    for($i = 1; $i <= 6; $i++){
        $curr_digit = sanitize_input($_POST["digit".$i]);
        $OTPInput .= $curr_digit;
    }
    
    if($OTPInput == $actualOTP){
        saveMemberToDB();
        header("Location: ./confirm_register.php");
    } else {
        $_SESSION["otp_redirected"] = true;
        header("Location: ./otp.php?error=1");
    }
    
    function sanitize_input($data) {
        $data = trim($data);
        $data = stripslashes($data);
        $data = htmlspecialchars($data);
        return $data;
    }
    
    function saveMemberToDB() {
        $user_type = "member";

        // Create database connection.
        $config = parse_ini_file('../../private/db-config.ini');
        $conn = new mysqli($config['servername'], $config['username'],
                $config['password'], $config['dbname']);

        // Check connection
        if ($conn->connect_error) {
            $errorMsg = "Connection failed: " . $conn->connect_error;
            $success = false;
        } else {
            // Prepare the statement:
            $stmt = $conn->prepare("INSERT INTO playpulse.playpulse_members (fname, lname, email, contact_no, profile_pic, password, user_type) VALUES (?, ?, ?, ?, ?, ?, ?)");

            // Bind & execute the query statement:
            $stmt->bind_param("sssssss", $_SESSION["temp_fname"], $_SESSION["temp_lname"], $_SESSION["temp_email"], $_SESSION["temp_contact"], $_SESSION["temp_profile"], $_SESSION["temp_pwd"], $user_type);
            if (!$stmt->execute()) {
                $errorMsg = "Execute failed: (" . $stmt->errno . ") " . $stmt->error;
                $success = false;
            }
            $stmt->close();
        }
        $conn->close();
    }
?>

