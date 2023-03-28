<head>
    <?php include "head.inc.php"; ?>
    <title>Checkout</title>
</head>

<body>
    <?php include "nav.inc.php" ?>

    <main class="container">
        <?php
        // Initialize variables
        $errorMsg = "";
        $success = true;

        // Country
        if (empty($_POST["country"])) {
            $errorMsg .= "Country cannot be empty!<br>";
            $success = false;
        } else {
            $country = sanitize_input($_POST["country"]);
        }

        // State
        if (empty($_POST["state"])) {
            $errorMsg .= "State cannot be empty!<br>";
            $success = false;
        } else {
            $state = sanitize_input($_POST["state"]);
        }

        // City
        if (empty($_POST["city"])) {
            $errorMsg .= "City cannot be empty!<br>";
            $success = false;
        } else {
            $city = sanitize_input($_POST["city"]);
        }

        // Postal Code
        if (empty($_POST["postal_code"])) {
            $errorMsg .= "Postal code cannot be empty!<br>";
            $success = false;
        } else {
            $postal_code = sanitize_input($_POST["postal_code"]);
        }

        // Unit Number
        if (empty($_POST["unit_no"])) {
            $errorMsg .= "Unit number cannot be empty!<br>";
            $success = false;
        } else {
            $unit_no = sanitize_input($_POST["unit_no"]);
        }

        // Street Name
        if (empty($_POST["street_name"])) {
            $errorMsg .= "Street name cannot be empty!<br>";
            $success = false;
        } else {
            $street_name = sanitize_input($_POST["street_name"]);
        }

        // Building Name
        if (empty($_POST["building_name"])) {
            $errorMsg .= "Building name cannot be empty!<br>";
            $success = false;
        } else {
            $building_name = sanitize_input($_POST["building_name"]);
        }

        // Card Number
        if (empty($_POST["card_number"])) {
            $errorMsg .= "Card number cannot be empty!<br>";
            $success = false;
        } else {
            $card_number = sanitize_input($_POST["card_number"]);
        }

        // Name on card
        if (empty($_POST["name"])) {
            $errorMsg .= "Name cannot be empty!<br>";
            $success = false;
        } else {
            $name = sanitize_input($_POST["building_name"]);
        }

        // Expiration date
        if (empty($_POST["expiration_date"])) {
            $errorMsg .= "Building name cannot be empty!<br>";
            $success = false;
        } else {
            $building_name = sanitize_input($_POST["building_name"]);
        }

        // CVV
        if (empty($_POST["cvv"])) {
            $errorMsg .= "Cvv cannot be empty!<br>";
            $success = false;
        } else {
            $cvv = sanitize_input($_POST["cvv"]);
        }
        
        // First name
        if (!empty($_POST["fname"])) {
            $fname = sanitize_input($_POST["fname"]);
        }
        
        // Last Name
        if (empty($_POST["lname"])) {
            $errorMsg .= "Last name cannot be empty!<br>";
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
        
        // Validate contact
        if (empty($_POST["contact"])) {
            $errorMsg .= "Contact Number is required.<br>";
            $success = false;
        } else {
            $contact = sanitize_input($_POST["contact"]);
            $success = false;
            }
   

        if ($success) {
            //updateMemberToDB();
            //saveAddressToDB();
        } else {
            echo "<h1>Oops!</h1>";
            echo "<h3>The following input errors were detected:</h3>";
            echo "<p>" . $errorMsg . "</p>";
            echo "<a class='btn btn-danger' href='checkout.php' role='button'>Return to checkout page</a>";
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
        function saveAddressToDB() {
            global $country, $state, $city, $postal_code, $unit_no, $street_name, $building_name, $success;

            // Create database connection.
            $config = parse_ini_file('../../private/db-config.ini');
            $conn = new mysqli($config['servername'], $config['username'], $config['password'], $config['dbname']);

            // Check connection
            if ($conn->connect_error) {
                $errorMsg = "Connection failed: " . $conn->connect_error;
                $success = false;
            } else {
                // Prepare the statement:
                $stmt = $conn->prepare("INSERT INTO playpulse.address(country, state, city, postal_code, unit_no, street_name, building_name, member_id) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");

                // Check if the query is valid:
                if (!$stmt) {
                    die("Error in prepare statement: " . $conn->error);
                }

                $product_id = $_POST["productId"];
                // Bind & execute the query statement:
                $stmt->bind_param("sssissss", $country, $state, $city, $postal_code, $unit_no, $street_name, $building_name, $_SESSION['user_id']); // bind all parameters
                if (!$stmt->execute()) {
                    $errorMsg = "Execute failed: (" . $stmt->errno . ") " . $stmt->error;
                    $success = false;
                }
                $stmt->close();
            }

            $conn->close();
        }

        function updateMemberToDB() {
            global $fname, $lname, $email, $contact, $errorMsg, $success;

            // Create database connection.
            $config = parse_ini_file('../../private/db-config.ini');
            $conn = new mysqli($config['servername'], $config['username'], $config['password'], $config['dbname']);

            // Check connection
            if ($conn->connect_error) {
                $errorMsg = "Connection failed: " . $conn->connect_error;
                $success = false;
            } else {
                // Prepare the statement:
                $stmt = $conn->prepare("UPDATE playpulse.playpulse_members SET fname=?, lname=?, email=?, contact_no=?, WHERE member_id=?;");

                // Check if the query is valid:
                if (!$stmt) {
                    die("Error in prepare statement: " . $conn->error);
                }

                $product_id = $_POST["productId"];
                // Bind & execute the query statement:
                $stmt->bind_param("sssis", $fname, $lname, $email, $contact, $_SESSION['user_id']); // bind all parameters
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
