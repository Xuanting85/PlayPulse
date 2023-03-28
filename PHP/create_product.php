<?php

// Initialize variables
$pname = $pdeveloper = $price = $video_url = $pdescription = $psummary = $pimage = $creation_dt = $errorMsg = "";
$success = true;
$allowed_extensions = array("jpg", "jpeg", "png");

// Validate name
if (empty($_POST["pname"])) {
    $errorMsg .= "Product name is required.<br>";
    $success = false;
} else {
    $pname = sanitize_input($_POST["pname"]);
}

// Validate developer
if (empty($_POST["pdeveloper"])) {
    $errorMsg .= "Product developer is required.<br>";
    $success = false;
} else {
    $pdeveloper = sanitize_input($_POST["pdeveloper"]);
}

// Validate price
if (empty($_POST["price"])) {
    $errorMsg .= "Product price is required.<br>";
    $success = false;
} else {
    $price = sanitize_input($_POST["price"]);
}

// Validate video URL
if (empty($_POST["video_url"])) {
    $errorMsg .= "Video URL is required.<br>";
    $success = false;
} else {
    $video_url = sanitize_input($_POST["video_url"]);
}

// Validate description
if (empty($_POST["pdescription"])) {
    $errorMsg .= "Product description is required.<br>";
    $success = false;
} else {
    $pdescription = sanitize_input($_POST["pdescription"]);
}

// Validate summary
if (empty($_POST["psummary"])) {
    $errorMsg .= "Product summary is required.<br>";
    $success = false;
} else {
    $psummary = sanitize_input($_POST["psummary"]);
}

// Validate creation date
if (empty($_POST["creation_dt"])) {
    $errorMsg .= "Product date is required.<br>";
    $success = false;
} else {
    $creation_dt = sanitize_input($_POST["creation_dt"]);
    // Convert date string to DateTime object
    $date = new DateTime($creation_dt);
    // Format date to match database datetime format
    $creation_dt = $date->format('Y-m-d H:i:s');
}

$error = $_FILES["pimage"]["error"];
$filetype = $_FILES["pimage"]["type"];
$filename = $_FILES["pimage"]["name"];
$tmp_name = $_FILES["pimage"]["tmp_name"];
$filesize = $_FILES["pimage"]["size"];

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

// Save product data into database
saveProductToDB();
if ($success) {
    header("Location: ./admin.php");
    exit;
} else {
    echo "<h1>Error adding product</h1>";
    echo "<p>" . $errorMsg . "</p>";
}

// Helper function to sanitize input
function sanitize_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

// Helper function to write product data to DB
function saveProductToDB() {
    global $pname, $pdeveloper, $price, $video_url, $pdescription, $psummary, $upload_path, $creation_dt, $errorMsg, $success;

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
        $stmt = $conn->prepare("INSERT INTO playpulse.products(name, developer, price, video_url, description, summary, image, creation_dt) "
                . "VALUES(?, ?, ?, ?, ?, ?, ?, ?)");

        // Bind & execute the query statement
        $stmt->bind_param("ssssssss", $pname, $pdeveloper, $price, $video_url, $pdescription, $psummary, $upload_path, $creation_dt);
        if (!$stmt->execute()) {
            $errorMsg = "Execute failed: (" . $stmt->errno . ") " . $stmt->error;
            $success = false;
        }
        $stmt->close();

        // Set a session variable to display the alert message on products table page
        session_start();
        $_SESSION['success_msg'] = "Product $pname successfully added";

        // redirect back to the products table page
        header("Location: admin.php");
        exit();
    }
}

$conn->close();
?>
