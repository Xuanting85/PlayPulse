<head>
    <?php include "head.inc.php"; ?>
</head>

<body>
    <?php include "nav.inc.php" ?>

    <main class="container">
        <?php
        // Initialize variables
        $errorMsg = "";
        $success = true;

        if (empty($_POST["rating"])) {
            $errorMsg .= "Please rate the game!<br>";
            $success = false;
        } else {
            $rating = $_POST["rating"];
        }

        // Review
        if (empty($_POST["review"])) {
            $errorMsg .= "Review cannot be empty!<br>";
            $success = false;
        } else {
            $review = sanitize_input($_POST["review"]);
        }

        if ($success) {
            // Save member data into database
           saveMemberToDB();

           //insert into reviews (....) values (....., select product_id from products where product_name = ?)
                   
            // Registration successful, redirect to login page
            header("Location: ./product_details.php?productId=".$_POST["productId"].'#reviews');
            exit();
        } else {
            echo "<h1>Oops!</h1>";
            echo "<h3>The following input errors were detected:</h3>";
            echo "<p>" . $errorMsg . "</p>";
            // Registration unsuccessful, redirect to register page
            echo "<a class='btn btn-danger' href='review_page.php' role='button'>Return to Review page</a>";
        }

        // Helper function to sanitize input
        function sanitize_input($data) {
            $data = trim($data);
            $data = stripslashes($data);
            $data = htmlspecialchars($data);
            return $data;
        }

        /* ================================================ Comment out first ================================================ */
        /*
         * Helper function to write the member data to the DB
         */

        // Database still need to edit
       function saveMemberToDB() {
           global $rating, $review, $date_added, $product_id, $errorMsg, $success;

           // Create database connection.
           $config = parse_ini_file('../../private/db-config.ini');
           $conn = new mysqli($config['servername'], $config['username'], $config['password'], $config['dbname']);

           // Check connection
           if ($conn->connect_error) {
               $errorMsg = "Connection failed: " . $conn->connect_error;
               $success = false;
           } else {
               // Prepare the statement:
               date_default_timezone_set('Singapore');
               $date_added = date('Y-m-d H:i:s'); // initialize the $date_added variable
               $stmt = $conn->prepare("INSERT INTO playpulse.reviews(rating, review, date_added, product_id, member_id) VALUES (?, ?, ?, ?, ?)");

               // Check if the query is valid:
               if (!$stmt) {
                   die("Error in prepare statement: " . $conn->error);
               }

               $product_id = $_POST["productId"];
               // Bind & execute the query statement:
               $stmt->bind_param("issis", $rating, $review, $date_added, $product_id, $_SESSION['user_id']); // bind all four parameters
               if (!$stmt->execute()) {
                   $errorMsg = "Execute failed: (" . $stmt->errno . ") " . $stmt->error;
                   $success = false;
               }
               $stmt->close();
           }

           $conn->close();
       }
        ?>
    </main>

<?php include "footer.inc.php"; ?>
</body>