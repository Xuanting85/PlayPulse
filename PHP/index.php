<head>
    <?php include "head.inc.php"; ?>
    <link rel="stylesheet" href="css/main.css">
    <title>PlayPulse - Home</title>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.3/jquery.min.js"></script>
    <!--jQuery-->
    <script defer src="https://code.jquery.com/jquery-3.4.1.min.js" 
            integrity="sha256-CSXorXvZcTkaix6Yvo6HppcZGetbYMGWSFlBw8HfCJo=" 
            crossorigin="anonymous">
    </script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-GLhlTQ8iRABdZLl6O3oVMWSktQOp6b7In1Zl3/Jr59b6EGGoI1aFkw7cmDA6j6gD" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js" integrity="sha384-w76AqPfDkMBDXo30jS1Sgez6pr3x5MlQ1ZAGC+nuZB+EYdgRZgiwxhTBTkF7CXvN" crossorigin="anonymous"></script>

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
    <?php include "nav.inc.php" ?>

    <!-- <div id="myCarousel" class="carousel slide" data-ride="carousel">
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
    </div> -->
    <main style="border: 1px solid black; ">
        <div id="carouselExampleSlidesOnly" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-inner">
              <div class="carousel-item active">
                <img src="images/01-cinematicstill007-3840x2160-3840x2160-7a8c3ecb0909.jpg" class="d-block w-100" alt="...">
                <div class="carousel-caption d-none d-md-block">
                    <h5>Fortnite</h5>
                    <p>Some representative placeholder content for the second slide.</p>
                  </div>
              </div>
              <div class="carousel-item">
                <img src="images/MWII-Anti-Tox-Nov22-TOUT.jpg" class="d-block w-100" alt="...">
                <div class="carousel-caption d-none d-md-block">
                    <h5>Call of Duty</h5>
                    <p>Some representative placeholder content for the second slide.</p>
                  </div>
              </div>
              <div class="carousel-item">
                <img src="images/valorant-offwhitelaunch-keyart.jpg" class="d-block w-100" alt="...">
                <div class="carousel-caption d-none d-md-block">
                    <h5>Valorant</h5>
                    <p>Some representative placeholder content for the second slide.</p>
                  </div>
              </div>
            </div>
          </div>
          <!-- new in stock list -->
          <div id="newInStock" class="newstock">
            <header class="mt-4 text-center mb-4">
                <h2>Latest stock</h2>
                </header>
            <div class="container">
                <div class="row text-left mt-8" id="productContainer">
                    <div class="card col pt-3 mr-4 ml-4" data-price="10" data-rating="4.5">
                        <figure>
                            <img class="itemImg" src="images/fortnite.png" />
                        </figure>
                        <div class="card-body px-0 mt-0 d-flex flex-column">
                            <small class="itemBrand">Riot Games</small>
                            <h6 class="itemName">Fortnite</h6>
                            <small class="itemRating"><i class="fa fa-star"></i> 4.5</small>
                            <p class="itemPrice"><i>USD $10.00</i></p>
                            <button type="button" class="addBtn btn btn-secondary mt-auto">Add To Cart</button>
                        </div>
                    </div>
                    <div class="card col pt-3 mr-4 ml-4" data-price="59.99" data-rating="4">
                        <figure>
                            <img class="itemImg" src="images/cod.png" />
                        </figure>
                        <div class="card-body px-0 mt-0 d-flex flex-column">
                            <small class="itemBrand">Activision</small>
                            <h6 class="itemName">Call of Duty: Infinite Warfare</h6>
                            <small class="itemRating"><i class="fa fa-star"></i> 4</small>
                            <p class="itemPrice"><i>USD $59.99</i></p>
                            <button type="button" class="addBtn btn btn-secondary mt-auto">Add To Cart</button>
                        </div>
                    </div>
                    <div class="card col pt-3 mr-4 ml-4" data-price="20" data-rating="5">
                        <figure>
                            <img class="itemImg" src="images/valorant.png" />
                        </figure>
                        <div class="card-body px-0 mt-0 d-flex flex-column">
                            <small class="itemBrand">Riot Games</small>
                            <h6 class="itemName">Valorant</h6>
                            <small class="itemRating"><i class="fa fa-star"></i> 5</small>
                            <p class="itemPrice"><i>USD $20.00</i></p>
                            <button type="button" class="addBtn btn btn-secondary mt-auto">Add To Cart</button>
                        </div>
                    </div>
                    <div class="card col pt-3 mr-4 ml-4" data-price="20" data-rating="3.9">
                        <figure>
                            <img class="itemImg" src="images/csgo.png" />
                        </figure>
                        <div class="card-body px-0 mt-0 d-flex flex-column">
                            <small class="itemBrand">Hidden Path Ent.</small>
                            <h6 class="itemName">Counter Strike: Global Offensive</h6>
                            <small class="itemRating"><i class="fa fa-star"></i> 3.9</small>
                            <p class="itemPrice"><i>USD $20.00</i></p>
                            <button type="button" class="addBtn btn btn-secondary mt-auto">Add To Cart</button>
                        </div>
                    </div>
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="products.html" class="btn btn-lg" tabindex="-1" role="button" >View More >></a>
                     
                    </div>
                </div>
            </div>
        </div>
        <!-- news-->
        <div class="container-fluid bg-dark ">
            <div id="news" class="news">
                <header class="mt-8 text-center mb-8 text-white">
                    <h2>News</h2>
                </header>
                <div class="container-fluid d-flex justify-content-center">
                    <div class="card mb-3 bg-dark text-white" style="min-height: 400px;">
                        <div class="row g-0">
                          <div class="col-md-5">
                            <img src="images/maxresdefault.jpg" class="img-fluid rounded-start" alt="...">
                          </div>
                          <div class="col-md-2">

                          </div>
                          <div class="col-md-5">
                            <div class="card-body">
                              <h5 class="card-title">Card title</h5>
                              <p class="card-text">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.</p>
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
                                  <h5 class="card-title">Fortnite Chapter 4 Season 2</h5>
                                  <p class="card-text">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum. </p>
                                  <p class="card-text"><small class="text-muted">Last updated 3 mins ago</small></p>
                                </div>
                              </div>
                              <div class="col-md-2">

                            </div>
                          <div class="col-md-5">
                            <img src="images/4108388-fortnitechapter4season2battlebussart.jpg" class="img-fluid rounded-start" alt="...">
                          </div>
                          
                          
                        </div>
                      </div>
                </div>
            
            </div>
        </div>
    
    </main>

    <?php include "footer.inc.php"; ?>
</body>