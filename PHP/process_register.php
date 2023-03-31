<!doctype html>
<html lang="en">
<head>
    <?php include "head.inc.php"; ?>
    <link rel="stylesheet" href="css/register.css">
    <title>Confirm your Details</title>
</head>

<body>
    <?php include "nav.inc.php" ?>

    <header class="mt-4">
        <img src="images/logo.png" alt="Playpulse Logo">
        <h2><b>Confirmation</b></h2>
        <p>Confirm your particulars below</p>
    </header>

    <main class="container">
        <?php
        // Initialize variables
        $fname = $lname = $email = $contact = $profile_pic = $pwd = $pwd_confirm = $errorMsg = "";
        $success = true;
        $allowed_extensions = array("jpg", "jpeg", "png");

        // First name
        if (!empty($_POST["fname"])) {
            $fname = sanitize_input($_POST["fname"]);
        }

        // Validate last name
        if (empty($_POST["lname"])) {
            $errorMsg .= "<li>Last name is required.</li>";
            $success = false;
        } else {
            $lname = sanitize_input($_POST["lname"]);
        }

        // Validate email
        if (empty($_POST["email"])) {
            $errorMsg .= "<li>Email is required.</li>";
            $success = false;
        } else {
            $email = sanitize_input($_POST["email"]);
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errorMsg .= "<li>Invalid email format.</li>";
                $success = false;
            }
            
            // Create database connection.
            $config = parse_ini_file('../../private/db-config.ini');
            $conn = new mysqli($config['servername'], $config['username'],
                    $config['password'], $config['dbname']);

            // Check connection
            if ($conn->connect_error) {
                $errorMsg = "Connection failed: " . $conn->connect_error;
                $success = false;
            } else {
                // Prepare the statement:
                $stmt = $conn->prepare("SELECT * FROM playpulse_members WHERE email=?");

                // Bind & execute the query statement:
                $stmt->bind_param("s", $email);
                $stmt->execute();
                $result = $stmt->get_result();
                if ($result->num_rows > 0) {
                    $errorMsg .= "<li>Email must be unique</li>";
                    $success = false;
                }
                $stmt->close();
            }
            $conn->close();
        }

        // Validate contact
        if (empty($_POST["contact"])) {
            $errorMsg .= "<li>Contact is required.</li>";
            $success = false;
        } else {
            $contact = $_POST["contact"];
        }


        // Validate password
        if (empty($_POST["password"])) {
            $errorMsg .= "<li>Password is required.</li>";
            $success = false;
        } else {
            $pwd = $_POST["password"];
        }

        // Validate confirm password
        if (empty($_POST["password_cnfm"])) {
            $errorMsg .= "<li>Password Confirmation is required.</li>";
            $success = false;
        } else {
            $pwd_confirm = $_POST["password_cnfm"];
            if ($pwd != $pwd_confirm) {
                $errorMsg .= "<li>Passwords do not match.</li>";
                $success = false;
            } else {
                // assign hashed password to $pwd_hashed
            $pwd_hashed = password_hash($pwd, PASSWORD_DEFAULT);
            }
        }

        $error = $_FILES["profile_pic"]["error"];
        $filetype = $_FILES["profile_pic"]["type"];
        $filename = $_FILES["profile_pic"]["name"];
        $tmp_name = $_FILES["profile_pic"]["tmp_name"];
        $filesize = $_FILES["profile_pic"]["size"];

        if($error !== 4){
            if($error === 0){
                if($filesize < 1000000){
                    $extension = pathinfo($filename, PATHINFO_EXTENSION);
                    if(in_array(strtolower($extension), $allowed_extensions)){
                        $new_img_name = uniqid("IMG-", true).".".$extension;
                        $upload_path = 'images/user_profiles/'.$new_img_name;
                        move_uploaded_file($tmp_name, $upload_path);
                    } else {
                        $errorMsg .= "<li>Please upload a valid file format (jpg, jpeg, png)</li>";
                        $success = false;
                    }
                } else {
                    $errorMsg .= "<li>File size must be less than 1MB.</li>";
                    $success = false;
                }
            } else {
                $errorMsg .= "<li>An error occurred while uploading the file.<//li>";
                $success = false;
            }
        }
        // Save member data into database
        //saveMemberToDB();
        if ($success) {

            $_SESSION["temp_fname"] = $fname;
            $_SESSION["temp_lname"] = $lname;
            $_SESSION["temp_email"] = $email;
            $_SESSION["temp_contact"] = $contact;
            $_SESSION["temp_profile"] = $upload_path;
            $_SESSION["temp_pwd"] = $pwd_hashed;

            // Output confirmation details
            echo '<div class="row justify-content-center">
                <div>
                    <form class="mt-3" action="otp.php" method="POST"> 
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
                                <input type="text" name="email" readonly class="form-control-plaintext" id="staticEmail" value="' . $email . '">
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="staticContact" class="col-sm-4 col-form-label"><b>Contact Number</b></label>
                            <div class="col-sm-8">
                                <input type="text" readonly class="form-control-plaintext" id="staticContact" value="' . $contact . '">
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="staticPic" class="col-sm-4 col-form-label"><b>Profile Pic</b></label>
                            <div class="col-sm-8">
                                <input type="text" readonly class="form-control-plaintext" id="staticPic" value="' . $filename . '">
                            </div>
                        </div>
                            <button class="btn btn-secondary rounded-lg" type="submit">Submit</button>
                            <a class="btn btn-secondary rounded-lg" href="register.php">Back</a>
                    </form> 
                </div>
        </div>';

        } else {
            $_SESSION["errorMsg"] = $errorMsg;
            header("Location: ./register.php?error=1");
            exit;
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

        function saveMemberToDB() {
            global $fname, $lname, $email, $contact, $upload_path, $pwd_hashed, $errorMsg, $success;
            $user_type = "member";
            
            // Create database connection.
            $config = parse_ini_file('../../private/db-config.ini');
            $conn = new mysqli($config['servername'], $config['username'],
                    $config['password'], $config['dbname']);

            // Check connection
            if ($conn->connect_error) {
                $errorMsg = "Connection failed: " . $conn->connect_error;
                $success = false;
            } else {
                // Prepare the statement:
                $stmt = $conn->prepare("INSERT INTO playpulse.playpulse_members (fname, lname, email, contact_no, profile_pic, password, user_type) VALUES (?, ?, ?, ?, ?, ?, ?)");

                // Bind & execute the query statement:
                $stmt->bind_param("sssssss", $fname, $lname, $email, $contact, $upload_path, $pwd_hashed, $user_type);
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
</html>