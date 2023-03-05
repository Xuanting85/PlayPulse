<head>
    <?php include "head.inc.php"; ?>
    <link rel="stylesheet" href="css/logout.css">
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
<?php

/* 
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/EmptyPHP.php to edit this template
 */
session_start();
session_unset();
session_destroy();


