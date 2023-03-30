<?php
    session_start();

    $fname = $lname = $email = $contact = $errorMsg = "";
    $country = $state = $city = $unit = $postal = $building = $street = "";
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
    
    $allowed_extensions = array("jpg", "jpeg", "png");
    $error = $_FILES["update_pic"]["error"];
    $filetype = $_FILES["update_pic"]["type"];
    $filename = $_FILES["update_pic"]["name"];
    $tmp_name = $_FILES["update_pic"]["tmp_name"];
    $filesize = $_FILES["update_pic"]["size"];

    if($filesize !== 0){
        unlink($_POST["originalPic"]);
        if($error !== 4){
            if($error === 0){
                if($filesize < 1000000){
                    $extension = pathinfo($filename, PATHINFO_EXTENSION);
                    if(in_array(strtolower($extension), $allowed_extensions)){
                        $new_img_name = uniqid("IMG-", true).".".$extension;
                        $upload_path = 'images/user_profiles/'.$new_img_name;
                        move_uploaded_file($tmp_name, $upload_path);
                    } else {
                        $errorMsg .= "Please upload a valid file format (jpg, jpeg, png)<br>";
                        $success = false;
                    }
                } else {
                    $errorMsg .= "File size must be less than 1MB.<br>";
                    $success = false;
                }
            } else {
                $errorMsg .= "An error occurred while uploading the file.<br>";
                $success = false;
            }
        }
    } else if($filesize === 0 && $_POST["isRemove"] !== "True") {
        $upload_path = $_POST["originalPic"];
    } else {
        $upload_path = "images/blank_profile.png";
    }
    
    if (empty($_POST["country"])) {
        $errorMsg .= "Country is required.<br>";
        $success = false;
    } else {
        $country = sanitize_input($_POST["country"]);
    }
    
    if (empty($_POST["state"])) {
        $errorMsg .= "State is required.<br>";
        $success = false;
    } else {
        $state = sanitize_input($_POST["state"]);
    }
    
    if (empty($_POST["city"])) {
        $errorMsg .= "City is required.<br>";
        $success = false;
    } else {
        $city = sanitize_input($_POST["city"]);
    }
    
    if (empty($_POST["street"])) {
        $errorMsg .= "Street is required.<br>";
        $success = false;
    } else {
        $street = sanitize_input($_POST["street"]);
    }
    
    if (empty($_POST["building"])) {
        $errorMsg .= "Building is required.<br>";
        $success = false;
    } else {
        $building = sanitize_input($_POST["building"]);
    }
    
    if (empty($_POST["unit"])) {
        $errorMsg .= "Unit is required.<br>";
        $success = false;
    } else {
        $unit = sanitize_input($_POST["unit"]);
    }
    
    if (empty($_POST["zipcode"])) {
        $errorMsg .= "Zipcode is required.<br>";
        $success = false;
    } else {
        $postal = sanitize_input($_POST["zipcode"]);
    }
    
    if (empty($_POST["country"])) {
        $errorMsg .= "Country is required.<br>";
        $success = false;
    } else {
        $country = sanitize_input($_POST["country"]);
    }

    if(success){
        // Create database connection.
        $config = parse_ini_file('../../private/db-config.ini');
        $conn = new mysqli($config['servername'], $config['username'],
                $config['password'], $config['dbname']);
        
        // Check connection
        if ($conn->connect_error) {
            echo "Connection failed";
        } else {
            // Prepare the statement:
            $stmt = $conn->prepare("UPDATE playpulse.playpulse_members SET fname=?, lname=?, email=?, contact_no=?, profile_pic=? WHERE member_id=?;");

            // Bind & execute the query statement:
            $stmt->bind_param("ssssss", $fname, $lname, $email, $contact, $upload_path, $_SESSION['user_id']);
            $stmt->execute();
            if($country != ""){
                $stmt = $conn->prepare("INSERT INTO playpulse.address(country, state, city, postal_code, unit_no, street_name, building_name, member_id) "
                    . "VALUES (?, ?, ?, ?, ?, ?, ?, ?) "
                    . "ON DUPLICATE KEY UPDATE country=?, state=?, city=?, postal_code=?, unit_no=?, street_name=?, building_name=?, member_id=? ;");

                // Bind & execute the query statement:
                $stmt->bind_param("ssssssssssssssss", $country, $state, $city, $postal, $unit, $street, $building, $_SESSION['user_id'], $country, $state, $city, $postal, $unit, $street, $building, $_SESSION['user_id']);
                $stmt->execute();
            }

            

            $stmt->close();
        }
        $conn->close();
    }
    
    $_SESSION['user'] = $fname." ".$lname;
    header("Location: ./profile.php");
    exit;

    function sanitize_input($data) {
        $data = trim($data);
        $data = stripslashes($data);
        $data = htmlspecialchars($data);
        return $data;
    }
?>