<?php

// Initialize variables
$errorMsg = "";
$success = true;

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
        $_SESSION['success_msg'] = "Product ID: $id updated successfully.";

        // redirect back to the products table page
        header("Location: admin.php");
        exit();
    }
}