<!doctype html>
<html lang="en">
    <head>
        <?php include "head.inc.php"; ?>
        <link rel="stylesheet" href="css/main.css">
        <script defer src="js/products.js"></script>
        <script defer src="js/totop.js"></script>
        <title>PlayPulse - Home</title>
    </head>

    <body>
        <?php include "nav.inc.php" ?>

        <main>
            <div id="myCarousel" class="carousel slide" data-ride="carousel">
                <div class="carousel-inner">
                    <div class="carousel-item active">
                        <img src="images/cinematicsSlide.png" class="d-block w-100" alt="Sample">
                    </div>
                    <div class="carousel-item">
                        <img src="images/codSlide.png" class="d-block w-100" alt="Call of Duty">
                    </div>
                    <div class="carousel-item">
                        <img src="images/fortniteSlide.png" class="d-block w-100" alt="Fortnite">
                    </div>
                    <div class="carousel-item">
                        <img src="images/valorantSlide.png" class="d-block w-100" alt="Valorant">
                    </div>
                </div>
            </div>

            <!-- new in stock list -->
            <div id="newInStock" class="newstock">
                <header class="mt-8 mb-8 text-center">
                    <h2>Latest Stock</h2>
                </header>
                <div class="container">
                    <div class="row text-left justify-content-center mt-3" id="productContainer">
                        <?php
                        // Create database connection.
                        $config = parse_ini_file('../../private/db-config.ini');
                        $conn = new mysqli($config['servername'], $config['username'],
                                $config['password'], $config['dbname']);

                        // Check connection
                        if ($conn->connect_error) {
                            echo "Connection failed";
                        } else {
                            // Prepare the statement:
                            $stmt = $conn->prepare("SELECT p.*, r.avg_rating FROM playpulse.products p "
                                    . "LEFT JOIN (SELECT product_id, AVG(rating) as avg_rating "
                                    . "FROM playpulse.reviews "
                                    . "GROUP BY product_id) r ON p.product_id = r.product_id "
                                    . "ORDER BY creation_dt DESC LIMIT 4;");

                            $stmt->execute();
                            $result = $stmt->get_result();
                            if ($result->num_rows > 0) {
                                while ($row = $result->fetch_assoc()) {
                                    echo "<div class='card col mr-4 ml-4 pt-3' data-price='" . $row["price"] . "' data-rating='" . number_format($row["avg_rating"], 2) . "'>";
                                    echo "<figure class=\"imgContainer\">";
                                    echo "<a href=\"product_details.php?productId=" . $row["product_id"] . "\">";
                                    echo "<img class=\"itemImg\" src=\"" . $row["image"] . "\" />";
                                    echo "<div class=\"hidden-text\"><p>" . $row["summary"] . "</p></div>";
                                    echo "</a></figure>";
                                    echo "<div class=\"card-body px-0 mt-0 d-flex flex-column\">";
                                    echo "<small class=\"itemBrand\">" . $row["developer"] . "</small>";
                                    echo "<h6 class=\"itemName\">" . $row["name"] . "</h6>";
                                    echo "<p class=\"itemRating\"><i class=\"fa fa-star\"></i> " . number_format($row["avg_rating"], 2) . "</p>";
                                    echo "<p class=\"itemPrice\"><i>SGD " . $row["price"] . "</i></p>";
                                    echo "<a href=\"product_details.php?productId=" . $row["product_id"] . "\"><button type=\"button\" class=\"showDetailsBtn btn btn-info mt-auto w-100\">View Product</button></a>";
                                    if (isset($_SESSION["loggedin"])) {
                                        if ($_SESSION["loggedin"]) {
                                            echo "<a href=\"processOrder.php?productId=" . $row["product_id"] . "\"><button type=\"button\" class=\"addBtn btn btn-secondary mt-2 w-100\">Add To Cart</button></a>";
                                        }
                                    }
                                    echo "</div></div>";
                                }
                            } else {
                                echo "<h1>No rows fetched</h1>";
                            }
                            $stmt->close();
                        }
                        $conn->close();
                        ?>
                    </div>
                </div>
                <div class="container">
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="products.php" class="btn btn-lg" tabindex="-1" role="button">View More >></a>                
                    </div>
                </div>
            </div>

            <!-- news-->
            <div class="container-fluid bg-dark">
                <div id="news" class="news">
                    <header class="mt-8 mb-8 text-center text-white">
                        <h2>News</h2>
                    </header>
                    <div class="container-fluid d-flex justify-content-center">
                        <div class="card mb-3 bg-dark text-white" style="min-height: 400px;">
                            <div class="row g-0">
                                <div class="col-md-5">
                                    <img src="images/valorantNews.png" class="img-fluid rounded-start" alt="News1">
                                </div>
                                <div class="col-md-2">

                                </div>
                                <div class="col-md-5">
                                    <div class="card-body">
                                        <h5 class="card-title">New DLC for 'Cyber Revolution' introduces playable cyborg character</h5>
                                        <p class="card-text">we can see that the popular game 'Cyber Revolution' has released a new downloadable content (DLC) that introduces a playable cyborg character to the game. This means that players can now take control of a character that has a mixture of human and machine parts, which can give them unique abilities and strengths. The addition of this new character can also bring a fresh perspective to the game's mechanics and storyline, as players can explore the world of 'Cyber Revolution' in a new way.</p>
                                        <p class="card-text"><small class="text-muted">Last updated 3 mins ago</small></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="container-fluid d-flex justify-content-center ">
                        <div class="card mb-3 bg-dark text-white" style="min-height: 400px;">
                            <div class="row g-0">
                                <div class="col-md-5">
                                    <div class="card-body">
                                        <h5 class="card-title">Upcoming 'Mythical Kingdoms' update adds dragons and new quests</h5>
                                        <p class="card-text"> the game 'Mythical Kingdoms' is going to release an update that adds dragons and new quests to the game. This means that players can expect to encounter mythical creatures like dragons in the game, which can provide them with new challenges and rewards. The addition of new quests can also give players more things to do and explore in the game's world. Overall, this update can provide a fresh experience for players who have been playing the game for a while, and can attract new players who are interested in the mythical world of 'Mythical Kingdoms'.</p>
                                        <p class="card-text"><small class="text-muted">Last updated 3 mins ago</small></p>
                                    </div>
                                </div>
                                <div class="col-md-2">

                                </div>
                                <div class="col-md-5">
                                    <img src="images/fortniteNews.png" class="img-fluid rounded-start" alt="news2">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <button
                type="button"
                class="btn btn-danger btn-floating btn-lg"
                id="btn-back-to-top"
                >
                <i class="fas fa-arrow-up"></i>
            </button>
        </main>

        <?php include "footer.inc.php"; ?>
    </body>
</html>