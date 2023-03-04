<!DOCTYPE html>
<html>
    <head>
        <?php include "head.inc.php"; ?>
        <link rel="stylesheet" href="css/login.css">
        <title>PlayPulse - Login</title>
    </head>
    <body>
        <?php include "nav.inc.php" ?>

        <header class="mt-4">
            <img src="images/logo.png">
            <h3><b>Log in to PlayPulse</b></h3>
        </header>

        <main>
            <div class="row justify-content-center">
                <div>
                    <form class="mt-3" action="process_login.php" method="POST">
                        <div class="form-group">
                            <label for="email">Email:</label>
                            <input class="form-control" type="email" id="email" name="email" placeholder="Enter your email" maxlength="45" required>
                        </div>
                        <div class="form-group">
                            <label for="password">Password:</label>
                            <input class="form-control" type="password" id="password" name="password" placeholder="Enter your password" required>
                        </div>
                        <div class="form-check">
                            <label>
                                <input type="checkbox" name="remember">
                                Remember Me
                            </label>                    
                        </div>
                        <div id="submitBtn">
                            <button class="btn btn-secondary rounded-lg" type="submit">Submit</button>
                        </div>
                        <p>Don't have an account? <a href="register.php">Sign Up Here</a></p>
                    </form>
                </div>
            </div>  
        </main>

        <?php include "footer.inc.php"; ?>
    </body>
</html>
