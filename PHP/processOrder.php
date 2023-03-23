<?php
    session_start();

    $url = "http://".$_SERVER['HTTP_HOST'].$_SERVER['REQUEST_URI'];
    $url_components = parse_url($url);
    parse_str($url_components['query'], $params);
    $product_id = $params["productId"];
    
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
        $stmt = $conn->prepare("INSERT INTO playpulse.cart_item (product_id, member_id) VALUES (?, ?);");

        // Bind & execute the query statement:
        $stmt->bind_param("ss", $product_id, $_SESSION['user_id']);
        if (!$stmt->execute()) {
            $errorMsg = "Execute failed: (" . $stmt->errno . ") " . $stmt->error;
            $success = false;
        }
        $stmt->close();
    }
    $conn->close();
    
    if($success){
        header("Location: ./products.php?success=1");
        exit;
    } else {
        echo $errorMsg;
        echo $_SESSION['user_id'];
    }
?>

