<head>
    <?php include "head.inc.php"; ?>
    <link rel="stylesheet" href="css/main.css">
    <title>PlayPulse - Home</title>
</head>

<body>
    <?php include "nav.inc.php" ?>

    <div id="myCarousel" class="carousel slide" data-ride="carousel">
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img class="d-block w-100" src="images/assassin.png" alt="Assassin's Creed">
            </div>
            <div class="carousel-item">
                <img class="d-block w-100" src="images/cod.png" alt="Call of Duty">
            </div>
            <div class="carousel-item">
                <img class="d-block w-100" src="images/csgo.png" alt="Counter Strike Global Offensive">
            </div>
        </div>
        <a class="carousel-control-prev" href="#myCarousel" role="button" data-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="sr-only">Previous</span>
        </a>
        <a class="carousel-control-next" href="#myCarousel" role="button" data-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="sr-only">Next</span>
        </a>
    </div>

    <?php include "footer.inc.php"; ?>
</body>