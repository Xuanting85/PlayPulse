<!DOCTYPE html>
<html>
    <head>
        <?php include "head.inc.php"; ?>
        <link rel="stylesheet" href="css/confirm_register.css">
        <title>PlayPulse - Registration Confirmation</title>
    </head>
    <body>
        <?php include "nav.inc.php" ?>

        <header class="mt-4">
            <img src="images/logo.png">
            <h2><b>Confirmation</b></h2>
            <p>Confirm your particulars below</p>
        </header>

        <main>
            <div class="row justify-content-center">
                <div>
                    <form class="mt-3" action="process_register.html" method="POST">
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

        <?php include "footer.inc.php"; ?>
    </body>
</html>
