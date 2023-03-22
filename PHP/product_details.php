<head>
    <?php include "head.inc.php"; ?>
    <link rel="stylesheet" href="css/product_details.css">
    <title>PlayPulse - Home</title>
    <script defer src="js/review.js"></script>
</head>

<body>
    <?php include "nav.inc.php" ?>
    <?php
        global $product_id, $img_src, $name, $developer, $price, $video, $description;

        $url = "http://".$_SERVER['HTTP_HOST'].$_SERVER['REQUEST_URI'];
        $url_components = parse_url($url);
        parse_str($url_components['query'], $params);
        $product_id = $params["productId"];
        
        // Create database connection.
        $config = parse_ini_file('../../private/db-config.ini');
        $conn = new mysqli($config['servername'], $config['username'],
        $config['password'], $config['dbname']);

        // Check connection
        if ($conn->connect_error) {
            echo "Connection failed";
        } else {
            // Prepare the statement:
            $stmt = $conn->prepare("SELECT * FROM playpulse.products WHERE product_id=".$product_id.";");
            $stmt->execute();
            $result = $stmt->get_result();
            if ($result->num_rows > 0) {
                // Note that email field is unique, so should only have one row in the result set.
                $row = $result->fetch_assoc();
                $img_src = $row["image"];
                $name = $row["name"];
                $developer = $row["developer"];
                $price = $row["price"];
                $video = $row["video_url"];
                $description = $row["description"];
                                
            } else {
                echo "No rows fetched";
            }
            $stmt->close();
        }
        $conn->close();
    ?>
    <div class="modal fade" id="reviewModal">
        <div class="modal-dialog">
            <div class="modal-content">

                <div class="modal-header">
                    <h4 class="modal-title">Review: <?php echo $name; ?></h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>

                <!-- Modal body -->
                <div class="modal-body">
                    <form class="mt-3" action="process_review.php" method="POST">
                        <div class="form-group">
                            <input class="form-control" type="text" id="productId" name="productId" <?php echo "value=\"".$product_id."\"" ?> hidden>
                        </div>
                        <div class="rating">
                            <input type="radio" id="5" name="rating" value="5">
                            <label for="5">☆</label>
                            <input type="radio" id="4" name="rating" value="4">
                            <label for="4">☆</label>
                            <input type="radio" id="3" name="rating" value="3">
                            <label for="3">☆</label>
                            <input type="radio" id="2" name="rating" value="2">
                            <label for="2">☆</label>
                            <input type="radio" id="1" name="rating" value="1">
                            <label for="1">☆</label>
                        </div>
                        <div class="form-group">
                            <label for="review">Write a review:</label>
                            <textarea class="form-control" id="review" name="review" rows="10" placeholder="Write your review (Max 1000 chars)" maxlength="1000" required></textarea>
                        </div>
                        <span id="charLeft">1000 characters remaining</span>
                        <div id="submitBtn" class="text-center mt-5">
                            <button class="btn btn-secondary rounded-lg" type="submit">Submit</button>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </div>
    <main class="container">
        <section class="row text-center mt-5">
            <div class="col-sm-4 px-0">
                <img <?php echo "src=\"".$img_src."\"" ?> id="productImage">
            </div>
            <div class="col-sm-8 text-left">
                <header>
                    <h5><?php echo $name; ?></h5>
                    <small class="text-muted"><?php echo $developer; ?></small><br>
                    <span><i>$<?php echo $price; ?></i></span>
                </header>

                <section id="details" class="mt-3">
                    <section id="itemRating">
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-regular fa-star"></i>
                        <i>4.0 average based on <a id="num_reviews" href="#reviews">291 reviews</a></i>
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
            <p id="desc"><?php echo $description; ?></p>
        </section>
        <section id="reviews">
            <section class="row mt-5">
                <div class="col-sm px-0">
                    <h4>Reviews (29)</h4>
                    <hr>
                    <div class="row">
                        <div class="col-sm">
                            <div class="side">
                                <div>5 star</div>
                            </div>
                            <div class="middle">
                                <div class="bar-container" id="bar-container-5">
                                    <div class="bar-5"></div>
                                </div>
                            </div>
                            <div class="side right">
                                <div>150</div>
                            </div>
                            <div class="side">
                                <div>4 star</div>
                            </div>
                            <div class="middle">
                                <div class="bar-container" , id="bar-container-4">
                                    <div class="bar-4"></div>
                                </div>
                            </div>
                            <div class="side right">
                                <div>63</div>
                            </div>
                            <div class="side">
                                <div>3 star</div>
                            </div>
                            <div class="middle">
                                <div class="bar-container" , id="bar-container-3">
                                    <div class="bar-3"></div>
                                </div>
                            </div>
                            <div class="side right">
                                <div>15</div>
                            </div>
                            <div class="side">
                                <div>2 star</div>
                            </div>
                            <div class="middle">
                                <div class="bar-container" , id="bar-container-2">
                                    <div class="bar-2"></div>
                                </div>
                            </div>
                            <div class="side right">
                                <div>6</div>
                            </div>
                            <div class="side">
                                <div>1 star</div>
                            </div>
                            <div class="middle">
                                <div class="bar-container" , id="bar-container-1">
                                    <div class="bar-1"></div>
                                </div>
                            </div>
                            <div class="side right">
                                <div>20</div>
                            </div>
                        </div>
                    </div>
                    <button type="button" class="btn btn-secondary mt-4" data-toggle="modal" data-target="#reviewModal">Add Review</button>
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
                    <small class="ml-3"><i>29/07/2022</i></small>
                </section>
                <article class="row pt-3">
                    <p>Mechanics are very difficult compared to other games. I'm not perfect at them but when u get down that spray control it's quite satisfying, and the game play overall once getting down the skills is much better. Only thing is that the first bullet accuracy is sometimes quite frustrating. Other than that fantastic game would recommend. :D</p>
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
                    <small class="ml-3"><i>29/07/2022</i></small>
                </section>
                <article class="row pt-3">
                    <p>A good game ruined with one update because devs wanted some more money for their cigarettes, many people have been thrown under the bus after grinding for months, if not years, to get free prime, only to be a couple levels away before the cash grab update, which I like to call, that forces you to pay to play with a privileged userbase or tryhard adults who invest a fortune in their gaming equipment.</p>
                </article>
            </section>
        </section>
    </main>
    <?php include "footer.inc.php"; ?>
</body>