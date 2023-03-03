<!DOCTYPE html>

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

    <header class="mt-4">
        <img src="images/logo.png">
        <h2><b>Confirmation</b></h2>
        <p>Confirm your particulars below</p>
    </header>

    <main>
        <div class="row justify-content-center">
            <div>
                <form class="mt-3" action="process_signup.php" method="POST">
                    <div class="form-group row">
                        <label for="staticFname" class="col-sm-4 col-form-label"><b>First Name</b></label>
                        <div class="col-sm-8">
                            <input type="text" readonly class="form-control-plaintext" id="staticFname" value="Troy Scott">
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="staticLname" class="col-sm-4 col-form-label"><b>Last Name</b></label>
                        <div class="col-sm-8">
                            <input type="text" readonly class="form-control-plaintext" id="staticLname" value="Jones">
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="staticEmail" class="col-sm-4 col-form-label"><b>Email</b></label>
                        <div class="col-sm-8">
                            <input type="text" readonly class="form-control-plaintext" id="staticEmail" value="scottJones123@gmail.com">
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="staticContact" class="col-sm-4 col-form-label"><b>Contact Number</b></label>
                        <div class="col-sm-8">
                            <input type="text" readonly class="form-control-plaintext" id="staticContact" value="6152 6161">
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="staticPic" class="col-sm-4 col-form-label"><b>Profile Pic</b></label>
                        <div class="col-sm-8">
                            <input type="text" readonly class="form-control-plaintext" id="staticPic" value="myPic.jpg">
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="staticPwd" class="col-sm-4 col-form-label"><b>Password</b></label>
                        <div class="col-sm-8">
                            <input type="password" readonly class="form-control-plaintext" id="staticPwd" value="ajskasbhabshn">
                        </div>
                    </div>
                    <div id="submitBtn">
                        <button class="btn btn-secondary rounded-lg" type="submit">Submit</button>
                    </div>
                </form>
            </div>
        </div>

    </main>

    <?php
    include "footer.php";
    ?>
</body>
