<head>
    <?php include "head.inc.php"; ?>
    <link rel="stylesheet" href="css/products.css">
    <script defer src="js/products.js"></script>
    <title>PlayPulse - Products</title>
</head>

<body>
    <?php include "nav.inc.php" ?>

    <header class="mt-4 text-center">
        <h2>Products</h2>
        <form class="form-inline my-5 my-lg-0 mx-3 justify-content-center">
            <input class="form-control my-3" type="text" name="" id="find" placeholder="Search products here"
                onkeyup="search()" style="width: 950px;">
        </form>
    </header>

    <main class="container">
        <button id="filterBtn" class="btn btn-info" type="button" data-toggle="collapse" data-target="#filter" aria-expanded="false" aria-controls="filter">
            <i class="fa-solid fa-filter"></i>
        </button>
        <div class="container collapse mt-3" id="filter">
            <form class="row justify-content-center">
                <div class="form-group col-sm-2">
                    <label for="brand">Brand/Developer</label>
                    <select class="form-control" id="brand">
                        <option value="">All</option>
                        <option value="343 industries">343 Industries</option>
                        <option value="activision">Activision</option>
                        <option value="blizzard ent.">Blizzard Ent</option>
                        <option value="hidden path ent.">Hidden Path Ent</option>
                        <option value="mojang studios">Mojang Studios</option>
                        <option value="riot games">Riot Games</option>
                        <option value="ubisoft">Ubisoft</option>
                    </select>
                </div>
                <div class="form-group col-sm-2">
                    <label for="price">Price Range</label>
                    <select class="form-control" id="price">
                        <option value="">All</option>
                        <option value="0-20">$0 - $20</option>
                        <option value="20-40">$20 - $40</option>
                        <option value="40-60">$40 - $60</option>
                        <option value="60-80">$60 - $80</option>
                        <option value="80-100">$80 - $100</option>
                    </select>
                </div>
                <div class="form-group col-sm-2">
                    <label for="rating">Rating</label>
                    <select class="form-control" id="rating">
                        <option value="">All</option>
                        <option value="5">5 stars</option>
                        <option value="4">4 stars</option>
                        <option value="3">3 stars</option>
                        <option value="2">2 stars</option>
                        <option value="1">1 star</option>
                    </select>
                </div>
            </form>
        </div>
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
                    $stmt = $conn->prepare("SELECT * FROM playpulse.products;");

                    // Bind & execute the query statement:
                    $stmt->bind_param("s", $_SESSION['user_id']);
                    $stmt->execute();
                    $result = $stmt->get_result();
                    if ($result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()){
                            echo "<div class='card col mr-4 ml-4 pt-3' data-price='".$row["price"]."' data-rating='4.5'>";
                            echo "<figure class=\"imgContainer\">";
                            echo "<a href=\"product_details.php\">";
                            echo "<img class=\"itemImg\" src=\"".$row["image"]."\" />";
                            echo "<div class=\"hidden-text\"><p>".$row["summary"]."</p></div>";
                            echo "</a></figure>";
                            echo "<div class=\"card-body px-0 mt-0 d-flex flex-column\">";
                            echo "<small class=\"itemBrand\">".$row["developer"]."</small>";
                            echo "<h6 class=\"itemName\">".$row["name"]."</h6>";
                            echo "<small class=\"itemRating\"><i class=\"fa fa-star\"></i> 4.5</small>";
                            echo "<p class=\"itemPrice\"><i>USD $".$row["price"]."</i></p>";
                            echo "<button type=\"button\" class=\"showDetailsBtn btn btn-info mt-auto\"><a href=\"product_details.php?productId=".$row["product_id"]."\">View Product</a></button>";
                            echo "<button type=\"button\" class=\"addBtn btn btn-secondary mt-2\">Add To Cart</button>";
                            echo "</div></div>";
                        }
                    } else {
                        echo "<h1>No rows fetched</h1>";
                    }
                    $stmt->close();
                }
                $conn->close();
            ?>
<!--            <div class="card col mr-4 ml-4 pt-3" data-price="10" data-rating="4.5">
                <figure class="imgContainer">
                    <a href="product_details.php">
                        <img class="itemImg" src="images/fortnite.png" />
                        <div class="hidden-text">
                            <p>
                                In the fourth chapter of Fortnite's battle royale, go forth in a new realm and  
                            </p>
                        </div>
                    </a>
                </figure>
                <div class="card-body px-0 mt-0 d-flex flex-column">
                    <small class="itemBrand">Riot Games</small>
                    <h6 class="itemName">Fortnite</h6>
                    <small class="itemRating"><i class="fa fa-star"></i> 4.5</small>
                    <p class="itemPrice"><i>USD $10.00</i></p>
                    <button type="button" class="showDetailsBtn btn btn-info mt-auto"><a href="product_details.php">View Product</a></button>
                    <button type="button" class="addBtn btn btn-secondary mt-2">Add To Cart</button>
                </div>
            </div>
            <div class="card col mr-4 ml-4 pt-3" data-price="59.99" data-rating="4">
                <figure class="imgContainer">
                    <a href="product_details.php"><img class="itemImg" src="images/cod.png" />
                        <div class="hidden-text">
                            <p>
                                In the fourth chapter of Fortnite's battle royale, go forth in a new realm and  
                            </p>
                        </div></a>
                </figure>
                <div class="card-body px-0 mt-0 d-flex flex-column">
                    <small class="itemBrand">Activision</small>
                    <h6 class="itemName">Call of Duty: Infinite Warfare</h6>
                    <small class="itemRating"><i class="fa fa-star"></i> 4</small>
                    <p class="itemPrice"><i>USD $59.99</i></p>
                    <button type="button" class="showDetailsBtn btn btn-info mt-auto"><a href="product_details.php">View Product</a></button>
                    <button type="button" class="addBtn btn btn-secondary mt-2">Add To Cart</button>
                </div>
            </div>
            <div class="card col mr-4 ml-4 pt-3" data-price="20" data-rating="5">
                <figure class="imgContainer">
                    <a href="product_details.php"><img class="itemImg" src="images/valorant.png" />
                        <div class="hidden-text">
                            <p>
                                In the fourth chapter of Fortnite's battle royale, go forth in a new realm and  
                            </p>
                        </div></a>
                </figure>
                <div class="card-body px-0 mt-0 d-flex flex-column">
                    <small class="itemBrand">Riot Games</small>
                    <h6 class="itemName">Valorant</h6>
                    <small class="itemRating"><i class="fa fa-star"></i> 5</small>
                    <p class="itemPrice"><i>USD $20.00</i></p>
                    <button type="button" class="showDetailsBtn btn btn-info mt-auto"><a href="product_details.php">View Product</a></button>
                    <button type="button" class="addBtn btn btn-secondary mt-2">Add To Cart</button>
                </div>
            </div>
            <div class="card col mr-4 ml-4 pt-3" data-price="20" data-rating="3.9">
                <figure class="imgContainer">
                    <a href="product_details.php"><img class="itemImg" src="images/csgo.png" />
                        <div class="hidden-text">
                            <p>
                                In the fourth chapter of Fortnite's battle royale, go forth in a new realm and  
                            </p>
                        </div></a>
                </figure>
                <div class="card-body px-0 mt-0 d-flex flex-column">
                    <small class="itemBrand">Hidden Path Ent.</small>
                    <h6 class="itemName">Counter Strike: Global Offensive</h6>
                    <small class="itemRating"><i class="fa fa-star"></i> 3.9</small>
                    <p class="itemPrice"><i>USD $20.00</i></p>
                    <button type="button" class="showDetailsBtn btn btn-info mt-auto"><a href="product_details.php">View Product</a></button>
                    <button type="button" class="addBtn btn btn-secondary mt-2">Add To Cart</button>
                </div>
            </div>
            <div class="card col mr-4 ml-4 pt-3" data-price="17" data-rating="2.5">
                <figure class="imgContainer">
                    <a href="product_details.php"><img class="itemImg" src="images/halo.png" />
                        <div class="hidden-text">
                            <p>
                                In the fourth chapter of Fortnite's battle royale, go forth in a new realm and  
                            </p>
                        </div></a>
                </figure>
                <div class="card-body px-0 mt-0 d-flex flex-column">
                    <small class="itemBrand">343 Industries</small>
                    <h6 class="itemName">Halo</h6>
                    <small class="itemRating"><i class="fa fa-star"></i> 2.5</small>
                    <p class="itemPrice"><i>USD $17.00</i></p>
                    <button type="button" class="showDetailsBtn btn btn-info mt-auto"><a href="product_details.php">View Product</a></button>
                    <button type="button" class="addBtn btn btn-secondary mt-2">Add To Cart</button>
                </div>
            </div>
            <div class="card col mr-4 ml-4 pt-3" data-price="33" data-rating="0">
                <figure class="imgContainer">
                    <a href="product_details.php"><img class="itemImg" src="images/rainbow.png" />
                        <div class="hidden-text">
                            <p>
                                In the fourth chapter of Fortnite's battle royale, go forth in a new realm and  
                            </p>
                        </div></a>
                </figure>
                <div class="card-body px-0 mt-0 d-flex flex-column">
                    <small class="itemBrand">Ubisoft</small>
                    <h6 class="itemName">Rainbow Six: Siege</h6>
                    <small class="itemRating"><i class="fa fa-star"></i> 0</small>
                    <p class="itemPrice"><i>USD $33.00</i></p>
                    <button type="button" class="showDetailsBtn btn btn-info mt-auto"><a href="product_details.php">View Product</a></button>
                    <button type="button" class="addBtn btn btn-secondary mt-2">Add To Cart</button>
                </div>
            </div>
            <div class="card col mr-4 ml-4 pt-3" data-price="55" data-rating="5">
                <figure class="imgContainer">
                    <a href="product_details.php"><img class="itemImg" src="images/minecraft.png" />
                        <div class="hidden-text">
                            <p>
                                In the fourth chapter of Fortnite's battle royale, go forth in a new realm and  
                            </p>
                        </div></a>
                </figure>
                <div class="card-body px-0 mt-0 d-flex flex-column">
                    <small class="itemBrand">Mojang Studios</small>
                    <h6 class="itemName">Minecraft</h6>
                    <small class="itemRating"><i class="fa fa-star"></i> 5</small>
                    <p class="itemPrice"><i>USD $55.00</i></p>
                    <button type="button" class="showDetailsBtn btn btn-info mt-auto"><a href="product_details.php">View Product</a></button>
                    <button type="button" class="addBtn btn btn-secondary mt-2">Add To Cart</button>
                </div>
            </div>
            <div class="card col mr-4 ml-4 pt-3" data-price="59" data-rating="1">
                <figure class="imgContainer">
                    <a href="product_details.php"><img class="itemImg" src="images/assassin.png" />
                        <div class="hidden-text">
                            <p>
                                In the fourth chapter of Fortnite's battle royale, go forth in a new realm and  
                            </p>
                        </div></a>
                </figure>
                <div class="card-body px-0 mt-0 d-flex flex-column">
                    <small class="itemBrand">Ubisoft</small>
                    <h6 class="itemName">Assassin's Creed Mirage</h6>
                    <small class="itemRating"><i class="fa fa-star"></i> 1</small>
                    <p class="itemPrice"><i>USD $59.00</i></p>
                    <button type="button" class="showDetailsBtn btn btn-info mt-auto"><a href="product_details.php">View Product</a></button>
                    <button type="button" class="addBtn btn btn-secondary mt-2">Add To Cart</button>
                </div>
            </div>
            <div class="card col mr-4 ml-4 pt-3" data-price="29.99" data-rating="0">
                <figure class="imgContainer">
                    <a href="product_details.php"><img class="itemImg" src="images/ruinedking.png" />
                        <div class="hidden-text">
                            <p>
                                In the fourth chapter of Fortnite's battle royale, go forth in a new realm and  
                            </p>
                        </div></a>
                </figure>
                <div class="card-body px-0 mt-0 d-flex flex-column">
                    <small class="itemBrand">Riot Games</small>
                    <h6 class="itemName">Ruined King: A League of Legends Story</h6>
                    <small class="itemRating"><i class="fa fa-star"></i> 0</small>
                    <p class="itemPrice"><i>USD $29.99</i></p>
                    <button type="button" class="showDetailsBtn btn btn-info mt-auto"><a href="product_details.php">View Product</a></button>
                    <button type="button" class="addBtn btn btn-secondary mt-2">Add To Cart</button>
                </div>
            </div>
            <div class="card col mr-4 ml-4 pt-3" data-price="14.99" data-rating="2.9">
                <figure class="imgContainer">
                    <a href="product_details.php"><img class="itemImg" src="images/racoon.png" />
                        <div class="hidden-text">
                            <p>
                                In the fourth chapter of Fortnite's battle royale, go forth in a new realm and  
                            </p>
                        </div></a>
                </figure>
                <div class="card-body px-0 mt-0 d-flex flex-column">
                    <small class="itemBrand">Hidden Path Ent.</small>
                    <h6 class="itemName">Racoon Lagoon</h6>
                    <small class="itemRating"><i class="fa fa-star"></i> 2.9</small>
                    <p class="itemPrice"><i>USD $14.99</i></p>
                    <button type="button" class="showDetailsBtn btn btn-info mt-auto"><a href="product_details.php">View Product</a></button>
                    <button type="button" class="addBtn btn btn-secondary mt-2">Add To Cart</button>
                </div>
            </div>
            <div class="card col mr-4 ml-4 pt-3" data-price="29.99" data-rating="3.6">
                <figure class="imgContainer">
                    <a href="product_details.php"><img class="itemImg" src="images/reforged.png" />
                        <div class="hidden-text">
                            <p>
                                In the fourth chapter of Fortnite's battle royale, go forth in a new realm and  
                            </p>
                        </div></a>
                </figure>
                <div class="card-body px-0 mt-0 d-flex flex-column">
                    <small class="itemBrand">Blizzard Ent.</small>
                    <h6 class="itemName">Warcraft III: Reforged</h6>
                    <small class="itemRating"><i class="fa fa-star"></i> 3.6</small>
                    <p class="itemPrice"><i>USD $29.99</i></p>
                    <button type="button" class="showDetailsBtn btn btn-info mt-auto"><a href="product_details.php">View Product</a></button>
                    <button type="button" class="addBtn btn btn-secondary mt-2">Add To Cart</button>
                </div>
            </div>-->
        </div>
    </main>

    <!-- pagination -->
    <nav aria-label="Page navigation">
        <ul class="pagination justify-content-center">
            <li class="page-item">
                <a class="page-link" href="#" tabindex="-1" aria-label="Previous">
                    <span aria-hidden="true">&laquo;</span>
                    <span class="sr-only">Previous</span>
                </a>
            </li>
            <li class="page-item">
                <a class="page-link" href="#" aria-label="Next">
                    <span aria-hidden="true">&raquo;</span>
                    <span class="sr-only">Next</span>
                </a>
            </li>
        </ul>
    </nav>

    <?php include "footer.inc.php"; ?>
</body>