<?php
session_start();

    $url = "http://".$_SERVER['HTTP_HOST'].$_SERVER['REQUEST_URI'];
    $url_components = parse_url($url);
    parse_str($url_components['query'], $params);
    $cart_id = $params["cartId"];
    
    $success = true;
    
    // Create database connection.
    $config = parse_ini_file('../../private/db-config.ini');
    $conn = new mysqli($config['servername'], $config['username'],
            $config['password'], $config['dbname']);

    // Check connection
    if ($conn->connect_error) {
        echo "Connection failed";
    } else {
        
        // Delete from reviews
        $stmt = $conn->prepare("DELETE FROM playpulse.reviews WHERE member_id=?");
        $stmt->bind_param("s", $_SESSION['user_id']);
        if (!$stmt->execute()) {
            $errorMsg = "Execute failed: (" . $stmt->errno . ") " . $stmt->error;
            $success = false;
        }
        
        // Delete from orders
        $stmt = $conn->prepare("DELETE FROM playpulse.order WHERE member_id=?");
        $stmt->bind_param("s", $_SESSION['user_id']);
        if (!$stmt->execute()) {
            $errorMsg = "Execute failed: (" . $stmt->errno . ") " . $stmt->error;
            $success = false;
        }
        
        // Delete from cart
        $stmt = $conn->prepare("DELETE FROM playpulse.cart_item WHERE member_id=?");
        $stmt->bind_param("s", $_SESSION['user_id']);
        if (!$stmt->execute()) {
            $errorMsg = "Execute failed: (" . $stmt->errno . ") " . $stmt->error;
            $success = false;
        }
        
        // Delete from playpulse_members
        $stmt = $conn->prepare("DELETE FROM playpulse.playpulse_members WHERE member_id=?");
        $stmt->bind_param("s", $_SESSION['user_id']);
        if (!$stmt->execute()) {
            $errorMsg = "Execute failed: (" . $stmt->errno . ") " . $stmt->error;
            $success = false;
        }
        
        
        $stmt->close();
    }
    $conn->close();
    
    if($success){
        session_start();
        session_unset();
        session_destroy();
        header("Location: ./index.php");
        exit;
    } else {
        echo $errorMsg;
    }
?>

