<head>
    <title>Sign-up Confirmation</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" 
          href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css" 
          integrity= "sha384-Vkoo8x4CGsO3+Hhxv8T/Q5PaXtkKtu6ug5TOeNV6gBiFeWPGFN9MuhOf23Q9Ifjh" 
          crossorigin="anonymous">
    <link rel="stylesheet" href="css/nav.css">
    <link rel="stylesheet" href="css/confirm_signup.css">

    <!--jQuery-->
    <script defer src="https://code.jquery.com/jquery-3.4.1.min.js" 
            integrity="sha256-CSXorXvZcTkaix6Yvo6HppcZGetbYMGWSFlBw8HfCJo=" 
            crossorigin="anonymous">
    </script>

    <!--Bootstrap JS-->
    <script defer src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.bundle.min.js" 
            integrity="sha384-6khuMg9gaYr5AxOqhkVIODVIvm9ynTT5J4V1cfthmT+emCG6yVmEZsRHdxlotUnm"
            crossorigin="anonymous">
    </script>

    <script src="https://kit.fontawesome.com/b24d7d049d.js" 
            crossorigin="anonymous">
    </script>
</head>

<body>
    <?php
    include "navigation.php";
    ?>

    <?php
    $email = $errorMsg = "";
    $success = true;
    if (empty($_POST["email"])) {
        $errorMsg .= "Email is required.<br>";
        $success = false;
    } else {
        $email = sanitize_input($_POST["email"]);
// Additional check to make sure e-mail address is well-formed.
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errorMsg .= "Invalid email format.<br>";
            $success = false;
        }
    }

    if (empty($_POST["fname"])) {
        $errorMsg .= "First name is required.<br>";
        $success = false;
    } else {
        $fname = $_POST["fname"];
    }

    if (empty($_POST["lname"])) {
        $errorMsg .= "Last name is required.<br>";
        $success = false;
    } else {
        $lname = $_POST["lname"];
    }

    if (empty($_POST["contact"])) {
        $errorMsg .= "Contact number is required.<br>";
        $success = false;
    } else {
        $contact = $_POST["contact"];
    }

    if (empty($_POST["password"])) {
        $errorMsg .= "Password is required.<br>";
        $success = false;
    } else {
        $password = $_POST["password"];
    }

    if (empty($_POST["password_cnfm"])) {
        $errorMsg .= "Confirmation password is required.<br>";
        $success = false;
    } else {
        //Check that password is same as confirmation password 
        if ($_POST["password"] != $_POST["password_cnfm"]) {
            $errorMsg .= "Passwords do no match!.<br>";
            $success = false;
        }
    }

    if ($success) {
        echo "<h3>Your registration is successful!</h4>";
        echo "<h4>Thank you for signing up!!</h4>";
        echo "<a href='login.php' class='button'>Log in</a>";
    } else {
        echo "<h4>The following input errors were detected:</h4>";
        echo "<p>" . $errorMsg . "</p>";
        echo "<a href='signup.php' class='button'>Return to Sign Up</a>";
    }

//Helper function that checks input for malicious or unwanted content.
    function sanitize_input($data) {
        $data = trim($data);
        $data = stripslashes($data);
        $data = htmlspecialchars($data);
        return $data;
    }
    ?>

    <?php
    include "footer.php";
    ?>
</body>