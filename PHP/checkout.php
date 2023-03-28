<head>
    <?php include "head.inc.php"; ?>
    <title>Checkout</title>
</head>

<body>
    <?php include "nav.inc.php" ?>

    <main class="container text-left mt-5 mw-100">
        <div class="row px-5">
            <div class="col-sm-9">
                <h2>Shipping Address</h2>
                <hr>
                <?php
                $country = $state = $city = $postal_code = $unit_no = $street_name = $building_name;
                // Create database connection.
                $config = parse_ini_file('../../private/db-config.ini');
                $conn = new mysqli($config['servername'], $config['username'],
                        $config['password'], $config['dbname']);

                // Check connection
                if ($conn->connect_error) {
                    echo "Connection failed";
                } else {
                    // Prepare the statement:
                    $stmt = $conn->prepare("SELECT * FROM playpulse.address
                                             WHERE address_id = ?;");
                    $stmt->bind_param("s", $_SESSION['user_id']);

                    $stmt->execute();
                    $result = $stmt->get_result();
                    // Try to fetch the address from db if have
                    if ($result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                            // Echo the shipping address from db (undone)
                            // Idk what's the best way but maybe echo another button as an option for user to use another address
                            // If user clicks the button, then echo the form
                            echo '<div class="row justify-content-center">
    <div>
        <form class="mt-3" action="process_checkout.php" method="POST"> 
            <div class="form-group row">
                <label for="staticCountry" class="col-sm-4 col-form-label"><b>Country</b></label>
                <div class="col-sm-8">
                    <input type="text" readonly class="form-control-plaintext" id="staticCountry" value="' . $country . '">
                </div>
            </div>
            <div class="form-group row">
                <label for="staticState" class="col-sm-4 col-form-label"><b>State</b></label>
                <div class="col-sm-8">
                    <input type="text" readonly class="form-control-plaintext" id="staticState" value="' . $state . '">
                </div>
            </div>
            <div class="form-group row">
                <label for="staticCity" class="col-sm-4 col-form-label"><b>City</b></label>
                <div class="col-sm-8">
                    <input type="text" readonly class="form-control-plaintext" id="staticCity" value="' . $city . '">
                </div>
            </div>
            <div class="form-group row">
                <label for="staticPostalCode" class="col-sm-4 col-form-label"><b>Postal Code</b></label>
                <div class="col-sm-8">
                    <input type="text" readonly class="form-control-plaintext" id="staticPostalCode" value="' . $postal_code . '">
                </div>
            </div>
            <div class="form-group row">
                <label for="staticUnitNumber" class="col-sm-4 col-form-label"><b>Unit Number</b></label>
                <div class="col-sm-8">
                    <input type="text" readonly class="form-control-plaintext" id="staticUnitNumber" value="' . $unit_no . '">
                </div>
            </div>
            <div class="form-group row">
                <label for="staticStreetName" class="col-sm-4 col-form-label"><b>Postal Code</b></label>
                <div class="col-sm-8">
                    <input type="text" readonly class="form-control-plaintext" id="staticStreetName" value="' . $street_name . '">
                </div>
            </div>
            </div>
            <div class=\"form-group\">
                <button class=\"btn btn-info mt-4 w-100\" type=\"submit\">Submit</button>
            </div>
        </form> 
    </div>
        </div>';
                        }
                        // If address not in db then echo the form for the user
                    } else {
                        echo "<div class=\"row mt-4 justify-content-center\">";
                        echo "<h4><i>No Address Found!</i></h4>";
                        echo "</div>";
                        echo "<div class=\"row mt-1 justify-content-center\">";
                        echo "<form class=\"mt-3\" action=\"process_checkout.php\" method=\"POST\">
                                    <div class=\"form-group\">
                                        <label for=\"country\">Country:</label>
                                        <input class=\"form-control\" id=\"country\" name=\"country\" required>
                                    </div>
                                    <div class=\"form-group\">
                                        <label for=\"state\">State:</label>
                                        <input class=\"form-control\" id=\"state\" name=\"state\" required>
                                    </div>
                                    <div class=\"form-group\">
                                        <label for=\"city\">City:</label>
                                        <input class=\"form-control\" id=\"city\" name=\"city\" required>
                                    </div>
                                    <div class=\"form-group\">
                                        <label for=\"postal_code\">Postal Code:</label>
                                        <input class=\"form-control\" id=\"postal_code\" name=\"postal_code\" 
                                        pattern=\"[0-9]{6}\" required>
                                    </div>
                                    <div class=\"form-group\">
                                        <label for=\"unit_no\">Unit Number:</label>
                                        <input class=\"form-control\" id=\"unit_no\" name=\"unit_no\" 
                                        pattern=\"[0-9]{2}-[0-9]{3}\" placeholder=\"01-123\" required>
                                    </div>
                                    <div class=\"form-group\">
                                        <label for=\"street_name\">Street Name:</label>
                                        <input class=\"form-control\" id=\"street_name\" name=\"street_name\" required>
                                    </div>
                                    <div class=\"form-group\">
                                        <label for=\"building_name\">Building Name:</label>
                                        <input class=\"form-control\" id=\"building_name\" name=\"building_name\" required>
                                    </div>
                                    <div class=\"form-group\">
                                        <button class=\"btn btn-info mt-4 w-100\" type=\"submit\">Submit</button>
                                        </div>
                                    </form>
                                    </div>";
                    }
                    $stmt->close();
                }
                $conn->close();
                ?>
                <h2>Payment Details</h2>
                <hr>
                <?php
                if ($_POST["payment"] == "paypal") {
                    echo "<a href=\"https://www.paypal.com/signin\" class=\"btn btn-info mt-4 w-100\">Sign in to PayPal</a>";
                } else {
                    echo "<form class=\"mt-3\" action=\"process_checkout.php\" method=\"POST\"> 
                                <div class=\"form-group\">
                                    <label for=\"card_number\">Card number:</label>
                                    <input class=\"form-control\" id=\"card_number\" name=\"card_number\" 
                                    pattern=\"[0-9]{16}\" size=16 maxlength=16 placeholder=\"Enter your card number\" required>
                                </div>
                                <div class=\"form-group\">
                                    <label for=\"name\">Name on card:</label>
                                    <input class=\"form-control\" id=\"name\" name=\"name\" size=45 
                                    maxlength=45 placeholder=\"Enter cardholder's name\" required>
                                </div>
                                <div class=\"form-group\">
                                    <label for=\"expiration_date\">Expiration date:</label>
                                    <input class=\"form-control\" id=\"expiration_date\" name=\"expiration_date\" 
                                    pattern=\"[0-9]{2}/[0-9]{2}\" size=4 maxlength=4 placeholder=\"MM/YY\" required>
                                    </div>
                                <div class=\"form-group\">
                                    <label for=\"cvv\">CVV:</label>
                                    <input class=\"form-control\" id=\"cvv\" name=\"cvv\"
                                    pattern=\"[0-9]{3}\" size=3 maxlength=3 
                                    placeholder=\"Enter the 3-digit cvv found behind your card\" required>
                                </div>
                                <button type=\"submit\" class=\"btn btn-info mt-4 w-100\">Submit</button>
                              </form>";
                }
                ?>
                <h2>Recipient's Information</h2>
                <hr>
                <?php
                $fname = $lname = $email = $contact = $errorMsg = "";
                $stmt = $conn->prepare("SELECT * FROM playpulse.playpulse_members
                                             WHERE member_id = ?;");
                $stmt->bind_param("s", $_SESSION['user_id']);
                $stmt->execute();
                $result = $stmt->get_result();
                // Try to fetch the address from db if have
                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        // Echo the receipient's infomation (undone)
                        // Echo another button maybe as an option for user to change their info (undone)
                        // If user clicks the button, then echo the form (undone)
                        // Output confirmation details
                        echo '<div class="row justify-content-center">
    <div>
        <form class="mt-3" action="process_checkout.php" method="POST"> 
            <div class="form-group row">
                <label for="staticFname" class="col-sm-4 col-form-label"><b>First Name</b></label>
                <div class="col-sm-8">
                    <input type="text" readonly class="form-control-plaintext" id="staticFname" value="' . $fname . '">
                </div>
            </div>
            <div class="form-group row">
                <label for="staticLname" class="col-sm-4 col-form-label"><b>Last Name</b></label>
                <div class="col-sm-8">
                    <input type="text" readonly class="form-control-plaintext" id="staticLname" value="' . $lname . '">
                </div>
            </div>
            <div class="form-group row">
                <label for="staticEmail" class="col-sm-4 col-form-label"><b>Email</b></label>
                <div class="col-sm-8">
                    <input type="text" readonly class="form-control-plaintext" id="staticEmail" value="' . $email . '">
                </div>
            </div>
            <div class="form-group row">
                <label for="staticContact" class="col-sm-4 col-form-label"><b>Contact Number</b></label>
                <div class="col-sm-8">
                    <input type="text" readonly class="form-control-plaintext" id="staticContact" value="' . $contact . '">
                </div>
            </div>
            </div>
                <a class="btn btn-secondary rounded-lg" href="process_checkout.php">Confirm Details</a>
        </form> 
    </div>
        </div>';
                    }
                    // If address not in db then echo the form for the user
                } else {
                    echo "<div class=\"row mt-4 justify-content-center\">";
                    echo "<h4><i>No Info Found!</i></h4>";
                    echo "</div>";
                    echo "<div class=\"row mt-1 justify-content-center\">";
                    echo "<form class=\"mt-3\" action=\"process_checkout.php\" method=\"POST\">
                                    <div class=\"form-group\">
                                        <label for=\"fname\">First Name:</label>
                                        <input class=\"form-control\" id=\"fname\" name=\"fname\"
                                        placeholder=\"Enter your First Name\" maxlength=45>
                                    </div>
                                    <div class=\"form-group\">
                                        <label for=\"lname\">Last Name*:</label>
                                        <input class=\"form-control\" id=\"lname\" name=\"lname\" 
                                        placeholder=\"Enter your Last Name\" maxlength=45 required>
                                    </div>
                                    <div class=\"form-group\">
                                        <label for=\"email\">Email*:</label>
                                        <input class=\"form-control\" id=\"email\" name=\"email\" required>
                                    </div>
                                    <div class=\"form-group\">
                                        <label for=\"contact\">Contact Number*:</label>
                                        <input class=\"form-control\" id=\"contact\" name=\"contact\" 
                                        pattern=\"[0-9]{4}[0-9]{4}\" placeholder=\"61527151\" required>
                                    </div>
                                    </form>
                                    </div>";
                }
                $stmt->close();
                $conn->close();
                ?>
            </div>
        </div>
    </main>

    <?php include "footer.inc.php"; ?>
</body>