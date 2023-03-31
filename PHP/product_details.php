<!DOCTYPE html>
<html lang = "en">
    <?php
    global $product_id, $img_src, $name, $developer, $price, $video, $description,
    $avg_rating, $total_rating, $rating, $num_of_ratings;

    $url = "http://" . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
    $url_components = parse_url($url);
    parse_str($url_components['query'], $params);
    $product_id = $params["productId"];

// Create database connection.
    $config = parse_ini_file('../../private/db-config.ini');
    $conn = new mysqli($config['servername'], $config['username'], $config['password'], $config['dbname']);

    if ($conn->connect_error) {
        echo "Connection failed";
    } else {
        // Prepare the statement:
        $stmt1 = $conn->prepare("SELECT * FROM playpulse.products WHERE product_id = ?;");
        $stmt1->bind_param("i", $product_id);
        $stmt1->execute();
        $result1 = $stmt1->get_result();
        if ($result1->num_rows > 0) {
            while ($row1 = $result1->fetch_assoc()) {
                $name = $row1["name"];
                $developer = $row1["developer"];
                $price = $row1["price"];
                $description = $row1["description"];
                $img_src = $row1["image"];
                $video = $row1["video_url"];
            }
        } else {
            echo "<h1>No rows fetched</h1>";
        }
        $stmt1->close();
        $stmt2 = $conn->prepare("SELECT count(review_id) as count_reviews, avg(rating) as avg_rating FROM playpulse.reviews WHERE product_id = $product_id;");
        $stmt2->bind_param("i", $product_id);
        $stmt2->execute();
        $result2 = $stmt2->get_result();
        if ($result2->num_rows > 0) {
            while ($row2 = $result2->fetch_assoc()) {
                $total_rating = $row2["total_rating"];
                $rating = $row2["rating"];
                $num_of_ratings = $row2["count_reviews"];
                $avg_rating = number_format($row2["avg_rating"], 2); // Round the average rating value to 2 decimal places
                $rating_rounded = round($avg_rating * 2) / 2; // Round the rating value to the nearest half
                $solid_stars = floor($rating_rounded); // Get the integer part of the rounded rating value
                $has_half_star = ($rating_rounded - $solid_stars) >= 0.5; // Determine if the rounded rating value has a half star
//                $rating_percentage = ($avg_rating / 5) * 100;
//                if ($rating_percentage >= 90) {
//                    $solid_stars = 5;
//                } else if ($rating_percentage >= 80) {
//                    $solid_stars = 4;
//                } else if ($rating_percentage >= 60) {
//                    $solid_stars = 3;
//                } else if ($rating_percentage >= 40) {
//                    $solid_stars = 2;
//                } else if ($rating_percentage >= 20) {
//                    $solid_stars = 1;
//                } else {
//                    $solid_stars = 0;
//                }
            }
        } else {
            echo "<h1>No rows fetched</h1>";
        }
        $stmt2->close();
        $stmt3 = $conn->prepare("SELECT count(review_id) as count_reviews, rating FROM playpulse.reviews WHERE product_id = $product_id GROUP BY rating ORDER BY rating DESC;");
        $stmt3->bind_param("i", $product_id);
        $stmt3->execute();
        $result3 = $stmt3->get_result();
        $data = array();
        if ($result3->num_rows > 0) {
            while ($row3 = $result3->fetch_assoc()) {
                $data[] = $row3;
            }
        }
        $stmt3->close();
        $conn->close();
    }
    ?>
    <head>
        <?php include "head.inc.php"; ?>
        <link rel="stylesheet" href="css/product_details.css">
        <title>PlayPulse - <?php echo $name; ?></title>
        <script defer src="js/review.js"></script>
    </head>

    <body>
        <?php include "nav.inc.php" ?>

        <div class="modal fade" id="reviewModal">
            <div class="modal-dialog">
                <div class="modal-content">

                    <div class="modal-header">
                        <h4 class="modal-title">Review: <?php echo $name; ?></h4>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">&times;</button>
                    </div>

                    <!-- Modal body -->
                    <div class="modal-body">
                        <form class="mt-3" action="process_review.php" method="POST">
                            <div class="form-group">
                                <input class="form-control" type="text" id="productId" name="productId" <?php echo "value=\"" . $product_id . "\"" ?> hidden>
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
                            <span class="charLeft" id="charLeft">1000 characters remaining</span>
                            <div class="text-center mt-5">
                                <button class="btn btn-secondary rounded-lg" type="submit">Submit</button>
                            </div>
                        </form>
                    </div>

                </div>
            </div>
        </div>

        <main class="container">
            <div class="row text-center mt-5">
                <div class="col-sm-4 px-0">
                    <img <?php echo "src=\"" . $img_src . "\"" ?> id="productImage" alt=<?php $str = str_replace(' ', '', $name);
        echo "$str"; ?> >
                </div>
                <div class="col-sm-8 text-left">
                    <header>
                        <h5><?php echo $name; ?></h5>
                        <small class="text-muted"><?php echo $developer; ?></small><br>
                        <span><i>$<?php echo $price; ?></i></span>
                    </header>

                    <div id="details" class="mt-3">
                        <div id="itemRating">
                            <?php
                            for ($i = 0; $i < $solid_stars; $i++) {
                                echo "<i class=\"fa-solid fa-star\"></i>";
                            }
                            if ($has_half_star) {
                                echo "<i class=\"fa-solid fa-star-half-alt\"></i>";
                                for ($i = 0; $i < 5 - $solid_stars - 1; $i++) {
                                    echo "<i class=\"fa-regular fa-star\"></i>";
                                }
                            } else {
                                for ($i = 0; $i < 5 - $solid_stars; $i++) {
                                    echo "<i class=\"fa-regular fa-star\"></i>";
                                }
                            }
                            ?> 
                            <i><?php echo $avg_rating; ?> average based on <a id="num_reviews" href="#reviews"><?php echo $num_of_ratings . " reviews"; ?></a></i>
                        </div>
                    </div>


                    <div class="headerButtons mt-5">
                        <?php
                        if ($_SESSION["loggedin"]) {
                            echo"<a href=\"processOrder.php?productId=" . $product_id . "\"><button type=\"button\" id=\"cartButton\" class=\"addBtn btn btn-secondary mt-auto\">Add To Cart</button></a>";
                        }
                        ?>

                        <button type="button" id="reviewBtn" class="addBtn btn btn-secondary mt-auto"><a href="#review_content">View Reviews</a></button>
                    </div>
                </div>
            </div>

            <div class="row text-center mt-5">
                <div class="embed-responsive embed-responsive-16by9">
                    <iframe class="embed-responsive-item" src=<?php echo $video; ?> allowfullscreen></iframe>
                </div>
                <p id="desc"><?php echo $description; ?></p>
            </div>
            <div id="reviews">
                <div class="row mt-5">
                    <div class="col-sm px-0">
                        <h4><?php
                            echo "Reviews(" . $num_of_ratings . ")";
                            while (!empty($data)) {
                                $individual_row = array_shift($data);
                                if ($individual_row["rating"] == 5) {
                                    $num_of_five_stars = $individual_row["count_reviews"];
                                    $individual_row = array_shift($data);
                                }
                                if ($individual_row["rating"] == 4) {
                                    $num_of_four_stars = $individual_row["count_reviews"];
                                    $individual_row = array_shift($data);
                                }
                                if ($individual_row["rating"] == 3) {
                                    $num_of_three_stars = $individual_row["count_reviews"];
                                    $individual_row = array_shift($data);
                                }
                                if ($individual_row["rating"] == 2) {
                                    $num_of_two_stars = $individual_row["count_reviews"];
                                    $individual_row = array_shift($data);
                                }
                                if ($individual_row["rating"] == 1) {
                                    $num_of_one_stars = $individual_row["count_reviews"];
                                    $individual_row = array_shift($data);
                                }
                            }
                            $percentage_of_five = ($num_of_five_stars / $num_of_ratings) * 100;
                            $percentage_of_four = ($num_of_four_stars / $num_of_ratings) * 100;
                            $percentage_of_three = ($num_of_three_stars / $num_of_ratings) * 100;
                            $percentage_of_two = ($num_of_two_stars / $num_of_ratings) * 100;
                            $percentage_of_one = ($num_of_one_stars / $num_of_ratings) * 100;
                            ?></h4>
                        <hr>

                        <div class="row">
                            <div class="col-sm">
                                <div class="side">
                                    <div>5 star</div>
                                </div>
                                <div class="middle">
                                    <div class="bar-container">
                                        <div class="bar-5" style="width: <?php echo $percentage_of_five; ?>%;"></div>
                                    </div>
                                </div>
                                <div class="side right">
                                    <div><?php
                                        if ($num_of_five_stars == 0) {
                                            echo 0;
                                        } else {
                                            echo $num_of_five_stars;
                                        }
                                        ?></div>
                                </div>
                                <div class="side">
                                    <div>4 star</div>
                                </div>
                                <div class="middle">
                                    <div class="bar-container">
                                        <div class="bar-4" style="width: <?php echo $percentage_of_four; ?>%;"></div>
                                    </div>
                                </div>
                                <div class="side right">
                                    <div><?php
                                        if ($num_of_four_stars == 0) {
                                            echo 0;
                                        } else {
                                            echo $num_of_four_stars;
                                        }
                                        ?></div>
                                </div>
                                <div class="side">
                                    <div>3 star</div>
                                </div>
                                <div class="middle">
                                    <div class="bar-container">
                                        <div class="bar-3 " style="width: <?php echo $percentage_of_three; ?>%;"></div>
                                    </div>
                                </div>
                                <div class="side right">
                                    <div><?php
                                        if ($num_of_three_stars == 0) {
                                            echo 0;
                                        } else {
                                            echo $num_of_three_stars;
                                        }
                                        ?></div>
                                </div>
                                <div class="side">
                                    <div>2 star</div>
                                </div>
                                <div class="middle">
                                    <div class="bar-container">
                                        <div class="bar-2" style="width: <?php echo $percentage_of_two; ?>%;"></div>
                                    </div>
                                </div>
                                <div class="side right">
                                    <div><?php
                                        if ($num_of_two_stars == 0) {
                                            echo 0;
                                        } else {
                                            echo $num_of_two_stars;
                                        }
                                        ?></div>
                                </div>
                                <div class="side">
                                    <div>1 star</div>
                                </div>
                                <div class="middle">
                                    <div class="bar-container">
                                        <div class="bar-1" style="width: <?php echo $percentage_of_one; ?>%;"></div>
                                    </div>
                                </div>
                                <div class="side right">
                                    <div><?php
                                        if ($num_of_one_stars == 0) {
                                            echo 0;
                                        } else {
                                            echo $num_of_one_stars;
                                        }
                                        ?></div>
                                </div>
                            </div>
                        </div>
                        <?php
                        if ($_SESSION["loggedin"]) {
                            echo "<button type=\"button\" class=\"btn btn-secondary mt-4\" data-toggle=\"modal\" data-target=\"#reviewModal\">Add Review</button>";
                        }
                        ?>
                    </div>
                </div>
                <?php
                global $review, $lname, $pfp, $comment_date;
                $url = "http://" . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
                $url_components = parse_url($url);
                parse_str($url_components['query'], $params);
                $product_id = $params["productId"];

// Create database connection.
                $config = parse_ini_file('../../private/db-config.ini');
                $conn = new mysqli($config['servername'], $config['username'], $config['password'], $config['dbname']);

                if ($conn->connect_error) {
                    echo "Connection failed";
                } else {
                    // Prepare the statement:
                    $stmt3 = $conn->prepare("SELECT * from playpulse.playpulse_members INNER JOIN playpulse.reviews ON playpulse_members.member_id = reviews.member_id WHERE product_id = ?;");
                    $stmt3->bind_param("i", $product_id);
                    $stmt3->execute();
                    $result3 = $stmt3->get_result();
                    echo "<div id=\"review_content\" class=\"mt-5\">";
                    if ($result3->num_rows > 0) {
                        while ($row3 = $result3->fetch_assoc()) {
                            $member_id = $row3["member_id"];
                            $review_id = $row3["review_id"];
                            $review = $row3["review"];
                            $lname = $row3["lname"];
                            $pfp = $row3["profile_pic"];
                            $comment_date = $row3["date_added"];
                            $rating = $row3["rating"];
                            echo "<figure class=\"row text-left\">";
                            echo "<div class=\"col-sm-2 px-0\">";
                            echo "<img src= $pfp class=\"profile_pic\" alt=\"profilepicture\">";
                            echo "</div><div class=\"col-sm-10 my-auto\"><p><b>$lname</b></p></div>";
                            echo "</figure>
                <div class=\"row\">";
                            for ($i = 0; $i < $rating; $i++) {
                                echo "<i class=\"fa-solid fa-star\"></i>";
                            }
                            echo "<small class=\"ml-3\"><i>$comment_date</i></small>
                </div>
                <div class=\"row pt-3\">
                    <p> $review </p>
                </div>";
                            if ($_SESSION["user_id"] == $member_id) {
                                echo" <div class =\"row mt-4\" >
                                    <div class=\col-6\">
                                    <button type=\"button\" class=\"btn btn-secondary mt-4\" data-toggle=\"modal\" data-target=\"#editReviewModal\"
                data-review=\"$review\" data-rating=\"$rating\" data-reviewid=\"$review_id\">Edit Review
                    </button>
                    </div>
                <div class =\"col-6\" >
                <button type=\"button\" class=\"btn btn-secondary mt-4\" data-toggle=\"modal\" data-target=\"#deleteReviewModal\"
                data-deletereviewid=\"$review_id\">Delete Review</button>
                    </div>
                    </div>
                </div>";
                            }
                        }
                    } else {
                        echo "<div id=\"review_empty\" class=\"mt-5\">";
                        echo "<figure class=\"row text-left\">";
                        echo "<h1>No reviews yet!</h1>";
                        echo "<div class=\"row\">";
                    }
                    $stmt3->close();
                }
                $conn->close();
                ?>
            </div>
            </div>
        </main>

        <div class="modal fade" id="editReviewModal">
            <div class="modal-dialog">
                <div class="modal-content">

                    <div class="modal-header">
                        <h4 class="modal-title">Review: <?php echo $name; ?></h4>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">&times;</button>
                    </div>

                    <!-- Modal body -->
                    <div class="modal-body">
                        <form class="mt-3" action="edit_review.php" method="POST">
                            <div class="form-group">
                                <input class="form-control" type="text" id="productid" name="productid" <?php echo "value=\"" . $product_id . "\"" ?> hidden>
                                <input class="form-control" type="text" id="reviewID" name="reviewID" hidden>
                            </div>
                            <div class="editrating">
                                <input type="radio" id="5☆" name="editrating" value="5">
                                <label for="5☆">☆</label>
                                <input type="radio" id="4☆" name="editrating" value="4">
                                <label for="4☆">☆</label>
                                <input type="radio" id="3☆" name="editrating" value="3">
                                <label for="3☆">☆</label>
                                <input type="radio" id="2☆" name="editrating" value="2">
                                <label for="2☆">☆</label>
                                <input type="radio" id="1☆" name="editrating" value="1">
                                <label for="1☆">☆</label>
                            </div>
                            <div class="form-group">
                                <label for="review">Write a review:</label>
                                <textarea class="form-control" id="editReview" name="review" rows="10" 
                                          maxlength="1000" required></textarea>
                            </div>
                            <span class="charLeft" id="characterLeft">1000 characters remaining</span>
                            <div class="text-center mt-5">
                                <button class="btn btn-secondary rounded-lg" type="submit">Submit</button>
                            </div>
                        </form>
                    </div>

                </div>
            </div>
        </div>

        <div class="modal fade" id="deleteReviewModal">
            <div class="modal-dialog">
                <div class="modal-content">

                    <div class="modal-header">
                        <h4 class="modal-title">Review: <?php echo $name; ?></h4>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">&times;</button>
                    </div>

                    <!-- Modal body -->
                    <div class="modal-body">
                        <p>Are you sure you want to delete this comment?</p>
                    </div>
                    <div class="modal-footer">
                        <form class="mt-3" action="delete_review.php" method="POST">
                            <div class="form-group">
                                <input class="form-control" type="text" id="productID" name="productID" <?php echo "value=\"" . $product_id . "\"" ?> hidden>
                                <input class="form-control" type="text" id="deleteReviewID" name="deleteReviewID" hidden>
                            </div>
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">No</button>
                            <button type="submit" class="btn btn-primary">Yes</button>
                        </form>
                    </div>    
                </div>

            </div>
        </div>

<?php include "footer.inc.php"; ?>
    </body>
</html>