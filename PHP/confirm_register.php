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
                    <form class="mt-3" action="process_register.php" method="POST">
                        <div class="form-group row">
                            <label for="staticFname" class="col-sm-4 col-form-label"><b>First Name</b></label>
                            <div class="col-sm-8">
                                <input type="text" readonly class="form-control-plaintext" id="staticFname" value="<?php echo $_POST['fname'] ?>">
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="staticLname" class="col-sm-4 col-form-label"><b>Last Name</b></label>
                            <div class="col-sm-8">
                                <input type="text" readonly class="form-control-plaintext" id="staticLname" value="<?php echo $_POST['lname'] ?>">
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="staticEmail" class="col-sm-4 col-form-label"><b>Email</b></label>
                            <div class="col-sm-8">
                                <input type="text" readonly class="form-control-plaintext" id="staticEmail" value="<?php echo $_POST['email'] ?>">
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="staticContact" class="col-sm-4 col-form-label"><b>Contact Number</b></label>
                            <div class="col-sm-8">
                                <input type="text" readonly class="form-control-plaintext" id="staticContact" value="<?php echo $_POST['contact'] ?>">
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="staticPic" class="col-sm-4 col-form-label"><b>Profile Pic</b></label>
                            <div class="col-sm-8">
                                <input type="text" readonly class="form-control-plaintext" id="staticPic" value="<?php echo $_POST['profile_pic'] ?>">
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="staticPwd" class="col-sm-4 col-form-label"><b>Password</b></label>
                            <div class="col-sm-8">
                                <input type="password" readonly class="form-control-plaintext" id="staticPwd" value="<?php echo $_POST['password'] ?>">
                            </div>
                        </div>
                        <div id="submitBtn">
                            <button class="btn btn-secondary rounded-lg" type="submit">Submit</button>
                            <a href="register.php" class="btn btn-secondary rounded-lg">Back</a>
                        </div>
                    </form>
                </div>
            </div>
        </main>

        <?php include "footer.inc.php"; ?>
    </body>
</html>
