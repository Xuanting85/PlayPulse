<?php

// Initialize variables
$name = $dev = $price = $vid = $desc = $summ = $img = $creation_dt = $errorMsg = "";
$success = true;

// Validate name
if (empty($_POST["updateName"])) {
    $errorMsg .= "Product name is required.<br>";
    $success = false;
} else {
    $name = sanitize_input($_POST["updateName"]);
}

// Validate developer
if (empty($_POST["updateDev"])) {
    $errorMsg .= "Product developer is required.<br>";
    $success = false;
} else {
    $dev = sanitize_input($_POST["updateDev"]);
}

// Validate price
if (empty($_POST["updatePrice"])) {
    $errorMsg .= "Product price is required.<br>";
    $success = false;
} else {
    $price = sanitize_input($_POST["updatePrice"]);
}

// Validate video url
if (empty($_POST["updateVid"])) {
    $errorMsg .= "Video URL is required.<br>";
    $success = false;
} else {
    $vid = sanitize_input($_POST["updateVid"]);
}

// Validate description
if (empty($_POST["updateDesc"])) {
    $errorMsg .= "Product description is required.<br>";
    $success = false;
} else {
    $desc = sanitize_input($_POST["updateDesc"]);
}

// Validate summary
if (empty($_POST["updateSumm"])) {
    $errorMsg .= "Product summary is required.<br>";
    $success = false;
} else {
    $summ = sanitize_input($_POST["updateSumm"]);
}

// Validate creation date
if (empty($_POST["updateDt"])) {
    $errorMsg .= "Product date is required.<br>";
    $success = false;
} else {
    $creation_dt = sanitize_input($_POST["updateDt"]);
    // Convert date string to DateTime object
    $date = new DateTime($creation_dt);
    // Format date to match database datetime format
    $creation_dt = $date->format('Y-m-d H:i:s');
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

// Create database connection
$config = parse_ini_file('../../private/db-config.ini');
$conn = new mysqli($config['servername'], $config['username'],
        $config['password'], $config['dbname']);

// Check connection
if ($conn->connect_error) {
    $errorMsg = "Connection failed: " . $conn->connect_error;
    $success = false;
} else {
    if (isset($_POST['updateData'])) {
        // get form data
        $id = $_POST['updateId'];
        $name = $_POST['updateName'];
        $dev = $_POST['updateDev'];
        $price = $_POST['updatePrice'];
        $vid = $_POST['updateVid'];
        $desc = $_POST['updateDesc'];
        $summ = $_POST['updateSumm'];
        $img = $upload_path;
        $creation_dt = $_POST['updateDt'];

        // Prepare the statement
        $stmt = $conn->prepare("UPDATE playpulse.products SET name=?, developer=?, price=?, video_url=?, description=?, summary=?, "
                . "image=?, creation_dt=? WHERE product_id=?");

        // Bind & execute the query statement
        $stmt->bind_param("ssdsssssi", $name, $dev, $price, $vid, $desc, $summ, $img, $creation_dt, $id);
        $stmt->execute();
        $stmt->close();

        // Set a session variable to display the alert message on products table page
        session_start();
        $_SESSION['success_msg'] = "Product $name successfully updated";

        // redirect back to the products table page
        header("Location: admin.php");
        exit();
    }
}
$conn->close();

// Helper function to sanitize input
function sanitize_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

?>