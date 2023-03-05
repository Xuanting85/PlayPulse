<head>
    <?php include "head.inc.php"; ?>
</head>

<body>
    <?php include "nav.inc.php" ?>

    <main class="container">
        <?php
        // Initialize variables
        $lname = $email = $pwd = $pwd_confirm = $errorMsg = "";
        $success = true;

        // First name
        if (!empty($_POST["fname"])) {
            $fname = sanitize_input($_POST["fname"]);
        }

        // Validate last name
        if (empty($_POST["lname"])) {
            $errorMsg .= "Last name is required.<br>";
            $success = false;
        } else {
            $lname = sanitize_input($_POST["lname"]);
        }

        // Validate email
        if (empty($_POST["email"])) {
            $errorMsg .= "Email is required.<br>";
            $success = false;
        } else {
            $email = sanitize_input($_POST["email"]);
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errorMsg .= "Invalid email format.<br>";
                $success = false;
            }
        }

        // Validate password
        if (empty($_POST["pwd"])) {
            $errorMsg .= "Password is required.<br>";
            $success = false;
        } elseif (!preg_match("/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)[a-zA-Z\d]{8,12}$/", $_POST["pwd"])) {
            $errorMsg .= "Password must be 8 to 12 characters long <br> should contain at least one uppercase letter, one lowercase letter, and one number.<br>";
            $success = false;
        } else {
            $pwd = $_POST["pwd"];
        }

        // Validate confirm password
        if (empty($_POST["pwd_confirm"])) {
            $errorMsg .= "Confirm password is required.<br>";
            $success = false;
        } else {
            $pwd_confirm = $_POST["pwd_confirm"];
            if ($pwd !== $pwd_confirm) {
                $errorMsg .= "Passwords do not match.<br>";
                $success = false;
            } else {
                $pwd_hashed = password_hash($pwd, PASSWORD_DEFAULT); // assign hashed password to $pwd_hashed
            }
        }

        if ($success) {
            // Save member data into database
//            saveMemberToDB();
        
            echo "<h1>Registration successful!</h1>";
            echo "<h3>Thank you for signing up, " . $fname . " " . $lname . "</h3>";
            // Registration successful, redirect to login page
            echo "<a class='btn btn-success' href='login.php' role='button'>Redirect to Login</a>";
        } else {
            echo "<h1>Oops!</h1>";
            echo "<h3>The following input errors were detected:</h3>";
            echo "<p>" . $errorMsg . "</p>";
            // Registration unsuccessful, redirect to register page
            echo "<a class='btn btn-danger' href='register.php' role='button'>Return to Sign Up</a>";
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