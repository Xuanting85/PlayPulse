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
//            saveMemberToDB();
        
            echo "<h1>Thank you! Review successfully submitted!</h1>";
            // Registration successful, redirect to login page
            echo "<a class='btn btn-success' href='index.php' role='button'>Home</a>";
        } else {
            echo "<h1>Oops!</h1>";
            echo "<h3>The following input errors were detected:</h3>";
            echo "<p>" . $errorMsg . "</p>";
            // Registration unsuccessful, redirect to register page
            echo "<a class='btn btn-danger' href='review_page.php' role='button'>Return to Review page</a>";
        }

        // Helper function to sanitize input
        function sanitize_input($data)
        {
            $data = trim($data);
            $data = stripslashes($data);
            $data = htmlspecialchars($data);
            return $data;
        }

        /* ================================================ Comment out first ================================================ */
        /*
         * Helper function to write the member data to the DB
         */

        //        function saveMemberToDB() {
//            global $fname, $lname, $email, $pwd_hashed, $errorMsg, $success;
//
//            // Create database connection.
//            $config = parse_ini_file('../../private/db-config.ini');
//            $conn = new mysqli($config['servername'], $config['username'],
//                    $config['password'], $config['dbname']);
//
//            // Check connection
//            if ($conn->connect_error) {
//                $errorMsg = "Connection failed: " . $conn->connect_error;
//                $success = false;
//            } else {
//                // Prepare the statement:
//                $stmt = $conn->prepare("INSERT INTO world_of_pets_members (fname, lname, email, password) VALUES (?, ?, ?, ?)");
//
//                // Bind & execute the query statement:
//                $stmt->bind_param("ssss", $fname, $lname, $email, $pwd_hashed);
//                if (!$stmt->execute()) {
//                    $errorMsg = "Execute failed: (" . $stmt->errno . ") " . $stmt->error;
//                    $success = false;
//                }
//                $stmt->close();
//            }
//            $conn->close();
//        }
        ?>
    </main>

    <?php include "footer.inc.php"; ?>
</body>