<head>
    <?php include "head.inc.php"; ?>
    <link rel="stylesheet" href="css/register.css">
    <script defer src="js/register.js"></script>
    <title>Registration</title>
</head>

<body>
    <?php include "nav.inc.php" ?>

    <header class="mt-4">
        <img src="images/logo.png">
        <h2><b>Sign-up</b></h2>
        <p>Signup for your free account below!</p>
        <p>Already have an account? <a href="login.php">Go to Login page</a></p>
    </header>

    <main class="container">
        <div class="row mx-3 justify-content-center">
            <form class="mt-3 form-horizontal" id="registerForm" action="process_register.php" enctype="multipart/form-data" method="post">
                <section class="error justify-content-center mb-5 pt-1">
                    <ul>
                        <?php
                            $url = "http://" . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
                            $url_components = parse_url($url);
                            parse_str($url_components['query'], $params);
                            $error = $params["error"];

                            if($error == "1"){
                                echo $_SESSION["errorMsg"];
                            }
                        ?>
                    </ul>
                </section>
                <div class="form-group">
                    <label for="fname">First Name:</label>
                    <input class="form-control" type="text" id="fname" name="fname"
                        placeholder="Enter your First Name" maxlength="45">
                </div>
                <div class="form-group">
                    <label for="lname">Last Name*:</label>
                    <input class="form-control" type="text" id="lname" name="lname"
                        placeholder="Enter your Last Name" maxlength="45" required>
                </div>
                <div class="form-group">
                    <label for="email">Email*:</label>
                    <input class="form-control" type="email" id="email" name="email" placeholder="Enter your email"
                        maxlength="45" required>
                </div>
                <div class="form-group">
                    <label for="contact">Contact Number*:</label>
                    <input class="form-control" type="tel" pattern="[0-9]{4}[0-9]{4}" id="contact" name="contact"
                        placeholder="E.g. 61527151" required>
                </div>
                <div class="form-group">
                    <label for="password">Password*:</label>
                    <input class="form-control" type="password" id="password" name="password"
                        placeholder="Enter your password" required>
                </div>
                <div class="form-group">
                    <label for="password_cnfm">Confirm Password*:</label>
                    <input class="form-control" type="password" id="password_cnfm" name="password_cnfm"
                        placeholder="Re-enter your password" required>
                    <span class="errorMsg">Passwords must match</span>
                </div>
                <div class="form-group">
                    <label for="profile_pic">Profile Picture:</label>
                    <input class="form-control-file" type="file" accept="image/png, image/jpeg" id="profile_pic"
                        name="profile_pic">
                </div>
                <p class="disclaimer">* Required Field</p>
                <div id="submitBtn">
                    <button class="btn btn-secondary rounded-lg" type="submit">Next</button>
                </div>
            </form>
        </div>

    </main>

    <?php include "footer.inc.php"; ?>
</body>