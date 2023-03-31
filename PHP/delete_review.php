<head>
    <?php include "head.inc.php"; ?>
</head>

<body>
    <?php include "nav.inc.php" ?>

    <?php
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
        $stmt = $conn->prepare("DELETE FROM playpulse.reviews WHERE review_id=?");
        $stmt->bind_param("i", $_POST["deleteReviewID"]);
        if (!$stmt->execute()) {
            $errorMsg = "Execute failed: (" . $stmt->errno . ") " . $stmt->error;
            $success = false;
        }
        
        $stmt->close();
    }
    $conn->close();
    
    if($success){
        header("Location: ./product_details.php?productId=" . $_POST["productID"] . '#reviews');
        exit;
    } else {
        echo $errorMsg;
    }
?>
    
    <?php include "footer.inc.php"; ?>
</body>