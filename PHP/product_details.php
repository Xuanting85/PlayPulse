<head>
    <?php include "head.inc.php"; ?>
    <link rel="stylesheet" href="css/product_details.css">
    <title>PlayPulse - Home</title>
</head>

<body>
    <?php include "nav.inc.php" ?>
    <main class="container">
        <section class="row text-center mt-5">
            <div class="col-sm-4 px-0">
                <img src="images/fortnite.png" id="productImage">
            </div>
            <div class="col-sm-8 text-left">
                <header>
                    <h5>Fortnite</h5>
                    <small class="text-muted">Valve Corporation</small><br>
                    <span><i>$40.00</i></span>
                </header>

                <section id="details" class="mt-3">
                    <section id="itemRating">
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-regular fa-star"></i>
                        <i><a id="num_reviews" href="#reviews">29 Reviews</a></i>
                    </section>
                </section>

                
                <div class="headerButtons mt-5">
                    <button type="button" id="cartButton" class="addBtn btn btn-secondary mt-auto">Add To Cart</button>
                    <button type="button" id="reviewBtn" class="addBtn btn btn-secondary mt-auto"><a href="#review_content">View Reviews</a></button>
                </div>
            </div>
        </section>
        
        <section class="row text-center mt-5">
            <div class="embed-responsive embed-responsive-16by9">
                <iframe class="embed-responsive-item" src="https://www.youtube.com/embed/XXYxZySYeFU" allowfullscreen></iframe>
            </div>
            <p id="desc">In the fourth chapter of Fortnite's  battle royale, go forth in a new realm and get around in new ways - ride a dirt bike, roll in a snowball, launch
            yourself with the shockwave hammer, and hurdle over obstacles. Power yourself up with the reality augments and claim territory for your squad, leaving behind banners to declare what's yours.
            And of course, venture with newly-forged weapons. After the events of chapter 3's finale, a new island has formed. Venture to places like the citadel of "The Ageless", the shattered slabs
             mining facility, the brutal bastion among the mountains, and more.</p>
        </section>
        <section id="reviews">
            <section class="row text-left mt-5">
                <div class="col-sm px-0">
                    <h4>Reviews (29)</h4>
                    <button type="button" class="btn btn-secondary mt-1"><a href="review_page.php">Add Review</a></button>
                </div>
            </section>
            <section id="review_content" class="mt-5">
                <figure class="row text-left">
                    <div class="col-sm-2 px-0">
                        <img src="images/cod.png" class="profile_pic">
                    </div>
                    <div class="col-sm-10 my-auto">
                        <figcaption><b>Ang Jia Yu</b></figcaption>
                    </div>
                </figure>
                <section class="row">
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-regular fa-star"></i>
                </section>
                <article class="row pt-3">
                    <p>Mechanics are very difficult compared to other games. I'm  not perfect at them but when u get down that spray control it's quite satisfying, and the game play overall once getting down the skills is much better. Only thing is that the first bullet accuracy is sometimes quite frustrating. Other than that fantastic game would recommend. :D</p>
                </article>
            </section>
            <section id="review_content" class="mt-5">
                <figure class="row text-left">
                    <div class="col-sm-2 px-0">
                        <img src="images/valorant.png" class="profile_pic">
                    </div>
                    <div class="col-sm-10 my-auto">
                        <figcaption><b>Teo Xuanting</b></figcaption>
                    </div>
                </figure>
                <section class="row">
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-regular fa-star"></i>
                    <i class="fa-regular fa-star"></i>
                    <i class="fa-regular fa-star"></i>
                    <i class="fa-regular fa-star"></i>
                </section>
                <article class="row pt-3">
                    <p>A good game ruined with one update because devs wanted some more money for their cigarettes, many people have been thrown under the bus after grinding for months, if not years, to get free prime, only to be a couple levels away before the cash grab update, which I like to call, that forces you to pay to play with a privileged userbase or tryhard adults who invest a fortune in their gaming equipment.</p>
                </article>
            </section>
        </section>
    </main>
    <?php include "footer.inc.php"; ?>
</body>