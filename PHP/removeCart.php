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
        // Prepare the statement:
        $stmt = $conn->prepare("DELETE FROM playpulse.cart_item WHERE cart_item_id=?");

        // Bind & execute the query statement:
        $stmt->bind_param("s", $cart_id);
        if (!$stmt->execute()) {
            $errorMsg = "Execute failed: (" . $stmt->errno . ") " . $stmt->error;
            $success = false;
        }
        $stmt->close();
    }
    $conn->close();
    
    if($success){
        header("Location: ./cart.php?success=1");
        exit;
    } else {
        echo $errorMsg;
        echo $_SESSION['user_id'];
    }
?>

