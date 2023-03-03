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
    <link rel="stylesheet" href="css/about.css">
    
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

    <header class="mt-4">
        <h2>About Us</h2>
    </header>

    <main class="container">
        <section class="mt-3" id="description">
            <p class="text-justify text-center">Welcome to GameStop, your one-stop-shop for all things gaming! 
               As the leading video game retailer, we offer an extensive selection of the 
               latest and greatest games, consoles, and accessories from all the major 
               gaming platforms. From blockbuster titles to indie gems, we've got it all!
               <br><br>At GameStop, we're passionate about gaming and dedicated to providing our 
               customers with an exceptional shopping experience. Our knowledgeable staff 
               are experts in the latest gaming trends and can offer expert advice and 
               recommendations to help you find the perfect game or accessory. 
               <br><br>We also offer a variety of services, including trade-ins, 
               pre-orders, and special promotions, to help you get the most out of your 
               gaming experience. Whether you're a casual gamer or a hardcore enthusiast, 
               we've got everything you need to level up your gaming experience. 
               Shop online or visit one of our many store locations and discover why 
               GameStop is the ultimate destination for gamers.
            </p>
        </section>

        <div class="row text-center mt-5">
            <section class="col-sm">
                <h4>Locate us</h4>
                <br><p>160 Paya Lebar Rd, #02-22, Singapore 409022</p>
                <iframe id="map" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3988.7446319658975!2d103.88809181467013!3d1.3292599990305098!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x31da17f6361ff46d%3A0x7f6217e75766780d!2sOrion%20%40%20Paya%20Lebar!5e0!3m2!1sen!2ssg!4v1677580113430!5m2!1sen!2ssg" allowfullscreen="" loading="lazy"></iframe>
            </section>
        </div>
    </main>

    <?php
    include "footer.php";
    ?>
</body>