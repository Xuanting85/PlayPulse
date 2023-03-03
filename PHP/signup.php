<!DOCTYPE html>

<head>
    <title>Sign-up</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" 
          href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css" 
          integrity= "sha384-Vkoo8x4CGsO3+Hhxv8T/Q5PaXtkKtu6ug5TOeNV6gBiFeWPGFN9MuhOf23Q9Ifjh" 
          crossorigin="anonymous">
    <link rel="stylesheet" href="css/nav.css">
    <link rel="stylesheet" href="css/signup.css">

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

    <header class="mt-4">
        <img src="images/logo.png">
        <h2><b>Sign-up</b></h2>
        <p>Signup for your free account below!</p>
        <p>Already have an account? <a href="signup.html">Go to Login page</a></p>
    </header>

    <main>
        <div class="row justify-content-center">
            <div>
                <form class="mt-3" action="process_signup.php" method="POST">
                    <div class="form-group">
                        <label for="fname">First Name:</label>
                        <input class="form-control" type="text" id="fname" name="fname" placeholder="Enter your First Name" maxlength="45">
                    </div>
                    <div class="form-group">
                        <label for="lname">Last Name*:</label>
                        <input class="form-control" type="text" id="lname" name="lname" placeholder="Enter your Last Name" maxlength="45" required>
                    </div>
                    <div class="form-group">
                        <label for="email">Email*:</label>
                        <input class="form-control" type="email" id="email" name="email" placeholder="Enter your email" maxlength="45" required>
                    </div>
                    <div class="form-group">
                        <label for="contact">Contact Number*:</label>
                        <input class="form-control" type="tel" pattern="[0-9]{4} [0-9]{4}" id="contact" name="contact" placeholder="E.g. 6152 7151" required>
                    </div>
                    <div class="form-group">
                        <label for="password">Password*:</label>
                        <input class="form-control" type="password" id="password" name="password" placeholder="Enter your password" required>
                    </div>
                    <div class="form-group">
                        <label for="password_cnfm">Confirm Password*:</label>
                        <input class="form-control" type="password" id="password_cnfm" name="password_cnfm" placeholder="Re-enter your password" required>
                    </div>
                    <div class="form-group">
                        <label for="profile_pic">Profile Picture:</label>
                        <input class="form-control-file" type="file" accept="image/png, image/jpeg" id="profile_pic" name="profile_pic">
                    </div>
                    <p class="disclaimer">* Required Field</p>
                    <div class="form-check">
                        <label>
                            <input type="checkbox" name="agree">
                            I agree to the terms and conditions
                        </label>                    
                    </div>
                    <div id="submitBtn">
                        <button class="btn btn-secondary rounded-lg" type="submit">Next</button>
                    </div>
                </form>
            </div>
        </div>

    </main>

    <?php
    include "footer.php";
    ?>
</body>
