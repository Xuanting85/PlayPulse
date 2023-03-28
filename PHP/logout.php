<?php
    session_start();
    session_unset();
    session_destroy();
?>
<head>
    <?php include "head.inc.php"; ?>
    <link rel="stylesheet" href="css/logout.css">
    <title>Logged Out Successfully</title>
</head>

<body>
    <?php include "nav.inc.php" ?>
    <header class="mt-4">
        <img src="images/logo.png">
        <h3 class="mt-4"><b>Successfully Logged Out!</b></h3>
    </header>

    <main>
        <div class="row text-center">
            <div class="buttons mt-4 col-sm">
                <a href="index.php"><button type="button" class="btn btn-secondary">Return To Home</button></a>
                <a href="login.php"><button type="button" class="btn btn-info">Log in with Another Account</button></a>
            </div>
        </div>
    </main>
    <?php include "footer.inc.php" ?>
</body>


