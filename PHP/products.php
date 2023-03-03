<!DOCTYPE html>

<head>
    <title>Main Page</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" 
          href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css" 
          integrity= "sha384-Vkoo8x4CGsO3+Hhxv8T/Q5PaXtkKtu6ug5TOeNV6gBiFeWPGFN9MuhOf23Q9Ifjh" 
          crossorigin="anonymous">
    <link rel="stylesheet" href="css/nav.css">
    <link rel="stylesheet" href="css/products.css">
    
    <!--jQuery-->
    <script defer src="https://code.jquery.com/jquery-3.4.1.min.js" 
            integrity="sha256-CSXorXvZcTkaix6Yvo6HppcZGetbYMGWSFlBw8HfCJo=" 
            crossorigin="anonymous">
    </script>

    <!--Bootstrap JS-->
    <script defer src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.bundle.min.js" 
            integrity="sha384-6khuMg9gaYr5AxOqhkVIODVIvm9ynTT5J4V1cfthmT+emCG6yVmEZsRHdxlotUnm"
            crossorigin="anonymous">
    </script>

    <script src="https://kit.fontawesome.com/b24d7d049d.js" 
            crossorigin="anonymous">
    </script>

    <!-- JS -->
    <script defer src="js/products.js"></script>
</head>

<body>
    <?php
    include "navigation.php";
    ?>

    <header class="mt-4 text-center">
        <h2>Products</h2>
    </header>

    <main class="container">
        <div class="row text-left mt-3">
            <div class="card col-sm-4 pt-4">
                <figure>
                    <img class="itemImg" src="images/fortnite.png"/>
                </figure>
                <div class="card-body px-0 mt-0 d-flex flex-column">
                    <small class="itemBrand">Riot Games</small>
                    <h6 class="itemName">Fortnite</h6>
                    <p class="itemPrice"><i>USD $10.00</i></p>
                    <button type="button" class="addBtn btn btn-success mt-auto">Add To Cart</button>
                </div>
            </div>
            <div class="card col-sm-4 pt-4">
                <figure>
                    <img class="itemImg" src="images/valorant.png"/>
                </figure>
                <div class="card-body px-0 mt-0 d-flex flex-column">
                    <small class="itemBrand">Riot Games</small>
                    <h6 class="itemName">Valorant</h6>
                    <p class="itemPrice"><i>USD $20.00</i></p>
                    <button type="button" class="addBtn btn btn-success mt-auto">Add To Cart</button>
                </div>
            </div>
            <div class="card col-sm-4 pt-4">
                <figure>
                    <img class="itemImg" src="images/csgo.png"/>
                </figure>
                <div class="card-body px-0 mt-0 d-flex flex-column">
                    <small class="itemBrand">Hidden Path Ent.</small>
                    <h6 class="itemName">Counter Strike: Global Offensive</h6>
                    <p class="itemPrice"><i>USD $20.00</i></p>
                    <button type="button" class="addBtn btn btn-success mt-auto">Add To Cart</button>
                </div>
            </div>
            <div class="card col-sm-4 pt-4">
                <figure>
                    <img class="itemImg" src="images/halo.png"/>
                </figure>
                <div class="card-body px-0 mt-0 d-flex flex-column">
                    <small class="itemBrand">343 Industries</small>
                    <h6 class="itemName">Halo</h6>
                    <p class="itemPrice"><i>USD $17.00</i></p>
                    <button type="button" class="addBtn btn btn-success mt-auto">Add To Cart</button>
                </div>
            </div>
            <div class="card col-sm-4 pt-4">
                <figure>
                    <img class="itemImg" src="images/rainbow.png"/>
                </figure>
                <div class="card-body px-0 mt-0 d-flex flex-column">
                    <small class="itemBrand">Ubisoft</small>
                    <h6 class="itemName">Rainbow Six: Siege</h6>
                    <p class="itemPrice"><i>USD $33.00</i></p>
                    <button type="button" class="addBtn btn btn-success mt-auto">Add To Cart</button>
                </div>
            </div>
            <div class="card col-sm-4 pt-4">
                <figure>
                    <img class="itemImg" src="images/minecraft.png"/>
                </figure>
                <div class="card-body px-0 mt-0 d-flex flex-column">
                    <small class="itemBrand">Mojang Studios</small>
                    <h6 class="itemName">Minecraft</h6>
                    <p class="itemPrice"><i>USD $55.00</i></p>
                    <button type="button" class="addBtn btn btn-success mt-auto">Add To Cart</button>
                </div>
            </div>
        </div>
    </main>

    <?php
    include "footer.php";
    ?>
</body>