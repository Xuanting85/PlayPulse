<head>
    <?php include "head.inc.php"; ?>
    <link rel="stylesheet" href="css/product_details.css">
    <title>PlayPulse - Home</title>
</head>

<body>
    <?php include "nav.inc.php" ?>
    <h1 id="title">Fortnite</h1>
    <h2 class="itemRating"><i class="fa fa-star"></i> 4.5</h2>
    <div id="outer">
    <div id="productBorder">
        <figure>
            <img id="productImage" class="itemImg" src="images/fortnite.png" />
            <!--<video width="500" height="500" controls>
                <source src=product_videos/fortnite.mp4" type="video/mp4">
            </video> -->
            <!--<iframe width="420" height="315"
                src="https://www.youtube.com/watch?v=JW-KIbV9PRU">
            </iframe> -->
        </figure>
        <div id="productInformation">
            <h5 id="productName">Developer: Riot Games</h5>
            <h5 id="productName">Price: $10 USD</h5>
        </div>
    </div>
    <div class="productDesc">
        <h5 id="desc">In the fourth chapter of Fortnite's  battle royale, go forth in a new realm and get around in new ways - ride a dirt bike, roll in a snowball, launch
        yourself with the shockwave hammer, and hurdle over obstacles. Power yourself up with the reality augments and claim territory for your squad, leaving behind banners to declare what's yours.
        And of course, venture with newly-forged weapons.<br>After the events of chapter 3's finale, a new island has formed. Venture to places like the citadel of "The Ageless", the shattered slabs
         mining facility, the brutal bastion among the mountains, and more.</h5>
        <button type="button" id="getNowButton" class="addBtn btn btn-secondary mt-auto">Get Now</button>
        <button type="button" id="cartButton" class="addBtn btn btn-secondary mt-auto">Add To Cart</button>
    </div>
    </div>
    <?php include "footer.inc.php"; ?>
</body>