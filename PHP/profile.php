<head>
    <?php include "head.inc.php"; ?>
    <link rel="stylesheet" href="css/profile.css">
    <title>PlayPulse - Home</title>
<!--    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.3/jquery.min.js"></script>
    jQuery
    <script defer src="https://code.jquery.com/jquery-3.4.1.min.js" integrity="sha256-CSXorXvZcTkaix6Yvo6HppcZGetbYMGWSFlBw8HfCJo=" crossorigin="anonymous">
    </script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-GLhlTQ8iRABdZLl6O3oVMWSktQOp6b7In1Zl3/Jr59b6EGGoI1aFkw7cmDA6j6gD" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js" integrity="sha384-w76AqPfDkMBDXo30jS1Sgez6pr3x5MlQ1ZAGC+nuZB+EYdgRZgiwxhTBTkF7CXvN" crossorigin="anonymous"></script>

    Bootstrap JS
    <script defer src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.bundle.min.js" integrity="sha384-6khuMg9gaYr5AxOqhkVIODVIvm9ynTT5J4V1cfthmT+emCG6yVmEZsRHdxlotUnm" crossorigin="anonymous">
    </script>

    <script src="https://kit.fontawesome.com/b24d7d049d.js" crossorigin="anonymous">
    </script>-->
</head>

<?php
    include "nav.inc.php";
?>

<div class="container-fluid">
    <div class="row align-items-start">
        <div class="container-fluid d-flex justify-content-center bg-dark text-white col-2 ">

            <div class="card bg-dark " style="width: 900rem; height:70rem; align-items: center;">
                <header class="mt-8 text-center mb-8 text-white">
                    <h2>Profile</h2>
                </header>
                <?php
                    global $img_src, $fname, $lname, $email, $contact;

                    // Create database connection.
                    $config = parse_ini_file('../../private/db-config.ini');
                    $conn = new mysqli($config['servername'], $config['username'],
                            $config['password'], $config['dbname']);

                    // Check connection
                    if ($conn->connect_error) {
                        echo "Connection failed";
                    } else {
                        // Prepare the statement:
                        $stmt = $conn->prepare("SELECT * FROM playpulse.playpulse_members WHERE member_id=?;");
                        
                        // Bind & execute the query statement:
                        $stmt->bind_param("s", $_SESSION['user_id']);
                        $stmt->execute();
                        $result = $stmt->get_result();
                        if ($result->num_rows > 0) {
                            // Note that email field is unique, so should only have one row in the result set.
                            $row = $result->fetch_assoc();
                            $img_src = $row["profile_pic"];
                            $fname = $row["fname"];
                            $lname = $row["lname"];
                            $email = $row["email"];
                            $contact = $row["contact_no"];
                            echo "<img src=\"".$img_src."\" class=\"img-thumbnail\" alt=\"...\">";

                        } else {
                            echo "No rows fetched";
                        }
                        $stmt->close();
                    }
                    $conn->close();
                ?>
                <!-- <img src="images/IMG_5838(20221122-155700).JPG" class="img-thumbnail" alt="..."> -->
                <div class="card-body text-center">
                    <h5 class="card-title">Name:</h5>
                    <p class="card-text"><?php echo $fname." ".$lname ?></p>
                    <h5 class="card-title">Email:</h5>
                    <p class="card-text"><?php echo $email ?></p>
                    <h5 class="card-title">Contact:</h5>
                    <p class="card-text"><?php echo $contact ?></p>
                    <h5 class="card-title">Address:</h5>
                    <p class="card-text">Yio Chu Kang Drive</p>

                    <!-- Button trigger modal 
                <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#exampleModalCenter">
                Edit Profile
                </button>
                <br>
                <br>
                <br>
                <h5 class="card-title">Balance</h5>
                <p class="card-text">100.00</p>

                 Modal 
                <div class="modal fade" id="exampleModalCenter" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered bg-white" role="document">
                <form class="mt-3 form-horizontal" id="editForm" method="POST">
                <div class="form-group col-lg-4 col-lg-offset-4">
                    <label for="fname">First Name:</label>
                    <input class="form-control" type="text" id="fname" name="fname"
                        placeholder="Enter your First Name" maxlength="45">
                </div>
                <div class="form-group">
                    <label for="lname">Last Name*:</label>
                    <input class="form-control" type="text" id="lname" name="lname"
                        placeholder="Enter your Last Name" maxlength="45" required>
                </div>
                <div class="form-group">
                    <label for="email">Email*:</label>
                    <input class="form-control" type="email" id="email" name="email" placeholder="Enter your email"
                        maxlength="45" required>
                </div>
                <div class="form-group">
                    <label for="contact">Contact Number*:</label>
                    <input class="form-control" type="tel" pattern="[0-9]{4}[0-9]{4}" id="contact" name="contact"
                        placeholder="E.g. 61527151" required>
                </div>
                <div class="form-group">
                    <label for="profile_pic">Profile Picture:</label>
                    <input class="form-control-file" type="file" accept="image/png, image/jpeg" id="profile_pic"
                        name="profile_pic">
                </div>
                <div id="submitBtn">
                    <button class="btn btn-secondary rounded-lg" type="submit">Next</button>
                </div>
                </form>
                </div>
                </div> -->

                    <div class="text-center">
                        <a href="" class="btn btn-default btn-rounded mb-4 bg-white" data-toggle="modal" data-target="#modalLoginForm">Edit Profile</a>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-10">
            <div class="modal fade" id="modalLoginForm" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header text-center">
                            <h4 class="modal-title w-100 font-weight-bold">Edit Profile</h4>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body mx-3">
                            <div class="md-form mb-5">
                                <div class="form-group">
                                    <label for="fname">First Name:</label>
                                    <input class="form-control" type="text" id="fname" name="fname" placeholder="Enter your First Name" maxlength="45">
                                </div>
                            </div>

                            <div class="md-form mb-5">
                                <div class="form-group">
                                    <label for="lname">Last Name*:</label>
                                    <input class="form-control" type="text" id="lname" name="lname" placeholder="Enter your Last Name" maxlength="45" required>
                                </div>
                            </div>

                            <div class="md-form mb-5">
                                <div class="form-group">
                                    <label for="email">Email*:</label>
                                    <input class="form-control" type="email" id="email" name="email" placeholder="Enter your email" maxlength="45" required>
                                </div>
                            </div>

                            <div class="md-form mb-5">
                                <div class="form-group">
                                    <label for="contact">Contact Number*:</label>
                                    <input class="form-control" type="tel" pattern="[0-9]{4}[0-9]{4}" id="contact" name="contact" placeholder="E.g. 61527151" required>
                                </div>
                            </div>

                            <div class="md-form mb-5">
                                <div class="form-group">
                                    <label for="profile_pic">Profile Picture:</label>
                                    <input class="form-control-file" type="file" accept="image/png, image/jpeg" id="profile_pic" name="profile_pic">
                                </div>
                            </div>

                            <div id="submitBtn" class="row d-flex justify-content-center align-content-center">
                                <button class="btn btn-secondary rounded-lg" type="submit">Submit New Profile</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div id="newInStock" class="newstock">
        <header class="mt-4 text-center mb-4">
            <h2>Purchased</h2>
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
                        <button type="button" class="addBtn btn btn-secondary mt-auto">Write Review</button>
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
                        <button type="button" class="addBtn btn btn-secondary mt-auto">Write Review</button>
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
                        <button type="button" class="addBtn btn btn-secondary mt-auto">Write Review</button>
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
                        <button type="button" class="addBtn btn btn-secondary mt-auto">Write Review</button>
                    </div>
                </div>
                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                    <a href="products.php" class="btn btn-lg" tabindex="-1" role="button">View Library >></a>

                </div>
            </div>
        </div>
    </div>
    <div class="container-fluid bg-dark ">
        <div id="news" class="news">
            <header class="mt-8 text-center mb-8 text-white">
                <h2>Reviews</h2>
            </header>
            <div class="container-fluid d-flex justify-content-center ">
                <div class="card mb-3 " style="min-height: 200px;">
                    <div class="row g-0">
                        <div class="col-md-12">
                            <div class="card-body">
                                <h5 class="card-title">Review Title</h5>
                                <button type="button" class="btn btn-outline-secondary" disabled>Fortnite</button>
                                <small class="itemRating"><i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star-half-full"></i>4.5</small>
                                <p class="card-text">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.</p>
                                <p class="card-text"><small class="text-muted">Last updated 3 mins ago</small></p>

                            </div>
                        </div>

                    </div>
                    <div class="row g-0">
                        <div class="col-md-12">
                            <div class="card-body">
                                <h5 class="card-title">Review Title</h5>
                                <button type="button" class="btn btn-outline-secondary" disabled>Fortnite</button>
                                <small class="itemRating"><i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star-half-full"></i>4.5</small>
                                <p class="card-text">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.</p>
                                <p class="card-text"><small class="text-muted">Last updated 3 mins ago</small></p>

                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>

</div>
</div>
</div>
<?php include "footer.inc.php"; ?>
</body>