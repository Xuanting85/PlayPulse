<?php

session_start();

// Initialize variables
$updateName = $updateDev = $updatePrice = $updateVid = $updateDesc = $updateSumm = $updateImg = $updateDt = $errorMsg = "";
$success = true;

// Validate name
if (empty($_POST["updateName"])) {
    $errorMsg .= "Product name is required.<br>";
    $success = false;
} else {
    $updateName = sanitize_input($_POST["updateName"]);
}

// Validate developer
if (empty($_POST["updateDev"])) {
    $errorMsg .= "Product developer is required.<br>";
    $success = false;
} else {
    $updateDev = sanitize_input($_POST["updateDev"]);
}

// Validate price
if (empty($_POST["updatePrice"])) {
    $errorMsg .= "Product price is required.<br>";
    $success = false;
} else {
    $updatePrice = sanitize_input($_POST["updatePrice"]);
}

// Validate video URL
if (empty($_POST["updateVid"])) {
    $errorMsg .= "Video URL is required.<br>";
    $success = false;
} else {
    $updateVid = sanitize_input($_POST["updateVid"]);
}

// Validate description
if (empty($_POST["updateDesc"])) {
    $errorMsg .= "Product description is required.<br>";
    $success = false;
} else {
    $updateDesc = sanitize_input($_POST["updateDesc"]);
}

// Validate summary
if (empty($_POST["updateSumm"])) {
    $errorMsg .= "Product summary is required.<br>";
    $success = false;
} else {
    $updateSumm = sanitize_input($_POST["updateSumm"]);
}

// Validate creation date
if (empty($_POST["updateDt"])) {
    $errorMsg .= "Product date is required.<br>";
    $success = false;
} else {
    $updateDt = sanitize_input($_POST["updateDt"]);
    // Convert date string to DateTime object
    $date = new DateTime($updateDt);
    // Format date to match database datetime format
    $updateDt = $date->format('Y-m-d H:i:s');
}

$allowed_extensions = array("jpg", "jpeg", "png");
$error = $_FILES["updateImg"]["error"];
$filetype = $_FILES["updateImg"]["type"];
$filename = $_FILES["updateImg"]["name"];
$tmp_name = $_FILES["updateImg"]["tmp_name"];
$filesize = $_FILES["updateImg"]["size"];

if ($error !== 4) {
    if ($error === 0) {
        if ($filesize < 1000000) {
            $extension = pathinfo($filename, PATHINFO_EXTENSION);
            if (in_array(strtolower($extension), $allowed_extensions)) {
                $new_img_name = uniqid("IMG-", true) . "." . $extension;
                $upload_path = 'images/pd-images/' . $new_img_name;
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

// Save updated product data into database
saveUpdatedProductToDB();
if ($success) {
    header("Location: ./admin.php");
    exit;
} else {
    echo "<h1>Error updating product</h1>";
    echo "<p>" . $errorMsg . "</p>";
}

// Helper function to sanitize input
function sanitize_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

function saveUpdatedProductToDB() {
    global $updateName, $updateDev, $updatePrice, $updateVid, $updateDesc, $updateSumm, $uploadPath, $updateDt, $errorMsg, $success;

    // Create database connection
    $config = parse_ini_file('../../private/db-config.ini');
    $conn = new mysqli($config['servername'], $config['username'],
            $config['password'], $config['dbname']);

    // Check connection
    if ($conn->connect_error) {
        $errorMsg = "Connection failed: " . $conn->connect_error;
        $success = false;
    } else {
        // Prepare the statement:
        $stmt = $conn->prepare("UPDATE playpulse.products SET name=?, developer=?, price=?, video_url=?, description=?, summary=?, image=?, creation_dt=? WHERE product_id=?;");

        // Bind & execute the query statement
        $stmt->bind_param("ssssssss", $updateName, $updateDev, $updatePrice, $updateVid, $updateDesc, $updateSumm, $uploadPath, $updateDt);
        $stmt->execute();

        $stmt->close();
    }
    $conn->close();
}

?>
