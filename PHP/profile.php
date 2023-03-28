<head>
    <?php include "head.inc.php"; ?>
    <link rel="stylesheet" href="css/profile.css">
    <script defer src="js/profile.js"></script>
    <title>Profile</title>
</head>

<body>
    <?php include "nav.inc.php"; ?>
    
    <?php
        global $img_src, $fname, $lname, $email, $contact;
        $address = "";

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
            } else {
                echo "No rows fetched";
            }

            $stmt = $conn->prepare("SELECT * FROM playpulse.address WHERE member_id=?;");

            $stmt->bind_param("s", $_SESSION['user_id']);
            $stmt->execute();
            $result = $stmt->get_result();
            if ($result->num_rows > 0) {
                $row = $result->fetch_assoc();
                $address .= strtoupper($row["country"]).", ";
                $address .= strtoupper($row["state"]).", ";
                $address .= strtoupper($row["city"]).", ";
                $address .= strtoupper($row["street_name"]).", ";
                $address .= strtoupper($row["building_name"]).", ";
                $address .= strtoupper($row["unit_no"]).", ";
                $address .= strtoupper($row["postal_code"]);

            } else {
                echo "No rows fetched";
            }


            $stmt->close();
        }
        $conn->close();
    ?>
    
    <div class="modal fade" id="confirmationModal" tabindex="-1" role="dialog" aria-labelledby="confirmationModal" aria-hidden="true">
        <div class="modal-dialog" role="alert">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="confirmationModalLabel">Confirm Account Deletion</h5>
                </div>
                <div class="modal-body">
                    Deletion of your account will erase all records in relation to
                    your account. This includes personal information, purchase history etc.<br><br><b>WARNING: This action is non-reversible</b><br><br>If you 
                    would still like to proceed, press <b><i>Confirm</i></b>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light rounded-lg" data-dismiss="modal">Cancel</button>
                    <a href="removeUser.php"><button type="button" class="btn btn-danger rounded-lg">Confirm</button></a>
                </div>
            </div>
        </div>
    </div>
    
    <div class="modal fade" id="editAddressModal" tabindex="-1" role="dialog" aria-labelledby="editAddressModal" aria-hidden="true">
        <div class="modal-dialog" role="alert">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editAddressModalLabel">Add / Edit Address</h5>
                </div>
                <div class="modal-body">
                    <form>
                        <div class="form-group">
                            <label for="country">Country</label>
                            <?php echo "<input class=\"form-control addressInput\" type=\"text\" name=\"country\" placeholder=\"Enter your country\" value=\"".$row["country"]."\">"?>
                        </div>
                        <div class="form-group">
                            <label for="state">State</label>
                            <?php echo "<input class=\"form-control addressInput\" type=\"text\" name=\"state\" placeholder=\"Enter your state\" value=\"".$row["state"]."\">"?>
                        </div>
                        <div class="form-group">
                            <label for="city">City</label>
                            <?php echo "<input class=\"form-control addressInput\" type=\"text\" name=\"city\" placeholder=\"Enter your city\" value=\"".$row["city"]."\">"?>
                        </div>
                        <div class="form-group">
                            <label for="street">Street Name</label>
                            <?php echo "<input class=\"form-control addressInput\" type=\"text\" name=\"street\" placeholder=\"Enter your street name\" value=\"".$row["street_name"]."\">"?>
                        </div>
                        <div class="form-group">
                            <label for="building">Building Name/Number</label>
                            <?php echo "<input class=\"form-control addressInput\" type=\"text\" name=\"building\" placeholder=\"Enter your building name/number\" value=\"".$row["building_name"]."\">"?>
                        </div>
                        <div class="form-group">
                            <label for="unit">House/Unit No.</label>
                            <?php echo "<input class=\"form-control addressInput\" type=\"text\" name=\"unit\" placeholder=\"Enter your house/unit number\" value=\"".$row["unit_no"]."\">"?>
                        </div>
                        <div class="form-group">
                            <label for="zipcode">Postal/Zip Code</label>
                            <?php echo "<input class=\"form-control addressInput\" type=\"text\" name=\"zipcode\" placeholder=\"Enter your Postal/Zip Code\" value=\"".$row["postal_code"]."\">"?>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light rounded-lg" data-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-secondary rounded-lg" id="confirmAddressBtn">Confirm</button>
                </div>
            </div>
        </div>
    </div>
    
    <main class="container-fluid">
        <div class="row align-items-start">
            <div class="col-sm-2 bg-dark text-white text-center py-5">
                <header>
                    <h2>Profile</h2>
                </header>
                <?php
                    if($img_src !== ""){
                        echo "<figure><img src=\"".$img_src."\" class=\"img-thumbnail\" id=\"profile_pic\" alt=\"...\"></figure>";
                    } else {
                        echo "<figure><img src=\"images/blank_profile.png\" class=\"img-thumbnail\" id=\"profile_pic\" alt=\"...\"></figure>";
                    }
                ?>
                <form action="update_profile.php" enctype="multipart/form-data" method="POST">        
                    <div class="form-group hiddenInput" id="updatePicDiv">
                        <label id="uploadPic" for="update_pic">Change</label>
                        <button type="button" class="btn btn-secondary btn-sm rounded-pill" id="removePicBtn">Remove</button>
                        <input class="form-control" type="text" id="isRemove" name="isRemove" hidden>
                        <input class="form-control-file" type="file" accept="image/png, image/jpeg" id="update_pic"
                            name="update_pic" hidden>
                    </div>
                    <div class="form-group hiddenInput">
                        <?php echo "<input type=\"text\" readonly class=\"form-control-plaintext\" name=\"originalPic\" id=\"originalPic\" value=\"".$img_src."\">" ?>
                    </div>
                    <div class="text-right">
                        <button type="button" class="btn btn-clear rounded-pill" id="editBtn"><i class="material-icons">edit</i></button>
                    </div>
                    <div class="form-group editInput" id="usernameInputDiv">
                        <label for="username" class= col-form-label"><b>Name</b></label>
                        <?php echo "<input type=\"text\" readonly class=\"form-control-plaintext editableInput\" name=\"username\" id=\"username\" value=\"".$fname." ".$lname."\">" ?>
                    </div>        
                    <div class="form-group editInput hiddenInput" id="firstNameInputDiv">
                        <label for="fname" class= col-form-label"><b>First Name</b></label>
                        <?php echo "<input type=\"text\" readonly class=\"form-control-plaintext editableInput\" name=\"fname\" id=\"fname\" value=\"".$fname."\">" ?>
                    </div>        
                    <div class="form-group editInput hiddenInput" id="lastNameInputDiv">
                        <label for="lname" class= col-form-label"><b>Last Name</b></label>
                        <?php echo "<input type=\"text\" readonly class=\"form-control-plaintext editableInput\" name=\"lname\" id=\"lname\" value=\"".$lname."\" required>" ?>
                    </div>
                    <div class="form-group editInput" id="emailInputDiv">
                        <label for="email" class="col-form-label"><b>Email</b></label>
                        <?php echo "<input type=\"text\" readonly class=\"form-control-plaintext editableInput\" name=\"email\" id=\"email\" value=\"".$email."\" required>" ?>
                    </div>
                    <div class="form-group editInput" id="contactInputDiv">
                        <label for="contact" class="col-form-label"><b>Contact No.</b></label>
                        <?php echo "<input type=\"text\" readonly class=\"form-control-plaintext editableInput\" name=\"contact\" id=\"contact\" value=\"".$contact."\" required>" ?>
                    </div>
                    <div class="form-group editInput">
                        <label for="address" class="col-form-label"><b>Address</b></label>
                        <?php echo "<textarea rows=4 readonly class=\"form-control-plaintext\" name=\"address\" id=\"address\">".$address."</textarea>"; ?>
                        
                    </div>
                    <div class="justify-content-center text-center">
                        <button class="btn btn-sm btn-light rounded-pill" id="editAddressBtn" type="button" data-toggle="modal" data-target="#editAddressModal">Add/Edit Address</button>
                    </div>
                    <div class="form-group addressActualInput">
                        <input class="form-control" type="text" id="country" name="country">
                        <input class="form-control" type="text" id="state" name="state">
                        <input class="form-control" type="text" id="city" name="city">
                        <input class="form-control" type="text" id="street" name="street">
                        <input class="form-control" type="text" id="building" name="building">
                        <input class="form-control" type="text" id="unit" name="unit">
                        <input class="form-control" type="text" id="zipcode" name="zipcode">
                    </div>
                    <div class="d-flex justify-content-center pt-3 mt-3" id="changeBtnDiv">
                        <button class="btn btn-light btn-sm rounded-pill mr-1" type="submit">Apply Changes</button>
                        <button class="btn btn-danger btn-sm rounded-pill ml-1" id="cancelBtn" type="button">Cancel</button>
                    </div>
                    <div class="justify-content-center pt-3">
                        <button class="btn btn-danger btn-sm rounded-pill ml-1 w-100" id="deleteUserBtn" type="button" data-toggle="modal" data-target="#confirmationModal">Delete Account</button>
                    </div>
                </form>
            </div>
            <div class="col-sm-10 text-center mt-5">
                <section id="purchase-history">
                    <header>
                        <h2>Purchase History</h2>
                    </header>
                    <div class="row text-left justify-content-center mt-3" id="productContainer">
                        <div class="card col-sm pt-3 mr-4 ml-4" data-price="10" data-rating="4.5">
                            <figure class="imgContainer">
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
                        <div class="card col-sm pt-3 mr-4 ml-4" data-price="59.99" data-rating="4">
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
                        <div class="card col-sm pt-3 mr-4 ml-4" data-price="20" data-rating="5">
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
                        <div class="card col-sm pt-3 mr-4 ml-4" data-price="20" data-rating="3.9">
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
                    </div>
                        
                    <div class="row d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="products.php" class="btn btn-lg" tabindex="-1" role="button">View Library >></a>
                    </div>
                </section>
                <section id="news" class="news">
                    <header class="mt-8 text-center mb-8 text-white">
                        <h2>Reviews</h2>
                    </header>
                    <div class="container-fluid d-flex justify-content-center">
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
                </section>
            </div>
        </div>
    </main>
    
    <?php include "footer.inc.php"; ?>
</body>