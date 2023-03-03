<!DOCTYPE html>

<head>
    <title>Login</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" 
          href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css" 
          integrity= "sha384-Vkoo8x4CGsO3+Hhxv8T/Q5PaXtkKtu6ug5TOeNV6gBiFeWPGFN9MuhOf23Q9Ifjh" 
          crossorigin="anonymous">
    <link rel="stylesheet" href="css/nav.css">
    <link rel="stylesheet" href="css/login.css">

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
        <h3><b>Log in to (website)</b></h3>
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
                    <p>Don't have an account? <a href="signup.html">Sign Up Here</a></p>
                </form>
            </div>
        </div>

    </main>

    <?php
    include "footer.php";
    ?>
</body>