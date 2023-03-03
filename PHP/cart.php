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
    <link rel="stylesheet" href="css/cart.css">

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
</head>

<body>
    <?php
    include "navigation.php";
    ?>

    <header class="text-center mt-5">
        <h2>Shopping Cart</h2>
    </header>

    <main class="container text-center mt-5 px-0">
        <div class="text-center">
            <div class="cart-container mx-0">
                <div class="row mx-auto py-2" id="headers">
                    <header class="col-sm-7 my-auto">
                        <h6 class="cart-header">Item</h6>
                    </header>
                    <header class="col-sm-2 my-auto">
                        <h6 class="cart-header">Price</h6>
                    </header>
                    <header class="col-sm-1 my-auto">
                        <h6 class="cart-header">Qty</h6>
                    </header>
                    <header class="col-sm-2 my-auto">
                        <h6 class="cart-header">Remove</h6>
                    </header>
                </div>
                <div class="row mx-auto py-2">
                    <figure class="col-sm-3 my-auto">
                        <img class="cart-item-img" src="images/fortnite.png"/>
                    </figure>
                    <span class="col-sm-4 my-auto text-left item-content">
                        Fortnite
                    </span>
                    <span class="col-sm-2 my-auto item-content">
                        $10.00
                    </span>
                    <span class="col-sm-1 my-auto item-content">
                        5
                    </span>
                    <span class="col-sm-2 my-auto px-0">
                        <button class="removeBtn"><i class="fa-solid fa-rectangle-xmark"></i></button>
                    </span>
                </div>
                <div class="row mx-auto py-2">
                    <figure class="col-sm-3 my-auto">
                        <img class="cart-item-img" src="images/csgo.png"/>
                    </figure>
                    <span class="col-sm-4 my-auto text-left item-content">
                        Counter-Strike: Global Offensive
                    </span>
                    <span class="col-sm-2 my-auto item-content">
                        $20.00
                    </span>
                    <span class="col-sm-1 my-auto item-content">
                        2
                    </span>
                    <span class="col-sm-2 my-auto px-0">
                        <button class="removeBtn"><i class="fa-solid fa-rectangle-xmark"></i></button>
                    </span>
                </div>
                <div class="row mx-auto py-2 text-right" id="total">
                    <div class="col-sm">
                        <h6>Subtotal: $90.00</h6>
                        <h6>GST: $6.30</h6>
                        <h5>Total: $96.30</h5>
                    </div>
                </div>
            </div>
            <div class="text-right mt-3">
                <button type="button" class="addBtn btn btn-secondary mt-auto rounded-lg">Checkout</button>
            </div>
        </div>
    </main>

    <?php
    include "footer.php";
    ?>
</body>
